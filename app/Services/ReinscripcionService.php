<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Support\Mailer;
use App\Support\ValidationException;
use App\Support\Validator;

/**
 * Reinscripción anual: cada alumno (con su legajo) confirma que sigue, repasa sus datos y
 * los del adulto responsable, y si pasa a 4º elige especialidad. Lo que manda queda en
 * datos_nuevos; recién al confirmar la escuela se pasa al alumno.
 * Lo que depende de la escuela (hasta qué año, segunda opción, firma del adulto, papeles)
 * sale de ReglasInscripcion.
 */
final class ReinscripcionService
{
    /** Datos que se repasan, con su nombre para el panel. */
    public const array CAMPOS = [
        'domicilio'             => 'Domicilio',
        'localidad'             => 'Localidad',
        'telefono'              => 'Celular',
        'email'                 => 'Correo',
        'responsable_nombre'    => 'Responsable',
        'responsable_vinculo'   => 'Vínculo',
        'responsable_dni'       => 'DNI del resp.',
        'responsable_telefono'  => 'Celular del resp.',
        'responsable_email'     => 'Correo del resp.',
    ];

    public const array ESTADOS = [
        'enviada'     => 'Para confirmar',
        'falta_papel' => 'Falta un papel',
        'confirmada'  => 'Confirmada',
        'no_sigue'    => 'No sigue',
    ];

    // ------------------------------------------------------------ períodos

    /** Período de reinscripción abierto hoy (o null). */
    public function periodoAbierto(): ?array
    {
        return (new InscripcionService())->periodoAbierto('reinscripcion');
    }

    /** El abierto, o si no el último que ya abrió, o el próximo. Para el Campus y el panel. */
    public function periodoVigente(?int $ciclo = null): ?array
    {
        if ($ciclo) {
            $st = Database::pdo()->prepare("SELECT * FROM periodo_inscripcion WHERE tipo = 'reinscripcion' AND ciclo_lectivo = ?");
            $st->execute([$ciclo]);
            return self::conEstado($st->fetch() ?: null);
        }
        $p = Database::pdo()->query(
            "SELECT * FROM periodo_inscripcion WHERE tipo = 'reinscripcion'
              ORDER BY (CURDATE() BETWEEN apertura AND cierre) DESC, (apertura <= CURDATE()) DESC, ciclo_lectivo DESC LIMIT 1"
        )->fetch();
        return self::conEstado($p ?: null);
    }

    private static function conEstado(?array $p): ?array
    {
        if (!$p) {
            return null;
        }
        $hoy = date('Y-m-d');
        return $p + [
            'abierto'   => $p['apertura'] <= $hoy && $hoy <= $p['cierre'],
            'empezo'    => $p['apertura'] <= $hoy,
            'termino'   => $p['cierre'] < $hoy,
        ];
    }

    // ------------------------------------------------------------ alumno

    /** Si al alumno le toca reinscribirse (según el año que cursa y la regla de la escuela). */
    public function corresponde(array $alumno): bool
    {
        $anio = $this->anioDe($alumno);
        return $alumno['activo'] && $anio !== null && $anio <= ReglasInscripcion::int('reinscripcion_hasta_anio');
    }

    /** Lo que tiene la escuela del alumno hoy, en una lista plana (ver CAMPOS). */
    public function datosActuales(int $alumnoId): array
    {
        $st = Database::pdo()->prepare(
            'SELECT a.domicilio, a.localidad, a.telefono, a.email,
                    r.nombre AS responsable_nombre, r.vinculo AS responsable_vinculo, r.dni AS responsable_dni,
                    r.telefono AS responsable_telefono, r.email AS responsable_email
               FROM alumno a LEFT JOIN alumno_responsable r ON r.alumno_id = a.id WHERE a.id = ?'
        );
        $st->execute([$alumnoId]);
        return $st->fetch() ?: array_fill_keys(array_keys(self::CAMPOS), null);
    }

    /** Todo lo que necesita la pantalla de reinscripción del alumno. */
    public function paraAlumno(array $alumno): array
    {
        $periodo = $this->periodoVigente();
        $curso = $this->curso((int) $alumno['curso_id']);
        $anio = $curso ? (int) $curso['anio'] : null;
        $datos = $this->datosActuales((int) $alumno['id']);
        $r = $periodo ? $this->deAlumno((int) $periodo['id'], (int) $alumno['id']) : null;
        $pasaACuarto = $anio === 3;

        return [
            'periodo'          => $periodo,
            'corresponde'      => $this->corresponde($alumno),
            'alumno'           => ['legajo' => $alumno['legajo'], 'nombre' => $alumno['nombre'], 'apellido' => $alumno['apellido']],
            'curso'            => $curso,
            'anio_siguiente'   => $anio !== null ? min($anio + 1, 7) : null,
            'pasa_a_cuarto'    => $pasaACuarto,
            'especialidades'   => $pasaACuarto ? $this->especialidades() : [],
            'pide_segunda'     => $pasaACuarto && ReglasInscripcion::bool('reinscripcion_segunda_opcion'),
            'pide_conformidad' => ReglasInscripcion::bool('reinscripcion_firma_adulto'),
            'datos'            => $datos,
            'primera_vez'      => !$datos['domicilio'] && !$datos['responsable_nombre'],
            'reinscripcion'    => $r ? $this->paraMostrar($r) + ['editable' => $periodo['abierto'] && $r['estado'] !== 'confirmada'] : null,
        ];
    }

    /** Franja del Campus: null si no hay nada que mostrar. */
    public function paraCampus(array $alumno): ?array
    {
        $periodo = $this->periodoVigente();
        if (!$periodo || !$periodo['empezo']) {
            return null;
        }
        $r = $this->deAlumno((int) $periodo['id'], (int) $alumno['id']);
        $corresponde = $this->corresponde($alumno);
        if (!$r && (!$corresponde || $periodo['termino'])) {
            return null;
        }
        return [
            'ciclo'   => (int) $periodo['ciclo_lectivo'],
            'cierre'  => $periodo['cierre'],
            'abierto' => $periodo['abierto'],
            'estado'  => $r['estado'] ?? null,   // null = todavía no la hizo
            'reinscripcion' => $r ? $this->paraMostrar($r) : null,
        ];
    }

    /**
     * Guarda (o actualiza mientras no esté confirmada) la reinscripción de un alumno.
     * origen 'web': la manda el alumno con el período abierto. 'papel': la carga secretaría.
     * @return array{codigo: string, id: int}
     */
    public function enviar(array $alumno, array $entrada, string $origen = 'web', ?int $adminId = null, ?array $periodo = null): array
    {
        $web = $origen === 'web';
        $periodo ??= $web ? $this->periodoAbierto() : $this->periodoVigente();
        if (!$periodo) {
            throw ValidationException::campo('sigue', $web ? 'La reinscripción no está abierta.' : 'No hay un período de reinscripción cargado.');
        }
        if ($web && !$this->corresponde($alumno)) {
            throw ValidationException::campo('sigue', 'Este año no te toca reinscribirte por acá. Consultá en secretaría.');
        }
        $curso = $this->curso((int) $alumno['curso_id']);
        $anioActual = (int) ($curso['anio'] ?? 0) ?: throw ValidationException::campo('sigue', 'El alumno no tiene curso cargado.');
        $actual = $this->deAlumno((int) $periodo['id'], (int) $alumno['id']);
        if ($actual && $actual['estado'] === 'confirmada') {
            throw ValidationException::campo('sigue', 'La reinscripción ya está confirmada. Si cambió algo, avisá en secretaría.');
        }

        $sigue = Validator::validar($entrada, ['sigue' => 'bool:1'])['sigue'];
        $antes = $actual ? json_decode((string) $actual['datos_antes'], true) : $this->datosActuales((int) $alumno['id']);
        $fila = [
            'sigue' => $sigue,
            'curso_actual_id' => (int) $alumno['curso_id'],
            'anio_actual' => $anioActual,
            'anio_siguiente' => $actual['anio_siguiente'] ?? min($anioActual + 1, 7),
            'datos_antes' => json_encode($antes, JSON_UNESCAPED_UNICODE),
            'origen' => $origen,
            'revisada_por' => $adminId,
        ];

        if (!$sigue) {
            $fila += ['estado' => 'no_sigue', 'datos_nuevos' => null, 'con_cambios' => 0, 'conformidad_adulto' => 0,
                      'especialidad_id' => null, 'especialidad2_id' => null];
        } else {
            $d = $this->validarDatos($entrada, $web);
            [$esp, $esp2] = $this->validarEspecialidad($entrada, $anioActual);
            $conformidad = Validator::validar($entrada, ['conformidad' => 'bool'])['conformidad'];
            if ($web && ReglasInscripcion::bool('reinscripcion_firma_adulto') && !$conformidad) {
                throw ValidationException::campo('conformidad', 'Falta la conformidad del adulto responsable.');
            }
            $fila += [
                'estado' => ($actual['estado'] ?? '') === 'falta_papel' ? 'falta_papel' : 'enviada',
                'datos_nuevos' => json_encode($d, JSON_UNESCAPED_UNICODE),
                'con_cambios' => self::cambios($antes, $d) ? 1 : 0,
                'conformidad_adulto' => $conformidad,
                'especialidad_id' => $esp,
                'especialidad2_id' => $esp2,
            ];
        }

        $pdo = Database::pdo();
        if ($actual) {
            $sets = implode(', ', array_map(fn ($c) => "$c = ?", array_keys($fila)));
            $pdo->prepare("UPDATE reinscripcion SET $sets WHERE id = ?")->execute([...array_values($fila), $actual['id']]);
            $id = (int) $actual['id'];
            $codigo = $actual['codigo'];
        } else {
            $fila += ['periodo_id' => (int) $periodo['id'], 'alumno_id' => (int) $alumno['id']];
            for ($intento = 0; ; $intento++) {
                $fila['codigo'] = InscripcionService::codigoAleatorio('R', (int) $periodo['ciclo_lectivo']);
                try {
                    $cols = array_keys($fila);
                    $pdo->prepare('INSERT INTO reinscripcion (' . implode(', ', $cols) . ') VALUES (' . rtrim(str_repeat('?, ', count($cols)), ', ') . ')')
                        ->execute(array_values($fila));
                    break;
                } catch (\PDOException $e) {
                    if ($e->getCode() !== '23000' || $intento >= 4 || !str_contains($e->getMessage(), 'uk_reinscripcion_codigo')) {
                        throw $e;
                    }
                }
            }
            $id = (int) $pdo->lastInsertId();
            $codigo = $fila['codigo'];
        }

        if ($web) {
            $this->mandarComprobante($this->find($id));
        }
        return ['codigo' => $codigo, 'id' => $id];
    }

    // ------------------------------------------------------------ panel

    public function find(int $id): ?array
    {
        $st = Database::pdo()->prepare(
            "SELECT r.*, a.legajo, a.dni, a.nombre, a.apellido, a.email AS alumno_email, a.curso_id,
                    CONCAT(c.anio, 'º', c.division) AS curso_actual, p.ciclo_lectivo,
                    e.nombre AS especialidad, e2.nombre AS especialidad2, ea.nombre AS especialidad_asignada,
                    CONCAT(ca.anio, 'º', ca.division) AS curso_asignado
               FROM reinscripcion r
               JOIN alumno a ON a.id = r.alumno_id
               JOIN periodo_inscripcion p ON p.id = r.periodo_id
               LEFT JOIN curso c ON c.id = r.curso_actual_id
               LEFT JOIN curso ca ON ca.id = r.curso_asignado_id
               LEFT JOIN especialidad e ON e.id = r.especialidad_id
               LEFT JOIN especialidad e2 ON e2.id = r.especialidad2_id
               LEFT JOIN especialidad ea ON ea.id = r.especialidad_asignada_id
              WHERE r.id = ?"
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** Cifras de arriba y tabla por curso de un año (el que cursan hoy). */
    public function resumen(array $periodo, ?int $anio = null): array
    {
        $hasta = ReglasInscripcion::int('reinscripcion_hasta_anio');
        $pdo = Database::pdo();
        $st = $pdo->prepare(
            "SELECT c.id, c.anio, c.division, c.turno,
                    COUNT(a.id) AS estudiantes,
                    SUM(r.id IS NULL) AS falta,
                    SUM(r.estado = 'enviada') AS para_confirmar,
                    SUM(r.estado = 'falta_papel') AS falta_papel,
                    SUM(r.estado = 'confirmada') AS confirmadas,
                    SUM(r.estado = 'no_sigue') AS no_siguen
               FROM curso c
               JOIN alumno a ON a.curso_id = c.id AND a.activo = 1
               LEFT JOIN reinscripcion r ON r.alumno_id = a.id AND r.periodo_id = ?
              WHERE c.anio <= ?
              GROUP BY c.id ORDER BY c.anio, c.division"
        );
        $st->execute([$periodo['id'], $hasta]);
        $cursos = array_map(fn ($c) => array_map(fn ($v) => is_numeric($v) ? (int) $v : $v, $c), $st->fetchAll());

        $totales = ['falta' => 0, 'para_confirmar' => 0, 'falta_papel' => 0, 'confirmadas' => 0, 'no_siguen' => 0];
        foreach ($cursos as $c) {
            foreach ($totales as $k => $_) {
                $totales[$k] += $c[$k];
            }
        }
        $anios = array_values(array_unique(array_column($cursos, 'anio')));
        $anio = in_array($anio, $anios, true) ? $anio : ($anios[0] ?? null);
        return [
            'periodo' => $periodo,
            'totales' => $totales,
            'anios'   => $anios,
            'anio'    => $anio,
            'cursos'  => array_values(array_filter($cursos, fn ($c) => $c['anio'] === $anio)),
            'reglas'  => ReglasInscripcion::paraPanel(),
        ];
    }

    /** Alumnos de un curso con su reinscripción (o null si le falta hacerla). */
    public function delCurso(array $periodo, int $cursoId): array
    {
        $st = Database::pdo()->prepare(
            'SELECT a.id AS alumno_id, a.legajo, a.apellido, a.nombre, a.email,
                    r.id, r.estado, r.con_cambios, r.datos_antes, r.datos_nuevos, r.sigue, r.origen,
                    e.nombre AS especialidad, ea.nombre AS especialidad_asignada
               FROM alumno a
               LEFT JOIN reinscripcion r ON r.alumno_id = a.id AND r.periodo_id = ?
               LEFT JOIN especialidad e ON e.id = r.especialidad_id
               LEFT JOIN especialidad ea ON ea.id = r.especialidad_asignada_id
              WHERE a.curso_id = ? AND a.activo = 1
              ORDER BY a.apellido, a.nombre'
        );
        $st->execute([$periodo['id'], $cursoId]);
        $filas = [];
        foreach ($st->fetchAll() as $f) {
            $antes = json_decode((string) $f['datos_antes'], true) ?: [];
            $cambios = $f['id'] && $f['datos_nuevos'] ? self::cambios($antes, json_decode((string) $f['datos_nuevos'], true) ?: []) : [];
            $primeraVez = !array_filter($antes);
            $filas[] = [
                'alumno_id' => (int) $f['alumno_id'],
                'legajo' => $f['legajo'],
                'apellido' => $f['apellido'],
                'nombre' => $f['nombre'],
                'tiene_correo' => (bool) $f['email'],
                'reinscripcion' => $f['id'] ? [
                    'id' => (int) $f['id'],
                    'estado' => $f['estado'],
                    'estado_texto' => self::ESTADOS[$f['estado']],
                    'origen' => $f['origen'],
                    'cambios' => array_map(fn ($c) => self::CAMPOS[$c], $cambios),
                    'resumen' => $primeraVez && $f['sigue'] ? 'Cargó sus datos por primera vez' : self::resumenCambios($cambios, (bool) $f['sigue']),
                    'especialidad' => $f['especialidad_asignada'] ?? $f['especialidad'],
                ] : null,
            ];
        }
        return $filas;
    }

    /** Solapa "Pasan a 4º": por especialidad, cuántos la eligieron, lugares y quiénes. */
    public function cuarto(array $periodo): array
    {
        $pdo = Database::pdo();
        $lugares = $this->lugares((int) $periodo['id']);
        $st = $pdo->prepare(
            "SELECT r.id, a.apellido, a.nombre, CONCAT(c.anio, 'º', c.division) AS curso, r.estado,
                    r.especialidad_id, r.especialidad2_id, r.especialidad_asignada_id, e2.nombre AS segunda
               FROM reinscripcion r
               JOIN alumno a ON a.id = r.alumno_id
               LEFT JOIN curso c ON c.id = r.curso_actual_id
               LEFT JOIN especialidad e2 ON e2.id = r.especialidad2_id
              WHERE r.periodo_id = ? AND r.anio_actual = 3 AND r.sigue = 1
              ORDER BY a.apellido, a.nombre"
        );
        $st->execute([$periodo['id']]);
        $pedidos = $st->fetchAll();

        $especialidades = [];
        foreach ($this->especialidades() as $e) {
            $id = (int) $e['id'];
            $eligieron = array_values(array_filter($pedidos, fn ($p) => (int) $p['especialidad_id'] === $id));
            $ocupan = count(array_filter($pedidos, fn ($p) => (int) ($p['especialidad_asignada_id'] ?? $p['especialidad_id']) === $id));
            $tope = $lugares[$id] ?? null;
            $especialidades[] = [
                'id' => $id,
                'nombre' => $e['nombre'],
                'eligieron' => count($eligieron),
                'lugares' => $tope,
                'quedan' => $tope === null ? null : $tope - $ocupan,
                'pedidos_de_mas' => $tope === null ? 0 : max(0, $ocupan - $tope),
                'alumnos' => array_map(fn ($p) => [
                    'id' => (int) $p['id'],
                    'apellido' => $p['apellido'],
                    'nombre' => $p['nombre'],
                    'curso' => $p['curso'],
                    'estado' => $p['estado'],
                    'segunda' => $p['segunda'],
                    'asignada_id' => $p['especialidad_asignada_id'] !== null ? (int) $p['especialidad_asignada_id'] : null,
                ], $eligieron),
            ];
        }

        $st = $pdo->prepare(
            "SELECT COUNT(*) FROM alumno a JOIN curso c ON c.id = a.curso_id
              WHERE a.activo = 1 AND c.anio = 3
                AND NOT EXISTS (SELECT 1 FROM reinscripcion r WHERE r.alumno_id = a.id AND r.periodo_id = ? AND r.especialidad_id IS NOT NULL)"
        );
        $st->execute([$periodo['id']]);
        return [
            'periodo' => $periodo,
            'totales' => [
                'no_eligieron' => (int) $st->fetchColumn(),
                'eligieron' => count(array_filter($pedidos, fn ($p) => $p['especialidad_id'] !== null)),
                'lugares' => $lugares ? array_sum($lugares) : null,
                'asignados' => count(array_filter($pedidos, fn ($p) => $p['especialidad_asignada_id'] !== null)),
            ],
            'especialidades' => $especialidades,
        ];
    }

    /** Solapa "No siguen". */
    public function noSiguen(array $periodo): array
    {
        $st = Database::pdo()->prepare(
            "SELECT r.id, r.codigo, a.legajo, a.apellido, a.nombre, CONCAT(c.anio, 'º', c.division) AS curso, r.creada_en, r.origen
               FROM reinscripcion r JOIN alumno a ON a.id = r.alumno_id LEFT JOIN curso c ON c.id = r.curso_actual_id
              WHERE r.periodo_id = ? AND r.estado = 'no_sigue' ORDER BY c.anio, c.division, a.apellido"
        );
        $st->execute([$periodo['id']]);
        return $st->fetchAll();
    }

    /** Ficha del panel: datos antes/ahora, papeles, y opciones para el año que viene. */
    public function ficha(int $id): ?array
    {
        $r = $this->find($id);
        if (!$r) {
            return null;
        }
        $antes = json_decode((string) $r['datos_antes'], true) ?: [];
        $nuevos = $r['datos_nuevos'] ? (json_decode((string) $r['datos_nuevos'], true) ?: []) : null;
        $filas = [];
        foreach (self::CAMPOS as $clave => $etiqueta) {
            $a = $antes[$clave] ?? null;
            $n = $nuevos[$clave] ?? null;
            $filas[] = ['clave' => $clave, 'etiqueta' => $etiqueta, 'antes' => $a, 'ahora' => $nuevos === null ? null : $n,
                        'cambio' => $nuevos !== null && self::norm($a) !== self::norm($n)];
        }
        $tildados = json_decode((string) ($r['papeles'] ?? ''), true) ?: [];
        $papeles = array_map(fn ($p) => ['nombre' => $p, 'trajo' => in_array($p, $tildados, true)], ReglasInscripcion::lista('reinscripcion_papeles'));
        $anio = (int) ($r['anio_siguiente'] ?? $r['anio_actual'] + 1);
        $st = Database::pdo()->prepare("SELECT id, CONCAT(anio, 'º', division) AS nombre, turno, especialidad_id FROM curso WHERE anio = ? ORDER BY division");
        $st->execute([$anio]);

        unset($r['datos_antes'], $r['datos_nuevos'], $r['papeles']);
        return [
            'reinscripcion' => $r + ['estado_texto' => self::ESTADOS[$r['estado']]],
            'datos'         => $filas,
            'papeles'       => $papeles,
            'opciones'      => [
                'anios'          => range(1, 7),
                'especialidades' => $anio >= 4 ? $this->especialidades() : [],
                'cursos'         => $st->fetchAll(),
            ],
        ];
    }

    /**
     * Guarda lo que decide secretaría y, si viene 'accion', cambia el estado:
     * confirmar (pasa los datos al alumno y le avisa), falta_papel (le avisa qué falta) o no_sigue.
     */
    public function guardar(int $id, array $entrada, ?int $adminId): array
    {
        $r = $this->find($id) ?? throw ValidationException::campo('id', 'Reinscripción inexistente.');
        $d = Validator::validar($entrada, [
            'anio_siguiente'           => 'int|min:1|max:7',
            'especialidad_asignada_id' => 'int|exists:especialidad',
            'curso_asignado_id'        => 'int|exists:curso',
            'nota_interna'             => 'text',
            'falta_detalle'            => 'string:500',
            'falta_hasta'              => 'date',
            'accion'                   => 'in:confirmar,falta_papel,no_sigue,reabrir',
        ]);
        $papeles = $entrada['papeles'] ?? null;
        $validos = ReglasInscripcion::lista('reinscripcion_papeles');
        $papeles = is_array($papeles) ? array_values(array_intersect($validos, array_map('strval', $papeles))) : null;

        $fila = ['revisada_por' => $adminId];
        foreach (['anio_siguiente', 'especialidad_asignada_id', 'curso_asignado_id', 'nota_interna'] as $c) {
            if (array_key_exists($c, $entrada)) {
                $fila[$c] = $d[$c];
            }
        }
        if ($papeles !== null || array_key_exists('papeles', $entrada)) {
            $fila['papeles'] = json_encode($papeles ?? [], JSON_UNESCAPED_UNICODE);
        }

        $accion = $d['accion'];
        if ($accion === 'falta_papel') {
            $fila += ['estado' => 'falta_papel',
                      'falta_detalle' => $d['falta_detalle'] ?? throw ValidationException::campo('falta_detalle', 'Escribí qué papel falta: lo ve la familia.'),
                      'falta_hasta' => $d['falta_hasta']];
        } elseif ($accion === 'no_sigue') {
            $fila += ['estado' => 'no_sigue'];
        } elseif ($accion === 'reabrir') {
            $fila += ['estado' => $r['sigue'] ? 'enviada' : 'no_sigue', 'confirmada_en' => null];
        } elseif ($accion === 'confirmar') {
            if (!$r['sigue']) {
                throw ValidationException::campo('accion', 'Dijo que no sigue en la escuela: no se puede confirmar.');
            }
            // La especialidad se elige al pasar de 3º a 4º; de 4º en adelante sigue la de su curso.
            $anioSig = (int) ($fila['anio_siguiente'] ?? $r['anio_siguiente']);
            $eligeEsp = $anioSig >= 4 && (int) $r['anio_actual'] <= 3;
            if ($eligeEsp && !($fila['especialidad_asignada_id'] ?? $r['especialidad_asignada_id'] ?? $r['especialidad_id'])) {
                throw ValidationException::campo('especialidad_asignada_id', 'Falta la especialidad.');
            }
            if ($eligeEsp) {
                $fila['especialidad_asignada_id'] ??= $r['especialidad_asignada_id'] ?? $r['especialidad_id'];
            }
            $fila += ['estado' => 'confirmada', 'confirmada_en' => date('Y-m-d H:i:s'), 'falta_detalle' => null, 'falta_hasta' => null];
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        $sets = implode(', ', array_map(fn ($c) => "$c = ?", array_keys($fila)));
        $pdo->prepare("UPDATE reinscripcion SET $sets WHERE id = ?")->execute([...array_values($fila), $id]);
        if ($accion === 'confirmar' && $r['estado'] !== 'confirmada') {
            $this->pasarDatosAlAlumno($id);
        }
        $pdo->commit();

        $this->avisarEstado($id);
        return $this->find($id);
    }

    /** Confirma de una vez las que no cambiaron ningún dato (de un curso, o todas). */
    public function confirmarSinCambios(array $periodo, ?int $cursoId, ?int $adminId): int
    {
        $sql = "SELECT id FROM reinscripcion WHERE periodo_id = ? AND estado = 'enviada' AND con_cambios = 0 AND sigue = 1
                   AND (anio_actual <> 3 OR especialidad_id IS NOT NULL OR especialidad_asignada_id IS NOT NULL)";
        $params = [$periodo['id']];
        if ($cursoId) {
            $sql .= ' AND curso_actual_id = ?';
            $params[] = $cursoId;
        }
        $st = Database::pdo()->prepare($sql);
        $st->execute($params);
        $n = 0;
        foreach ($st->fetchAll(\PDO::FETCH_COLUMN) as $id) {
            $this->guardar((int) $id, ['accion' => 'confirmar'], $adminId);
            $n++;
        }
        return $n;
    }

    /** asignaciones[reinscripcion_id] = especialidad_id ('' = sin asignar). */
    public function asignar(array $periodo, array $asignaciones, ?int $adminId): int
    {
        $pdo = Database::pdo();
        $validas = array_map('intval', array_column($this->especialidades(), 'id'));
        $st = $pdo->prepare('UPDATE reinscripcion SET especialidad_asignada_id = ?, revisada_por = ? WHERE id = ? AND periodo_id = ? AND anio_actual = 3');
        $n = 0;
        foreach ($asignaciones as $id => $esp) {
            $esp = $esp === '' || $esp === null ? null : filter_var($esp, FILTER_VALIDATE_INT);
            if (!ctype_digit((string) $id) || $esp === false || ($esp !== null && !in_array($esp, $validas, true))) {
                throw ValidationException::campo("asignaciones[$id]", 'Especialidad inválida.');
            }
            $st->execute([$esp, $adminId, (int) $id, $periodo['id']]);
            $n += $st->rowCount();
        }
        return $n;
    }

    /** Correo a los que todavía no la hicieron (de un curso, de un año o de todos). */
    public function avisarFaltantes(array $periodo, ?int $cursoId, ?int $anio): array
    {
        $sql = "SELECT a.id, a.nombre, a.email, r.email AS resp_email
                  FROM alumno a JOIN curso c ON c.id = a.curso_id
                  LEFT JOIN alumno_responsable r ON r.alumno_id = a.id
                 WHERE a.activo = 1 AND c.anio <= ?
                   AND NOT EXISTS (SELECT 1 FROM reinscripcion x WHERE x.alumno_id = a.id AND x.periodo_id = ?)";
        $params = [ReglasInscripcion::int('reinscripcion_hasta_anio'), $periodo['id']];
        if ($cursoId) {
            $sql .= ' AND a.curso_id = ?';
            $params[] = $cursoId;
        } elseif ($anio) {
            $sql .= ' AND c.anio = ?';
            $params[] = $anio;
        }
        $st = Database::pdo()->prepare($sql);
        $st->execute($params);
        $enviados = 0;
        $sinCorreo = 0;
        foreach ($st->fetchAll() as $a) {
            $para = array_unique(array_filter([$a['email'], $a['resp_email']]));
            if (!$para) {
                $sinCorreo++;
                continue;
            }
            $texto = "Hola, {$a['nombre']}.\n\nTodavía no hiciste la reinscripción {$periodo['ciclo_lectivo']}. "
                . 'Tenés tiempo hasta el ' . fecha($periodo['cierre'], 'd/m') . ".\n\n"
                . 'Entrá con tu legajo acá: ' . url_sitio('/reinscripcion') . "\n"
                . "Son unos 2 minutos: repasás tus datos y los de tu adulto responsable.\n\nEEST Nº 3 \"Eva Perón\"";
            foreach ($para as $email) {
                Mailer::enviar($email, 'Te falta la reinscripción ' . $periodo['ciclo_lectivo'], $texto);
            }
            $enviados++;
        }
        return ['avisados' => $enviados, 'sin_correo' => $sinCorreo];
    }

    public function borrar(int $id): void
    {
        Database::pdo()->prepare('DELETE FROM reinscripcion WHERE id = ?')->execute([$id]);
    }

    /** Filas para la planilla. */
    public function exportar(array $periodo): array
    {
        $st = Database::pdo()->prepare(
            "SELECT r.codigo, a.legajo, a.apellido, a.nombre, a.dni, CONCAT(c.anio, 'º', c.division) AS curso_actual,
                    r.anio_siguiente, e.nombre AS especialidad_elegida, e2.nombre AS segunda_opcion,
                    ea.nombre AS especialidad_asignada, CONCAT(ca.anio, 'º', ca.division) AS curso_asignado,
                    r.estado, IF(r.con_cambios, 'sí', 'no') AS cambio_datos, r.datos_nuevos, r.datos_antes, r.falta_detalle, r.origen, r.creada_en, r.confirmada_en
               FROM reinscripcion r
               JOIN alumno a ON a.id = r.alumno_id
               LEFT JOIN curso c ON c.id = r.curso_actual_id
               LEFT JOIN curso ca ON ca.id = r.curso_asignado_id
               LEFT JOIN especialidad e ON e.id = r.especialidad_id
               LEFT JOIN especialidad e2 ON e2.id = r.especialidad2_id
               LEFT JOIN especialidad ea ON ea.id = r.especialidad_asignada_id
              WHERE r.periodo_id = ? ORDER BY c.anio, c.division, a.apellido, a.nombre"
        );
        $st->execute([$periodo['id']]);
        $filas = [];
        foreach ($st->fetchAll() as $f) {
            $d = json_decode((string) ($f['datos_nuevos'] ?: $f['datos_antes']), true) ?: [];
            unset($f['datos_nuevos'], $f['datos_antes']);
            $f['estado'] = self::ESTADOS[$f['estado']];
            foreach (self::CAMPOS as $clave => $etiqueta) {
                $f[strtolower(str_replace([' ', '.'], ['_', ''], $etiqueta))] = $d[$clave] ?? '';
            }
            $filas[] = $f;
        }
        return $filas;
    }

    // ------------------------------------------------------------ lugares en 4º

    /** @return array<int, int> especialidad_id => lugares */
    public function lugares(int $periodoId): array
    {
        $st = Database::pdo()->prepare('SELECT especialidad_id, cantidad FROM vacante_especialidad WHERE periodo_id = ?');
        $st->execute([$periodoId]);
        return array_map('intval', $st->fetchAll(\PDO::FETCH_KEY_PAIR));
    }

    /** lugares[especialidad_id] = cantidad ('' = sin tope). Reemplaza los del período. */
    public function guardarLugares(int $periodoId, array $lugares): void
    {
        $validas = array_map('intval', array_column($this->especialidades(), 'id'));
        $limpios = [];
        foreach ($lugares as $esp => $cant) {
            $cant = trim((string) $cant);
            if ($cant === '') {
                continue;
            }
            if (!in_array((int) $esp, $validas, true) || !ctype_digit($cant) || (int) $cant > 999) {
                throw ValidationException::campo("lugares[$esp]", 'Los lugares van en número (0 a 999).');
            }
            $limpios[(int) $esp] = (int) $cant;
        }
        $pdo = Database::pdo();
        $pdo->prepare('DELETE FROM vacante_especialidad WHERE periodo_id = ?')->execute([$periodoId]);
        $ins = $pdo->prepare('INSERT INTO vacante_especialidad (periodo_id, especialidad_id, cantidad) VALUES (?, ?, ?)');
        foreach ($limpios as $esp => $cant) {
            $ins->execute([$periodoId, $esp, $cant]);
        }
    }

    // ------------------------------------------------------------ auxiliares

    public function deAlumno(int $periodoId, int $alumnoId): ?array
    {
        $st = Database::pdo()->prepare('SELECT id FROM reinscripcion WHERE periodo_id = ? AND alumno_id = ?');
        $st->execute([$periodoId, $alumnoId]);
        $id = $st->fetchColumn();
        return $id ? $this->find((int) $id) : null;
    }

    /** Lo que se le muestra al alumno de su reinscripción (sin notas internas). */
    private function paraMostrar(array $r): array
    {
        return [
            'codigo'         => $r['codigo'],
            'estado'         => $r['estado'],
            'estado_texto'   => self::ESTADOS[$r['estado']],
            'sigue'          => (bool) $r['sigue'],
            'anio_siguiente' => $r['anio_siguiente'] !== null ? (int) $r['anio_siguiente'] : null,
            'especialidad'   => $r['especialidad'],
            'especialidad2'  => $r['especialidad2'],
            // la asignada se ve recién cuando secretaría confirma
            'especialidad_asignada' => $r['estado'] === 'confirmada' ? ($r['especialidad_asignada'] ?? $r['especialidad']) : null,
            'datos'          => $r['datos_nuevos'] ? json_decode((string) $r['datos_nuevos'], true) : null,
            'falta_detalle'  => $r['estado'] === 'falta_papel' ? $r['falta_detalle'] : null,
            'falta_hasta'    => $r['estado'] === 'falta_papel' ? $r['falta_hasta'] : null,
            'enviada'        => $r['creada_en'],
            'actualizada'    => $r['actualizada_en'],
        ];
    }

    private function validarDatos(array $entrada, bool $web): array
    {
        $r = is_array($entrada['responsable'] ?? null) ? $entrada['responsable'] : [];
        $plano = $entrada;
        foreach (['nombre', 'vinculo', 'dni', 'telefono', 'email'] as $c) {
            $plano['responsable_' . $c] = $r[$c] ?? ($entrada['responsable_' . $c] ?? null);
        }
        // En papel puede faltar el correo (no hace falta mandarle el comprobante).
        $correo = $web ? 'required|email:150' : 'email:150';
        return Validator::validar($plano, [
            'domicilio'            => 'required|string:150',
            'localidad'            => 'required|string:80',
            'telefono'             => 'required|string:30',
            'email'                => $correo,
            'responsable_nombre'   => 'required|string:150',
            'responsable_vinculo'  => 'required|string:40',
            'responsable_dni'      => 'required|dni',
            'responsable_telefono' => 'required|string:30',
            'responsable_email'    => 'email:150',
        ]);
    }

    /** @return array{0:?int, 1:?int} */
    private function validarEspecialidad(array $entrada, int $anioActual): array
    {
        if ($anioActual !== 3) {
            return [null, null];
        }
        $d = Validator::validar($entrada, [
            'especialidad_id'  => 'required|int|exists:especialidad',
            'especialidad2_id' => 'int|exists:especialidad',
        ]);
        if (!ReglasInscripcion::bool('reinscripcion_segunda_opcion')) {
            $d['especialidad2_id'] = null;
        }
        if ($d['especialidad2_id'] !== null && $d['especialidad2_id'] === $d['especialidad_id']) {
            throw ValidationException::campo('especialidad2_id', 'La segunda opción tiene que ser otra especialidad.');
        }
        return [$d['especialidad_id'], $d['especialidad2_id']];
    }

    /** @return list<string> claves que cambiaron */
    public static function cambios(array $antes, array $nuevos): array
    {
        $c = [];
        foreach (array_keys(self::CAMPOS) as $k) {
            if (self::norm($antes[$k] ?? null) !== self::norm($nuevos[$k] ?? null)) {
                $c[] = $k;
            }
        }
        return $c;
    }

    private static function norm(mixed $v): string
    {
        return strtolower(trim(preg_replace('/\s+/', ' ', (string) $v)));
    }

    /** "Sin cambios", "Cambió el celular", "Cambió de adulto responsable", "Cambió el domicilio y el correo"... */
    private static function resumenCambios(array $cambios, bool $sigue): string
    {
        if (!$sigue) {
            return 'Se cambia de escuela';
        }
        if (!$cambios) {
            return 'Sin cambios';
        }
        if (array_intersect($cambios, ['responsable_nombre', 'responsable_dni'])) {
            return 'Cambió de adulto responsable';
        }
        $nombres = ['domicilio' => 'el domicilio', 'localidad' => 'la localidad', 'telefono' => 'el celular', 'email' => 'el correo',
                    'responsable_vinculo' => 'el vínculo del responsable', 'responsable_telefono' => 'el celular del responsable',
                    'responsable_email' => 'el correo del responsable'];
        $partes = array_values(array_map(fn ($c) => $nombres[$c] ?? $c, $cambios));
        $ultimo = array_pop($partes);
        return 'Cambió ' . ($partes ? implode(', ', $partes) . ' y ' : '') . $ultimo;
    }

    /** Al confirmar: lo que mandó pasa a ser el dato del alumno. */
    private function pasarDatosAlAlumno(int $id): void
    {
        $r = $this->find($id);
        $d = $r && $r['datos_nuevos'] ? json_decode((string) $r['datos_nuevos'], true) : null;
        if (!$d) {
            return;
        }
        $pdo = Database::pdo();
        $pdo->prepare('UPDATE alumno SET domicilio = ?, localidad = ?, telefono = ?, email = COALESCE(?, email) WHERE id = ?')
            ->execute([$d['domicilio'], $d['localidad'], $d['telefono'], $d['email'], $r['alumno_id']]);
        $pdo->prepare(
            'INSERT INTO alumno_responsable (alumno_id, nombre, vinculo, dni, telefono, email) VALUES (?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), vinculo = VALUES(vinculo), dni = VALUES(dni),
                                     telefono = VALUES(telefono), email = VALUES(email)'
        )->execute([$r['alumno_id'], $d['responsable_nombre'], $d['responsable_vinculo'], $d['responsable_dni'],
                    $d['responsable_telefono'], $d['responsable_email']]);
    }

    private function correos(array $r): array
    {
        $d = $r['datos_nuevos'] ? (json_decode((string) $r['datos_nuevos'], true) ?: []) : [];
        return array_values(array_unique(array_filter([$d['email'] ?? $r['alumno_email'], $d['responsable_email'] ?? null])));
    }

    private function mandarComprobante(array $r): void
    {
        if (!$r['sigue']) {
            $texto = "Hola, {$r['nombre']}. Le avisamos a secretaría que el año que viene no seguís en la escuela.\n\n"
                . "Número de trámite: {$r['codigo']}\n"
                . "Para pedir el pase, acercate a secretaría.\n\nEEST Nº 3 \"Eva Perón\"";
        } else {
            $esp = $r['especialidad'] ? "Especialidad que elegiste: {$r['especialidad']}" . ($r['especialidad2'] ? " (segunda opción: {$r['especialidad2']})" : '') . "\n" : '';
            $texto = "Hola, {$r['nombre']}. Recibimos tu reinscripción {$r['ciclo_lectivo']} a {$r['anio_siguiente']}º año.\n\n"
                . "Número de trámite: {$r['codigo']}\n$esp\n"
                . "Secretaría la revisa y te avisamos por correo cuando esté confirmada.\n"
                . 'También podés ver cómo va en el Campus o acá, con el número y tu DNI: ' . url_sitio('/inscripcion/estado') . "\n\nEEST Nº 3 \"Eva Perón\"";
        }
        foreach ($this->correos($r) as $email) {
            Mailer::enviar($email, 'Reinscripción ' . $r['ciclo_lectivo'] . ' — ' . $r['codigo'], $texto);
        }
    }

    /** Correo cuando secretaría confirma o pide un papel (una vez por cambio de estado). */
    private function avisarEstado(int $id): void
    {
        $r = $this->find($id);
        if (!$r || !in_array($r['estado'], ['confirmada', 'falta_papel'], true) || $r['avisado_estado'] === $r['estado']) {
            return;
        }
        if ($r['estado'] === 'confirmada') {
            $esp = $r['anio_siguiente'] >= 4 && $r['especialidad_asignada'] ? " en {$r['especialidad_asignada']}" : '';
            $asunto = 'Tu reinscripción está confirmada';
            $texto = "Hola, {$r['nombre']}. Tu reinscripción {$r['ciclo_lectivo']} está confirmada: el año que viene cursás {$r['anio_siguiente']}º año$esp.\n\n"
                . "Número de trámite: {$r['codigo']}\n\nEEST Nº 3 \"Eva Perón\"";
        } else {
            $hasta = $r['falta_hasta'] ? 'Tenés tiempo hasta el ' . fecha($r['falta_hasta'], 'd/m') . ".\n" : '';
            $asunto = 'Reinscripción: falta un papel';
            $texto = "Hola, {$r['nombre']}. Tu reinscripción {$r['ciclo_lectivo']} sigue en pie, pero falta un papel:\n\n"
                . "{$r['falta_detalle']}\n\n{$hasta}Llevalo a secretaría. No se manda por internet.\n\n"
                . "Número de trámite: {$r['codigo']}\n\nEEST Nº 3 \"Eva Perón\"";
        }
        foreach ($this->correos($r) as $email) {
            Mailer::enviar($email, $asunto, $texto);
        }
        Database::pdo()->prepare('UPDATE reinscripcion SET avisado_estado = ? WHERE id = ?')->execute([$r['estado'], $id]);
    }

    private function curso(int $id): ?array
    {
        $st = Database::pdo()->prepare(
            'SELECT c.id, c.anio, c.division, c.turno, e.nombre AS especialidad FROM curso c LEFT JOIN especialidad e ON e.id = c.especialidad_id WHERE c.id = ?'
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    private function anioDe(array $alumno): ?int
    {
        $c = $this->curso((int) $alumno['curso_id']);
        return $c ? (int) $c['anio'] : null;
    }

    private function especialidades(): array
    {
        return Database::pdo()->query('SELECT id, nombre, slug, descripcion FROM especialidad ORDER BY orden, nombre')->fetchAll();
    }
}
