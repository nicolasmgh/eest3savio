<?php

require_once __DIR__ . '/../../vendor/autoload.php';

// Definimos $root por compatibilidad si algo viejo lo usa, 
// pero idealmente deberíamos eliminarlo.
$root = dirname(__DIR__, 2);

// Incluir helpers que no son clases (como fechaEspanol)
require_once __DIR__ . '/../modules/fechaEspanol.php';
require_once __DIR__ . '/../modules/slug.php';
