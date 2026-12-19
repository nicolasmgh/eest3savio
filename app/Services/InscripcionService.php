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

    /** @return array{codigo: string, id: int} */
    public function crear(array $entrada): array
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
        ]);
        $responsables = $this->responsables($entrada['responsables'] ?? null);

        $periodo = $this->periodoAbierto($d['tipo'])
            ?? throw ValidationException::campo('tipo', 'La inscripción para este trámite no está abierta.');

        [$d['anio'], $d['especialidad_id']] = $this->anioYEspecialidad($d['tipo'], $d['anio'], $d['especialidad_id']);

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
            $d['codigo'] = $this->codigo($tipo, (int) $periodo['ciclo_lectivo']);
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

    /** Consulta pública del estado: hace falta el código y el DNI del aspirante. */
    public function estado(string $codigo, string $dni): ?array
    {
        $st = Database::pdo()->prepare(
            'SELECT i.codigo, i.anio, i.estado, i.creada_en, p.tipo, p.ciclo_lectivo
               FROM inscripcion i JOIN periodo_inscripcion p ON p.id = i.periodo_id
              WHERE i.codigo = ? AND i.aspirante_dni = ?'
        );
        $st->execute([strtoupper(trim($codigo)), str_replace('.', '', trim($dni))]);
        return $st->fetch() ?: null;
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

    private function codigo(string $tipo, int $ciclo): string
    {
        $alfabeto = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // sin 0/O ni 1/I para que no se confundan
        $s = '';
        for ($i = 0; $i < 6; $i++) {
            $s .= $alfabeto[random_int(0, strlen($alfabeto) - 1)];
        }
        return self::PREFIJO[$tipo] . substr((string) $ciclo, -2) . '-' . $s;
    }

    private function avisar(array $d, array $responsables): void
    {
        $texto = "Recibimos la inscripción de {$d['aspirante_nombre']} {$d['aspirante_apellido']} a {$d['anio']}º año.\n\n"
            . "Código de inscripción: {$d['codigo']}\n"
            . "Con ese código y el DNI del aspirante podés consultar el estado en la web.\n\n"
            . "La inscripción no garantiza la vacante hasta que la escuela la confirme.\n\nEEST Nº 3 \"Eva Perón\"";
        foreach ($responsables as $r) {
            if ($r['email']) {
                Mailer::enviar($r['email'], 'Inscripción recibida — código ' . $d['codigo'], $texto);
            }
        }
    }
}
