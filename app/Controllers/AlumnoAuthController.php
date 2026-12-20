<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Password;
use App\Core\Response;
use App\Core\Session;
use App\Core\Throttle;
use App\Repositories\AlumnoRepository;
use App\Repositories\CampusRepository;

/** Campus: login por legajo, contraseña inicial = DNI, cambio obligatorio. */
final class AlumnoAuthController
{
    public function loginForm(): void
    {
        if (Auth::alumno()) {
            Response::redirect('/campus');
        }
        Response::vista('campus/ingresar', [
            'error'  => Session::flash('error'),
            'legajo' => Session::flash('legajo') ?? '',
            'csrf'   => Csrf::token(),
        ]);
    }

    public function login(): void
    {
        $legajo = trim((string) ($_POST['legajo'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $throttle = Throttle::login('alumno', $legajo);
        Session::flash('legajo', substr($legajo, 0, 20)); // para no tener que escribirlo de nuevo si falla

        if ($throttle->bloqueado()) {
            Session::flash('error', 'Demasiados intentos. Probá de nuevo en unos minutos.');
            Response::redirect('/campus/ingresar');
        }

        $repo = new AlumnoRepository();
        $alumno = $legajo !== '' ? $repo->findByLegajo($legajo) : null;
        if ($alumno) {
            $ok = Password::verify($password, $alumno['password_hash']);
        } else {
            Password::dummyVerify($password);
            $ok = false;
        }

        if (!$ok || !$alumno['activo']) {
            $throttle->registrar();
            Session::flash('error', 'Legajo o contraseña incorrectos.');
            Response::redirect('/campus/ingresar');
        }

        $throttle->limpiar();
        Session::flash('legajo'); // ya no hace falta
        if (Password::needsRehash($alumno['password_hash'])) {
            $repo->actualizarHash((int) $alumno['id'], Password::hash($password));
        }
        $repo->registrarIngreso((int) $alumno['id']);
        Auth::loginAlumno($alumno);

        Response::redirect($alumno['debe_cambiar_pass'] ? '/campus/cambiar-clave' : '/campus');
    }

    public function cambiarForm(): void
    {
        $a = Auth::alumno();
        $obligatorio = $a['debe_cambiar_pass']
            ? '<p>Es tu primer ingreso (o te resetearon la contraseña): tenés que elegir una nueva.</p>' : '';
        // PLACEHOLDER
        Response::placeholder('Campus — cambiar contraseña', $obligatorio . '<form method="post">' . Csrf::field()
            . '<p>Contraseña actual <input name="actual" type="password" required autocomplete="current-password"></p>'
            . '<p>Nueva <input name="nueva" type="password" required autocomplete="new-password"></p>'
            . '<p>Repetir nueva <input name="confirmacion" type="password" required autocomplete="new-password"></p>'
            . '<button>Guardar</button></form>');
    }

    public function cambiar(): void
    {
        $a = Auth::alumno();
        $actual = (string) ($_POST['actual'] ?? '');
        $nueva = (string) ($_POST['nueva'] ?? '');

        if (!Password::verify($actual, $a['password_hash'])) {
            Session::flash('error', 'La contraseña actual no es correcta.');
            Response::redirect('/campus/cambiar-clave');
        }
        $error = Auth::validarNuevaPassword($nueva, (string) ($_POST['confirmacion'] ?? ''), $a['dni']);
        if ($error) {
            Session::flash('error', $error);
            Response::redirect('/campus/cambiar-clave');
        }

        (new AlumnoRepository())->cambiarPassword((int) $a['id'], $nueva);
        Auth::loginAlumno($a); // nuevo id de sesión tras cambiar la contraseña
        Session::flash('ok', 'Contraseña actualizada.');
        Response::redirect('/campus');
    }

    /** Perfil del campus: datos del alumno, su curso, horario semanal y próximos eventos. */
    public function inicio(): void
    {
        $datos = (new CampusRepository())->perfil(Auth::alumno()) + ['csrf' => Csrf::token()]; // csrf para "Salir"
        if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') || ($_GET['formato'] ?? '') === 'json') {
            Response::datos($datos);
        }
        Response::vista('campus/perfil', $datos + ['ok' => Session::flash('ok')]);
    }

    public function logout(): void
    {
        Auth::logoutAlumno();
        Response::redirect('/campus/ingresar');
    }
}
