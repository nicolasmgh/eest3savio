<?php
$url = "//" . $_SERVER['HTTP_HOST'] . "/eest3savio/page3";
$root = "{$_SERVER['DOCUMENT_ROOT']}/eest3savio/page3";

require_once("{$root}/admin/components/session.php"); ?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sadsaadsdsa</title>
</head>

<body>
    <header>
        <div class="max-width">
            <div class="left">
                <div class="logo">
                    <a href="<?= $url ?>/public/"><img src="<?= $url ?>/assets/images/dibujo2.png" alt="" srcset="" /></a>
                </div>
            </div>
            <nav>
                <ul>
                    <li><a href="<?= $url; ?>/admin/panel.php">Panel</a></li>
                    <li><a href="#">Noticias</a>
                        <div class="megamenu">
                            <div class="container">
                                <div class="alone">
                                    <ul>
                                        <li>
                                            <a href="<?= $url ?>/admin/sections/noticias/agregarNoticia.php">Agregar</a>
                                        </li>
                                        <li>
                                            <a href="<?= $url ?>/admin/sections/noticias/listaNoticias.php">Lista</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li><a href="#">Categorías</a>
                        <div class="megamenu">
                            <div class="container">
                                <div class="alone">
                                    <ul>
                                        <li>
                                            <a href="<?= $url ?>/admin/sections/categorias/agregarCategoria.php">Agregar</a>
                                        </li>
                                        <li>
                                            <a href="<?= $url ?>/admin/sections/categorias/listaCategorias.php">Lista</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li><a href="#">Eventos</a>
                        <div class="megamenu">
                            <div class="container">
                                <div class="alone">
                                    <ul>
                                        <li>
                                            <a href="<?= $url ?>/admin/sections/eventos/agregarEvento.php">Agregar</a>
                                        </li>
                                        <li>
                                            <a href="<?= $url ?>/admin/sections/eventos/listaEventos.php">Lista</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li><a href="#">Usuarios</a>
                        <div class="megamenu">
                            <div class="container">
                                <div class="alone">
                                    <ul>
                                        <li>
                                            <a href="<?= $url ?>/admin/sections/usuarios/agregarUsuario.php">Agregar</a>
                                        </li>
                                        <li>
                                            <a href="<?= $url ?>/admin/sections/usuarios/listaUsuarios.php">Lista</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li><a href="<?= $url; ?>/public" target="_blank">Abrir web</a></li>
                </ul>
            </nav>
            <div class="right">

                <!--                 <svg class="menu" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" height="40" width="40">
                    <title>menu</title>
                    <path fill="505cfd" d="M3,6H21V8H3V6M3,11H21V13H3V11M3,16H21V18H3V16Z" />
                </svg> -->

                <a href="<?= $url ?>/admin/components/logout.php">Cerrar sesión</a>

            </div>
        </div>
    </header>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Red+Hat+Display:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

        main {
            margin-bottom: 90px;
        }

        .megamenu .container {
            width: auto !important;
        }

        header .right a {
            color: white;
        }

        header a {
            text-decoration: none !important;
        }

        header a:hover {
            text-decoration: none !important;
        }

        #cuenta {
            height: 30px !important;
        }

        #cuenta .megamenu {
            top: 0;
            padding-top: 65px;
        }

        svg {
            filter: invert(1);
        }

        body,
        a {
            font-family: 'Poppins';
            font-size: 13px;
            font-weight: 400 !important;
            color: white;
        }

        .max-width {
            max-width: 1150px;
            margin: auto;
            padding: 0 40px;
        }

        @media (max-width: 1366px) {
            .max-width {
                max-width: 950px;
            }

            section.padding {
                padding: 40px 20px;
            }
        }

        @media (max-width: 1024px) {
            .max-width {
                max-width: calc(768px - 40px);
            }

            section.padding {
                padding: 60px 20px;
            }
        }

        @media (max-width: 768px) {
            .max-width {
                padding: 0 20px;
            }

        }

        ul,
        li {
            margin: 0;
            padding: 0;
            list-style-type: none;
        }

        header {
            height: 70px;
            font-weight: 800;
            position: fixed;
            left: 0;
            top: 0;
            right: 0;
            z-index: 1000;
            background: #252525;
        }

        /*         .menu {
            display: none;
        } */

        header.headerTransparente {
            background: transparent;
            transition: .45s all;
        }

        header.headerClaro {
            background: var(--blanco);
            transition: .45s all;
            box-shadow: 0 4px 10px #0000003f;
        }

        header.headerTransparente {
            color: var(--blanco)
        }

        header.headerClaro a {
            color: var(--negroTexto);
        }

        header .max-width {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            height: 100%;
        }

        header .max-width>.left {
            display: flex;
            flex-direction: row;
            height: 100%;
            align-items: stretch;
        }

        header .logo {
            height: 100%;
            display: flex;
            align-items: center;
        }

        header .logo a {
            display: flex;
            align-items: center;
        }

        header .logo a img {
            height: 45px;
        }

        header nav {
            font-size: 15px;
            width: 100%;
            margin: 0 20px
        }

        header nav>ul {
            display: flex;
            align-items: center;
            /* margin: 0 20px 0 80px; */
            padding: 0;
            list-style-type: none;
            height: 100%;
            justify-content: center;
        }

        header nav>ul>li {
            margin: 0 10px;
            /* width: 100%; */
            height: 100%;
            position: relative;
        }

        header.headerTransparente nav>ul>li>a::after {
            position: absolute;
            background: var(--blanco);
            display: block;
            height: 1px;
            width: 20px;
            bottom: 0px;
            left: 50%;
            margin-left: -10px;
            content: "";
            transition: all 0.3s ease-out;
        }


        header.headerTransparente nav>ul>li>a:hover::after {
            background-color: var(--blanco);
            margin-left: 0;
            width: 100%;
            left: 0;
        }

        header.headerClaro nav>ul>li>a::after {
            position: absolute;
            background: var(--negroFondo);
            display: block;
            height: 1px;
            width: 20px;
            bottom: 0px;
            left: 50%;
            margin-left: -10px;
            content: "";
            transition: all 0.3s ease-out;
        }

        header.headerClaro nav>ul>li>a:hover::after {
            background-color: var(--negroFondo);
            margin-left: 0;
            width: 100%;
            left: 0;
        }


        header nav>ul>li>a {
            color: white;
            text-decoration: none;
            display: flex;
            height: 100%;
            align-items: center;
        }


        header .max-width>.right {
            display: flex;
            width: auto;
            height: 100%;
            justify-content: flex-end;
            align-items: center;
        }

        header button {
            font-size: 12px;
            font-weight: 800;
            padding: 8px 20px;
            border-radius: 10px;
            cursor: pointer;
            /* background: var(--azulOscuro); */
            background: var(--azulOscuro);
            color: var(--blanco);
            border: none;
        }

        header .right ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }

        header #cuenta {
            margin: 0px;
            width: 100%;
            height: 100%;
            position: relative;
            bottom: 0;
        }

        header #cuenta svg {
            cursor: pointer;
            z-index: 10000;
        }

        header nav>ul>li:hover>.megamenu,
        header #cuenta:hover>.megamenu {
            display: block;
            transition: .3s all;
        }

        header .megamenu {
            /* background-color: white; */
            display: none;
            padding-top: 40px;
            filter: opacity(0);
            transition: .3s all;
            position: absolute;
            min-width: 100%;
            min-height: 100%;
            color: #252525;
        }

        header .megamenu .container {
            background-color: white;

        }

        header .megamenu .containerDouble {
            box-shadow: 0 4px 10px #00000035;
            display: flex;
            flex-direction: row;
            border-radius: 4px;
            /* background-color: red; */
            padding: 30px 30px;
        }

        header .megamenu .containerDouble div {
            margin-right: 20px;
        }

        header .megamenu .containerDouble .left,
        header .megamenu .containerDouble .right {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        header .megamenu .container .alone {
            box-shadow: 0 4px 10px #00000035;
            display: flex;
            flex-direction: row;
            border-radius: 4px;
            background-color: var(--blanco);
            padding: 15px 20px;
        }

        header .megamenu .container .alone li {
            padding: 3px 0;
            min-width: 100px;
        }

        header .right .megamenu .container .alone li {
            min-width: 85px;
        }

        header .megamenu h6 {
            font-size: 15px;
            margin-bottom: 5px;
        }

        header .megamenu .containerDouble ul {
            padding: 0 10px;
            list-style: none;
        }

        header .megamenu .container .alone ul {
            padding: 0;
            list-style: none;
        }

        header .megamenu .containerDouble li {
            padding: 2px 0;
            min-width: 160px;
        }

        header .megamenu a {
            color: var(--negroTexto);
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
        }
    </style>

    <script src="<?= $url ?>/admin/features/header.js"></script>