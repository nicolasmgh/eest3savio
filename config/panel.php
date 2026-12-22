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
// Cursos (1º1 a 7º7) con su especialidad, para Usuarios · Alumnos
$cursos = function () use ($consulta): array {
    $lista = [];
    foreach ($consulta('SELECT c.id, c.anio, c.division, e.nombre AS especialidad FROM curso c LEFT JOIN especialidad e ON e.id = c.especialidad_id ORDER BY c.anio, c.division') as $c) {
        $lista[(int) $c['id']] = [
            'nombre' => $c['anio'] . 'º' . $c['division'],
            'especialidad' => $c['especialidad'] ?? ($c['anio'] <= 3 ? 'Ciclo Básico' : 'Sin especialidad'),
        ];
    }
    return $lista;
};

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
    // Sugerencias: Pendientes (nuevas y leídas) / Resueltas / Todas, como en el diseño
    'sugerencias' => function () use ($consulta): array {
        $ver = in_array($_GET['ver'] ?? '', ['resueltas', 'todas'], true) ? $_GET['ver'] : 'pendientes';
        $donde = ['pendientes' => "WHERE estado <> 'resuelta'", 'resueltas' => "WHERE estado = 'resuelta'", 'todas' => ''][$ver];
        return [
            'ver' => $ver,
            'lista' => $consulta("SELECT * FROM sugerencia $donde ORDER BY estado = 'resuelta', creada_en DESC LIMIT 200"),
            'pendientes' => (int) ($consulta("SELECT COUNT(*) n FROM sugerencia WHERE estado <> 'resuelta'")[0]['n'] ?? 0),
        ];
    },
    'suscripciones' => fn (): array => ['conteos' => $consulta(
        'SELECT COALESCE(SUM(confirmada), 0) AS confirmadas, COALESCE(SUM(confirmada AND noticias), 0) AS noticias,
                COALESCE(SUM(confirmada AND eventos), 0) AS eventos FROM suscripcion'
    )[0]],
    // Categorías: todas juntas (no paginadas), con cuántas noticias tiene cada una
    'categorias' => fn (): array => [
        'todas' => $consulta('SELECT id, nombre FROM categoria ORDER BY id'),
        'cantidades' => array_map('intval', array_column($consulta('SELECT categoria_id, COUNT(*) n FROM noticia GROUP BY categoria_id'), 'n', 'categoria_id')),
        'publicadas' => array_map('intval', array_column($consulta("SELECT categoria_id, COUNT(*) n FROM noticia WHERE estado = 'publicada' GROUP BY categoria_id"), 'n', 'categoria_id')),
    ],
    // Trámites: destacados y los demás, cada lista en su orden (filtro por público y búsqueda)
    'tramites' => function () use ($consulta): array {
        $para = in_array($_GET['para'] ?? '', ['alumnos', 'familias'], true) ? $_GET['para'] : '';
        $q = trim((string) ($_GET['q'] ?? ''));
        $where = ['1'];
        $params = [];
        if ($para) {
            $where[] = "publico IN (?, 'ambos')";
            $params[] = $para;
        }
        if ($q !== '') {
            $where[] = '(titulo LIKE ? OR bajada LIKE ?)';
            array_push($params, '%' . $q . '%', '%' . $q . '%');
        }
        $filas = $consulta('SELECT id, titulo, slug, bajada, publico, plazo, enlace, destacado FROM tramite WHERE ' . implode(' AND ', $where) . ' ORDER BY orden, titulo', $params);
        return [
            'para' => $para,
            'filtrado' => $para !== '' || $q !== '',
            'destacados' => array_values(array_filter($filas, fn ($t) => $t['destacado'])),
            'demas' => array_values(array_filter($filas, fn ($t) => !$t['destacado'])),
        ];
    },
    'tramites-ficha' => fn (): array => [
        'pdfs' => $consulta('SELECT id, titulo, ruta FROM archivo ORDER BY titulo'),
    ],
    // Preguntas frecuentes: temas (con cuántas preguntas) y las preguntas del tema abierto
    'faq' => function () use ($consulta): array {
        $temas = $consulta('SELECT t.clave, t.nombre, (SELECT COUNT(*) FROM faq f WHERE f.categoria = t.clave) AS cant FROM faq_tema t ORDER BY t.orden, t.nombre');
        $claves = array_column($temas, 'clave');
        $tema = in_array($_GET['tema'] ?? '', $claves, true) ? $_GET['tema'] : ($claves[0] ?? null);
        return [
            'temas' => $temas,
            'tema' => $tema,
            'preguntas' => $tema ? $consulta('SELECT * FROM faq WHERE categoria = ? ORDER BY orden, id', [$tema]) : [],
        ];
    },
    // Grupos de formularios con sus PDF
    'grupos-archivos' => fn (): array => [
        'grupos' => $consulta('SELECT * FROM archivo_grupo ORDER BY orden, nombre'),
        'archivos' => $consulta('SELECT id, titulo, ruta, grupo_id FROM archivo ORDER BY titulo'),
    ],
    'alumnos' => fn (): array => ['cursos' => $cursos()],
    'alumnos-ficha' => fn (): array => ['cursos' => $cursos()],

    // ------------------------------------------------------------ Escuela
    'especialidades' => fn (): array => ['lista' => array_map(static function (array $e): array {
        $x = \App\Controllers\Admin\EscuelaController::extra($e);
        return $e + ['faltan' => \App\Controllers\Admin\EscuelaController::faltan($e, $x)];
    }, $consulta('SELECT * FROM especialidad ORDER BY orden, nombre'))],
    'especialidades-ficha' => function (array $d) use ($consulta): array {
        $e = $d['fila'] ?? null;
        $x = \App\Controllers\Admin\EscuelaController::extra($e ?? []);
        $materias = [];
        if ($e) {
            foreach ($consulta('SELECT anio, nombre FROM materia WHERE especialidad_id = ? ORDER BY anio, nombre', [$e['id']]) as $m) {
                $materias[(int) $m['anio']][] = $m['nombre'];
            }
        }
        return [
            'x' => $x,
            'faltan' => \App\Controllers\Admin\EscuelaController::faltan($e ?? [], $x),
            'materias' => $materias,
            'pdfs' => $consulta("SELECT id, titulo FROM archivo WHERE tipo = 'curricular' OR id = ? ORDER BY titulo", [$e['diseno_archivo_id'] ?? 0]),
        ];
    },
    'materias' => function () use ($consulta): array {
        $planes = [['id' => null, 'nombre' => 'Ciclo Básico']];
        foreach ($consulta('SELECT id, nombre FROM especialidad ORDER BY orden, nombre') as $e) {
            $planes[] = ['id' => (int) $e['id'], 'nombre' => $e['nombre']];
        }
        $plan = filter_var($_GET['plan'] ?? '', FILTER_VALIDATE_INT) ?: null;
        if ($plan !== null && !in_array($plan, array_column($planes, 'id'), true)) {
            $plan = null;
        }
        $porAnio = array_fill_keys($plan ? [4, 5, 6, 7] : [1, 2, 3], []);
        foreach ($consulta('SELECT m.*, (SELECT COUNT(*) FROM mesa x WHERE x.materia_id = m.id) AS mesas FROM materia m WHERE m.especialidad_id <=> ? ORDER BY m.anio, m.nombre', [$plan]) as $m) {
            if (isset($porAnio[(int) $m['anio']])) {
                $porAnio[(int) $m['anio']][] = $m;
            }
        }
        return ['planes' => $planes, 'plan' => $plan, 'porAnio' => $porAnio];
    },
    'cursos' => function () use ($consulta): array {
        $filtro = in_array($_GET['ver'] ?? '', ['manana', 'tarde', 'sin'], true) ? $_GET['ver'] : 'todos';
        $porAnio = [];
        foreach ($consulta(
            "SELECT c.*, e.nombre AS especialidad,
                    CASE WHEN EXISTS (SELECT 1 FROM horario_bloque h WHERE h.curso_id = c.id) THEN 'grilla'
                         WHEN c.horario_archivo_id IS NOT NULL THEN 'pdf' END AS horario
             FROM curso c LEFT JOIN especialidad e ON e.id = c.especialidad_id ORDER BY c.anio, c.division"
        ) as $c) {
            $porAnio[(int) $c['anio']][] = $c;
        }
        return ['porAnio' => $porAnio, 'filtro' => $filtro];
    },
    'cursos-ficha' => function (array $d) use ($consulta): array {
        $c = $d['fila'] ?? null;
        $todos = $consulta('SELECT id, anio, division FROM curso ORDER BY anio, division');
        $i = $c ? array_search((int) $c['id'], array_map('intval', array_column($todos, 'id')), true) : false;
        $materias = $c ? $consulta(
            'SELECT DISTINCT nombre FROM materia WHERE anio = ? AND especialidad_id <=> ? ORDER BY nombre',
            [$c['anio'], $c['anio'] <= 3 ? null : $c['especialidad_id']]
        ) : [];
        return [
            'especialidades' => $consulta('SELECT id, nombre FROM especialidad ORDER BY orden, nombre'),
            'pdfs' => $consulta("SELECT id, titulo FROM archivo WHERE tipo = 'horario' OR id = ? ORDER BY titulo", [$c['horario_archivo_id'] ?? 0]),
            'bloques' => $c ? $consulta('SELECT * FROM horario_bloque WHERE curso_id = ? ORDER BY inicio, dia', [$c['id']]) : [],
            'anterior' => $i !== false && $i > 0 ? $todos[$i - 1] : null,
            'siguiente' => $i !== false && $i < count($todos) - 1 ? $todos[$i + 1] : null,
            'otros' => $c ? array_values(array_filter($todos, fn ($o) => (int) $o['id'] !== (int) $c['id'])) : [],
            'materias' => array_column($materias, 'nombre'),
        ];
    },
];
