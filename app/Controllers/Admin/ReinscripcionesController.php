<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\ReinscripcionController;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\AlumnoRepository;
use App\Services\ReglasInscripcion;
use App\Services\ReinscripcionService;
use App\Support\ValidationException;

/** Panel → Inscripciones → Reinscripciones (secretaría). ?ciclo=AAAA elige el período; si no, el vigente. */
final class ReinscripcionesController
{
    private ReinscripcionService $s;

    public function __construct()
    {
        $this->s = new ReinscripcionService();
    }

    /** Cifras, tabla por curso del año elegido (?anio=) y, con ?curso=, sus alumnos. */
    public function listar(): void
    {
        $p = $this->periodo(false);
        if (!$p) {
            ReinscripcionController::mostrar('admin/reinscripciones', ['periodo' => null, 'reglas' => ReglasInscripcion::paraPanel(), 'csrf' => Csrf::token()]);
        }
        $datos = $this->s->resumen($p, (int) Request::query('anio') ?: null);
        $curso = (int) Request::query('curso');
        $datos['curso'] = $curso ?: null;
        $datos['alumnos'] = $curso ? $this->s->delCurso($p, $curso) : [];
        ReinscripcionController::mostrar('admin/reinscripciones', $datos + ['csrf' => Csrf::token()]);
    }

    public function cuarto(): void
    {
        ReinscripcionController::mostrar('admin/reinscripciones-cuarto', $this->s->cuarto($this->periodo()) + ['csrf' => Csrf::token()]);
    }

    public function noSiguen(): void
    {
        $p = $this->periodo();
        ReinscripcionController::mostrar('admin/reinscripciones-no-siguen', ['periodo' => $p, 'alumnos' => $this->s->noSiguen($p), 'csrf' => Csrf::token()]);
    }

    public function ver(string $id): void
    {
        $f = ctype_digit($id) ? $this->s->ficha((int) $id) : null;
        $f ?? Response::noEncontrado('Reinscripción inexistente');
        ReinscripcionController::mostrar('admin/reinscripciones-ficha', $f + ['csrf' => Csrf::token()]);
    }

    /** anio_siguiente, especialidad_asignada_id, curso_asignado_id, papeles[], nota_interna, accion, falta_detalle, falta_hasta. */
    public function guardar(string $id): void
    {
        ctype_digit($id) && $this->s->find((int) $id) || Response::noEncontrado('Reinscripción inexistente');
        $r = $this->s->guardar((int) $id, $_POST, $this->adminId());
        Response::json(['ok' => true, 'estado' => $r['estado']]);
    }

    public function borrar(string $id): void
    {
        ctype_digit($id) && $this->s->find((int) $id) || Response::noEncontrado('Reinscripción inexistente');
        $this->s->borrar((int) $id);
        Response::json(['ok' => true]);
    }

    /** Formulario "Cargar una en papel" para un alumno que todavía no la hizo. */
    public function papelForm(string $alumno): void
    {
        $a = ctype_digit($alumno) ? (new AlumnoRepository())->find((int) $alumno) : null;
        $a ?? Response::noEncontrado('Alumno inexistente');
        ReinscripcionController::mostrar('admin/reinscripciones-papel', $this->s->paraAlumno($a) + ['alumno_id' => (int) $a['id'], 'csrf' => Csrf::token()]);
    }

    /** Mismos campos que la del alumno; el correo no es obligatorio. */
    public function papel(string $alumno): void
    {
        $a = ctype_digit($alumno) ? (new AlumnoRepository())->find((int) $alumno) : null;
        $a ?? Response::noEncontrado('Alumno inexistente');
        $r = $this->s->enviar($a, $_POST, 'papel', $this->adminId(), $this->periodo());
        Response::json(['ok' => true, 'id' => $r['id'], 'codigo' => $r['codigo']], 201);
    }

    /** curso_id opcional: si no viene, todas las del período. */
    public function confirmarSinCambios(): void
    {
        $curso = (int) ($_POST['curso_id'] ?? 0) ?: null;
        $n = $this->s->confirmarSinCambios($this->periodo(), $curso, $this->adminId());
        Response::json(['ok' => true, 'confirmadas' => $n]);
    }

    /** asignaciones[reinscripcion_id] = especialidad_id ('' = sin asignar). */
    public function asignar(): void
    {
        $a = $_POST['asignaciones'] ?? null;
        is_array($a) || throw ValidationException::campo('asignaciones', 'Formato inválido.');
        Response::json(['ok' => true, 'guardadas' => $this->s->asignar($this->periodo(), $a, $this->adminId())]);
    }

    /** curso_id o anio (opcionales): correo a los que todavía no la hicieron. */
    public function avisar(): void
    {
        $r = $this->s->avisarFaltantes($this->periodo(), (int) ($_POST['curso_id'] ?? 0) ?: null, (int) ($_POST['anio'] ?? 0) ?: null);
        Response::json(['ok' => true] + $r);
    }

    /** lugares[especialidad_id] = cantidad ('' = sin tope), del período ?ciclo= o el vigente. */
    public function lugares(): void
    {
        $l = $_POST['lugares'] ?? [];
        is_array($l) || throw ValidationException::campo('lugares', 'Formato inválido.');
        $p = $this->periodo();
        $this->s->guardarLugares((int) $p['id'], $l);
        Response::json(['ok' => true, 'lugares' => $this->s->lugares((int) $p['id'])]);
    }

    /** reglas[clave] = valor (ver ReglasInscripcion::REGLAS). */
    public function reglas(): void
    {
        $r = $_POST['reglas'] ?? null;
        is_array($r) || throw ValidationException::campo('reglas', 'Formato inválido.');
        ReglasInscripcion::guardar($r);
        Response::json(['ok' => true, 'reglas' => ReglasInscripcion::paraPanel()]);
    }

    public function exportar(): void
    {
        $p = $this->periodo();
        Response::archivo(GestionController::csv($this->s->exportar($p)), 'text/csv; charset=utf-8', 'reinscripcion-' . $p['ciclo_lectivo'] . '.csv');
    }

    private function periodo(bool $obligatorio = true): ?array
    {
        $ciclo = (int) (Request::query('ciclo') ?: ($_POST['ciclo'] ?? 0)) ?: null;
        $p = $this->s->periodoVigente($ciclo);
        if (!$p && $obligatorio) {
            Response::json(['error' => 'No hay un período de reinscripción cargado. Cargalo en Fechas y vacantes.'], 404);
        }
        return $p;
    }

    private function adminId(): ?int
    {
        $a = Auth::admin();
        return $a ? (int) $a['id'] : null;
    }
}
