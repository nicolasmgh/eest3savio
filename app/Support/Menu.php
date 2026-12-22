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
