<?php
session_start();

require_once('/Apache24/htdocs/eest3savio/page/admin/section/require.php');

if (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'admin') {
    header('Location: panel.php');
}

$correo = (isset($_POST['correo'])) ? $_POST['correo'] : "";
$password = (isset($_POST['password'])) ? $_POST['password'] : "";
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

if ($accion == 'Iniciar sesión') {
    $dal = new UsuarioDAL();
    $conexion = $dal->conectar();
    $usuario = $dal->getUsuario(['correo' => $correo, 'password' => $password]);

    if (is_object($usuario)) {
        $_SESSION['usuario'] = 'admin';
        $_SESSION['id'] = $usuario->getId();

        header('Location: panel.php');
    }
}
?>

<form method="post" enctype="multipart/form-data">
    <input type="text" name="correo" id="correo">
    <input type="password" name="password" id="password">
    <input type="submit" name="accion" value="Iniciar sesión">
    <input type="hidden" name="error" value="si">

    <?php

    if (isset($usuario) && !is_object($usuario)) {
        echo $usuario;
    }
    ?>

</form>