<?php
declare(strict_types=1);

namespace App\Core;

use App\Support\ValidationException;

/**
 * Router mínimo: rutas GET/POST con parámetros {nombre} y middlewares por ruta.
 * Middlewares disponibles: 'csrf', 'alumno', 'admin', 'rol:admin'.
 */
final class Router
{
    /** @var array<int, array{method:string, regex:string, handler:array|\Closure, mw:array}> */
    private array $routes = [];

    public function get(string $path, array|\Closure $handler, array $mw = []): void
    {
        $this->add('GET', $path, $handler, $mw);
    }

    public function post(string $path, array|\Closure $handler, array $mw = []): void
    {
        // Todo POST valida CSRF.
        $this->add('POST', $path, $handler, array_merge(['csrf'], $mw));
    }

    private function add(string $method, string $path, array|\Closure $handler, array $mw): void
    {
        $partes = preg_split('#(\{\w+\})#', rtrim($path, '/') ?: '/', -1, PREG_SPLIT_DELIM_CAPTURE);
        $regex = '#^' . implode('', array_map(
            fn ($p) => preg_match('#^\{(\w+)\}$#', $p, $m) ? "(?P<{$m[1]}>[^/]+?)" : preg_quote($p, '#'),
            $partes
        )) . '$#';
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
            try {
                if ($r['handler'] instanceof \Closure) {
                    ($r['handler'])(...$params);
                } else {
                    [$class, $action] = $r['handler'];
                    (new $class())->$action(...$params);
                }
            } catch (ValidationException $e) {
                Response::json(['errores' => $e->errores], 422);
            } catch (\PDOException $e) {
                // 23000: clave duplicada o registro en uso por otra tabla (FK)
                if ($e->getCode() === '23000') {
                    Response::json(['error' => str_contains($e->getMessage(), 'Duplicate')
                        ? 'Ya existe un registro con esos datos.'
                        : 'No se puede: hay otros datos que dependen de este registro.'], 409);
                }
                throw $e;
            }
            return;
        }

        if ($allowed) {
            Response::text('Método no permitido', 405);
        }
        Response::noEncontrado();
    }

    private function runMiddleware(string $mw): void
    {
        switch (true) {
            case $mw === 'csrf':
                // Si el envío supera post_max_size, PHP descarta todo el cuerpo (y con él el token).
                $max = \App\Support\Upload::bytesIni('post_max_size');
                if (!$_POST && !$_FILES && $max > 0 && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $max) {
                    Response::json(['error' => 'El envío supera el máximo del servidor (' . round($max / 1048576) . ' MB).'], 413);
                }
                if (!Csrf::valid($_POST['_csrf'] ?? null)) {
                    // Casi siempre es una página que quedó abierta mucho tiempo (la sesión venció).
                    // Va un token nuevo para que el formulario se pueda volver a mandar sin recargar
                    // y sin perder lo escrito.
                    $msg = 'La página estuvo abierta mucho tiempo sin actividad. Volvé a tocar el botón para mandarlo: lo que escribiste sigue acá.';
                    if (Request::pideJson()) {
                        Response::json(['error' => $msg, 'codigo' => 'sesion_vencida', 'csrf' => Csrf::token()], 419);
                    }
                    // Formularios sin JavaScript (ingresos): vuelve a la misma pantalla con el aviso.
                    $volver = (string) parse_url((string) ($_SERVER['HTTP_REFERER'] ?? ''), PHP_URL_PATH);
                    if (preg_match('#^/[a-z0-9/_-]*$#', $volver)) {
                        Session::flash('error', 'La página venció por inactividad. Probá de nuevo.');
                        Response::redirect($volver);
                    }
                    Response::text('La página venció por inactividad. Volvé atrás, recargá la página y mandalo de nuevo.', 419);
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
