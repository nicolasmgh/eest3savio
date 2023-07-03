<?php

// ini_set('session.save_path', './');
ini_set('session.name', 'estandar');
session_start();

require_once('./admin/section/require.php');

if (!isset($_COOKIE['cookies'])) {
?>

    <div id="cartelCookies">
        <div class="max-width">
            <div class="info">
                Nuestro sitio web utiliza cookies. Al navegarlo desde cualquier dispositivo, aceptás la aplicación de la normativa sobre el uso de cookies. Podés encontrar más información en Términos y condiciones.
            </div>
            <div class="btn">
                <button id="cookies">Aceptar cookies</button>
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

    <script>
        const input = document.querySelector('button#cookies');

        document.addEventListener('DOMContentLoaded', () => input.parentElement.parentElement.parentElement.style.visibility = "visible")

        input.addEventListener("click", () => {
            document.cookie = "cookies=aceptadas";
            input.parentElement.parentElement.parentElement.style.filter = "opacity(0)";

            setTimeout(() => {
                input.parentElement.parentElement.parentElement.remove()
            }, 1000);
        });
    </script>

<?php
}

require_once('C:/Apache24/htdocs/eest3savio/page/admin/section/require.php');

if (isset($_SESSION['usuario'])) {
    $idUsuario = $_SESSION['id'];
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <title>Técnica 3</title>
    <!-- Favicons-->
    <link rel="shortcut icon" href="https://eest3savio.netlify.app/img/logo.png">

    <script src="//code.iconify.design/1/1.0.6/iconify.min.js"></script>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Técnica 3</title>

    <link rel="stylesheet" href="styles/style.css" />
    <link rel="stylesheet" href="styles/main.css" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Red+Hat+Display:wght@300;400;800&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="slick/slick-theme.css" />
</head>

<body>
    <header class="headerTransparente">
        <div class="max-width">
            <div class="left">
                <div class="logo">
                    <a href="./index.php"><img src="img/dibujo2.png" alt="" srcset="" /></a>
                </div>
                <nav>
                    <ul>
                        <li>
                            <a href="#">Administración</a>
                            <div class="megamenu">
                                <div class="containerDouble">
                                    <div class="left">
                                        <h6>Inscripciones</h6>
                                        <ul>
                                            <li>
                                                <a href="formulario.php">A la escuela</a>
                                            </li>
                                            <li>
                                                <a href="formulario.php">A previas</a>
                                            </li>
                                            <li>
                                                <a href="formulario.php">A exámenes regulares</a>
                                            </li>
                                            <li>
                                                <a href="formulario.php">Para rendir
                                                    equivalencias</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="right">
                                        <h6>Más</h6>
                                        <ul>
                                            <li>
                                                <a href="informativa.php">Cooperadora</a>
                                            </li>
                                            <li>
                                                <a href="autorizaciones.php">Descarga de autorizaciones</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <a href="#">Escuela</a>
                            <div class="megamenu">
                                <div class="containerDouble">
                                    <div class="left">
                                        <h6>Información</h6>
                                        <ul>
                                            <li>
                                                <a href="informativa.php">Ciclo básico</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">Educación física</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">Contraturnos</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">Diseño curricular</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">Código de
                                                    convivencia</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">Infraestructura</a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="right">
                                        <h6>Carreras</h6>
                                        <ul>
                                            <li>
                                                <a href="informativa.php">Maestro Mayor de
                                                    Obras</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">Técnico en Industria de
                                                    los Alimentos</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">Técnico en
                                                    Informática</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">Técnico en
                                                    programación</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">Técnico
                                                    electromecánico</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li><a href="noticias.php">Noticias</a></li>
                        <li><a href="eventos.php">Eventos</a></li>
                        <li>
                            <a href="#">Más</a>
                            <div class="megamenu">
                                <div class="container">
                                    <div class="alone">
                                        <ul>
                                            <li>
                                                <a href="informativa.php">Preguntas frecuentes</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">¿Quiénes somos?</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">¿Quién fue Eva
                                                    Perón?</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">Donaciones</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">Contacto</a>
                                            </li>
                                            <li>
                                                <a href="informativa.php">Quejas y sugerencias</a>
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

                <svg class="menu" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <title>menu</title>
                    <path fill="505cfd" d="M3,6H21V8H3V6M3,11H21V13H3V11M3,16H21V18H3V16Z" />
                </svg>

                <?php


                if (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'estandar') {
                    $usuarioDAL = new UsuarioDAL();
                    $usuario = $usuarioDAL->getUsuario($idUsuario);
                ?>

                    <ul>
                        <li id="cuenta"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <title>account-circle-outline</title>
                                <path d="M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2M7.07,18.28C7.5,17.38 10.12,16.5 12,16.5C13.88,16.5 16.5,17.38 16.93,18.28C15.57,19.36 13.86,20 12,20C10.14,20 8.43,19.36 7.07,18.28M18.36,16.83C16.93,15.09 13.46,14.5 12,14.5C10.54,14.5 7.07,15.09 5.64,16.83C4.62,15.5 4,13.82 4,12C4,7.59 7.59,4 12,4C16.41,4 20,7.59 20,12C20,13.82 19.38,15.5 18.36,16.83M12,6C10.06,6 8.5,7.56 8.5,9.5C8.5,11.44 10.06,13 12,13C13.94,13 15.5,11.44 15.5,9.5C15.5,7.56 13.94,6 12,6M12,11A1.5,1.5 0 0,1 10.5,9.5A1.5,1.5 0 0,1 12,8A1.5,1.5 0 0,1 13.5,9.5A1.5,1.5 0 0,1 12,11Z" />
                            </svg>
                            <div class="megamenu">
                                <div class="container">
                                    <div class="alone">
                                        <ul>
                                            <li>
                                                <a href="./usuario.php?id=<?= $idUsuario ?>">Mi cuenta</a>
                                            </li>
                                            <li>
                                                <a href="http://">Mis horarios</a>
                                            </li>
                                            <li>
                                                <a href="logout.php">Cerrar sesión</a>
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
                    <a href="public/login/index.php"><button id="iniciarSesion">Iniciar sesión</button></a>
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

        <script>
            const li = document.querySelectorAll('nav>ul>li');

            li.forEach(m => {
                m.addEventListener('mouseover', () => {
                    m.classList.add('sub-menu-open');
                    if (m.children[1]) {
                        const megamenu = m.children[1];
                        megamenu.style.display = 'block';
                        setTimeout(() => {
                            megamenu.style.filter = 'opacity(1)';
                        }, 100)


                    }

                });

                m.addEventListener('mouseleave', () => {
                    if (m.children[1]) {
                        m.classList.remove('sub-menu-open');
                        const megamenu = m.children[1];
                        megamenu.style.filter = 'opacity(0)';

                        setTimeout(() => {
                            megamenu.style.display = 'none';

                        }, 100)

                    }
                })
            })
        </script>

        <?php
        if (isset($_SESSION['usuario']) && $_SESSION['usuario'] == 'estandar') { ?>
            <script>
                const liCuenta = document.querySelector('li#cuenta');

                liCuenta.addEventListener('mouseover', () => {
                    liCuenta.classList.add('sub-menu-open');
                    const megamenu = liCuenta.children[1];

                    megamenu.style.display = 'block';

                    setTimeout(() => {
                        megamenu.style.filter = 'opacity(1)';
                    }, 0)
                    // debugger;
                });

                liCuenta.addEventListener('mouseleave', () => {
                    liCuenta.classList.remove('sub-menu-open');
                    const megamenu = liCuenta.children[1];

                    megamenu.style.filter = 'opacity(0)';

                    setTimeout(() => {
                        megamenu.style.display = 'none';
                    }, 100)
                })
            </script>
        <?php } ?>
    </header>

    <script>
        const header = document.querySelector("header");
        const logo = document.querySelector(".logo a img");
        const menu = document.querySelector('.menu path');

        document.addEventListener("DOMContentLoaded", () => {
            document.addEventListener("scroll", animacionHeader());
        });

        function animacionHeader() {
            const scrollY = window.scrollY;

            if (scrollY > 5) {
                header.classList.remove("headerTransparente");
                header.classList.add("headerClaro");
                logo.src = "img/dibujo2Negro.png"
                menu.style.fill = '#252525'
            } else {
                header.classList.remove("headerClaro");
                header.classList.add("headerTransparente");
                logo.src = "img/dibujo2.png"
                menu.style.fill = '#FFFFFF'
            }
        }
    </script>

    <div class="page-loader">
        <div class="page-loader-inner">
            <div class="spinner">
                <div class="double-bounce1"></div>
                <div class="double-bounce2"></div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {

            const div = document.querySelector('.page-loader');
            setTimeout(() => {
                div.style.opacity = 0;
            }, 450)

            setTimeout(() => {
                div.remove();

            }, 1000)
        });
    </script>