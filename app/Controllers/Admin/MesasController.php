<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\MesaRepository;
use App\Support\ValidationException;
use App\Support\Validator;

/**
 * Panel · Inscripciones → A mesas: turno de mesas, quién se anotó a qué (por materia o por estudiante),
 * día/hora/aula de cada mesa, bajas, planilla y lista para imprimir.
 */
final class MesasController
{
    private MesaRepository $repo;

    public function __construct()
    {
        $this->repo = new MesaRepository();
    }

    public function listar(): void
    {
        $turnos = $this->repo->turnos();
        $id = (int) Request::query('turno');
        $turno = $id ? $this->repo->turno($id) : $this->repo->turnoDelPanel();
        $mesas = $turno ? $this->repo->mesasConAnotados((int) $turno['id']) : [];
        $inscripciones = $turno ? $this->repo->inscripcionesDelTurno((int) $turno['id']) : [];
        Response::vista('admin/mesas', [
            'turnos'        => $turnos,
            'turno'         => $turno,
            'mesas'         => $mesas,
            'inscripciones' => $inscripciones,
            'porEstudiante' => Request::query('vista') === 'estudiantes',
        ]);
    }

    /** Crear un turno (sin id) o cambiarle las fechas. */
    public function guardarTurno(?string $id = null): void
    {
        $d = Validator::validar($_POST, [
            'nombre'            => 'required|string:80',
            'inscripcion_desde' => 'required|date',
            'inscripcion_hasta' => 'required|date',
            'rinde_desde'       => 'date',
            'rinde_hasta'       => 'date',
        ]);
        if ($d['inscripcion_hasta'] < $d['inscripcion_desde']) {
            throw ValidationException::campo('inscripcion_hasta', 'Tiene que ser igual o posterior a la apertura.');
        }
        if ($d['rinde_desde'] && $d['rinde_desde'] < $d['inscripcion_hasta']) {
            throw ValidationException::campo('rinde_desde', 'Las mesas tienen que ser después del cierre de la inscripción.');
        }
        if ($d['rinde_hasta'] && $d['rinde_desde'] && $d['rinde_hasta'] < $d['rinde_desde']) {
            throw ValidationException::campo('rinde_hasta', 'Tiene que ser igual o posterior al primer día de mesas.');
        }
        if ($id !== null && !$this->repo->turno((int) $id)) {
            Response::noEncontrado();
        }
        $nuevo = $this->repo->guardarTurno($id !== null ? (int) $id : null, $d);
        Response::json(['ok' => true, 'id' => $nuevo]);
    }

    /** Día, hora y aula de una mesa. Día vacío = sin fecha todavía. */
    public function fecha(string $id): void
    {
        $this->repo->mesa((int) $id) ?? Response::noEncontrado();
        $d = Validator::validar($_POST, ['dia' => 'date', 'hora' => 'time', 'aula' => 'string:40']);
        if ($d['dia'] && !$d['hora']) {
            throw ValidationException::campo('hora', 'Poné la hora de la mesa.');
        }
        $this->repo->ponerFecha((int) $id, $d['dia'] ? $d['dia'] . ' ' . $d['hora'] : null, $d['aula']);
        Response::json(['ok' => true]);
    }

    public function baja(string $mesa, string $inscripcion): void
    {
        $this->repo->darDeBaja((int) $mesa, (int) $inscripcion);
        Response::json(['ok' => true]);
    }

    public function exportar(): void
    {
        $turno = $this->repo->turno((int) Request::query('turno')) ?? $this->repo->turnoDelPanel() ?? Response::noEncontrado();
        $filas = array_map(fn ($f) => [
            'Comprobante' => $f['codigo'], 'Apellido' => $f['apellido'], 'Nombre' => $f['nombre'], 'DNI' => $f['dni'],
            'Situación' => $f['situacion'], 'Especialidad' => $f['especialidad'], 'Año de la materia' => $f['anio_materia'],
            'Materia' => $f['materia'], 'Día y hora' => $f['fecha'] ? fecha($f['fecha'], 'd/m/Y H:i') : '', 'Aula' => $f['aula'],
            'Celular' => $f['telefono'], 'Correo' => $f['email'], 'Otra materia' => $f['otra_materia'], 'Se anotó' => $f['creada_en'],
        ], $this->repo->planilla((int) $turno['id']));
        $nombre = 'mesas-' . preg_replace('/[^a-z0-9]+/', '-', strtolower(strtr($turno['nombre'], ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u']))) . '.csv';
        Response::archivo(GestionController::csv($filas), 'text/csv; charset=utf-8', $nombre);
    }

    /** Lista de una mesa para imprimir (firma de asistencia). */
    public function lista(string $id): void
    {
        $mesa = $this->repo->mesa((int) $id) ?? Response::noEncontrado();
        $anotados = array_values(array_filter(
            $this->repo->mesasConAnotados((int) $mesa['turno_id']),
            fn ($m) => (int) $m['id'] === (int) $id
        ))[0]['lista'] ?? [];
        Response::vista('admin/mesas-lista', ['mesa' => $mesa, 'anotados' => $anotados]);
    }
}
