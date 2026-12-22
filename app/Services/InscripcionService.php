<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Support\Mailer;
use App\Support\ValidationException;
use App\Support\Validator;

/**
 * Inscripción online (pública, sin login). No crea alumno: el legajo lo asigna la escuela.
 *   primero → 1º año                (sin especialidad)
 *   cuarto  → 4º año                (especialidad obligatoria)
 *   pase    → 1º a 7º               (especialidad obligatoria desde 4º)
 * Solo se acepta si el período de ese tipo está abierto hoy y, si la escuela cargó
 * vacantes para ese año, que no estén en 0. Las vacantes son informativas: no se descuentan.
 */
final class InscripcionService
{
    private const array PREFIJO = ['primero' => 'I', 'pase' => 'P', 'cuarto' => 'C'];

    /**
     * @param ?array $periodo  solo para cargas internas (datos de prueba): usa ese período aunque no esté abierto
     * @return array{codigo: string, id: int}
     */
    public function crear(array $entrada, ?array $periodo = null): array
    {
        $d = Validator::validar($entrada, [
            'tipo'                 => 'required|in:primero,pase,cuarto',
            'anio'                 => 'int|min:1|max:7',
            'especialidad_id'      => 'int|exists:especialidad',
            'aspirante_nombre'     => 'required|string:80',
            'aspirante_apellido'   => 'required|string:80',
            'aspirante_dni'        => 'required|dni',
            'aspirante_nacimiento' => 'required|date',
            'escuela_procedencia'  => 'string:150',
            'turno_preferido'      => 'in:manana,tarde,indistinto',
        ]);
        $responsables = $this->responsables($entrada['responsables'] ?? null);

        $periodo ??= $this->periodoAbierto($d['tipo'])
            ?? throw ValidationException::campo('tipo', 'La inscripción para este trámite no está abierta.');

        [$d['anio'], $d['especialidad_id']] = $this->anioYEspecialidad($d['tipo'], $d['anio'], $d['especialidad_id']);
        $hasta = ReglasInscripcion::int('pase_hasta_anio');
        if ($d['tipo'] === 'pase' && $d['anio'] > $hasta) {
            throw ValidationException::campo('anio', "Por ahora los pases se piden hasta {$hasta}º año. Consultá en secretaría.");
        }

        $nac = new \DateTimeImmutable($d['aspirante_nacimiento']);
        $edad = $nac->diff(new \DateTimeImmutable('today'))->y;
        if ($nac > new \DateTimeImmutable('today') || $edad < 9 || $edad > 30) {
            throw ValidationException::campo('aspirante_nacimiento', 'Revisá la fecha de nacimiento.');
        }

        $st = Database::pdo()->prepare('SELECT cantidad FROM vacante WHERE periodo_id = ? AND anio = ?');
        $st->execute([$periodo['id'], $d['anio']]);
        $vacantes = $st->fetchColumn();
        if ($vacantes !== false && (int) $vacantes === 0) {
            throw ValidationException::campo('anio', 'No hay vacantes para ese año.');
        }

        $tipo = $d['tipo'];
        unset($d['tipo']);
        $d['periodo_id'] = (int) $periodo['id'];

        $pdo = Database::pdo();
        for ($intento = 0; ; $intento++) {
            $d['codigo'] = self::codigoAleatorio(self::PREFIJO[$tipo], (int) $periodo['ciclo_lectivo']);
            try {
                $pdo->beginTransaction();
                $cols = array_keys($d);
                $pdo->prepare('INSERT INTO inscripcion (' . implode(', ', $cols) . ') VALUES (' . rtrim(str_repeat('?, ', count($cols)), ', ') . ')')
                    ->execute(array_values($d));
                $id = (int) $pdo->lastInsertId();
                $ins = $pdo->prepare('INSERT INTO responsable (inscripcion_id, nombre, dni, telefono, email, vinculo) VALUES (?, ?, ?, ?, ?, ?)');
                foreach ($responsables as $r) {
                    $ins->execute([$id, $r['nombre'], $r['dni'], $r['telefono'], $r['email'], $r['vinculo']]);
                }
                $pdo->commit();
                break;
            } catch (\PDOException $e) {
                $pdo->rollBack();
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                if (str_contains($e->getMessage(), 'uk_inscripcion_dni_periodo')) {
                    throw ValidationException::campo('aspirante_dni', 'Ya hay una inscripción con ese DNI en este período. Si necesitás corregir algo, comunicate con la escuela.');
                }
                if ($intento >= 4) { // código repetido 5 veces: algo anda mal
                    throw $e;
                }
            }
        }

        $this->avisar($d, $responsables);
        return ['codigo' => $d['codigo'], 'id' => $id];
    }

    /** Estado para mostrar en la consulta pública, a partir del estado interno. */
    public const array ESTADO_PUBLICO = [
        'nueva' => 'revision', 'en_revision' => 'revision', 'enviada' => 'revision',
        'falta_papel' => 'falta_papel',
        'aceptada' => 'confirmada', 'confirmada' => 'confirmada',
        'rechazada' => 'sin_vacante',
        'no_sigue' => 'no_sigue',
    ];

    /**
     * Consulta pública del estado ("¿Cómo va mi inscripción?"): número de trámite + DNI del
     * estudiante. Sirve para inscripciones (I/P/C…) y reinscripciones (R…).
     * estado: revision | falta_papel | confirmada | sin_vacante | no_sigue.
     * Del estudiante solo se muestra el nombre y la inicial del apellido.
     */
    public function estado(string $codigo, string $dni): ?array
    {
        $codigo = strtoupper(trim($codigo));
        $dni = str_replace(['.', ' '], '', trim($dni));
        if ($codigo === '' || $dni === '') {
            return null;
        }
        if (str_starts_with($codigo, 'R')) {
            $st = Database::pdo()->prepare(
                "SELECT 'reinscripcion' AS tramite, r.codigo, r.estado, r.anio_siguiente AS anio, r.creada_en, r.falta_detalle, r.falta_hasta,
                        a.nombre, a.apellido, p.tipo, p.ciclo_lectivo,
                        IF(r.estado = 'confirmada', COALESCE(ea.nombre, e.nombre), e.nombre) AS especialidad
                   FROM reinscripcion r
                   JOIN alumno a ON a.id = r.alumno_id
                   JOIN periodo_inscripcion p ON p.id = r.periodo_id
                   LEFT JOIN especialidad e ON e.id = r.especialidad_id
                   LEFT JOIN especialidad ea ON ea.id = r.especialidad_asignada_id
                  WHERE r.codigo = ? AND a.dni = ?"
            );
        } else {
            $st = Database::pdo()->prepare(
                "SELECT 'inscripcion' AS tramite, i.codigo, i.estado, i.anio, i.creada_en, i.falta_detalle, i.falta_hasta,
                        i.aspirante_nombre AS nombre, i.aspirante_apellido AS apellido, p.tipo, p.ciclo_lectivo, e.nombre AS especialidad
                   FROM inscripcion i
                   JOIN periodo_inscripcion p ON p.id = i.periodo_id
                   LEFT JOIN especialidad e ON e.id = i.especialidad_id
                  WHERE i.codigo = ? AND i.aspirante_dni = ?"
            );
        }
        $st->execute([$codigo, $dni]);
        $f = $st->fetch();
        if (!$f) {
            return null;
        }
        $publico = self::ESTADO_PUBLICO[$f['estado']] ?? 'revision';
        return [
            'tramite'       => $f['tramite'],
            'tipo'          => $f['tipo'],
            'codigo'        => $f['codigo'],
            'ciclo_lectivo' => (int) $f['ciclo_lectivo'],
            'estado'        => $publico,
            'estudiante'    => trim($f['nombre'] . ' ' . substr($f['apellido'], 0, 1) . '.'),
            'anio'          => $f['anio'] !== null ? (int) $f['anio'] : null,
            'especialidad'  => $f['especialidad'],
            'enviada'       => $f['creada_en'],
            'falta_detalle' => $publico === 'falta_papel' ? $f['falta_detalle'] : null,
            'falta_hasta'   => $publico === 'falta_papel' ? $f['falta_hasta'] : null,
        ];
    }

    /**
     * Correo a los responsables cuando secretaría pide un papel, acepta o rechaza
     * (una vez por cambio de estado). Lo llama el panel después de guardar.
     */
    public function avisarEstado(int $id): void
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('SELECT i.*, p.ciclo_lectivo FROM inscripcion i JOIN periodo_inscripcion p ON p.id = i.periodo_id WHERE i.id = ?');
        $st->execute([$id]);
        $i = $st->fetch();
        if (!$i || !in_array($i['estado'], ['falta_papel', 'aceptada', 'rechazada'], true) || $i['avisado_estado'] === $i['estado']) {
            return;
        }
        $quien = "{$i['aspirante_nombre']} {$i['aspirante_apellido']}";
        $consulta = 'Podés ver cómo va con el número y el DNI del estudiante: ' . url_sitio('/inscripcion/estado');
        [$asunto, $texto] = match ($i['estado']) {
            'aceptada' => ["Inscripción confirmada — {$i['codigo']}",
                "La inscripción de $quien a {$i['anio']}º año para el ciclo {$i['ciclo_lectivo']} está confirmada.\n\n"
                . "Número de trámite: {$i['codigo']}\n\nSecretaría te va a avisar el curso y el turno."],
            'rechazada' => ["Inscripción — {$i['codigo']}",
                "Lamentablemente no hay vacante para $quien en {$i['anio']}º año para el ciclo {$i['ciclo_lectivo']}.\n\n"
                . "Número de trámite: {$i['codigo']}\nSi querés consultar algo, comunicate con secretaría."],
            'falta_papel' => ["Inscripción: falta un papel — {$i['codigo']}",
                "La inscripción de $quien sigue en pie, pero falta un papel:\n\n{$i['falta_detalle']}\n\n"
                . ($i['falta_hasta'] ? 'Queda esperando hasta el ' . fecha($i['falta_hasta'], 'd/m') . ".\n" : '')
                . "Llevalo a secretaría. No se manda por internet.\n\n$consulta"],
        };
        $r = $pdo->prepare('SELECT DISTINCT email FROM responsable WHERE inscripcion_id = ? AND email IS NOT NULL');
        $r->execute([$id]);
        foreach ($r->fetchAll(\PDO::FETCH_COLUMN) as $email) {
            Mailer::enviar($email, $asunto, $texto . "\n\nEEST Nº 3 \"Eva Perón\"");
        }
        $pdo->prepare('UPDATE inscripcion SET avisado_estado = ? WHERE id = ?')->execute([$i['estado'], $id]);
    }

    public function periodoAbierto(string $tipo): ?array
    {
        $st = Database::pdo()->prepare(
            'SELECT * FROM periodo_inscripcion WHERE tipo = ? AND CURDATE() BETWEEN apertura AND cierre ORDER BY ciclo_lectivo DESC LIMIT 1'
        );
        $st->execute([$tipo]);
        return $st->fetch() ?: null;
    }

    /** @return array{0:int, 1:?int} */
    private function anioYEspecialidad(string $tipo, ?int $anio, ?int $especialidad): array
    {
        $anio = match ($tipo) {
            'primero' => 1,
            'cuarto'  => 4,
            'pase'    => $anio ?? throw ValidationException::campo('anio', 'Elegí el año al que pide el pase.'),
        };
        if ($anio <= 3) {
            return [$anio, null];
        }
        return [$anio, $especialidad ?? throw ValidationException::campo('especialidad_id', 'Elegí la especialidad.')];
    }

    /** 1 o 2 responsables: responsables[0][nombre], responsables[0][dni], ... */
    private function responsables(mixed $lista): array
    {
        if (!is_array($lista) || !array_filter($lista)) {
            throw ValidationException::campo('responsables', 'Cargá al menos un responsable.');
        }
        $lista = array_values(array_filter($lista, fn ($r) => is_array($r) && array_filter($r, fn ($v) => $v !== '' && $v !== null)));
        if (count($lista) < 1 || count($lista) > 2) {
            throw ValidationException::campo('responsables', 'Cargá uno o dos responsables.');
        }
        $limpios = [];
        foreach ($lista as $i => $r) {
            try {
                $limpios[] = Validator::validar($r, [
                    'nombre'   => 'required|string:150',
                    'dni'      => 'required|dni',
                    'telefono' => 'required|string:30',
                    'email'    => 'email:150',
                    'vinculo'  => 'required|string:40',
                ]);
            } catch (ValidationException $e) {
                $errores = [];
                foreach ($e->errores as $campo => $msg) {
                    $errores["responsables[$i][$campo]"] = $msg;
                }
                throw new ValidationException($errores);
            }
        }
        return $limpios;
    }

    /** P. ej. I27-K7M2QX. Sin 0/O ni 1/I para que no se confundan. */
    public static function codigoAleatorio(string $prefijo, int $ciclo): string
    {
        $alfabeto = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // sin 0/O ni 1/I para que no se confundan
        $s = '';
        for ($i = 0; $i < 6; $i++) {
            $s .= $alfabeto[random_int(0, strlen($alfabeto) - 1)];
        }
        return $prefijo . substr((string) $ciclo, -2) . '-' . $s;
    }

    private function avisar(array $d, array $responsables): void
    {
        $texto = "Recibimos la inscripción de {$d['aspirante_nombre']} {$d['aspirante_apellido']} a {$d['anio']}º año.\n\n"
            . "Código de inscripción: {$d['codigo']}\n"
            . "Con ese código y el DNI del aspirante podés consultar el estado acá: " . url_sitio('/inscripcion/estado') . "\n\n"
            . "La inscripción no garantiza la vacante hasta que la escuela la confirme.\n\nEEST Nº 3 \"Eva Perón\"";
        foreach ($responsables as $r) {
            if ($r['email']) {
                Mailer::enviar($r['email'], 'Inscripción recibida — código ' . $d['codigo'], $texto);
            }
        }
    }
}
