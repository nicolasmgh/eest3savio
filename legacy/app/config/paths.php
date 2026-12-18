<?php
/**
 * Configuración centralizada de rutas del proyecto
 * 
 * Este archivo define todas las constantes de rutas utilizadas
 * en el proyecto, tanto rutas del sistema de archivos como URLs.
 */

// Evitar inclusión múltiple
if (defined('PATHS_LOADED')) {
    return;
}
define('PATHS_LOADED', true);

// ============================================
// RUTAS DEL SISTEMA DE ARCHIVOS
// ============================================

/**
 * Ruta raíz del proyecto en el sistema de archivos
 * Ejemplo: C:\dev\eest3savio o /var/www/eest3savio
 */
define('ROOT_PATH', dirname(__DIR__, 2));

/**
 * Ruta al directorio de la aplicación
 */
define('APP_PATH', ROOT_PATH . '/app');

/**
 * Ruta al directorio público
 */
define('PUBLIC_PATH', ROOT_PATH . '/public');

/**
 * Ruta al directorio de administración (dentro de public)
 */
define('ADMIN_PATH', PUBLIC_PATH . '/admin');

/**
 * Ruta al directorio de assets
 */
define('ASSETS_PATH', PUBLIC_PATH . '/assets');

/**
 * Ruta al directorio de imágenes
 */
define('IMAGES_PATH', ASSETS_PATH . '/images');

/**
 * Ruta al directorio de configuración
 */
define('CONFIG_PATH', APP_PATH . '/config');

// ============================================
// URLS BASE
// ============================================

/**
 * Detecta automáticamente la URL base del proyecto
 * Funciona tanto en desarrollo local como en producción
 */
function getBaseUrl(): string
{
    // Detectar protocolo
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    
    // Obtener host
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    
    // Detectar subdirectorio (si existe)
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    $basePath = '';
    
    // Buscar el directorio base del proyecto en la URL
    if (preg_match('#^(.*/eest3savio)#', $scriptName, $matches)) {
        $basePath = $matches[1];
    }
    
    return "{$protocol}://{$host}{$basePath}";
}

/**
 * Detecta la URL base relativa automáticamente
 */
function getBaseUrlRelative(): string
{
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    
    // Si hay /eest3savio en la ruta, usarlo
    if (preg_match('#^(.*/eest3savio)#', $scriptName, $matches)) {
        return $matches[1];
    }
    
    // Si no, asumir que estamos en el root
    return '';
}

/**
 * URL base del proyecto (con protocolo)
 * Ejemplo: http://localhost/eest3savio o https://eest3savio.edu.ar
 */
define('BASE_URL', getBaseUrl());

/**
 * URL base sin protocolo (para enlaces relativos)
 * Se detecta automáticamente según la configuración del servidor
 */
define('BASE_URL_RELATIVE', getBaseUrlRelative());

/**
 * URL del directorio público
 * Nota: Si el document root de Apache es /public/, PUBLIC_URL = BASE_URL
 * Si el document root es la raíz del proyecto, PUBLIC_URL = BASE_URL . '/public'
 */
define('PUBLIC_URL', BASE_URL);  // Document root es /public/

/**
 * URL del directorio de administración
 */
define('ADMIN_URL', BASE_URL . '/admin');

/**
 * URL del directorio de assets
 */
define('ASSETS_URL', PUBLIC_URL . '/assets');

/**
 * URL del directorio de imágenes
 */
define('IMAGES_URL', ASSETS_URL . '/images');

// ============================================
// VARIABLES LEGACY (para compatibilidad)
// ============================================

// Estas variables se mantienen por compatibilidad con código existente
// En código nuevo, preferir las constantes definidas arriba
$root = ROOT_PATH;
$url = BASE_URL_RELATIVE;
