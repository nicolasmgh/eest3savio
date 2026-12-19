<?php
declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** URL de un archivo de public/ con versión para invalidar caché. */
function asset(string $ruta): string
{
    $ruta = '/' . ltrim($ruta, '/');
    $archivo = BASE_PATH . '/public' . $ruta;
    return is_file($archivo) ? $ruta . '?v=' . filemtime($archivo) : $ruta;
}

/** Abreviatura de mes en castellano (1-12 → "ene"…"dic"). */
function mes_corto(int $mes): string
{
    return ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'][$mes - 1] ?? '';
}

/** Formatea una fecha de la BD ('Y-m-d' o 'Y-m-d H:i:s') con date(). */
function fecha(?string $valor, string $formato = 'd/m/Y'): string
{
    if (!$valor) {
        return '';
    }
    $t = strtotime($valor);
    return $t === false ? '' : date($formato, $t);
}
