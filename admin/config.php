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

// Rutas base
$root = $_SERVER['DOCUMENT_ROOT'] . "/eest3savio";
$url = "//" . $_SERVER['HTTP_HOST'] . "/eest3savio";

// Cargar autoloader y configuración de la aplicación
require_once("{$root}/app/config/require.php");

// Verificar autenticación (excepto en index.php)
$currentScript = basename($_SERVER['SCRIPT_NAME']);
$publicPages = ['index.php']; // Páginas que no requieren autenticación

if (!in_array($currentScript, $publicPages)) {
    if (!isset($_SESSION['admin'])) {
        header('Location: ' . $url . '/admin/');
        exit;
    }
    $idUsuario = $_SESSION['idAdmin'];
}
