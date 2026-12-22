<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\MesaRepository;
use App\Support\Mailer;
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
            // materias escritas a mano que preceptoría todavía no asoció, y con qué se pueden asociar
            'sinAsociar'    => $turno ? $this->repo->sinAsociar((int) $turno['id']) : [],
            'paraRevisar'   => $turno ? $this->repo->paraRevisar((int) $turno['id']) : [],
            'revisarPorHora' => $this->repo->revisarPorHora(),
            'materias'      => $turno ? $this->repo->todasLasMaterias() : [],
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
        $antes = $this->repo->mesa((int) $id);
        $this->repo->ponerFecha((int) $id, $d['dia'] ? $d['dia'] . ' ' . $d['hora'] : null, $d['aula']);
        $despues = $this->repo->mesa((int) $id);
        // El comprobante promete avisar si cambia el día, la hora o el aula.
        $avisados = $antes['fecha'] !== $despues['fecha'] || (string) $antes['aula'] !== (string) $despues['aula']
            ? $this->avisarCambio($antes, $despues) : 0;
        Response::json(['ok' => true, 'avisados' => $avisados]);
    }

    /**
     * Materia escrita a mano: accion=asociar con materia_id (queda anotado en esa mesa y le
     * llega un correo), o accion=descartar (no corresponde a ninguna materia).
     * Si la materia todavía no está cargada, se carga en Escuela → Materias y después se asocia.
     */
    public function otraMateria(string $id): void
    {
        $i = $this->repo->inscripcion((int) $id) ?? Response::noEncontrado();
        if ($i['otra_materia_estado'] === null) {
            throw ValidationException::campo('accion', 'Esta inscripción no tiene una materia escrita a mano.');
        }
        $d = Validator::validar($_POST, ['accion' => 'required|in:asociar,descartar', 'materia_id' => 'int|exists:materia']);
        if ($d['accion'] === 'descartar') {
            $this->repo->descartarOtraMateria((int) $id);
            Response::json(['ok' => true]);
        }
        $d['materia_id'] ?? throw ValidationException::campo('materia_id', 'Elegí la materia.');
        $mesa = $this->repo->asociarOtraMateria((int) $id, $d['materia_id']);
        $cuando = $mesa['fecha'] ? 'Rendís el ' . fecha($mesa['fecha'], 'd/m \a \l\a\s H:i') . ($mesa['aula'] ? ', aula ' . $mesa['aula'] : '') . '.'
                                 : 'La fecha todavía no está: te avisamos por correo cuando la pongan.';
        Mailer::enviar($i['email'], 'Mesas: te anotamos en ' . $mesa['nombre'],
            "Hola, {$i['nombre']}. En tu inscripción a las mesas de {$i['turno']} escribiste \"{$i['otra_materia']}\".\n"
            . "Preceptoría te anotó en la mesa de {$mesa['nombre']} ({$mesa['anio']}º año).\n\n$cuando\n\n"
            . "Comprobante: {$i['codigo']}\nSi no es esa materia, avisá en preceptoría.\n\nEEST Nº 3 \"Eva Perón\"");
        Response::json(['ok' => true, 'mesa_id' => (int) $mesa['id']]);
    }

    /** Borra una inscripción entera (p. ej. alguien que solo escribió algo que no corresponde). */
    /** POST revisar_por_hora: desde cuántas por hora sin cuenta, desde una misma red, se marcan "Para revisar". */
    public function ajustes(): void
    {
        $d = Validator::validar($_POST, ['revisar_por_hora' => 'required|int|min:1|max:5000']);
        $this->repo->guardarRevisarPorHora((int) $d['revisar_por_hora']);
        Response::json(['ok' => true, 'revisarPorHora' => (int) $d['revisar_por_hora']]);
    }

    /** POST accion=confirmar|borrar, ids[]: las marcadas "Para revisar", de a varias. */
    public function revisar(): void
    {
        $d = Validator::validar($_POST, ['accion' => 'required|in:confirmar,borrar']);
        $ids = array_values(array_filter(array_map('intval', (array) ($_POST['ids'] ?? []))));
        if (!$ids) {
            throw ValidationException::campo('ids', 'Marcá al menos una inscripción.');
        }
        Response::json(['ok' => true, 'cambiadas' => $this->repo->revisar($ids, $d['accion'] === 'confirmar')]);
    }

    public function borrarInscripcion(string $id): void
    {
        $this->repo->inscripcion((int) $id) ?? Response::noEncontrado();
        $this->repo->borrarInscripcion((int) $id);
        Response::json(['ok' => true]);
    }

    private function avisarCambio(array $antes, array $despues): int
    {
        $anotados = $this->repo->anotados((int) $despues['id']);
        if (!$anotados) {
            return 0;
        }
        $nuevo = $despues['fecha']
            ? 'Ahora es el ' . fecha($despues['fecha'], 'd/m \a \l\a\s H:i') . ($despues['aula'] ? ', en el aula ' . $despues['aula'] : '') . '.'
            : 'Por ahora queda sin fecha: te avisamos cuando la pongan.';
        $antesTxt = $antes['fecha']
            ? 'Antes: ' . fecha($antes['fecha'], 'd/m H:i') . ($antes['aula'] ? ', aula ' . $antes['aula'] : '') . ".\n"
            : '';
        $asunto = $antes['fecha'] ? "Cambió la mesa de {$despues['nombre']}" : "Ya tiene fecha la mesa de {$despues['nombre']}";
        foreach ($anotados as $a) {
            Mailer::enviar($a['email'], $asunto,
                "Hola, {$a['nombre']}. La mesa de {$despues['nombre']} ({$despues['anio']}º año) de {$despues['turno']}:\n\n"
                . "$nuevo\n$antesTxt\nComprobante: {$a['codigo']}\nEl día de la mesa traé tu DNI.\n\nEEST Nº 3 \"Eva Perón\"");
        }
        return count($anotados);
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
            'Celular' => $f['telefono'], 'Correo' => $f['email'], 'Escrita a mano' => $f['otra_materia'],
            'Escrita a mano: estado' => ['pendiente' => 'Sin asociar', 'asociada' => 'Asociada', 'descartada' => 'Descartada'][$f['otra_materia_estado'] ?? ''] ?? '',
            'Para revisar' => $f['revisar'] ? 'Sí' : '', 'Se anotó' => $f['creada_en'],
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
