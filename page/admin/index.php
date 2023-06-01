<?php
session_start();

if ($_POST) {
    if ($_POST['usuario'] == 'admin' && $_POST['password'] == 'admin') {
        $_SESSION['usuario'] = 'ok';
        // $_SESSION['nombreUsuario'] = 'admin';

        header('Location: panel.php');
    } else {
        $mensaje = "ERROR: el usuario y/o contraseña es/son incorrecto/s";
    }
}
?>


<form method="post" enctype="multipart/form-data">
    <input type="text" name="usuario" id="usuario">
    <input type="text" name="password" id="password">
    <input type="submit" name="iniciarSesion" value="Iniciar sesión">
</form>
<?php if (isset($mensaje)) {
    echo $mensaje;
} ?>