<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Password;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Throttle;
use App\Repositories\AlumnoRepository;
use App\Repositories\ContenidoRepository;
use App\Repositories\MesaRepository;
use App\Support\Ics;
use App\Support\Mailer;
use App\Support\ValidationException;
use App\Support\Validator;

/**
 * Inscripción online a mesas de examen (/mesas/anotarse): de a una pregunta, como la inscripción a la escuela.
 * Los alumnos entran con su legajo (la misma cuenta del Campus); quienes ya terminaron, con nombre y DNI.
 * El comprobante (y su .ics) solo lo ve quien se anotó desde esta sesión, el alumno dueño o el panel.
 */
final class MesasController
{
    private MesaRepository $repo;

    public function __construct()
    {
        $this->repo = new MesaRepository();
    }

    public function form(): void
    {
        $c = new ContenidoRepository();
        $turno = $this->repo->turnoVigente();
        $alumno = ($a = Auth::alumno()) ? $this->repo->alumnoConCurso((int) $a['id']) : null;
        Response::vista('sitio/mesas-form', [
            'turno'          => $turno,
            'alumno'         => $alumno,
            'materias'       => $turno ? $this->repo->materiasPorAnio((int) $turno['id']) : [],
            'especialidades' => $c->especialidades(),
            'config'         => $c->config(),
            'csrf'           => Csrf::token(),
        ]);
    }

    /** Paso "Entrá con tu legajo": misma verificación que el Campus, pero responde JSON y deja la sesión iniciada. */
    public function legajo(): void
    {
        $legajo = trim((string) ($_POST['legajo'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $throttle = Throttle::login('alumno', $legajo);
        if ($throttle->bloqueado()) {
            Response::json(['error' => 'Demasiados intentos. Probá de nuevo en unos minutos.'], 429);
        }
        $repo = new AlumnoRepository();
        $a = $legajo !== '' ? $repo->findByLegajo($legajo) : null;
        if ($a) {
            $ok = Password::verify($password, $a['password_hash']);
        } else {
            Password::dummyVerify($password);
            $ok = false;
        }
        if (!$ok || !$a['activo']) {
            $throttle->registrar();
            throw ValidationException::campo('legajo', 'El legajo o la contraseña no coinciden. Revisalos y probá de nuevo.');
        }
        $throttle->limpiar();
        $repo->registrarIngreso((int) $a['id']);
        Auth::loginAlumno($a);
        Response::json(['ok' => true, 'alumno' => $this->datosAlumno($this->repo->alumnoConCurso((int) $a['id']))]);
    }

    public function inscribir(): void
    {
        $turno = $this->repo->turnoVigente();
        if (!$turno || $turno['estado'] !== 'abierta') {
            Response::json(['error' => 'La inscripción a mesas no está abierta.'], 409);
        }
        if (Request::str('sitio_web') !== '') {
            Response::json(['ok' => true], 201);
        }
        // 5 por persona cada 15 min: el alumno por su cuenta, el egresado por DNI (y 20 por
        // navegador). No depende del wifi. Por conexión, solo el tope alto de config, y solo
        // para los que se anotan sin cuenta (el alumno entró con su legajo: no cuenta).
        $alumno = Request::str('quien') === 'alumno' ? Auth::alumno() : null;
        $spam = $alumno
            ? Throttle::formulario('mesas', 5, 15, ['alumno:' . $alumno['id']], red: false)
            : Throttle::formulario('mesas', 5, 15, [Throttle::dni(Request::str('dni'))]);
        if ($spam->bloqueado()) {
            Response::json(['error' => 'Mandaste muchos envíos seguidos. Probá en unos minutos.'], 429);
        }

        $base = Validator::validar($_POST, [
            'quien'        => 'required|in:alumno,egresado',
            'telefono'     => 'required|string:30',
            'email'        => 'required|email:150',
            'otra_materia' => 'string:200',
        ]);
        if (strlen(preg_replace('/\D/', '', $base['telefono'])) < 8) {
            throw ValidationException::campo('telefono', 'Escribí el celular con código de área.');
        }

        if ($base['quien'] === 'alumno') {
            $a = Auth::alumno() ?? throw ValidationException::campo('legajo', 'Entrá con tu legajo para seguir.');
            $al = $this->repo->alumnoConCurso((int) $a['id']);
            $datos = ['alumno_id' => (int) $al['id'], 'nombre' => $al['nombre'], 'apellido' => $al['apellido'], 'dni' => $al['dni'],
                      'especialidad_id' => $al['especialidad_id'], 'ultimo_anio' => null];
            $hasta = (int) $al['anio'];
        } else {
            $datos = Validator::validar($_POST, [
                'nombre'          => 'required|string:80',
                'apellido'        => 'required|string:80',
                'dni'             => 'required|dni',
                'especialidad_id' => 'required|int|exists:especialidad',
                'ultimo_anio'     => 'int|min:1950|max:' . date('Y'),
            ]);
            $datos['alumno_id'] = null;
            $hasta = 7;
        }

        $pedidas = array_map('intval', (array) ($_POST['materias'] ?? []));
        $materias = $this->repo->materiasValidas($pedidas, $datos['especialidad_id'] ? (int) $datos['especialidad_id'] : null, $hasta);
        if (!$materias && !$base['otra_materia']) {
            throw ValidationException::campo('materias', 'Marcá al menos una materia para seguir.');
        }
        if ($this->repo->existeDni((int) $turno['id'], $datos['dni'])) {
            throw ValidationException::campo($base['quien'] === 'alumno' ? 'materias' : 'dni',
                'Ya hay una inscripción con ese DNI para estas mesas. Para sumar o sacar materias, avisá en preceptoría.');
        }

        // Sin cuenta, muchas desde la misma red en una hora: entra, pero "Para revisar"
        $sinCuenta = $datos['alumno_id'] === null
            ? new Throttle('mesas-sin-cuenta', '', $this->repo->revisarPorHora(), 3600)
            : null;
        $datos += ['telefono' => $base['telefono'], 'email' => $base['email'], 'otra_materia' => $base['otra_materia'],
                   'otra_materia_estado' => $base['otra_materia'] ? 'pendiente' : null, // preceptoría la asocia desde el panel
                   'revisar' => $sinCuenta?->bloqueado() ? 1 : 0];
        $codigo = $this->repo->inscribir($turno, $datos, $materias);
        $spam->registrar();
        $sinCuenta?->registrar();
        Session::set('mesas_codigos', [...(array) Session::get('mesas_codigos', []), $codigo]);

        $i = $this->repo->porCodigo($codigo);
        $this->mandarComprobante($i);
        Response::json(['ok' => true, 'comprobante' => $this->publico($i)], 201);
    }

    public function comprobante(string $codigo): void
    {
        $i = $this->accesible($codigo);
        Response::vista('sitio/mesas-comprobante', ['i' => $i, 'config' => (new ContenidoRepository())->config()]);
    }

    public function calendario(string $codigo): void
    {
        $i = $this->accesible($codigo);
        $eventos = [];
        foreach ($i['materias'] as $m) {
            if (!$m['fecha']) {
                continue;
            }
            $eventos[] = [
                'uid' => 'mesa-' . $m['mesa_id'] . '-' . $i['id'], 'titulo' => 'Mesa de ' . $m['nombre'] . ' (' . $m['anio'] . 'º)',
                'inicio' => $m['fecha'], 'fin' => null, 'todo_el_dia' => false,
                'descripcion' => 'Comprobante ' . $i['codigo'] . '. Traé tu DNI.', 'lugar' => $m['aula'] ? 'Aula ' . $m['aula'] : null,
                'url' => '/mesas/comprobante/' . $i['codigo'],
            ];
        }
        if (!$eventos) {
            Response::text('Todavía no hay fechas para tus mesas. Te avisamos por correo cuando estén.', 404);
        }
        Response::archivo(Ics::calendario($eventos, 'Mesas de examen', $this->baseUrl()), 'text/calendar; charset=utf-8', $i['codigo'] . '.ics');
    }

    // ------------------------------------------------------------ apoyo

    private function accesible(string $codigo): array
    {
        $i = $this->repo->porCodigo(strtoupper($codigo)) ?? Response::noEncontrado();
        $propio = in_array($i['codigo'], (array) Session::get('mesas_codigos', []), true)
            || ($i['alumno_id'] && (int) (Auth::alumno()['id'] ?? 0) === (int) $i['alumno_id'])
            || Auth::admin();
        return $propio ? $i : Response::noEncontrado();
    }

    private function datosAlumno(array $a): array
    {
        return ['nombre' => $a['nombre'] . ' ' . $a['apellido'], 'legajo' => $a['legajo'], 'curso' => $a['anio'] . 'º' . $a['division'],
                'anio' => (int) $a['anio'], 'especialidad_id' => $a['especialidad_id'] ? (int) $a['especialidad_id'] : null];
    }

    /** Lo que muestra la pantalla "Listo": sin datos que no haga falta devolver. */
    private function publico(array $i): array
    {
        return [
            'codigo' => $i['codigo'],
            'nombre' => $i['nombre'] . ' ' . $i['apellido'],
            'dni' => number_format((int) $i['dni'], 0, ',', '.'),
            'materias' => array_map(fn ($m) => [
                'nombre' => $m['nombre'], 'anio' => $m['anio'] . 'º año',
                'cuando' => $m['fecha'] ? fecha($m['fecha'], 'd/m · H:i') : 'Fecha a confirmar', 'aula' => $m['aula'],
            ], $i['materias']),
            'hayFechas' => (bool) array_filter(array_column($i['materias'], 'fecha')),
            'comprobante' => '/mesas/comprobante/' . $i['codigo'],
            'calendario' => '/mesas/comprobante/' . $i['codigo'] . '.ics',
        ];
    }

    private function mandarComprobante(array $i): void
    {
        $lineas = array_map(fn ($m) => '- ' . $m['nombre'] . ' (' . $m['anio'] . 'º): '
            . ($m['fecha'] ? fecha($m['fecha'], 'd/m H:i') . ($m['aula'] ? ', aula ' . $m['aula'] : '') : 'fecha a confirmar'), $i['materias']);
        if ($i['otra_materia']) {
            $lineas[] = '- ' . $i['otra_materia'] . ' (la escribiste vos: preceptoría la revisa)';
        }
        $texto = "Hola, {$i['nombre']}. Te anotaste a las mesas de {$i['turno']}.\n\n"
            . "Comprobante: {$i['codigo']}\n\n" . implode("\n", $lineas) . "\n\n"
            . "Si cambia el día, la hora o el aula de una mesa, te avisamos por correo.\n"
            . "El día de la mesa traé tu DNI.\n\nEEST Nº 3 \"Eva Perón\"";
        Mailer::enviar($i['email'], 'Te anotaste a mesas — ' . $i['codigo'], $texto);
    }

    private function baseUrl(): string
    {
        return url_sitio();
    }
}
