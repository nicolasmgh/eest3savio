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
     * PLACEHOLDER: mientras no haya vistas, las pantallas devuelven sus datos en JSON.
     * Cuando se cierre el diseño de cada una, el controlador pasa a renderizar la vista con estos mismos datos.
     */
    public static function datos(mixed $data, int $status = 200): never
    {
        self::json($data, $status);
    }

    /** Renderiza una vista de app/Views con su layout. */
    public static function vista(string $vista, array $datos = [], int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=utf-8');
        echo View::render($vista, $datos);
        exit;
    }

    /** 404: página "No encontramos esta página" si la pide un navegador; JSON si no. */
    public static function noEncontrado(string $que = 'No encontrado'): never
    {
        if (self::pideHtml()) {
            try {
                $config = (new \App\Repositories\ContenidoRepository())->config();
            } catch (\Throwable) {
                $config = [];
            }
            self::vista('sitio/404', ['config' => $config], 404);
        }
        self::json(['error' => $que], 404);
    }

    private static function pideHtml(): bool
    {
        return in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)
            && !Request::pideJson();
    }

    public static function archivo(string $contenido, string $tipo, string $nombre): never
    {
        header('Content-Type: ' . $tipo);
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $nombre) . '"');
        echo $contenido;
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
