<?php
/**
 * Configuración central del panel de administración
 * 
 * Este archivo define las constantes y variables globales necesarias
 * para el funcionamiento del panel de administración.
 */

// Configuración de sesión
ini_set('session.name', 'admin');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Zona horaria
date_default_timezone_set('America/Argentina/Buenos_Aires');

// Cargar autoloader y configuración de la aplicación (incluye paths.php)
require_once(__DIR__ . '/../../app/config/require.php');

// Variables legacy para compatibilidad (las constantes están en paths.php)
$root = ROOT_PATH;
$url = BASE_URL_RELATIVE;

// Generar token CSRF para formularios del admin
$csrf_token = AuthService::generateCsrfToken();

// Verificar autenticación (excepto en index.php)
$currentScript = basename($_SERVER['SCRIPT_NAME']);
$publicPages = ['index.php']; // Páginas que no requieren autenticación

if (!in_array($currentScript, $publicPages)) {
    if (!isset($_SESSION['admin'])) {
        header('Location: ' . $url . '/public/admin/');
        exit;
    }
    $idUsuario = $_SESSION['idAdmin'];
}
