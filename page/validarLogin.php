<?php
include("./config/db.php");

$correo = (isset($_POST['correoUsuarioEstandar'])) ? $_POST['correoUsuarioEstandar'] : "";
$password = (isset($_POST['passwordUsuarioEstandar'])) ? $_POST['passwordUsuarioEstandar'] : "";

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
            $nombreUsuario = $_SESSION['correoUsuarioEstandar'];
            session_start();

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

                session_start();

                header('Location: index.php');
            }
        }
    }
    $mensaje = "ERROR: el usuario y/o contraseña es/son incorrecto/s";
    // header('Location: index.php');
}
