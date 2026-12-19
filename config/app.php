<?php
declare(strict_types=1);

use App\Core\Env;

return [
    'env'      => Env::get('APP_ENV', 'production'),
    'debug'    => Env::bool('APP_DEBUG', false),
    'url'      => Env::get('APP_URL', ''),
    'timezone' => 'America/Argentina/Buenos_Aires',

    'db' => [
        'host' => Env::get('DB_HOST', '127.0.0.1'),
        'port' => (int) Env::get('DB_PORT', '3306'),
        'name' => Env::get('DB_NAME', 'eest3savio'),
        'user' => Env::get('DB_USER', 'root'),
        'pass' => Env::get('DB_PASS', ''),
    ],

    'session' => [
        'name'   => Env::get('SESSION_NAME', 'eest3_sid'),
        'secure' => Env::get('APP_ENV', 'production') === 'production',
    ],

    'auth' => [
        'min_password_length' => 8,
        'max_intentos'        => 5,    // intentos fallidos de login...
        'ventana_minutos'     => 15,   // ...por esta cantidad de minutos
    ],
];
