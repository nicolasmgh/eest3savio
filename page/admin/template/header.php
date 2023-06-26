<?php
session_start();
date_default_timezone_set('America/Argentina/Buenos_Aires');

$url = "http://" . $_SERVER['HTTP_HOST'] . "/eest3savio/page";

if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] != 'admin') {
    header('Location: ' . $url . '/admin/index.php');
} else {
    if ($_SESSION['usuario'] == 'admin') {
        $idUsuario = $_SESSION['id'];
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <header>
        <nav>
            <li><a href="<?php echo $url; ?>/admin/section/noticias">noticias</a></li>
            <li><a href="<?php echo $url; ?>/admin/section/categorias">categorias</a></li>
            <li><a href="<?php echo $url; ?>/admin/section/eventos">eventos</a></li>
            <li><a href="<?php echo $url; ?>/admin/section/usuarios">usuarios</a></li>
            <li><a href="<?php echo $url; ?>/admin/section/logout.php">cerrar sesion</a></li>
            <li><a href="<?php echo $url; ?>" target="_blank">abrir sitio web</a></li>
        </nav>
    </header>