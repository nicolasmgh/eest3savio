<?php
declare(strict_types=1);

namespace App\Support;

use App\Repositories\ContenidoRepository;

/** Arma el menú principal (config/menu.php) con las especialidades de la base. */
final class Menu
{
    /** @param ?array $especialidades si la pantalla ya las tiene, se reusan (evita otra consulta) */
    public static function principal(?array $especialidades = null): array
    {
        $menu = require BASE_PATH . '/config/menu.php';
        $necesita = false;
        foreach ($menu as $item) {
            foreach ($item['columnas'] ?? [] as $col) {
                $necesita = $necesita || $col['links'] === 'especialidades';
            }
        }
        if ($necesita && $especialidades === null) {
            try {
                $especialidades = (new ContenidoRepository())->especialidades();
            } catch (\Throwable $e) {
                error_log('Menú sin especialidades: ' . $e->getMessage());
                $especialidades = [];
            }
        }
        foreach ($menu as $i => $item) {
            if (($item['tarjeta'] ?? null) === 'inscripciones') {
                $menu[$i]['tarjeta'] = self::tarjetaInscripciones(!empty($item['boton']));
            }
            foreach ($item['columnas'] ?? [] as $j => $col) {
                if ($col['links'] === 'especialidades') {
                    $menu[$i]['columnas'][$j]['links'] = array_map(
                        fn ($e) => [$e['nombre'], '/especialidades/' . $e['slug']],
                        $especialidades ?? []
                    );
                } elseif ($col['links'] === 'noticias') {
                    $menu[$i]['columnas'][$j]['links'] = self::noticias();
                }
            }
        }
        return $menu;
    }

    /**
     * Tarjeta navy de Inscripciones con el año y el estado del período que corresponde.
     * En el botón amarillo: "Inscripciones 2027 / Abierta hasta el 20/02"; en Familias:
     * "¿Querés sumarte? / Inscripciones 2027". Con varios períodos abiertos, muestra el
     * cierre más cercano.
     */
    private static function tarjetaInscripciones(bool $estado): array
    {
        static $periodos = null;
        try {
            $periodos ??= (new ContenidoRepository())->periodosParaMenu();
        } catch (\Throwable $e) {
            error_log('Menú sin períodos de inscripción: ' . $e->getMessage());
            $periodos = [];
        }
        $abiertos = array_values(array_filter($periodos, fn ($p) => $p['abierto']));
        $proximo = $abiertos[0] ?? $periodos[0] ?? null;
        $anio = $proximo['ciclo_lectivo'] ?? null;
        $tarjeta = ['url' => '/inscripciones', 'texto' => 'Fechas, requisitos y papeles'];
        if (!$estado) {
            return $tarjeta + ['eyebrow' => '¿Querés sumarte?', 'titulo' => 'Inscripciones' . ($anio ? ' ' . $anio : '')];
        }
        if ($abiertos) {
            $cierre = min(array_column($abiertos, 'cierre'));
            $titulo = 'Abierta hasta el ' . fecha($cierre, 'd/m');
        } elseif ($proximo) {
            $titulo = 'Abre el ' . fecha($proximo['apertura'], 'd/m');
        } else {
            $titulo = 'Todavía sin fechas';
        }
        return $tarjeta + ['eyebrow' => 'Inscripciones' . ($anio ? ' ' . $anio : ''), 'titulo' => $titulo];
    }

    /** Mismos filtros que la lista de Noticias: Todas, Importantes y categorías con notas. */
    private static function noticias(): array
    {
        $links = [['Todas', '/noticias'], ['Importantes', '/noticias?importantes=1#notas']];
        try {
            foreach ((new ContenidoRepository())->categorias() as $c) {
                if ($c['cantidad'] > 0) {
                    $links[] = [$c['nombre'], '/noticias?categoria=' . rawurlencode($c['slug']) . '#notas'];
                }
            }
        } catch (\Throwable $e) {
            error_log('Menú sin categorías de noticias: ' . $e->getMessage());
        }
        return $links;
    }
}
