<?php
/**
 * Página para darse de baja del newsletter
 * GET: token
 */

require_once __DIR__ . '/../../../app/config/require.php';

$token = $_GET['token'] ?? '';
$mensaje = '';
$exito = false;

if (!empty($token)) {
    $suscriptorDAL = new SuscriptorDAL();
    $suscriptor = $suscriptorDAL->getSuscriptorByToken($token);
    
    if ($suscriptor) {
        if ($suscriptor->isActivo()) {
            if ($suscriptorDAL->darDeBaja($token)) {
                $mensaje = 'Te has dado de baja exitosamente del newsletter.';
                $exito = true;
            } else {
                $mensaje = 'Ocurrió un error al procesar tu solicitud.';
            }
        } else {
            $mensaje = 'Ya te habías dado de baja anteriormente.';
        }
    } else {
        $mensaje = 'El enlace no es válido o ha expirado.';
    }
} else {
    $mensaje = 'No se proporcionó un token válido.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baja Newsletter - EEST N°3 Eva Perón</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 500px;
        }
        .icon {
            font-size: 60px;
            margin-bottom: 20px;
        }
        .icon.success { color: #27ae60; }
        .icon.error { color: #e74c3c; }
        h1 {
            color: #333;
            margin-bottom: 15px;
        }
        p {
            color: #666;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #5a6fd6;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon <?= $exito ? 'success' : 'error' ?>">
            <?= $exito ? '✓' : '✕' ?>
        </div>
        <h1><?= $exito ? 'Baja exitosa' : 'Error' ?></h1>
        <p><?= htmlspecialchars($mensaje) ?></p>
        <a href="/" class="btn">Volver al inicio</a>
    </div>
</body>
</html>
