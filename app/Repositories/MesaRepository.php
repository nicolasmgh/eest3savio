<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Mesas de examen: turnos (fechas de inscripción y de examen), una mesa por materia y turno,
 * e inscripciones de alumnos (con legajo) o de quienes ya terminaron de cursar (con DNI).
 */
final class MesaRepository
{
    private function filas(string $sql, array $params = []): array
    {
        $st = Database::pdo()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    private function fila(string $sql, array $params = []): ?array
    {
        return $this->filas($sql, $params)[0] ?? null;
    }

    // ------------------------------------------------------------ turnos

    /** Agrega "estado": abierta (hoy se puede anotar), proxima (todavía no abre) o cerrada. */
    private function conEstado(?array $t): ?array
    {
        if ($t) {
            $hoy = date('Y-m-d');
            $t['estado'] = $hoy < $t['inscripcion_desde'] ? 'proxima' : ($hoy <= $t['inscripcion_hasta'] ? 'abierta' : 'cerrada');
        }
        return $t;
    }

    public function turno(int $id): ?array
    {
        return $this->conEstado($this->fila('SELECT * FROM mesa_turno WHERE id = ?', [$id]));
    }

    /** El turno en el que hoy se anota la gente o, si no hay ninguno abierto, el próximo en abrir. */
    public function turnoVigente(): ?array
    {
        return $this->conEstado($this->fila(
            'SELECT * FROM mesa_turno WHERE inscripcion_hasta >= CURDATE() ORDER BY inscripcion_desde LIMIT 1'
        ));
    }

    /** Para el panel: el vigente o, si no hay, el último que hubo. */
    public function turnoDelPanel(): ?array
    {
        return $this->turnoVigente()
            ?? $this->conEstado($this->fila('SELECT * FROM mesa_turno ORDER BY inscripcion_desde DESC LIMIT 1'));
    }

    /** Turnos que todavía no terminaron (para la tabla "Próximas mesas"). */
    public function proximos(int $cuantos = 3): array
    {
        return array_map($this->conEstado(...), $this->filas(
            'SELECT * FROM mesa_turno WHERE COALESCE(rinde_hasta, rinde_desde, inscripcion_hasta) >= CURDATE()
              ORDER BY inscripcion_desde LIMIT ' . max(1, $cuantos)
        ));
    }

    /** @return list<array> todos, el más nuevo primero (selector del panel) */
    public function turnos(): array
    {
        return array_map($this->conEstado(...), $this->filas('SELECT * FROM mesa_turno ORDER BY inscripcion_desde DESC'));
    }

    // ------------------------------------------------------------ materias para el formulario

    /**
     * Materias que se pueden elegir, con el día de la mesa si ya lo tiene.
     * Las comunes (sin especialidad) y las de la especialidad indicada; con $hastaAnio, solo hasta ese año.
     * @return array<int, list<array>> por año
     */
    public function materiasPorAnio(int $turnoId, ?int $especialidadId = null, int $hastaAnio = 7): array
    {
        $filas = $this->filas(
            'SELECT m.id, m.nombre, m.anio, m.especialidad_id, me.fecha, me.aula
               FROM materia m
               LEFT JOIN mesa me ON me.materia_id = m.id AND me.turno_id = ?
              WHERE m.anio <= ?
              ORDER BY m.anio, m.especialidad_id IS NULL, m.nombre',
            [$turnoId, $hastaAnio]
        );
        $anios = [];
        foreach ($filas as $f) {
            $anios[(int) $f['anio']][] = $f;
        }
        ksort($anios);
        return $anios;
    }

    // ------------------------------------------------------------ inscripción

    /** Alumno con su curso (año, división, especialidad), para el formulario y la inscripción. */
    public function alumnoConCurso(int $id): ?array
    {
        return $this->fila(
            'SELECT a.id, a.legajo, a.nombre, a.apellido, a.dni, a.email, c.anio, c.division, c.especialidad_id
               FROM alumno a JOIN curso c ON c.id = a.curso_id WHERE a.id = ?',
            [$id]
        );
    }

    /**
     * De los ids pedidos, los que existen y se pueden elegir (hasta ese año, comunes o de esa especialidad).
     * @param list<int> $ids
     * @return list<int>
     */
    public function materiasValidas(array $ids, ?int $especialidadId, int $hastaAnio): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (!$ids) {
            return [];
        }
        $st = Database::pdo()->prepare(
            'SELECT id FROM materia WHERE id IN (' . implode(',', array_fill(0, count($ids), '?')) . ')
                AND anio <= ? AND (especialidad_id IS NULL OR especialidad_id <=> ?)'
        );
        $st->execute([...$ids, $hastaAnio, $especialidadId]);
        return array_map('intval', $st->fetchAll(\PDO::FETCH_COLUMN));
    }


    public function existeDni(int $turnoId, string $dni): bool
    {
        return (bool) $this->fila('SELECT 1 FROM mesa_inscripcion WHERE turno_id = ? AND dni = ?', [$turnoId, $dni]);
    }

    /**
     * Guarda la inscripción y sus materias (crea la mesa de cada materia si todavía no existe).
     * @param list<int> $materias ids de materia
     * @return string el código del comprobante (ME-AAAA-NNNN)
     */
    public function inscribir(array $turno, array $datos, array $materias): string
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $cols = array_keys($datos);
            $pdo->prepare('INSERT INTO mesa_inscripcion (turno_id, ' . implode(', ', $cols) . ') VALUES (?' . str_repeat(', ?', count($cols)) . ')')
                ->execute([$turno['id'], ...array_values($datos)]);
            $id = (int) $pdo->lastInsertId();
            $anio = substr((string) ($turno['rinde_desde'] ?? $turno['inscripcion_hasta']), 0, 4);
            $codigo = sprintf('ME-%s-%04d', $anio, $id);
            $pdo->prepare('UPDATE mesa_inscripcion SET codigo = ? WHERE id = ?')->execute([$codigo, $id]);

            $mesa = $pdo->prepare('INSERT IGNORE INTO mesa (turno_id, materia_id) VALUES (?, ?)');
            $buscar = $pdo->prepare('SELECT id FROM mesa WHERE turno_id = ? AND materia_id = ?');
            $anotar = $pdo->prepare('INSERT IGNORE INTO mesa_inscripcion_materia (inscripcion_id, mesa_id) VALUES (?, ?)');
            foreach ($materias as $materiaId) {
                $mesa->execute([$turno['id'], $materiaId]);
                $buscar->execute([$turno['id'], $materiaId]);
                $anotar->execute([$id, (int) $buscar->fetchColumn()]);
            }
            $pdo->commit();
            return $codigo;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** Inscripción con su turno, especialidad, curso (si es alumno) y materias. */
    public function porCodigo(string $codigo): ?array
    {
        $i = $this->fila(
            'SELECT i.*, t.nombre AS turno, t.rinde_desde, t.rinde_hasta, t.inscripcion_hasta, e.nombre AS especialidad,
                    a.legajo, c.anio AS curso_anio, c.division AS curso_division
               FROM mesa_inscripcion i
               JOIN mesa_turno t ON t.id = i.turno_id
               LEFT JOIN especialidad e ON e.id = i.especialidad_id
               LEFT JOIN alumno a ON a.id = i.alumno_id
               LEFT JOIN curso c ON c.id = a.curso_id
              WHERE i.codigo = ?',
            [$codigo]
        );
        if ($i) {
            $i['materias'] = $this->filas(
                'SELECT me.id AS mesa_id, me.fecha, me.aula, m.nombre, m.anio
                   FROM mesa_inscripcion_materia im
                   JOIN mesa me ON me.id = im.mesa_id
                   JOIN materia m ON m.id = me.materia_id
                  WHERE im.inscripcion_id = ?
                  ORDER BY me.fecha IS NULL, me.fecha, m.anio, m.nombre',
                [$i['id']]
            );
        }
        return $i;
    }

    // ------------------------------------------------------------ panel

    /** Mesas del turno que tienen anotados, con sus anotados. */
    public function mesasConAnotados(int $turnoId): array
    {
        $mesas = $this->filas(
            'SELECT me.id, me.fecha, me.aula, m.nombre, m.anio, e.nombre AS especialidad, COUNT(im.inscripcion_id) AS anotados
               FROM mesa me
               JOIN materia m ON m.id = me.materia_id
               LEFT JOIN especialidad e ON e.id = m.especialidad_id
               JOIN mesa_inscripcion_materia im ON im.mesa_id = me.id
              WHERE me.turno_id = ?
              GROUP BY me.id
              ORDER BY me.fecha IS NOT NULL, me.fecha, m.anio, m.nombre',
            [$turnoId]
        );
        $anotados = [];
        foreach ($this->filas(
            'SELECT im.mesa_id, i.id, i.codigo, i.apellido, i.nombre, i.dni, i.telefono, i.email, i.ultimo_anio,
                    c.anio AS curso_anio, c.division AS curso_division
               FROM mesa_inscripcion_materia im
               JOIN mesa_inscripcion i ON i.id = im.inscripcion_id
               JOIN mesa me ON me.id = im.mesa_id
               LEFT JOIN alumno a ON a.id = i.alumno_id
               LEFT JOIN curso c ON c.id = a.curso_id
              WHERE me.turno_id = ?
              ORDER BY i.apellido, i.nombre',
            [$turnoId]
        ) as $a) {
            $anotados[$a['mesa_id']][] = $a;
        }
        foreach ($mesas as &$m) {
            $m['lista'] = $anotados[$m['id']] ?? [];
        }
        return $mesas;
    }

    /** Inscripciones del turno con sus materias (vista "Por estudiante"). */
    public function inscripcionesDelTurno(int $turnoId): array
    {
        $insc = $this->filas(
            'SELECT i.*, e.nombre AS especialidad, c.anio AS curso_anio, c.division AS curso_division
               FROM mesa_inscripcion i
               LEFT JOIN especialidad e ON e.id = i.especialidad_id
               LEFT JOIN alumno a ON a.id = i.alumno_id
               LEFT JOIN curso c ON c.id = a.curso_id
              WHERE i.turno_id = ?
              ORDER BY i.apellido, i.nombre',
            [$turnoId]
        );
        $materias = [];
        foreach ($this->filas(
            'SELECT im.inscripcion_id, me.id AS mesa_id, me.fecha, me.aula, m.nombre, m.anio
               FROM mesa_inscripcion_materia im
               JOIN mesa me ON me.id = im.mesa_id
               JOIN materia m ON m.id = me.materia_id
              WHERE me.turno_id = ?
              ORDER BY m.anio, m.nombre',
            [$turnoId]
        ) as $m) {
            $materias[$m['inscripcion_id']][] = $m;
        }
        foreach ($insc as &$i) {
            $i['materias'] = $materias[$i['id']] ?? [];
        }
        return $insc;
    }

    public function mesa(int $id): ?array
    {
        return $this->fila(
            'SELECT me.*, m.nombre, m.anio, e.nombre AS especialidad, t.nombre AS turno
               FROM mesa me JOIN materia m ON m.id = me.materia_id JOIN mesa_turno t ON t.id = me.turno_id
               LEFT JOIN especialidad e ON e.id = m.especialidad_id
              WHERE me.id = ?',
            [$id]
        );
    }

    public function ponerFecha(int $mesaId, ?string $fecha, ?string $aula): void
    {
        Database::pdo()->prepare('UPDATE mesa SET fecha = ?, aula = ? WHERE id = ?')->execute([$fecha, $aula, $mesaId]);
    }

    /** Saca a alguien de una mesa. Si no le queda ninguna materia, se borra la inscripción. */
    public function darDeBaja(int $mesaId, int $inscripcionId): void
    {
        $pdo = Database::pdo();
        $pdo->prepare('DELETE FROM mesa_inscripcion_materia WHERE mesa_id = ? AND inscripcion_id = ?')->execute([$mesaId, $inscripcionId]);
        $pdo->prepare('DELETE FROM mesa_inscripcion WHERE id = ? AND NOT EXISTS (SELECT 1 FROM mesa_inscripcion_materia WHERE inscripcion_id = ?)')
            ->execute([$inscripcionId, $inscripcionId]);
    }

    public function guardarTurno(?int $id, array $d): int
    {
        $t = new Tabla('mesa_turno');
        if ($id) {
            $t->update($id, $d);
            return $id;
        }
        return $t->insert($d);
    }

    /** Filas para la planilla: una por persona y materia. */
    public function planilla(int $turnoId): array
    {
        return $this->filas(
            'SELECT i.codigo, i.apellido, i.nombre, i.dni,
                    IF(i.alumno_id IS NULL, CONCAT(\'Terminó \', COALESCE(i.ultimo_anio, \'\')), CONCAT(\'Cursa \', c.anio, \'º\', c.division)) AS situacion,
                    COALESCE(e.nombre, \'\') AS especialidad, m.anio AS anio_materia, m.nombre AS materia,
                    me.fecha, me.aula, i.telefono, i.email, i.otra_materia, i.creada_en
               FROM mesa_inscripcion i
               JOIN mesa_inscripcion_materia im ON im.inscripcion_id = i.id
               JOIN mesa me ON me.id = im.mesa_id
               JOIN materia m ON m.id = me.materia_id
               LEFT JOIN especialidad e ON e.id = i.especialidad_id
               LEFT JOIN alumno a ON a.id = i.alumno_id
               LEFT JOIN curso c ON c.id = a.curso_id
              WHERE i.turno_id = ?
              ORDER BY m.anio, m.nombre, i.apellido, i.nombre',
            [$turnoId]
        );
    }
}
