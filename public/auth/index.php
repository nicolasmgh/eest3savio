<?php

require_once('../../app/config/require.php');

if (isset($_SESSION['usuario'])) {
    header('Location: ../../index.php');
}

$correo = (isset($_POST['correo'])) ? $_POST['correo'] : "";
$password = (isset($_POST['password'])) ? $_POST['password'] : "";
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$error = '';

if ($accion == 'Iniciar sesión') {
    $dal = new UsuarioDAL();
    $conexion = $dal->conectar();
    $usuario = $dal->getUsuario(['correo' => $correo, 'password' => $password, 'tipoUsuario' => 'estandar']);

    if (is_object($usuario)) {
        ini_set('session.name', 'estandar');
        session_start();

        $_SESSION['usuario'] = 'estandar';
        $_SESSION['id'] = $usuario->getId();

        header('Location: ../');
    } else {
        $error = "El usuario y/o contraseña es/son incorrecto/s";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - EEST N°3</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@300;400;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Estilos de autenticación -->
    <link rel="stylesheet" href="../assets/styles/pages/auth.css">
</head>
<body class="auth-page">
    <main id="main-content">
        <form method="post" aria-labelledby="form-title" novalidate>
            <h1 id="form-title">Iniciar Sesión</h1>
            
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

            <?php if ($error !== ''): ?>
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