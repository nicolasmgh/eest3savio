<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Router mínimo: rutas GET/POST con parámetros {nombre} y middlewares por ruta.
 * Middlewares disponibles: 'csrf', 'alumno', 'admin', 'rol:admin'.
 */
final class Router
{
    /** @var array<int, array{method:string, regex:string, handler:array, mw:array}> */
    private array $routes = [];

    public function get(string $path, array $handler, array $mw = []): void
    {
        $this->add('GET', $path, $handler, $mw);
    }

    public function post(string $path, array $handler, array $mw = []): void
    {
        // Todo POST valida CSRF.
        $this->add('POST', $path, $handler, array_merge(['csrf'], $mw));
    }

    private function add(string $method, string $path, array $handler, array $mw): void
    {
        $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', rtrim($path, '/') ?: '/') . '$#';
        $this->routes[] = ['method' => $method, 'regex' => $regex, 'handler' => $handler, 'mw' => $mw];
    }

    public function dispatch(string $method, string $path): void
    {
        $path = rtrim($path, '/') ?: '/';
        $method = strtoupper($method) === 'HEAD' ? 'GET' : strtoupper($method);
        $allowed = false;

        foreach ($this->routes as $r) {
            if (!preg_match($r['regex'], $path, $m)) {
                continue;
            }
            if ($r['method'] !== $method) {
                $allowed = true;
                continue;
            }
            foreach ($r['mw'] as $mw) {
                $this->runMiddleware($mw);
            }
            $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
            [$class, $action] = $r['handler'];
            (new $class())->$action(...$params);
            return;
        }

        Response::text($allowed ? 'Método no permitido' : 'No encontrado', $allowed ? 405 : 404);
    }

    private function runMiddleware(string $mw): void
    {
        switch (true) {
            case $mw === 'csrf':
                if (!Csrf::valid($_POST['_csrf'] ?? null)) {
                    Response::text('Token CSRF inválido. Recargá la página.', 419);
                }
                break;
            case $mw === 'alumno':
                Auth::requireAlumno();
                break;
            case $mw === 'admin':
                Auth::requireAdmin();
                break;
            case str_starts_with($mw, 'rol:'):
                Auth::requireRol(Rol::from(substr($mw, 4)));
                break;
            default:
                throw new \LogicException("Middleware desconocido: $mw");
        }
    }
}
