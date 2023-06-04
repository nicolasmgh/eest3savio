<?php
session_start();

if (!isset($_SESSION['usuarioAdmin'])) {
    header('Location: ../index.php');
} else {

    if ($_SESSION['usuarioAdmin'] == "ok") {
        $nombreUsuario = $_SESSION['correo'];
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

    <?php $url = "http://" . $_SERVER['HTTP_HOST'] . "/eest3savio/page"; ?>

    <header>
        <nav>
            <li><a href="<?php echo $url; ?>/admin/section/noticias.php">noticias</a></li>
            <li><a href="<?php echo $url; ?>/admin/section/eventos.php">eventos</a></li>
            <li><a href="<?php echo $url; ?>/admin/section/usuarios.php">usuarios</a></li>
            <li><a href="<?php echo $url; ?>/admin/section/logout.php">cerrar sesion</a></li>
            <li><a href="<?php echo $url; ?>" target="_blank">abrir sitio web</a></li>
        </nav>
    </header>