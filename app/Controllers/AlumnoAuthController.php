<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Response;
use App\Core\Session;
use App\Core\Throttle;
use App\Repositories\AlumnoRepository;

/** Campus: login por legajo, contraseña inicial = DNI, cambio obligatorio. */
final class AlumnoAuthController
{
    public function loginForm(): void
    {
        if (Auth::alumno()) {
            Response::redirect('/campus');
        }
        // PLACEHOLDER: reemplazar por la vista diseñada.
        Response::placeholder('Campus — ingresar', '<form method="post">' . Csrf::field()
            . '<p>Legajo <input name="legajo" required autocomplete="username"></p>'
            . '<p>Contraseña <input name="password" type="password" required autocomplete="current-password"></p>'
            . '<button>Ingresar</button></form>');
    }

    public function login(): void
    {
        $legajo = trim((string) ($_POST['legajo'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $throttle = new Throttle('alumno', $legajo);

        if ($throttle->bloqueado()) {
            Session::flash('error', 'Demasiados intentos. Probá de nuevo en unos minutos.');
            Response::redirect('/campus/ingresar');
        }

        $repo = new AlumnoRepository();
        $alumno = $legajo !== '' ? $repo->findByLegajo($legajo) : null;
        if ($alumno) {
            $ok = password_verify($password, $alumno['password_hash']);
        } else {
            Auth::dummyVerify($password);
            $ok = false;
        }

        if (!$ok || !$alumno['activo']) {
            $throttle->fallo();
            Session::flash('error', 'Legajo o contraseña incorrectos.');
            Response::redirect('/campus/ingresar');
        }

        $throttle->limpiar();
        if (password_needs_rehash($alumno['password_hash'], PASSWORD_DEFAULT)) {
            $repo->actualizarHash((int) $alumno['id'], password_hash($password, PASSWORD_DEFAULT));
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

        if (!password_verify($actual, $a['password_hash'])) {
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

    public function inicio(): void
    {
        $a = Auth::alumno();
        // PLACEHOLDER
        Response::placeholder('Campus', '<p>Hola, ' . e($a['nombre'] . ' ' . $a['apellido'])
            . ' (legajo ' . e($a['legajo']) . ').</p>'
            . '<p><a href="/campus/cambiar-clave">Cambiar contraseña</a></p>'
            . '<form method="post" action="/campus/salir">' . Csrf::field() . '<button>Salir</button></form>');
    }

    public function logout(): void
    {
        Auth::logoutAlumno();
        Response::redirect('/campus/ingresar');
    }
}
