<?php

// ini_set('session.save_path', './');
ini_set('session.name', 'admin');
session_start();

date_default_timezone_set('America/Argentina/Buenos_Aires');

require_once($_SERVER['DOCUMENT_ROOT'] . "/eest3savio/page3/app/config/require.php");
$url = "//" . $_SERVER['HTTP_HOST'] . "/eest3savio/page3";

if (!isset($_SESSION['admin'])) {
    header('Location: ' . $url . '/admin');
} else {
    $idUsuario = $_SESSION['idAdmin'];
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sadsaadsdsa</title>

    <link rel="stylesheet" href="<?= $url ?>/assets/styles/style.css">
</head>

<body>
    <header>
        <nav>
            <li><a href="<?= $url; ?>/admin/panel.php">panel</a></li>
            <li><a href="<?= $url; ?>/admin/sections/noticias">noticias</a></li>
            <li><a href="<?= $url; ?>/admin/sections/categorias">categorias</a></li>
            <li><a href="<?= $url; ?>/admin/sections/eventos">eventos</a></li>
            <li><a href="<?= $url; ?>/admin/sections/usuarios">usuarios</a></li>
            <li><a href="<?= $url; ?>/admin/components/logout.php">cerrar sesión</a></li>
            <li><a href="<?= $url; ?>/public" target="_blank">abrir sitio web</a></li>
        </nav>
    </header>