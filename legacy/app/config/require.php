<?php

require_once __DIR__ . '/../../vendor/autoload.php';

// Configuración centralizada de rutas
require_once __DIR__ . '/paths.php';

// Incluir helpers que no son clases
require_once __DIR__ . '/../modules/fechaEspanol.php';
require_once __DIR__ . '/../modules/slug.php';
require_once __DIR__ . '/../modules/AuthService.php';
require_once __DIR__ . '/../modules/UploadService.php';
require_once __DIR__ . '/../modules/RateLimiter.php';
require_once __DIR__ . '/../modules/FormValidator.php';
require_once __DIR__ . '/../modules/FormService.php';
