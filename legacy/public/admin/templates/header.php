<?php
/**
 * Header del panel de administración
 * La configuración ($url, $root, $idUsuario) se carga desde config.php
 * 
 * Nota: El document root de Apache es /public/, así que las URLs
 * son relativas a esa carpeta (sin /public/ en la ruta)
 */
$adminUrl = $url . '/admin';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - EEST N°3 Eva Perón</title>
    
    <!-- Estilos del Admin -->
    <link rel="stylesheet" href="<?= $url ?>/assets/styles/admin-imports.css" />
</head>

<body class="admin-body">
    <header class="admin-header" role="banner">
        <div class="max-width">
            <div class="left">
                <div class="logo">
                    <a href="<?= $url ?>/" aria-label="Ir al sitio público">
                        <img src="<?= $url ?>/assets/images/escudo.png" alt="Logo EEST N°3 Eva Perón" />
                    </a>
                </div>
            </div>
            <nav role="navigation" aria-label="Menú de administración">
                <ul>
                    <li><a href="<?= $adminUrl ?>/panel.php">Panel</a></li>
                    <li>
                        <a href="#" aria-haspopup="true" aria-expanded="false">Noticias</a>
                        <div class="megamenu" role="menu" aria-label="Submenú Noticias">
                            <div class="container">
                                <div class="alone">
                                    <ul>
                                        <li role="menuitem">
                                            <a href="<?= $adminUrl ?>/sections/noticias/agregarNoticia.php">Agregar</a>
                                        </li>
                                        <li role="menuitem">
                                            <a href="<?= $adminUrl ?>/sections/noticias/listaNoticias.php">Lista</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a href="#" aria-haspopup="true" aria-expanded="false">Categorías</a>
                        <div class="megamenu" role="menu" aria-label="Submenú Categorías">
                            <div class="container">
                                <div class="alone">
                                    <ul>
                                        <li role="menuitem">
                                            <a href="<?= $adminUrl ?>/sections/categorias/agregarCategoria.php">Agregar</a>
                                        </li>
                                        <li role="menuitem">
                                            <a href="<?= $adminUrl ?>/sections/categorias/listaCategorias.php">Lista</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a href="#" aria-haspopup="true" aria-expanded="false">Eventos</a>
                        <div class="megamenu" role="menu" aria-label="Submenú Eventos">
                            <div class="container">
                                <div class="alone">
                                    <ul>
                                        <li role="menuitem">
                                            <a href="<?= $adminUrl ?>/sections/eventos/agregarEvento.php">Agregar</a>
                                        </li>
                                        <li role="menuitem">
                                            <a href="<?= $adminUrl ?>/sections/eventos/listaEventos.php">Lista</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a href="#" aria-haspopup="true" aria-expanded="false">Usuarios</a>
                        <div class="megamenu" role="menu" aria-label="Submenú Usuarios">
                            <div class="container">
                                <div class="alone">
                                    <ul>
                                        <li role="menuitem">
                                            <a href="<?= $adminUrl ?>/sections/usuarios/agregarUsuario.php">Agregar</a>
                                        </li>
                                        <li role="menuitem">
                                            <a href="<?= $adminUrl ?>/sections/usuarios/listaUsuarios.php">Lista</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li>
                        <a href="<?= $adminUrl ?>/sections/newsletter/listaSuscriptores.php">Newsletter</a>
                    </li>
                    <li><a href="<?= $url ?>/" target="_blank" rel="noopener">Abrir web <span class="sr-only">(abre en nueva pestaña)</span></a></li>
                </ul>
            </nav>
            <div class="right">
                <a href="<?= $adminUrl ?>/components/logout.php" aria-label="Cerrar sesión del panel de administración">Cerrar sesión</a>
            </div>
        </div>
    </header>

    <!-- Estilos movidos a /public/assets/styles/admin/ -->

    <script src="<?= $adminUrl ?>/features/header.js"></script>