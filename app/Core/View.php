<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Vistas en PHP plano (app/Views). Una vista puede definir $titulo, $css (lista de
 * hojas extra), $js (lista de scripts), $navSobre (nav transparente sobre el hero), $cierre (false = footer sin la franja "¿Dudas?") y $layout (por defecto 'sitio'; false = sin layout).
 * Todo texto dinámico se escapa con e().
 */
final class View
{
    private const array META = ['titulo', 'css', 'js', 'layout', 'navSobre', 'cierre', 'panel'];

    public static function render(string $vista, array $datos = []): string
    {
        [$html, $vars] = self::incluir($vista, $datos);
        $meta = array_intersect_key($vars, array_flip(self::META));
        $layout = $meta['layout'] ?? 'sitio';
        if ($layout === false) {
            return $html;
        }
        return self::incluir('layouts/' . $layout, ['contenido' => $html] + $meta + $datos)[0];
    }

    /** Partial de app/Views/partials. */
    public static function partial(string $nombre, array $datos = []): string
    {
        return self::incluir('partials/' . $nombre, $datos)[0];
    }

    /** @return array{0:string, 1:array} HTML y variables que dejó definidas la vista. */
    private static function incluir(string $vista, array $datos): array
    {
        $ruta = BASE_PATH . '/app/Views/' . $vista . '.php';
        if (!is_file($ruta)) {
            throw new \RuntimeException("Vista inexistente: $vista");
        }
        return (static function (string $__ruta, array $__datos): array {
            extract($__datos, EXTR_SKIP);
            ob_start();
            try {
                require $__ruta;
            } catch (\Throwable $__e) {
                ob_end_clean();
                throw $__e;
            }
            return [ob_get_clean(), get_defined_vars()];
        })($ruta, $datos);
    }
}
