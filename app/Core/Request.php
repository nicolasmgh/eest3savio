<?php
declare(strict_types=1);

namespace App\Core;

/** Acceso cómodo a la entrada del request. */
final class Request
{
    public static function str(string $key, string $default = ''): string
    {
        $v = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($v) ? trim($v) : $default;
    }

    /** El cliente pide JSON (Accept o ?formato=json) en vez de la pantalla. */
    public static function pideJson(): bool
    {
        return str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') || ($_GET['formato'] ?? '') === 'json';
    }

    public static function query(string $key, string $default = ''): string
    {
        $v = $_GET[$key] ?? $default;
        return is_string($v) ? trim($v) : $default;
    }

    public static function int(string $key, int $default = 0): int
    {
        $v = filter_var($_GET[$key] ?? $_POST[$key] ?? null, FILTER_VALIDATE_INT);
        return $v === false || $v === null ? $default : $v;
    }

    /** Página actual para listados (>= 1). */
    public static function pagina(): int
    {
        return max(1, self::int('pagina', 1));
    }

    public static function file(string $key): ?array
    {
        $f = $_FILES[$key] ?? null;
        return is_array($f) && ($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE ? $f : null;
    }

    public static function ip(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? 'cli';
    }

    public static function path(): string
    {
        return rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/') ?: '/';
    }
}
