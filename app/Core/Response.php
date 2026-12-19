<?php
declare(strict_types=1);

namespace App\Core;

final class Response
{
    public static function redirect(string $to, int $status = 303): never
    {
        header('Location: ' . $to, true, $status);
        exit;
    }

    public static function text(string $body, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: text/plain; charset=utf-8');
        echo $body;
        exit;
    }

    public static function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    /**
     * PLACEHOLDER sin estilo, solo para probar el backend en el navegador.
     * Se reemplaza por las vistas reales cuando cada pantalla tenga su diseño cerrado.
     */
    public static function placeholder(string $title, string $body = '', int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=utf-8');
        $flash = Session::flash('error') ?? Session::flash('ok');
        echo '<!doctype html><meta charset="utf-8"><title>' . e($title) . '</title>'
            . '<p><b>' . e($title) . '</b> (placeholder)</p>'
            . ($flash ? '<p>' . e($flash) . '</p>' : '')
            . $body;
        exit;
    }
}
