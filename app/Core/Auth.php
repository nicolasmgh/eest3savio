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
        $alumno = (new AlumnoRepository())->find((int) $alumno['id']) ?? $alumno; // con el hash recién guardado
        Session::regenerate();
        Session::set('alumno_id', (int) $alumno['id']);
        Session::set('alumno_huella', self::huella($alumno['password_hash']));
        self::$alumno = $alumno;
    }

    public static function alumno(): ?array
    {
        if (self::$alumno === null && ($id = Session::get('alumno_id'))) {
            $a = (new AlumnoRepository())->find((int) $id);
            // Si cambió la contraseña (acá, en otra compu o la reseteó el panel), las otras sesiones se cierran.
            if ($a && $a['activo'] && hash_equals(self::huella($a['password_hash']), (string) Session::get('alumno_huella'))) {
                self::$alumno = $a;
            } else {
                Session::forget('alumno_id');
                Session::forget('alumno_huella');
            }
        }
        return self::$alumno;
    }

    /** Marca de la contraseña actual: si cambia, las sesiones abiertas con la anterior dejan de valer. */
    private static function huella(string $hash): string
    {
        return substr(hash('sha256', 'sesion|' . $hash), 0, 32);
    }

    public static function requireAlumno(): void
    {
        $a = self::alumno();
        if (!$a) {
            if (Request::pideJson()) {
                Response::json(['error' => 'Tu sesión se cerró (pasó mucho tiempo sin actividad o cambiaste la contraseña). Volvé a entrar con tu legajo.', 'codigo' => 'sin_sesion'], 401);
            }
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
                self::recordarVolver($_SERVER['REQUEST_URI'] ?? '');
            }
            Response::redirect('/campus/ingresar');
        }
        // Con la contraseña inicial (DNI) solo puede cambiarla o salir.
        $path = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/');
        if ($a['debe_cambiar_pass'] && !in_array($path, ['/campus/cambiar-clave', '/campus/salir'], true)) {
            Response::redirect('/campus/cambiar-clave');
        }
    }

    /** A dónde volver después de ingresar (solo rutas internas del sitio). */
    public static function recordarVolver(string $ruta): void
    {
        $ruta = parse_url($ruta, PHP_URL_PATH) ?: '';
        if (preg_match('#^/[a-z0-9/_-]*$#', $ruta) && !str_starts_with($ruta, '//')) {
            Session::set('volver', $ruta);
        }
    }

    /** Devuelve (y olvida) la ruta guardada, o la que se pasa por defecto. */
    public static function volver(string $defecto = '/campus'): string
    {
        $v = Session::get('volver');
        Session::forget('volver');
        return is_string($v) && $v !== '' ? $v : $defecto;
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
        $admin = (new AdminRepository())->find((int) $admin['id']) ?? $admin;
        Session::regenerate();
        Session::set('admin_id', (int) $admin['id']);
        Session::set('admin_huella', self::huella($admin['password_hash']));
        self::$admin = $admin;
    }

    public static function admin(): ?array
    {
        if (self::$admin === null && ($id = Session::get('admin_id'))) {
            $a = (new AdminRepository())->find((int) $id);
            if ($a && $a['activo'] && hash_equals(self::huella($a['password_hash']), (string) Session::get('admin_huella'))) {
                self::$admin = $a;
            } else {
                Session::forget('admin_id');
                Session::forget('admin_huella');
            }
        }
        return self::$admin;
    }

    public static function requireAdmin(): void
    {
        if (!self::admin()) {
            if (Request::pideJson()) {
                Response::json(['error' => 'Tu sesión del panel se cerró (2 horas sin actividad o cambió la contraseña). Volvé a entrar en otra pestaña y guardá de nuevo.', 'codigo' => 'sin_sesion'], 401);
            }
            Response::redirect('/admin/ingresar');
        }
    }

    public static function requireRol(Rol $rol): void
    {
        self::requireAdmin();
        if (!Rol::from(self::$admin['rol'])->puede($rol)) {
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


    /** Devuelve el error, o null si la nueva contraseña es válida. */
    public static function validarNuevaPassword(string $nueva, string $confirmacion, string $dni): ?string
    {
        $min = (require BASE_PATH . '/config/app.php')['auth']['min_password_length'];
        return match (true) {
            $nueva !== $confirmacion   => 'Las contraseñas no coinciden.',
            preg_match_all("/./su", $nueva) < $min => "La contraseña tiene que tener al menos $min caracteres.",
            !preg_match('/\pL/u', $nueva) || !preg_match('/\d/', $nueva) => 'La contraseña tiene que tener al menos una letra y un número.',
            $nueva === $dni            => 'La contraseña no puede ser tu DNI.',
            default                    => null,
        };
    }
}
