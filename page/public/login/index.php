<?php

require_once('../../classes/DAL/UsuarioDAL.php');

if (isset($_SESSION['usuario'])) {
    header('Location: ../../index.php');
}

?>

<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@300;400;800&display=swap" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700;800;900&display=swap" rel="stylesheet">

<?php

$correo = (isset($_POST['correo'])) ? $_POST['correo'] : "";
$password = (isset($_POST['password'])) ? $_POST['password'] : "";

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$error = '';

if ($accion == 'Iniciar sesión') {
    $dal = new UsuarioDAL();
    $conexion = $dal->conectar();
    $usuario = $dal->getUsuario(['correo' => $correo, 'password' => $password, 'tipoUsuario' => 'estandar']);

    if (is_object($usuario)) {
        // ini_set('session.save_path', './');
        ini_set('session.name', 'estandar');
        session_start();

        $_SESSION['usuario'] = 'estandar';
        $_SESSION['id'] = $usuario->getId();

        header('Location: ../../index.php');
    } else {
        $error = "ERROR: el usuario y/o contraseña es/son incorrecto/s";
    }
}


?>

<style>
    body {
        margin: 0;
        display: flex;
        align-items: center;
        flex-direction: row;
        justify-content: center;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    input {
        font-family: 'Poppins';
        margin: 10px 0;
        width: 400px;
        padding: 10px 10px;
        border: 2px solid #f2f2f2;
        border-radius: 8px;
        /* height: ; */
        transition: .3s all;
        outline: none;
    }

    input:focus-visible {
        border: 2px solid #070E27;
    }

    ::placeholder {
        color: #a1a1a1;
    }

    input[type="submit"] {
        border: none;
        background-color: #5b61ab;
        color: white;
        cursor: pointer;
        transition: .3s all;
    }

    input[type="submit"]:hover {
        background-color: #3c4073;
        transition: .3s all;

    }

    .error {
        text-align: center;
        padding: 6px 8px;
        color: white;
        background-color: #FF4558;
        font-family: "Poppins";
        font-size: 13px;
        border-radius: 8px;
        margin: 20px 0;
    }

    h2 {
        font-family: "Poppins";
        text-align: center;
    }
</style>

<form method="post" action="index.php">
    <h2>Iniciar Sesión</h2>
    <input placeholder="Correo electrónico" type="text" name="correo" id="correo">
    <input placeholder="Contraseña" type="password" name="password" id="password">


    <?php
    if ($error != '') {
        echo "<div class='error'>" . $error . "</div>";
    } ?>

    <input type="submit" name="accion" value="Iniciar sesión">
    <div style="width: 400px; margin-top: 20px; font-family: 'Poppins'; font-size: 14px">De haber olvidado tus credenciales, contacta al administrador del sitio.</div>

</form>