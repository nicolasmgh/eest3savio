<?php
declare(strict_types=1);

// Único punto de entrada. El docroot del servidor es public/.

use App\Core\Router;

// Servidor embebido de PHP (php -S): los archivos estáticos se sirven directo.
if (PHP_SAPI === 'cli-server' && is_file(__DIR__ . parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH))) {
    return false;
}

$app = require dirname(__DIR__) . '/app/bootstrap.php';

/** @var Router $router */
$router = require dirname(__DIR__) . '/config/routes.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
