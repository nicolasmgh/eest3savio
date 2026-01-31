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

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Admin EEST N°3</title>
    <!-- Estilos del Admin Login -->
    <link rel="stylesheet" href="<?= $url ?>/public/assets/styles/admin/admin-login.css">
</head>

<body id="admin-login">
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