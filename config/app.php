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
        // Sin actividad, la sesión vence: Campus y formularios a los 30 min (computadoras
        // compartidas), el panel a las 2 horas.
        'inactividad_minutos'       => 30,
        'inactividad_panel_minutos' => 120,
        'secure' => Env::get('APP_ENV', 'production') === 'production',
    ],

    'auth' => [
        'min_password_length' => 8,
        'max_intentos'        => 5,    // intentos fallidos de login...
        'ventana_minutos'     => 15,   // ...por esta cantidad de minutos
    ],
    // Topes por conexión (IP). En la escuela todos comparten el wifi: estos números son para
    // la escuela entera el mismo día y solo frenan un ataque. El tope de cada persona
    // (alumno, DNI, email, navegador) está en cada controlador y no depende de la red.
    'limites' => [
        'red_login'           => 600,  // ingresos fallidos cada 15 min, sumando todos los usuarios
        'red_formularios'     => 1500, // envíos guardados por formulario...
        'red_ventana_minutos' => 60,   // ...por esta cantidad de minutos
    ],
];
