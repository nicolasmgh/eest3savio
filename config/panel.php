<?php
declare(strict_types=1);

/*
 * Datos extra de las vistas del panel (app/Views/admin). Clave: "{recurso}" para el listado
 * y "{recurso}-ficha" para ver / nueva. Cada función recibe los datos que arma RecursoController
 * (res o fila) y devuelve variables extra para la vista.
 */

use App\Core\Database;

$consulta = function (string $sql, array $params = []): array {
    $st = Database::pdo()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
};

// Agenda: próximos (desde hoy, en orden) o pasados (?pasados=1, del más reciente)
$agenda = function () use ($consulta): array {
    $pasados = ($_GET['pasados'] ?? '') === '1';
    return [
        'pasados' => $pasados,
        'lista' => $pasados
            ? $consulta('SELECT * FROM evento WHERE COALESCE(fin, inicio) < CURDATE() ORDER BY inicio DESC LIMIT 100')
            : $consulta('SELECT * FROM evento WHERE COALESCE(fin, inicio) >= CURDATE() ORDER BY inicio LIMIT 200'),
        'albumes' => $consulta('SELECT id, titulo FROM album ORDER BY fecha DESC'),
    ];
};

$categoriasGaleria = fn (): array => array_column(
    $consulta("SELECT DISTINCT categoria FROM album WHERE categoria IS NOT NULL AND categoria <> '' ORDER BY categoria"),
    'categoria'
);

$archivos = fn (): array => [
    'grupos' => array_column($consulta('SELECT id, nombre FROM archivo_grupo ORDER BY orden, nombre'), 'nombre', 'id'),
    'tipos' => ['formulario' => 'Formularios', 'anexo' => 'Anexos', 'horario' => 'Horarios', 'curricular' => 'Diseños curriculares', 'convivencia' => 'Convivencia'],
];

return [
    'archivos' => $archivos,
    'archivos-ficha' => $archivos,
    'albumes' => function (array $d) use ($consulta, $categoriasGaleria): array {
        $ids = array_map('intval', array_column($d['res']['items'], 'id'));
        $media = [];
        if ($ids) {
            $marcas = implode(',', array_fill(0, count($ids), '?'));
            foreach ($consulta(
                "SELECT album_id,
                        SUM(tipo = 'foto') AS fotos, SUM(tipo = 'video') AS videos,
                        (SELECT url FROM media p WHERE p.album_id = m.album_id AND p.tipo = 'foto' ORDER BY p.orden, p.id LIMIT 1) AS portada
                   FROM media m WHERE album_id IN ($marcas) GROUP BY album_id",
                $ids
            ) as $f) {
                $media[(int) $f['album_id']] = $f;
            }
        }
        return [
            'media' => $media,
            'categorias' => $categoriasGaleria(),
            'todos' => $consulta('SELECT id, titulo FROM album ORDER BY fecha DESC'),
        ];
    },
    'albumes-ficha' => fn (): array => ['categorias' => $categoriasGaleria()],
    'eventos' => $agenda,
    'eventos-ficha' => $agenda,
    'noticias' => fn (): array => [
        'categorias' => array_column($consulta('SELECT id, nombre FROM categoria ORDER BY nombre'), 'nombre', 'id'),
        'conteos' => $consulta(
            "SELECT COUNT(*) AS todas, SUM(estado = 'publicada') AS publicada, SUM(estado = 'borrador') AS borrador FROM noticia"
        )[0],
    ],
    'noticias-ficha' => fn (): array => [
        'categorias' => array_column($consulta('SELECT id, nombre FROM categoria ORDER BY nombre'), 'nombre', 'id'),
        'albumes' => $consulta('SELECT id, titulo FROM album ORDER BY fecha DESC'),
    ],
];
