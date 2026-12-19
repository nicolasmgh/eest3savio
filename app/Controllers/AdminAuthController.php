<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Response;
use App\Core\Session;
use App\Core\Throttle;
use App\Repositories\AdminRepository;

/** Login del panel (admins y editores) por email. */
final class AdminAuthController
{
    public function loginForm(): void
    {
        if (Auth::admin()) {
            Response::redirect('/admin');
        }
        // PLACEHOLDER
        Response::placeholder('Panel — ingresar', '<form method="post">' . Csrf::field()
            . '<p>Email <input name="email" type="email" required autocomplete="username"></p>'
            . '<p>Contraseña <input name="password" type="password" required autocomplete="current-password"></p>'
            . '<button>Ingresar</button></form>');
    }

    public function login(): void
    {
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $throttle = new Throttle('admin', $email);

        if ($throttle->bloqueado()) {
            Session::flash('error', 'Demasiados intentos. Probá de nuevo en unos minutos.');
            Response::redirect('/admin/ingresar');
        }

        $repo = new AdminRepository();
        $admin = $email !== '' ? $repo->findByEmail($email) : null;
        if ($admin) {
            $ok = password_verify($password, $admin['password_hash']);
        } else {
            Auth::dummyVerify($password);
            $ok = false;
        }

        if (!$ok || !$admin['activo']) {
            $throttle->fallo();
            Session::flash('error', 'Email o contraseña incorrectos.');
            Response::redirect('/admin/ingresar');
        }

        $throttle->limpiar();
        if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
            $repo->actualizarHash((int) $admin['id'], password_hash($password, PASSWORD_DEFAULT));
        }
        $repo->registrarIngreso((int) $admin['id']);
        Auth::loginAdmin($admin);
        Response::redirect('/admin');
    }

    public function inicio(): void
    {
        $a = Auth::admin();
        // PLACEHOLDER
        Response::placeholder('Panel', '<p>' . e($a['nombre']) . ' (' . e($a['rol']) . ')</p>'
            . '<form method="post" action="/admin/salir">' . Csrf::field() . '<button>Salir</button></form>');
    }

    public function logout(): void
    {
        Auth::logoutAdmin();
        Response::redirect('/admin/ingresar');
    }
}
