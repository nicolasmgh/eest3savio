<?php
declare(strict_types=1);

/*
 * ABMs del panel. Cada uno genera estas rutas (según sus "acciones"):
 *   GET  /admin/{nombre}              listar   (?pagina, ?q y los filtros)
 *   GET  /admin/{nombre}/{id}         ver
 *   POST /admin/{nombre}              crear
 *   POST /admin/{nombre}/{id}         editar
 *   POST /admin/{nombre}/{id}/borrar  borrar
 * Rol editor = contenidos; rol admin = todo lo demás (y también contenidos).
 */

use App\Admin\Recurso;
use App\Core\Auth;
use App\Core\Database;
use App\Core\Password;
use App\Core\Rol;
use App\Services\AvisoService;
use App\Support\ValidationException;

$adminId = fn (): ?int => isset(Auth::admin()['id']) ? (int) Auth::admin()['id'] : null;

// Avisos a suscriptores: la noticia se avisa la primera vez que se publica.
$recienPublicada = false;
$eventoNuevo = false;

$consulta = function (string $sql, array $params = []): array {
    $st = Database::pdo()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
};

// Orden de una fila: el que mandan, el que ya tenía o, si es nueva, al final de su lista.
$ordenAlFinal = function (string $tabla, array $d, ?array $actual, ?string $grupo = null) use ($consulta): int {
    if (isset($d['orden'])) {
        return (int) $d['orden'];
    }
    if ($actual) {
        return (int) $actual['orden'];
    }
    $sql = "SELECT COALESCE(MAX(orden), 0) + 1 AS n FROM `$tabla`" . ($grupo ? " WHERE `$grupo` <=> ?" : '');
    return (int) $consulta($sql, $grupo ? [$d[$grupo] ?? null] : [])[0]['n'];
};

// Lista guardada como HTML (<ol>/<ul> con <li>) a partir de campos repetidos del panel.
// Con detalle, el título va en negrita: <li><strong>Paso</strong> detalle</li>.
$listaHtml = static function (string $etiqueta, array $titulos, array $detalles = []): ?string {
    $items = '';
    foreach (array_values($titulos) as $i => $t) {
        $t = trim((string) $t);
        $det = trim((string) (array_values($detalles)[$i] ?? ''));
        if ($t === '') {
            continue;
        }
        $items .= '<li>' . ($det !== '' ? '<strong>' . e($t) . '</strong> ' . e($det) : e($t)) . '</li>';
    }
    return $items !== '' ? "<$etiqueta>$items</$etiqueta>" : null;
};

return [
    // ------------------------------------------------------------ contenidos (editor)
    'noticias' => new Recurso(
        tabla: 'noticia',
        rol: Rol::Editor,
        reglas: [
            'titulo'       => 'required|string:200',
            'slug'         => 'string:220',
            'bajada'       => 'string:300',
            'cuerpo'       => 'required|html',
            'categoria_id' => 'required|int|exists:categoria',
            'importante'   => 'bool',
            'estado'       => 'required|in:borrador,publicada',
            'album_id'     => 'int|exists:album',
        ],
        orden: 'creado_en DESC',
        filtros: ['estado' => 'estado', 'categoria' => 'categoria_id'],
        busqueda: ['titulo'],
        slugDesde: 'titulo',
        subidas: ['portada' => ['imagen', 'noticias']],
        antesDeGuardar: function (array $d, ?array $actual) use ($adminId, &$recienPublicada): array {
            if (!$actual) {
                $d['autor_id'] = $adminId();
            }
            // La fecha de publicación se fija la primera vez que se publica.
            if ($d['estado'] === 'publicada' && empty($actual['publicada_en'])) {
                $d['publicada_en'] = date('Y-m-d H:i:s');
                $recienPublicada = true;
            }
            return $d;
        },
        despuesDeGuardar: function (int $id) use (&$recienPublicada): void {
            if ($recienPublicada) {
                (new AvisoService())->noticiaPublicada($id);
            }
        },
    ),

    'eventos' => new Recurso(
        tabla: 'evento',
        rol: Rol::Editor,
        reglas: [
            'titulo'      => 'required|string:200',
            'slug'        => 'string:220',
            'descripcion' => 'text',
            'inicio'      => 'required|datetime',
            'fin'         => 'datetime',
            'todo_el_dia' => 'bool',
            'lugar'       => 'string:200',
            'publico'     => 'in:alumnos,familias,todos',
            'etiqueta'    => 'string:40',
            'album_id'    => 'int|exists:album',
        ],
        orden: 'inicio DESC',
        filtros: ['publico' => 'publico', 'etiqueta' => 'etiqueta'],
        busqueda: ['titulo', 'lugar'],
        slugDesde: 'titulo',
        subidas: ['portada' => ['imagen', 'eventos']],
        antesDeGuardar: function (array $d, ?array $actual) use ($adminId, &$eventoNuevo): array {
            $eventoNuevo = $actual === null;
            $d['publico'] ??= 'todos';
            if ($d['fin'] !== null && $d['fin'] < $d['inicio']) {
                throw ValidationException::campo('fin', 'El fin no puede ser anterior al inicio.');
            }
            if (!$actual) {
                $d['autor_id'] = $adminId();
            }
            return $d;
        },
        // Se avisa al cargar el evento (no en cada edición).
        despuesDeGuardar: function (int $id, array $entrada) use (&$eventoNuevo): void {
            if ($eventoNuevo) {
                (new AvisoService())->eventoNuevo($id);
            }
        },
    ),

    'albumes' => new Recurso(
        tabla: 'album',
        rol: Rol::Editor,
        reglas: [
            'titulo'    => 'required|string:150',
            'slug'      => 'string:170',
            'fecha'     => 'required|date',
            'categoria' => 'string:40',
            'publicado' => 'bool',
        ],
        orden: 'fecha DESC',
        filtros: ['publicado' => 'publicado', 'categoria' => 'categoria'],
        busqueda: ['titulo'],
        slugDesde: 'titulo',
        antesDeBorrar: function (array $album) use ($consulta): void {
            foreach ($consulta('SELECT url FROM media WHERE album_id = ?', [$album['id']]) as $m) {
                App\Support\Upload::borrar($m['url']);
            }
        },
        detalle: fn (array $a): array => $a + [
            'media' => $consulta('SELECT * FROM media WHERE album_id = ? ORDER BY orden, id', [$a['id']]),
        ],
    ),

    'categorias' => new Recurso(
        tabla: 'categoria',
        rol: Rol::Editor,
        reglas: ['nombre' => 'required|string:50', 'slug' => 'string:60'],
        orden: 'nombre',
        slugDesde: 'nombre',
    ),

    'tramites' => new Recurso(
        tabla: 'tramite',
        rol: Rol::Editor,
        reglas: [
            'titulo'     => 'required|string:150',
            'slug'       => 'string:170',
            'bajada'     => 'string:300',
            'etiqueta'   => 'string:40',
            'publico'    => 'required|in:alumnos,familias,ambos',
            'quien'      => 'string:150',
            'plazo'      => 'string:150',
            'como'       => 'string:200',
            'enlace'     => 'url',
            'pasos'      => 'html',
            'requisitos' => 'html',
            'donde_ir'   => 'string:200',
            'destacado'  => 'bool',
            'orden'      => 'int|min:0',
        ],
        orden: 'orden, titulo',
        filtros: ['publico' => 'publico', 'destacado' => 'destacado'],
        busqueda: ['titulo'],
        slugDesde: 'titulo',
        // archivos[]=id: PDFs asociados al trámite (reemplaza la lista).
        // Pantalla del panel: paso_titulo[] / paso_detalle[] y llevar[] arman pasos y requisitos.
        antesDeGuardar: function (array $d, ?array $actual) use ($ordenAlFinal, $listaHtml): array {
            if (isset($_POST['pasos_lista'])) {
                $d['pasos'] = $listaHtml('ol', (array) ($_POST['paso_titulo'] ?? []), (array) ($_POST['paso_detalle'] ?? []));
                $d['requisitos'] = $listaHtml('ul', (array) ($_POST['llevar'] ?? []));
            }
            $d['destacado'] ??= 0;
            // Si pasa de destacado a "los demás" (o al revés), va al final de la otra lista.
            $cambiaLista = $actual && (int) $actual['destacado'] !== (int) $d['destacado'];
            $d['orden'] = $ordenAlFinal('tramite', $d, $cambiaLista ? null : $actual, 'destacado');
            return $d;
        },
        despuesDeGuardar: function (int $id, array $entrada): void {
            if (!isset($entrada['archivos'])) {
                return;
            }
            $ids = array_unique(array_filter(array_map('intval', (array) $entrada['archivos'])));
            $pdo = Database::pdo();
            $pdo->beginTransaction();
            $pdo->prepare('DELETE FROM tramite_archivo WHERE tramite_id = ?')->execute([$id]);
            $ins = $pdo->prepare('INSERT INTO tramite_archivo (tramite_id, archivo_id) SELECT ?, id FROM archivo WHERE id = ?');
            foreach ($ids as $archivoId) {
                $ins->execute([$id, $archivoId]);
            }
            $pdo->commit();
        },
        detalle: fn (array $t): array => $t + [
            'archivos' => $consulta(
                'SELECT a.* FROM archivo a JOIN tramite_archivo ta ON ta.archivo_id = a.id WHERE ta.tramite_id = ? ORDER BY a.titulo',
                [$t['id']]
            ),
        ],
    ),

    'archivos' => new Recurso(
        tabla: 'archivo',
        rol: Rol::Editor,
        reglas: [
            'titulo'              => 'required|string:150',
            'descripcion'         => 'string:300',
            'tipo'                => 'required|in:formulario,anexo,curricular,convivencia,horario',
            'grupo_id'            => 'int|exists:archivo_grupo',
            'requiere_aprobacion' => 'bool',
        ],
        orden: 'subido_en DESC',
        filtros: ['tipo' => 'tipo', 'grupo' => 'grupo_id'],
        busqueda: ['titulo'],
        subidas: ['ruta' => ['pdf', 'pdf', true]],
    ),

    // Grupos de la pantalla Formularios
    'grupos-archivos' => new Recurso(
        tabla: 'archivo_grupo',
        rol: Rol::Editor,
        reglas: [
            'nombre'      => 'required|string:100',
            'descripcion' => 'string:300',
            'orden'       => 'int|min:0',
        ],
        orden: 'orden, nombre',
        antesDeGuardar: fn (array $d, ?array $actual): array => ['orden' => $ordenAlFinal('archivo_grupo', $d, $actual)] + $d,
        detalle: fn (array $g): array => $g + [
            'archivos' => $consulta('SELECT id, titulo, tipo, ruta FROM archivo WHERE grupo_id = ? ORDER BY titulo', [$g['id']]),
        ],
    ),

    'faq' => new Recurso(
        tabla: 'faq',
        rol: Rol::Editor,
        reglas: [
            'pregunta'  => 'required|string:255',
            'respuesta' => 'required|text',
            'categoria' => 'string:60',
            'orden'     => 'int|min:0',
        ],
        orden: 'categoria, orden',
        filtros: ['categoria' => 'categoria'],
        busqueda: ['pregunta', 'respuesta'],
        // Al pasarla a otro tema, va al final de ese tema.
        antesDeGuardar: fn (array $d, ?array $actual): array => ['orden' => $ordenAlFinal(
            'faq', $d, $actual && $actual['categoria'] === $d['categoria'] ? $actual : null, 'categoria'
        )] + $d,
    ),

    'especialidades' => new Recurso(
        tabla: 'especialidad',
        rol: Rol::Editor,
        reglas: [
            'nombre'            => 'required|string:100',
            'slug'              => 'string:120',
            'descripcion'       => 'html',
            'perfil_egresado'   => 'html',
            'titulo_otorgado'   => 'string:150',
            'diseno_archivo_id' => 'int|exists:archivo',
            'orden'             => 'int|min:0',
        ],
        orden: 'orden, nombre',
        slugDesde: 'nombre',
        subidas: ['imagen' => ['imagen', 'especialidades']],
        antesDeGuardar: fn (array $d): array => ['orden' => $d['orden'] ?? 0] + $d,
    ),

    'materias' => new Recurso(
        tabla: 'materia',
        rol: Rol::Editor,
        reglas: [
            'nombre'          => 'required|string:120',
            'anio'            => 'required|int|min:1|max:7',
            'especialidad_id' => 'int|exists:especialidad',
        ],
        orden: 'especialidad_id, anio, nombre',
        filtros: ['especialidad' => 'especialidad_id', 'anio' => 'anio'],
        busqueda: ['nombre'],
    ),

    // ------------------------------------------------------------ gestión (admin)
    'cursos' => new Recurso(
        tabla: 'curso',
        rol: Rol::Admin,
        reglas: [
            'anio'               => 'required|int|min:1|max:7',
            'division'           => 'required|int|min:1|max:30',
            'turno'              => 'required|in:manana,tarde,vespertino',
            'entrada'            => 'time',
            'salida'             => 'time',
            'contraturno'        => 'string:150',
            'taller'             => 'string:150',
            'preceptor'          => 'string:120',
            'especialidad_id'    => 'int|exists:especialidad',
            'horario_archivo_id' => 'int|exists:archivo',
        ],
        orden: 'anio, division',
        filtros: ['anio' => 'anio', 'turno' => 'turno', 'especialidad' => 'especialidad_id'],
        antesDeGuardar: function (array $d): array {
            // 1º a 3º es Ciclo Básico (sin especialidad); de 4º en adelante es obligatoria.
            if ($d['entrada'] !== null && $d['salida'] !== null && $d['salida'] <= $d['entrada']) {
                throw ValidationException::campo('salida', 'La salida tiene que ser después de la entrada.');
            }
            if ($d['anio'] <= 3) {
                $d['especialidad_id'] = null;
            } elseif ($d['especialidad_id'] === null) {
                throw ValidationException::campo('especialidad_id', 'De 4º en adelante el curso tiene especialidad.');
            }
            return $d;
        },
    ),

    // Horario semanal de cada curso (grilla del Perfil del campus)
    'horarios' => new Recurso(
        tabla: 'horario_bloque',
        rol: Rol::Admin,
        reglas: [
            'curso_id' => 'required|int|exists:curso',
            'dia'      => 'required|int|min:1|max:5',
            'inicio'   => 'required|time',
            'fin'      => 'required|time',
            'materia'  => 'required|string:120',
            'tipo'     => 'required|in:clase,taller',
        ],
        orden: 'curso_id, dia, inicio',
        filtros: ['curso' => 'curso_id', 'dia' => 'dia', 'tipo' => 'tipo'],
        busqueda: ['materia'],
        antesDeGuardar: function (array $d, ?array $actual) use ($consulta): array {
            if ($d['fin'] <= $d['inicio']) {
                throw ValidationException::campo('fin', 'El fin tiene que ser después del inicio.');
            }
            $choca = $consulta(
                'SELECT materia, TIME_FORMAT(inicio, \'%H:%i\') AS i, TIME_FORMAT(fin, \'%H:%i\') AS f FROM horario_bloque
                  WHERE curso_id = ? AND dia = ? AND inicio < ? AND fin > ? AND id <> ? LIMIT 1',
                [$d['curso_id'], $d['dia'], $d['fin'], $d['inicio'], $actual['id'] ?? 0]
            );
            if ($choca) {
                throw ValidationException::campo('inicio', "Se superpone con {$choca[0]['materia']} ({$choca[0]['i']} a {$choca[0]['f']}).");
            }
            return $d;
        },
    ),

    'periodos' => new Recurso(
        tabla: 'periodo_inscripcion',
        rol: Rol::Admin,
        reglas: [
            'tipo'          => 'required|in:primero,pase,cuarto',
            'ciclo_lectivo' => 'required|int|min:2000|max:2100',
            'apertura'      => 'required|date',
            'cierre'        => 'required|date',
        ],
        orden: 'ciclo_lectivo DESC, tipo',
        filtros: ['tipo' => 'tipo', 'ciclo' => 'ciclo_lectivo'],
        antesDeGuardar: function (array $d): array {
            if ($d['cierre'] < $d['apertura']) {
                throw ValidationException::campo('cierre', 'El cierre no puede ser antes de la apertura.');
            }
            return $d;
        },
        detalle: fn (array $p): array => $p + [
            'vacantes' => $consulta('SELECT anio, cantidad FROM vacante WHERE periodo_id = ? ORDER BY anio', [$p['id']]),
        ],
    ),

    'alumnos' => new Recurso(
        tabla: 'alumno',
        rol: Rol::Admin,
        reglas: [
            'legajo'   => 'required|string:20',
            'dni'      => 'required|dni',
            'nombre'   => 'required|string:80',
            'apellido' => 'required|string:80',
            'email'    => 'email:150',
            'curso_id' => 'required|int|exists:curso',
            'activo'   => 'bool:1',
        ],
        orden: 'apellido, nombre',
        filtros: ['curso' => 'curso_id', 'activo' => 'activo', 'debe_cambiar' => 'debe_cambiar_pass'],
        busqueda: ['legajo', 'apellido', 'nombre', 'dni'],
        ocultos: ['password_hash'],
        antesDeGuardar: function (array $d, ?array $actual): array {
            // Alta: la contraseña inicial es el DNI. Si le corrigen el DNI antes de su
            // primer ingreso, la contraseña inicial pasa a ser el DNI nuevo.
            if (!$actual || ($actual['debe_cambiar_pass'] && $actual['dni'] !== $d['dni'])) {
                $d['password_hash'] = Password::hash($d['dni']);
                $d['debe_cambiar_pass'] = 1;
            }
            return $d;
        },
    ),

    'usuarios' => new Recurso(
        tabla: 'admin',
        rol: Rol::Admin,
        reglas: [
            'nombre'   => 'required|string:120',
            'email'    => 'required|email:150',
            'rol'      => 'required|in:admin,editor',
            'activo'   => 'bool:1',
            'password' => 'string:200',
        ],
        orden: 'nombre',
        filtros: ['rol' => 'rol', 'activo' => 'activo'],
        busqueda: ['nombre', 'email'],
        ocultos: ['password_hash'],
        antesDeGuardar: function (array $d, ?array $actual) use ($adminId, $consulta): array {
            $password = $d['password'];
            unset($d['password']);
            if ($password !== null) {
                if (preg_match_all('/./su', $password) < 8) {
                    throw ValidationException::campo('password', 'Mínimo 8 caracteres.');
                }
                $d['password_hash'] = Password::hash($password);
            } elseif (!$actual) {
                throw ValidationException::campo('password', 'Este campo es obligatorio.');
            }
            if ($actual && (int) $actual['id'] === $adminId() && ($d['rol'] !== 'admin' || !$d['activo'])) {
                throw ValidationException::campo('rol', 'No podés quitarte el rol de admin ni desactivarte.');
            }
            return $d;
        },
        // Cambiar una contraseña cierra las sesiones abiertas con la anterior; la propia sigue.
        despuesDeGuardar: function (int $id, array $entrada) use ($adminId): void {
            if ($id === $adminId() && trim((string) ($entrada['password'] ?? '')) !== '') {
                Auth::loginAdmin(['id' => $id]);
            }
        },
        antesDeBorrar: function (array $u) use ($adminId): void {
            if ((int) $u['id'] === $adminId()) {
                throw ValidationException::campo('id', 'No podés borrar tu propio usuario.');
            }
        },
    ),

    'inscripciones' => new Recurso(
        tabla: 'inscripcion',
        rol: Rol::Admin,
        reglas: [
            'estado'        => 'required|in:nueva,en_revision,falta_papel,aceptada,rechazada',
            'falta_detalle' => 'string:500',   // qué papel falta: lo ve la familia en el correo y en la consulta
            'falta_hasta'   => 'date',
            'nota_interna'  => 'text',
        ],
        orden: 'creada_en DESC',
        filtros: ['estado' => 'estado', 'periodo' => 'periodo_id', 'anio' => 'anio', 'turno' => 'turno_preferido'],
        busqueda: ['codigo', 'aspirante_dni', 'aspirante_apellido', 'aspirante_nombre'],
        ocultos: ['avisado_estado'],
        // borrar: la página de Privacidad promete poder borrar los datos (los responsables se borran en cascada)
        acciones: ['listar', 'ver', 'editar', 'borrar'],
        antesDeGuardar: function (array $d) use ($adminId): array {
            if ($d['estado'] === 'falta_papel' && !$d['falta_detalle']) {
                throw ValidationException::campo('falta_detalle', 'Escribí qué papel falta: lo ve la familia.');
            }
            if ($d['estado'] !== 'falta_papel') {
                $d['falta_detalle'] = $d['falta_hasta'] = null;
            }
            return $d + ['revisada_por' => $adminId()];
        },
        despuesDeGuardar: fn (int $id) => (new App\Services\InscripcionService())->avisarEstado($id),
        detalle: fn (array $i): array => $i + [
            'responsables' => $consulta('SELECT * FROM responsable WHERE inscripcion_id = ? ORDER BY id', [$i['id']]),
            'periodo' => $consulta('SELECT * FROM periodo_inscripcion WHERE id = ?', [$i['periodo_id']])[0] ?? null,
        ],
    ),

    'sugerencias' => new Recurso(
        tabla: 'sugerencia',
        rol: Rol::Admin,
        reglas: ['estado' => 'required|in:nueva,leida,resuelta'],
        orden: 'creada_en DESC',
        filtros: ['estado' => 'estado', 'tipo' => 'tipo'],
        busqueda: ['texto', 'email'],
        acciones: ['listar', 'ver', 'editar', 'borrar'],
    ),

    // Mensajes de contacto: pantalla propia (Admin\MensajesController).

    'suscripciones' => new Recurso(
        tabla: 'suscripcion',
        rol: Rol::Admin,
        reglas: [],
        orden: 'creada_en DESC',
        filtros: ['confirmada' => 'confirmada'],
        busqueda: ['email'],
        ocultos: ['token'],
        acciones: ['listar', 'ver', 'borrar'],
    ),
];
