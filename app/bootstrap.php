<?php
declare(strict_types=1);

use App\Core\Env;
use App\Core\Session;

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/vendor/autoload.php';

Env::load(BASE_PATH . '/.env');

$config = require BASE_PATH . '/config/app.php';

date_default_timezone_set($config['timezone']);

error_reporting(E_ALL);
ini_set('display_errors', $config['debug'] ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', BASE_PATH . '/storage/logs/php-error.log');

// Error 500: a un navegador que pide una página le mostramos "Algo falló de nuestro lado"
// (app/Views/errores/500.php, sin base ni menú); a los pedidos por fetch o JSON, texto corto.
$error500 = function (string $detalle) use ($config): void {
    $pagina = in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)
        && !str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    if (!headers_sent()) {
        http_response_code(500);
        header('Content-Type: ' . ($pagina ? 'text/html' : 'text/plain') . '; charset=utf-8');
    }
    if (!$pagina) {
        echo $config['debug'] ? $detalle : 'Error interno.';
        return;
    }
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    $detalle = $config['debug'] ? $detalle : null;
    require BASE_PATH . '/app/Views/errores/500.php';
};

set_exception_handler(function (Throwable $e) use ($error500): void {
    error_log((string) $e);
    $error500((string) $e);
});

// Errores fatales (memoria, sintaxis en un include): no pasan por el manejador de excepciones.
register_shutdown_function(function () use ($error500): void {
    $e = error_get_last();
    if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true) && !headers_sent()) {
        $error500("{$e['message']} en {$e['file']}:{$e['line']}");
    }
});

Session::start($config['session']);

return $config;
