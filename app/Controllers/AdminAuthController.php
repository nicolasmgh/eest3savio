<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Password;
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
        Response::vista('admin/ingresar', [
            'error' => Session::flash('error'),
            'email' => Session::flash('email') ?? '',
            'csrf'  => Csrf::token(),
        ]);
    }

    public function login(): void
    {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $throttle = Throttle::login('admin', $email);

        Session::flash('email', substr($email, 0, 150)); // para no tener que escribirlo de nuevo si falla
        if ($throttle->bloqueado()) {
            Session::flash('error', 'Demasiados intentos. Probá de nuevo en unos minutos.');
            Response::redirect('/admin/ingresar');
        }

        $repo = new AdminRepository();
        $admin = $email !== '' ? $repo->findByEmail($email) : null;
        if ($admin) {
            $ok = Password::verify($password, $admin['password_hash']);
        } else {
            Password::dummyVerify($password);
            $ok = false;
        }

        if (!$ok || !$admin['activo']) {
            $throttle->registrar();
            Session::flash('error', 'El correo o la contraseña no coinciden. Revisalos y probá de nuevo.');
            Response::redirect('/admin/ingresar');
        }

        $throttle->limpiar();
        Session::flash('email'); // ya no hace falta
        if (Password::needsRehash($admin['password_hash'])) {
            $repo->actualizarHash((int) $admin['id'], Password::hash($password));
        }
        $repo->registrarIngreso((int) $admin['id']);
        Auth::loginAdmin($admin);
        Response::redirect('/admin');
    }

    public function logout(): void
    {
        Auth::logoutAdmin();
        Response::redirect('/admin/ingresar');
    }
}
