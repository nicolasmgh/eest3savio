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

$especialidades = fn (): array => array_column($consulta('SELECT id, nombre FROM especialidad ORDER BY orden, nombre'), 'nombre', 'id');

return [
    'inscripciones' => function () use ($consulta, $especialidades): array {
        $ciclo = $consulta('SELECT MAX(ciclo_lectivo) AS c FROM periodo_inscripcion')[0]['c'] ?? null;
        $libres = null;
        if ($ciclo !== null) {
            $v = $consulta(
                "SELECT (SELECT COALESCE(SUM(v.cantidad), 0) FROM vacante v JOIN periodo_inscripcion p ON p.id = v.periodo_id WHERE p.ciclo_lectivo = ?)
                      - (SELECT COUNT(*) FROM inscripcion i JOIN periodo_inscripcion p ON p.id = i.periodo_id WHERE p.ciclo_lectivo = ? AND i.estado = 'aceptada') AS libres",
                [$ciclo, $ciclo]
            );
            $libres = max(0, (int) $v[0]['libres']);
        }
        $periodos = [];
        foreach ($consulta('SELECT id, tipo, ciclo_lectivo FROM periodo_inscripcion') as $p) {
            $periodos[(int) $p['id']] = $p;
        }
        return [
            'ciclo' => $ciclo !== null ? (int) $ciclo : null,
            'vacantesLibres' => $libres,
            'periodos' => $periodos,
            'especialidades' => $especialidades(),
            'conteos' => $consulta(
                "SELECT COALESCE(SUM(estado = 'nueva'), 0) AS nueva, COALESCE(SUM(estado = 'en_revision'), 0) AS en_revision,
                        COALESCE(SUM(estado = 'aceptada'), 0) AS aceptada, COALESCE(SUM(estado = 'rechazada'), 0) AS rechazada FROM inscripcion"
            )[0],
        ];
    },
    'inscripciones-ficha' => fn (): array => ['especialidades' => $especialidades()],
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
