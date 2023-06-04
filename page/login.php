<?php
session_start();
include("./admin/config/db.php");

if (isset($_SESSION['usuarioEstandar']) || isset($_SESSION['usuarioAdmin'])) {
    header('Location: index.php');
}

?>

<?php

$correo = (isset($_POST['correo'])) ? $_POST['correo'] : "";
$password = (isset($_POST['password'])) ? $_POST['password'] : "";

$sentencia = $conexion->prepare("SELECT correo, password FROM usuarios WHERE correo=:correo AND password=:password AND tipoCuenta <> 'Administrador' AND tipoCuenta <> 'Admin Supremo'");
$sentencia->bindParam(":correo", $correo);
$sentencia->bindParam(":password", $password);
$sentencia->execute();

$usuario = $sentencia->fetchAll();

if (count($usuario) !== 0) {
    $usuario = $usuario[0];
    if ($_POST) {
        if ($_POST['correo'] == $usuario['correo'] && $_POST['password'] == $usuario['password']) {
            session_start();
            $_SESSION['usuarioEstandar'] = 'ok';
            $_SESSION['correoUsuarioEstandar'] = $_POST['correo'];

            header('Location: index.php');
        }
    }
} else {

    $sentencia = $conexion->prepare("SELECT correo, password FROM usuarios WHERE correo=:correo AND password=:password AND tipoCuenta <> 'Estandar'");
    $sentencia->bindParam(":correo", $correo);
    $sentencia->bindParam(":password", $password);
    $sentencia->execute();

    $usuario = $sentencia->fetchAll();

    if (count($usuario) !== 0) {
        $usuario = $usuario[0];
        if ($_POST) {
            if ($_POST['correo'] == $usuario['correo'] && $_POST['password'] == $usuario['password']) {
                session_start();

                $_SESSION['usuarioAdmin'] = 'ok';
                $_SESSION['correo'] = $_POST['correo'];


                header('Location: index.php');
            }
        }
    }
?>

    <form method="post" enctype="multipart/form-data">
        <input type="text" name="correo" id="correo">
        <input type="password" name="password" id="password">
        <input type="submit" name="iniciarSesion" value="Iniciar sesión">
        <input type="hidden" name="error" value="si">

    <?php
    $mensaje = "ERROR: el usuario y/o contraseña es/son incorrecto/s";

    if (isset($_POST['error'])) {
        echo $mensaje;
    }
} ?>

    </form>