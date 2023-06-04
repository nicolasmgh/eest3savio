<?php
include("./config/db.php");

$correo = (isset($_POST['correo'])) ? $_POST['correo'] : "";
$password = (isset($_POST['password'])) ? $_POST['password'] : "";

$sentencia = $conexion->prepare("SELECT correo, password FROM usuarios WHERE correo=:correo AND password=:password");
$sentencia->bindParam(":correo", $correo);
$sentencia->bindParam(":password", $password);
$sentencia->execute();

$usuario = $sentencia->fetchAll();

echo (count($usuario));

if (count($usuario) !== 0) {
    $usuario = $usuario[0];
    if ($_POST) {
        if ($_POST['correo'] == $usuario['correo'] && $_POST['password'] == $usuario['password']) {
            session_start();
            $_SESSION['usuario'] = 'ok';
            $nombreUsuario = $_SESSION['correo'];
            header('Location: panel.php');
        }
    }
} else {
    $mensaje = "ERROR: el usuario y/o contraseña es/son incorrecto/s";
    // header('Location: index.php');
}
