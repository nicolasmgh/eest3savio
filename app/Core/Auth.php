<?php
declare(strict_types=1);

namespace App\Core;

use App\Repositories\AdminRepository;
use App\Repositories\AlumnoRepository;

/**
 * Dos "guards" separados en la misma sesión: alumno (legajo) y admin (email).
 * En cada request se relee la cuenta de la BD: si la desactivan, se cae la sesión.
 */
final class Auth
{
    private static ?array $alumno = null;
    private static ?array $admin = null;

    // ----------------------------------------------------------- alumnos

    public static function loginAlumno(array $alumno): void
    {
        Session::regenerate();
        Session::set('alumno_id', (int) $alumno['id']);
        self::$alumno = $alumno;
    }

    public static function alumno(): ?array
    {
        if (self::$alumno === null && ($id = Session::get('alumno_id'))) {
            $a = (new AlumnoRepository())->find((int) $id);
            if ($a && $a['activo']) {
                self::$alumno = $a;
            } else {
                Session::forget('alumno_id');
            }
        }
        return self::$alumno;
    }

    public static function requireAlumno(): void
    {
        $a = self::alumno();
        if (!$a) {
            Response::redirect('/campus/ingresar');
        }
        // Con la contraseña inicial (DNI) solo puede cambiarla o salir.
        $path = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');
        if ($a['debe_cambiar_pass'] && !in_array($path, ['/campus/cambiar-clave', '/campus/salir'], true)) {
            Response::redirect('/campus/cambiar-clave');
        }
    }

    public static function logoutAlumno(): void
    {
        Session::forget('alumno_id');
        self::$alumno = null;
        Session::regenerate();
    }

    // ----------------------------------------------------------- admins

    public static function loginAdmin(array $admin): void
    {
        Session::regenerate();
        Session::set('admin_id', (int) $admin['id']);
        self::$admin = $admin;
    }

    public static function admin(): ?array
    {
        if (self::$admin === null && ($id = Session::get('admin_id'))) {
            $a = (new AdminRepository())->find((int) $id);
            if ($a && $a['activo']) {
                self::$admin = $a;
            } else {
                Session::forget('admin_id');
            }
        }
        return self::$admin;
    }

    public static function requireAdmin(): void
    {
        if (!self::admin()) {
            Response::redirect('/admin/ingresar');
        }
    }

    /** 'admin' puede todo; 'editor' solo contenidos. */
    public static function requireRol(string $rol): void
    {
        self::requireAdmin();
        if (self::$admin['rol'] !== $rol && self::$admin['rol'] !== 'admin') {
            Response::text('No tenés permiso para esto.', 403);
        }
    }

    public static function logoutAdmin(): void
    {
        Session::forget('admin_id');
        self::$admin = null;
        Session::regenerate();
    }

    // ----------------------------------------------------------- contraseñas

    /** Hash para comparar cuando la cuenta no existe (mismo tiempo de respuesta). */
    public static function dummyVerify(string $password): void
    {
        password_verify($password, '$2y$10$ftpDxT3ljmeLtQhvBZRb/.fT6I5x6BUGfa81z2UkhEZauDAoYmV/e');
    }

    /** Devuelve el error, o null si la nueva contraseña es válida. */
    public static function validarNuevaPassword(string $nueva, string $confirmacion, string $dni): ?string
    {
        $min = (require BASE_PATH . '/config/app.php')['auth']['min_password_length'];
        return match (true) {
            $nueva !== $confirmacion   => 'Las contraseñas no coinciden.',
            mb_strlen($nueva) < $min   => "La contraseña tiene que tener al menos $min caracteres.",
            $nueva === $dni            => 'La contraseña no puede ser tu DNI.',
            default                    => null,
        };
    }
}
