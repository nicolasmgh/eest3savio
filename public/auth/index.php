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
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            flex-direction: row;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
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

        form {
            display: flex;
            flex-direction: column;
        }

        .campo {
            margin: 5px 0;
        }

        input {
            font-family: 'Poppins', sans-serif;
            margin: 5px 0;
            width: 400px;
            padding: 10px 10px;
            border: 2px solid #f2f2f2;
            border-radius: 8px;
            transition: .3s all;
            outline: none;
        }

        input:focus-visible {
            border: 2px solid #070E27;
            outline: 2px solid #3c4073;
            outline-offset: 2px;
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
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: #3c4073;
        }

        input[type="submit"]:focus-visible {
            outline: 2px solid #070E27;
            outline-offset: 2px;
        }

        .error {
            text-align: center;
            padding: 6px 8px;
            color: white;
            background-color: #FF4558;
            font-size: 13px;
            border-radius: 8px;
            margin: 20px 0;
        }

        h1 {
            text-align: center;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .help-text {
            width: 400px;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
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