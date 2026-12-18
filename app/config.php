<?php
// Configuración básica del sitio. Más adelante sale de la tabla `config`.
const SITIO_NOMBRE = 'EEST Nº 3 Eva Perón';

/** Ruta absoluta a un asset dentro de public/, con versión para evitar caché vieja. */
function asset(string $ruta): string
{
    $archivo = __DIR__ . '/../public/' . $ruta;
    $v = is_file($archivo) ? filemtime($archivo) : 0;
    return '/' . $ruta . ($v ? '?v=' . $v : '');
}

/** Escapa texto para HTML. */
function e(?string $texto): string
{
    return htmlspecialchars($texto ?? '', ENT_QUOTES, 'UTF-8');
}
