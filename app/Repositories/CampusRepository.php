<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/** Datos del Perfil del campus: curso, horario semanal y próximos eventos. */
final class CampusRepository
{
    public const array DIAS = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes'];

    /** @return array{alumno: array, curso: ?array, horario: array, eventos: array} */
    public function perfil(array $alumno, ?\DateTimeImmutable $ahora = null): array
    {
        $ahora ??= new \DateTimeImmutable();
        $c = new ContenidoRepository();
        $curso = $c->cursos(null, (int) $alumno['curso_id'])[0] ?? null;

        return [
            'alumno' => [
                'legajo'         => $alumno['legajo'],
                'nombre'         => $alumno['nombre'],
                'apellido'       => $alumno['apellido'],
                'email'          => $alumno['email'],
                'ultimo_ingreso' => $alumno['ultimo_ingreso'],
            ],
            'curso'   => $curso,
            'horario' => $this->horario((int) $alumno['curso_id'], $ahora),
            'eventos' => $c->proximosEventos(4, 'alumnos'),
            // franja de la reinscripción: null si no hay nada que mostrar
            'reinscripcion' => (new \App\Services\ReinscripcionService())->paraCampus($alumno),
        ];
    }

    /**
     * Grilla semanal. 'bloques' viene ordenado por día y hora; 'horas' son las franjas
     * (inicio-fin) distintas, para las filas de la grilla; 'ahora' es el id del bloque
     * en curso (o null). Si 'bloques' está vacío, la vista muestra el PDF del curso.
     */
    public function horario(int $cursoId, \DateTimeImmutable $ahora): array
    {
        $st = Database::pdo()->prepare(
            "SELECT id, dia, TIME_FORMAT(inicio, '%H:%i') AS inicio, TIME_FORMAT(fin, '%H:%i') AS fin, materia, tipo
               FROM horario_bloque WHERE curso_id = ? ORDER BY dia, inicio"
        );
        $st->execute([$cursoId]);
        $bloques = $st->fetchAll();

        $horas = [];
        foreach ($bloques as $b) {
            $horas[$b['inicio'] . '-' . $b['fin']] = ['inicio' => $b['inicio'], 'fin' => $b['fin']];
        }
        ksort($horas);

        $dia = (int) $ahora->format('N'); // 1 = lunes
        $hora = $ahora->format('H:i');
        $actual = null;
        foreach ($bloques as $b) {
            if ((int) $b['dia'] === $dia && $b['inicio'] <= $hora && $hora < $b['fin']) {
                $actual = $b['id'];
                break;
            }
        }

        return [
            'dias'    => self::DIAS,
            'horas'   => array_values($horas),
            'bloques' => $bloques,
            'ahora'   => $actual,
            'hoy'     => $dia <= 5 ? $dia : null,
        ];
    }
}
