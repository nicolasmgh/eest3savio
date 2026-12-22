<?php
declare(strict_types=1);

namespace App\Core;

final class Session
{
    /** Si en este pedido se descartó una sesión vencida por inactividad. */
    private static bool $vencio = false;

    public static function start(array $cfg): void
    {
        if (session_status() === PHP_SESSION_ACTIVE || PHP_SAPI === 'cli') {
            return;
        }
        $panel = (int) ($cfg['inactividad_panel_minutos'] ?? 120) * 60;
        $resto = (int) ($cfg['inactividad_minutos'] ?? 30) * 60;
        ini_set('session.use_strict_mode', '1');
        // Que PHP no borre el archivo de la sesión antes del vencimiento del panel
        // (en hostings con limpieza por cron hace falta lo mismo en public/.user.ini).
        ini_set('session.gc_maxlifetime', (string) max($panel, $resto));
        session_name($cfg['name']);
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => $cfg['secure'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
        self::vencer($panel, $resto);
    }

    /**
     * Vencimiento por inactividad: pasado $resto se pierde todo (Campus, formularios,
     * comprobantes) salvo la sesión del panel, que dura hasta $panel.
     */
    private static function vencer(int $panel, int $resto): void
    {
        $ultimo = (int) ($_SESSION['_ultimo'] ?? 0);
        $inactivo = $ultimo ? time() - $ultimo : 0;
        if ($ultimo && $inactivo > $resto) {
            $guardar = $inactivo <= $panel && isset($_SESSION['admin_id'])
                ? array_intersect_key($_SESSION, array_flip(['admin_id', 'admin_huella', '_csrf']))
                : [];
            $_SESSION = $guardar;
            self::$vencio = true;
            session_regenerate_id(true);
        }
        $_SESSION['_ultimo'] = time();
    }

    public static function vencio(): bool
    {
        return self::$vencio;
    }

    /** Nuevo id de sesión (después de login/logout, evita fijación de sesión). */
    public static function regenerate(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    /** Mensaje de una sola lectura. */
    public static function flash(string $key, ?string $value = null): ?string
    {
        if ($value !== null) {
            $_SESSION['_flash'][$key] = $value;
            return null;
        }
        $msg = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $msg;
    }
}
