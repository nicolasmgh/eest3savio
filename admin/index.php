<?php
require_once(__DIR__ . '/config.php');

if (isset($_SESSION['admin'])) {
    header("Location: {$url}/admin/panel.php");
    exit;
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
        min-height: 100vh;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    input {
        margin: 10px 0;
        width: 400px;
        padding: 10px 10px;
        border: 2px solid #f2f2f2;
        border-radius: 8px;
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

    .help-text {
        width: 400px;
        margin-top: 20px;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        color: #666;
    }

    h2 {
        text-align: center;
        font-family: 'Red Hat Display', sans-serif !important;
        font-weight: 800;
    }

    a:focus-visible,
    input:focus-visible {
        outline: 3px solid #3c4073;
        outline-offset: 2px;
    }
</style>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Admin EEST N°3</title>
    <link rel="stylesheet" href="<?= $url ?>/assets/styles/style.css">
</head>

<body>
    <main id="main-content">
        <form method="post" enctype="multipart/form-data" aria-labelledby="form-title" novalidate>
            <h2 id="form-title">Iniciar Sesión</h2>

            <div class="campo">
                <label for="correo" class="sr-only">Correo electrónico</label>
                <input placeholder="Correo electrónico" 
                       type="email" 
                       name="correo" 
                       id="correo" 
                       autocomplete="email"
                       required
                       aria-required="true">
            </div>
            
            <div class="campo">
                <label for="password" class="sr-only">Contraseña</label>
                <input placeholder="Contraseña" 
                       type="password" 
                       name="password" 
                       id="password"
                       autocomplete="current-password"
                       required
                       aria-required="true">
            </div>

            <?php if (isset($error)): ?>
                <div class="error" role="alert" aria-live="assertive">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <input type="submit" name="accion" value="Iniciar sesión">
            
            <p class="help-text">
                De haber olvidado tus credenciales, contacta al administrador del sitio.
            </p>
        </form>
    </main>
</body>
</html>