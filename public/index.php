<?php
declare(strict_types=1);

// Único punto de entrada. El docroot del servidor es public/.

use App\Core\Router;

$app = require dirname(__DIR__) . '/app/bootstrap.php';

/** @var Router $router */
$router = require dirname(__DIR__) . '/config/routes.php';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $path);
