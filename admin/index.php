<?php

ini_set('session.name', 'admin');
session_start();

require_once($_SERVER['DOCUMENT_ROOT'] . "/eest3savio/page3/app/config/require.php");
$url = "//" . $_SERVER['HTTP_HOST'] . "/eest3savio/page3";

if (isset($_SESSION['admin'])) {
    header("Location: {$url}/admin/panel.php");
}

$correo = (isset($_POST['correo'])) ? $_POST['correo'] : "";
$password = (isset($_POST['password'])) ? $_POST['password'] : "";
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

if ($accion == 'Iniciar sesión') {
    $dal = new UsuarioDAL();
    $conexion = $dal->conectar();
    $usuario = $dal->getUsuario(['correo' => $correo, 'password' => $password]);

    if (is_object($usuario)) {

        // ini_set('session.save_path', './');
        ini_set('session.name', 'admin');
        session_start();

        $_SESSION['admin'] = 'admin';
        $_SESSION['idAdmin'] = $usuario->getId();

        header('Location: panel.php');
    } else {
        $error = $usuario;
    }
}
?>

<style>
    h2 {
        margin-bottom: 20px !important;
    }

    body {
        margin: 0;
        display: flex;
        align-items: center;
        flex-direction: row;
        justify-content: center !important;
        font-family: 'Poppins', sans-serif;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    input {
        margin: 10px 0;
        width: 400px;
        padding: 10px 10px;
        border: 2px solid #f2f2f2;
        border-radius: 8px;
        /* height: ; */
        font-family: 'Poppins', sans-serif !important;
        transition: .3s all;
        outline: none;
    }

    input:focus-visible {
        border: 2px solid black;
    }

    ::placeholder {
        color: #a1a1a1;
    }

    input[type="submit"] {
        border: none;
        background-color: black;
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
        background-color: red;
        font-size: 13px;
        border-radius: 8px;
        margin: 20px 0;
    }

    h2 {
        text-align: center;
        font-family: 'Red Hat Display', sans-serif !important;
        font-weight: 800;
    }
</style>

<head>
    <link rel="stylesheet" href="<?= $url ?>/assets/styles/style.css">

</head>

<body>
    <form method="post" enctype="multipart/form-data">
        <h2>Iniciar Sesión</h2>

        <input placeholder="Correo electrónico" type="text" name="correo" id="correo">
        <input placeholder="Contraseña" type="password" name="password" id="password">


        <?= isset($error) ? "<div class='error'>" . $error . "</div>" : ''; ?>

        <input type="submit" name="accion" value="Iniciar sesión">
        <div style="width: 400px; margin-top: 20px; font-family: 'Poppins'; font-size: 14px">De haber olvidado tus credenciales, contacta al administrador del sitio.</div>


    </form>
</body>