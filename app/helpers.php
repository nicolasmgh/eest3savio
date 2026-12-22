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

/** Período vigente de un tipo ('primero', 'cuarto', 'pase') dentro de periodosVigentes(). */
function periodo(array $periodos, string $tipo): ?array
{
    foreach ($periodos as $p) {
        if ($p['tipo'] === $tipo) {
            return $p;
        }
    }
    return null;
}

/**
 * Píldora de estado de un período: amarilla si está abierto ("Abierta hasta el 28/02"),
 * con borde si todavía no ("Abre el 01/02" o "Próximamente").
 * @return array{0: string, 1: bool} texto y si está abierto
 */
function estado_periodo(?array $p, string $abierta = 'Abierta hasta el'): array
{
    if (!$p) {
        return ['Próximamente', false];
    }
    return $p['abierto']
        ? [$abierta . ' ' . fecha($p['cierre'], 'd/m'), true]
        : ['Abre el ' . fecha($p['apertura'], 'd/m'), false];
}

/** Valor publicado de una zona editable o, si no está cargada, el texto del diseño. */
function zona(array $zonas, string $clave, mixed $defecto = null): mixed
{
    $v = $zonas[$clave] ?? null;
    return $v === null || $v === '' || $v === [] ? $defecto : $v;
}

/** Vista previa del panel: ?previa=1 con una sesión del panel abierta muestra los borradores de las páginas. */
function en_previa(): bool
{
    return ($_GET['previa'] ?? '') === '1' && \App\Core\Auth::admin() !== null;
}

/** Primera letra en minúscula, para meter un texto en medio de una oración (sin mbstring). */
function en_oracion(string $texto): string
{
    $acentos = ['Á' => 'á', 'É' => 'é', 'Í' => 'í', 'Ó' => 'ó', 'Ú' => 'ú', 'Ñ' => 'ñ'];
    return preg_replace_callback('/^\p{Lu}/u', static fn (array $m): string => $acentos[$m[0]] ?? strtolower($m[0]), $texto) ?? $texto;
}

/** Cantidad de letras (no de bytes), sin mbstring. */
function largo(string $texto): int
{
    return preg_match_all('/./su', $texto);
}

/** URL de una imagen, o null si es local y el archivo no está en el servidor (así no se ve rota). */
function imagen(?string $url): ?string
{
    if (!$url) {
        return null;
    }
    if (str_starts_with($url, '/') && !str_contains($url, '..') && !is_file(BASE_PATH . '/public' . $url)) {
        return null;
    }
    return $url;
}

/**
 * URL absoluta del sitio (para mails, .ics y enlaces para compartir), a partir de APP_URL.
 * Sin APP_URL, fuera de producción usa el host del pedido; en producción no se confía
 * en el Host (alguien podría falsearlo para que los mails apunten a otro sitio).
 */
function url_sitio(string $ruta = ''): string
{
    $base = rtrim((string) \App\Core\Env::get('APP_URL', ''), '/');
    if ($base === '') {
        if (\App\Core\Env::get('APP_ENV', 'production') === 'production') {
            error_log('Falta APP_URL en el .env: los enlaces de los mails no van a andar.');
            $base = 'https://localhost';
        } else {
            $host = preg_replace('/[^A-Za-z0-9.\-:\[\]]/', '', $_SERVER['HTTP_HOST'] ?? '') ?: 'localhost:8000';
            $base = 'http://' . $host;
        }
    }
    return $base . ($ruta === '' ? '' : '/' . ltrim($ruta, '/'));
}

/** Recorta un texto a $max caracteres (no bytes), sin depender de mbstring. */
function recortar(string $texto, int $max): string
{
    return preg_match('/^.{0,' . $max . '}/su', $texto, $m) ? $m[0] : substr($texto, 0, $max);
}
