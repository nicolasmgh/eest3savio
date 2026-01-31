<?php
require_once __DIR__ . '/../../app/config/require.php';
$url = ""; // DocumentRoot es public/, así que rutas relativas desde raíz

// Asegurar que devuelva código 404
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Página no encontrada</title>
    <link rel="stylesheet" href="/assets/styles/style.css" />
    <link rel="stylesheet" href="/assets/styles/main.css" />
    <link rel="stylesheet" href="/assets/styles/pages/error.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        /* Estilos específicos de esta página 404 con vaca */
        body {
            background: #252525;
            color: #fff;
            overflow: hidden;
        }
        main {
            margin: 150px auto 0 auto !important;
            width: 100%;
            max-width: 1200px;
            padding: 0 20px;
        }
        .top {
            width: 100%;
            text-align: left;
        }
        h1.code, p.code {
            font-size: 60px;
            font-weight: 900;
            margin-bottom: 0;
        }
        h1.message {
            margin-top: -10px;
        }
        p {
            margin-bottom: 20px;
        }
        a {
            color: #fff;
            text-decoration: underline;
        }
        a:hover {
            color: #ccc;
        }
        a:focus {
            outline: 2px solid #fff;
            outline-offset: 2px;
        }
        #vaca {
            position: absolute;
            bottom: 0;
            right: 0;
            max-height: 400px;
        }
        @media (max-width: 768px) {
            #vaca {
                max-height: 200px;
            }
        }
    </style>
</head>
<body>
    <main id="main-content" role="main" aria-labelledby="error-title">
        <div class="top">
            <p class="code" aria-hidden="true">404</p>
            <h1 id="error-title" class="message">¿Hasta acá querías llegar?</h1>
            <p>No hay mucho que ver. Deberías volver.</p>
            <a href="#" onclick="history.back(); return false;" role="button">Volver a la página anterior</a>
            <span class="sr-only"> o </span>
            <a href="/">Ir al inicio</a>
        </div>
    </main>

    <img id="vaca" src="/assets/images/vaca.png" alt="" role="presentation" aria-hidden="true">
</body>
</html>
