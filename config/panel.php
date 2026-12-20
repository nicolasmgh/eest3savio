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

return [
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
