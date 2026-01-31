<?php
// Iniciar sesión solo si no está activa
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.name', 'estandar');
    session_start();
}

// Generar token CSRF si no existe (para formularios como newsletter)
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../config/require.php';
// $url viene de paths.php como BASE_URL_RELATIVE (vacío si document root es public/)
$url = BASE_URL_RELATIVE;

if (!isset($_COOKIE['cookies'])) {
?>

    <div id="cartelCookies" role="dialog" aria-label="Aviso de cookies" aria-describedby="cookies-info">
        <div class="max-width">
            <div class="info" id="cookies-info">
                Nuestro sitio web utiliza cookies. Al navegarlo desde cualquier dispositivo, aceptás la aplicación de la normativa sobre el uso de cookies. Podés encontrar más información en Términos y condiciones.
            </div>
            <div class="btn">
                <button id="cookies" aria-label="Aceptar el uso de cookies">Aceptar cookies</button>
            </div>
        </div>
    </div>

    <style>
        #cartelCookies {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            width: 100vw;
            height: 120px;
            z-index: 3000;
            background: #fff;
            visibility: hidden;
            transition: 1s all;
            display: flex;
            align-items: center;
            box-shadow: 0 -4px 10px #0000003f;
        }

        #cartelCookies>div {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #cartelCookies .info {
            /* width: 50%; */
            margin-right: 20px;
        }

        #cartelCookies .btn {
            width: 40%;
            display: flex;
            justify-content: flex-end;

        }
    </style>

    <script src="<?= $url ?>/assets/js/cookies.js"></script>

<?php
}

if (isset($_SESSION['usuario'])) {
    $idUsuario = $_SESSION['id'];
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <!-- Favicons-->
    <link rel="shortcut icon" href="<?= $url ?>/assets/images/escudo.png">

    <script src="//code.iconify.design/1/1.0.6/iconify.min.js"></script>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>EEST N°3 Eva Perón</title>

    <!-- Estilos base -->
    <link rel="stylesheet" href="<?= $url ?>/assets/styles/style.css" />
    <link rel="stylesheet" href="<?= $url ?>/assets/styles/main.css" />
    
    <!-- Estilos modulares (páginas, componentes, formularios) -->
    <link rel="stylesheet" href="<?= $url ?>/assets/styles/imports.css" />

    <!-- Fuentes -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@300;400;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Librerías -->
    <link rel="stylesheet" type="text/css" href="<?= $url ?>/../app/lib/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?= $url ?>/../app/lib/slick/slick-theme.css" />
</head>

<body>
    
    <header class="headerTransparente" role="banner">
        <div class="max-width">
            <div class="left">
                <div class="logo">
                    <a href="<?= $url ?>/" aria-label="Ir al inicio">
                        <img src="<?= $url ?>/assets/images/dibujo2.png" alt="Logo EEST N°3 Eva Perón" />
                    </a>
                </div>
                <nav role="navigation" aria-label="Navegación principal">
                    <ul>
                        <li>
                            <a href="#" aria-haspopup="true" aria-expanded="false">Administración</a>
                            <div class="megamenu">
                                <div class="containerDouble">
                                    <div class="left">
                                        <h6>Inscripciones</h6>
                                        <ul>
                                            <li>
                                                <a href="<?= $url ?>/form/inscripcion/escuela/">A la escuela</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/form/inscripcion/previas/">A previas</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/form/inscripcion/examenes/">A exámenes regulares</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/form/inscripcion/equivalencias/">Para rendir equivalencias</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="right">
                                        <h6>Más</h6>
                                        <ul>
                                            <li>
                                                <a href="<?= $url ?>/form/cooperadora/">Cooperadora</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/form/autorizaciones/">Autorizaciones</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a href="#" aria-haspopup="true" aria-expanded="false">Escuela</a>
                            <div class="megamenu" role="menu">
                                <div class="containerDouble">
                                    <div class="left">
                                        <h6>Información</h6>
                                        <ul>
                                            <li>
                                                <a href="<?= $url ?>/ciclo-basico/">Ciclo básico</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/educacion-fisica/">Educación física</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/contraturnos/">Contraturnos</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/diseno-curricular/">Diseño curricular</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/codigo-convivencia/">Código de convivencia</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/infraestructura/">Infraestructura</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="right">
                                        <h6>Carreras</h6>
                                        <ul>
                                            <li>
                                                <a href="<?= $url ?>/carreras/mmo/">Maestro Mayor de Obras</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/carreras/alimentos/">Técnico en Industria de los Alimentos</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/carreras/informatica/">Técnico en Informática</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/carreras/programacion/">Técnico en Programación</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/carreras/electromecanica/">Técnico Electromecánico</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li><a href="<?= $url ?>/noticias/">Noticias</a></li>
                        <li><a href="<?= $url ?>/eventos/">Eventos</a></li>
                        <li><a href="<?= $url ?>/contacto/">Contacto</a></li>

                        <li>
                            <a href="#" aria-haspopup="true" aria-expanded="false">Más</a>
                            <div class="megamenu" role="menu">
                                <div class="container">
                                    <div class="alone">
                                        <ul role="none">
                                            <li role="none">
                                                <a href="<?= $url ?>/preguntas-frecuentes/" role="menuitem">Preguntas frecuentes</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/quienes-somos/">¿Quiénes somos?</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/eva-peron/">¿Quién fue Eva Perón?</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/donaciones/">Donaciones</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/contacto/">Contacto</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/quejas-sugerencias/">Quejas y sugerencias</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </nav>
            </div>
            <div class="right">

                <button style="display: none" class="menu-toggle" aria-label="Abrir menú de navegación" aria-expanded="false" aria-controls="main-nav">
                    <svg class="menu" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                        <title>menu</title>
                        <path fill="#000000" d="M3,6H21V8H3V6M3,11H21V13H3V11M3,16H21V18H3V16Z" />
                    </svg>
                </button>


                <style>
                    .right .menu path {
                        fill: #000 !important;
                    }
                </style>

                <?php


                if (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'estandar') {
                    $usuarioDAL = new UsuarioDAL();
                    $usuario = $usuarioDAL->getUsuario($idUsuario);
                ?>

                    <ul>
                        <li id="cuenta">
                            <button aria-label="Mi cuenta" aria-haspopup="true" aria-expanded="false" class="cuenta-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <title>Mi cuenta</title>
                                    <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M7.07,18.28C7.5,17.38 10.12,16.5 12,16.5C13.88,16.5 16.5,17.38 16.93,18.28C15.57,19.36 13.86,20 12,20C10.14,20 8.43,19.36 7.07,18.28M18.36,16.83C16.93,15.09 13.46,14.5 12,14.5C10.54,14.5 7.07,15.09 5.64,16.83C4.62,15.5 4,13.82 4,12C4,7.59 7.59,4 12,4C16.41,4 20,7.59 20,12C20,13.82 19.38,15.5 18.36,16.83M12,6C10.06,6 8.5,7.56 8.5,9.5C8.5,11.44 10.06,13 12,13C13.94,13 15.5,11.44 15.5,9.5C15.5,7.56 13.94,6 12,6M12,11A1.5,1.5 0 0,1 10.5,9.5A1.5,1.5 0 0,1 12,8A1.5,1.5 0 0,1 13.5,9.5A1.5,1.5 0 0,1 12,11Z" />
                                </svg>
                            </button>
                            <div class="megamenu">
                                <div class="container">
                                    <div class="alone">
                                        <ul>
                                            <li>
                                                <a href="<?= $url ?>/user/?id=<?= $idUsuario ?>">Mi perfil</a>
                                            </li>
                                            <li>
                                                <a href="<?= $url ?>/auth/logout.php">Cerrar sesión</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>
                <?php
                } else {
                ?>
                    <a href="<?= $url ?>/auth/"><button id="iniciarSesion">Iniciar sesión</button></a>
                    <style>
                        #iniciarSesion:hover {
                            transition: .3s all;
                            background: #1d2f6f;
                        }
                    </style>
                <?php
                }
                ?>

            </div>
        </div>

        <script src="<?= $url ?>/assets/js/header.js"></script>
    </header>

    <script src="<?= $url ?>/assets/js/headerAnimation.js"></script>

    <div class="page-loader" role="status" aria-live="polite" aria-label="Cargando página">
        <div class="page-loader-inner">
            <div class="spinner" aria-hidden="true">
                <div class="double-bounce1"></div>
                <div class="double-bounce2"></div>
            </div>
            <span class="sr-only">Cargando...</span>
        </div>
    </div>

    <script src="<?= $url ?>/assets/js/pageLoader.js"></script>