<?php
/**
 * Script temporal para debuggear las rutas
 * ELIMINAR DESPUÉS DE USAR
 */
require_once(__DIR__ . '/../app/config/require.php');

echo "<pre style='background:#fff; padding:20px; font-family:monospace;'>";
echo "=== DEBUG PATHS ===\n\n";

echo "ROOT_PATH: " . ROOT_PATH . "\n";
echo "APP_PATH: " . APP_PATH . "\n";
echo "PUBLIC_PATH: " . PUBLIC_PATH . "\n";
echo "ASSETS_PATH: " . ASSETS_PATH . "\n\n";

echo "BASE_URL: " . BASE_URL . "\n";
echo "BASE_URL_RELATIVE: " . BASE_URL_RELATIVE . "\n";
echo "PUBLIC_URL: " . PUBLIC_URL . "\n";
echo "ADMIN_URL: " . ADMIN_URL . "\n";
echo "ASSETS_URL: " . ASSETS_URL . "\n\n";

echo "=== VERIFICACIÓN DE CARPETAS ===\n\n";
$folders = [
    PUBLIC_PATH . '/assets/images/noticias',
    PUBLIC_PATH . '/assets/images/eventos',
    ROOT_PATH . '/assets/images/noticias',
];

foreach ($folders as $folder) {
    $exists = is_dir($folder) ? "✅ EXISTE" : "❌ NO EXISTE";
    echo "$folder\n  $exists\n\n";
}

echo "=== ARCHIVOS EN public/assets/images/noticias ===\n\n";
$publicDir = PUBLIC_PATH . '/assets/images/noticias';
if (is_dir($publicDir)) {
    $files = scandir($publicDir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            echo "  - $file\n";
        }
    }
} else {
    echo "  (carpeta no existe)\n";
}

echo "\n=== ARCHIVOS EN root/assets/images/noticias ===\n\n";
$rootDir = ROOT_PATH . '/assets/images/noticias';
if (is_dir($rootDir)) {
    $files = scandir($rootDir);
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            echo "  - $file\n";
        }
    }
} else {
    echo "  (carpeta no existe)\n";
}

echo "</pre>";
