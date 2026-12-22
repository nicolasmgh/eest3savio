<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Services\ReinscripcionService;
use App\Support\Slug;
use App\Support\Upload;
use App\Support\ValidationException;
use App\Support\Validator;

/**
 * Pantallas del panel que se guardan en lote: Categorías (Noticias), Fechas y vacantes
 * (Inscripciones) y Configuración.
 */
final class ConfigController
{
    // ------------------------------------------------------------ categorías

    /** nombres[id]=..., borrar[]=id, nuevas[]=nombre. Se guarda todo junto. */
    public function guardarCategorias(): void
    {
        $pdo = Database::pdo();
        $actuales = $pdo->query(
            'SELECT c.id, c.nombre, (SELECT COUNT(*) FROM noticia n WHERE n.categoria_id = c.id) AS cant FROM categoria c'
        )->fetchAll(\PDO::FETCH_UNIQUE);
        $nombres = is_array($_POST['nombres'] ?? null) ? $_POST['nombres'] : [];
        $borrar = array_map('intval', is_array($_POST['borrar'] ?? null) ? $_POST['borrar'] : []);
        $nuevas = array_values(array_filter(
            array_map(fn ($n) => is_string($n) ? trim($n) : '', is_array($_POST['nuevas'] ?? null) ? $_POST['nuevas'] : []),
            fn ($n) => $n !== ''
        ));

        $errores = [];
        $finales = [];
        foreach ($actuales as $id => $c) {
            if (in_array($id, $borrar, true)) {
                if ($c['cant'] > 0) {
                    $errores["nombres[$id]"] = "«{$c['nombre']}» tiene noticias: pasalas a otra categoría antes de borrarla.";
                }
                continue;
            }
            $n = trim((string) ($nombres[$id] ?? $c['nombre']));
            if ($n === '') {
                $errores["nombres[$id]"] = 'Le falta el nombre.';
            }
            $finales["nombres[$id]"] = $n;
        }
        foreach ($nuevas as $i => $n) {
            $finales["nuevas[$i]"] = $n;
        }
        foreach ($finales as $campo => $n) {
            if (preg_match_all('/./su', $n) > 50) {
                $errores[$campo] = 'Máximo 50 caracteres.';
            }
        }
        $bajas = array_map(fn ($n) => strtolower($n), $finales);
        $repetidas = array_diff_assoc($bajas, array_unique($bajas));
        foreach (array_keys($repetidas) as $campo) {
            $errores[$campo] = 'Ya hay una categoría con ese nombre.';
        }
        if ($errores) {
            throw new ValidationException($errores);
        }

        $pdo->beginTransaction();
        $upd = $pdo->prepare('UPDATE categoria SET nombre = ? WHERE id = ?');
        foreach ($actuales as $id => $c) {
            if (in_array($id, $borrar, true)) {
                $pdo->prepare('DELETE FROM categoria WHERE id = ?')->execute([$id]);
            } elseif ($finales["nombres[$id]"] !== $c['nombre']) {
                // El slug (la dirección del filtro) no cambia, así no se rompen enlaces.
                $upd->execute([$finales["nombres[$id]"], $id]);
            }
        }
        $ins = $pdo->prepare('INSERT INTO categoria (nombre, slug) VALUES (?, ?)');
        foreach ($nuevas as $n) {
            $ins->execute([$n, Slug::unico('categoria', $n)]);
        }
        $pdo->commit();
        Response::json(['ok' => true]);
    }

    // ------------------------------------------------------------ fechas y vacantes

    /** Los tres períodos del formulario online y qué años tienen vacantes. */
    public const array TIPOS = [
        'primero' => ['1º año', 'Para los que terminan la primaria.', [1]],
        // Desde la reinscripción, 'cuarto' ya no se carga acá (sigue en la base para no romper lo viejo).
        // Sus lugares son por especialidad (vacante_especialidad), no por año.
        'reinscripcion' => ['Reinscripción', 'Los que ya son alumnos, de 2º a 7º. Los que pasan a 4º eligen especialidad acá mismo.', []],
        'pase'    => ['Pases', 'Los que vienen de otra escuela.', [1, 2, 3, 4, 5, 6, 7]],
    ];

    public function fechas(): void
    {
        $pdo = Database::pdo();
        $anio = (int) date('Y');
        $ciclos = array_map('intval', $pdo->query('SELECT DISTINCT ciclo_lectivo FROM periodo_inscripcion')->fetchAll(\PDO::FETCH_COLUMN));
        $ciclos = array_unique(array_merge($ciclos, [$anio, $anio + 1]));
        rsort($ciclos);
        $ciclo = (int) Request::query('ciclo') ?: $anio + 1;
        if (!in_array($ciclo, $ciclos, true)) {
            $ciclo = $anio + 1;
        }
        $st = $pdo->prepare('SELECT * FROM periodo_inscripcion WHERE ciclo_lectivo = ?');
        $st->execute([$ciclo]);
        $periodos = [];
        foreach ($st->fetchAll() as $p) {
            $v = $pdo->prepare('SELECT anio, cantidad FROM vacante WHERE periodo_id = ?');
            $v->execute([$p['id']]);
            $periodos[$p['tipo']] = $p + ['vacantes' => $v->fetchAll(\PDO::FETCH_KEY_PAIR)];
        }
        if (isset($periodos['reinscripcion'])) {
            $periodos['reinscripcion']['lugares'] = (new ReinscripcionService())->lugares((int) $periodos['reinscripcion']['id']);
        }
        $especialidades = $pdo->query('SELECT id, nombre FROM especialidad ORDER BY orden, nombre')->fetchAll();
        Response::vista('admin/fechas', ['ciclo' => $ciclo, 'ciclos' => $ciclos, 'periodos' => $periodos, 'especialidades' => $especialidades]);
    }

    /** ciclo, tipos[tipo][apertura|cierre], vacantes[tipo][anio], lugares[especialidad_id] (reinscripción). */
    public function guardarFechas(): void
    {
        $ciclo = filter_var($_POST['ciclo'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 2000, 'max_range' => 2100]]);
        if ($ciclo === false) {
            throw ValidationException::campo('ciclo', 'Ciclo lectivo inválido.');
        }
        $pdo = Database::pdo();
        $tipos = is_array($_POST['tipos'] ?? null) ? $_POST['tipos'] : [];
        $vacantes = is_array($_POST['vacantes'] ?? null) ? $_POST['vacantes'] : [];
        $lugares = is_array($_POST['lugares'] ?? null) ? $_POST['lugares'] : [];
        $fecha = static function (mixed $v): ?string {
            $v = is_string($v) ? trim($v) : '';
            $d = \DateTimeImmutable::createFromFormat('!Y-m-d', $v);
            return $d && $d->format('Y-m-d') === $v ? $v : null;
        };

        $errores = [];
        $planes = [];
        foreach (self::TIPOS as $tipo => [$nombre, , $anios]) {
            $a = $tipos[$tipo]['apertura'] ?? '';
            $c = $tipos[$tipo]['cierre'] ?? '';
            $ap = $fecha($a);
            $ci = $fecha($c);
            $st = $pdo->prepare('SELECT p.id, (SELECT COUNT(*) FROM inscripcion i WHERE i.periodo_id = p.id)
                                        + (SELECT COUNT(*) FROM reinscripcion r WHERE r.periodo_id = p.id) AS insc
                                   FROM periodo_inscripcion p WHERE tipo = ? AND ciclo_lectivo = ?');
            $st->execute([$tipo, $ciclo]);
            $actual = $st->fetch() ?: null;

            if (trim((string) $a) === '' && trim((string) $c) === '') {
                if ($actual && $actual['insc'] > 0) {
                    $errores["tipos[$tipo][apertura]"] = "$nombre ya tiene inscripciones: no se le pueden sacar las fechas.";
                }
                $planes[$tipo] = ['borrar' => $actual['id'] ?? null];
                continue;
            }
            if (!$ap) {
                $errores["tipos[$tipo][apertura]"] = 'Falta la fecha de apertura.';
            }
            if (!$ci) {
                $errores["tipos[$tipo][cierre]"] = 'Falta la fecha de cierre.';
            }
            if ($ap && $ci && $ci < $ap) {
                $errores["tipos[$tipo][cierre]"] = 'El cierre no puede ser antes de la apertura.';
            }
            $limpias = [];
            foreach ($anios as $anio) {
                $v = trim((string) ($vacantes[$tipo][$anio] ?? ''));
                if ($v === '') {
                    continue; // vacío: se pueden anotar y no se muestra la cantidad
                }
                if (!ctype_digit($v) || (int) $v > 999) {
                    $errores["vacantes[$tipo][$anio]"] = 'Las vacantes van en número (0 a 999).';
                    continue;
                }
                $limpias[$anio] = (int) $v;
            }
            if ($tipo === 'reinscripcion') {
                foreach ($lugares as $esp => $v) {
                    $v = trim((string) $v);
                    if ($v !== '' && (!ctype_digit($v) || (int) $v > 999)) {
                        $errores["lugares[$esp]"] = 'Los lugares van en número (0 a 999).';
                    }
                }
            }
            $planes[$tipo] = ['id' => $actual['id'] ?? null, 'apertura' => $ap, 'cierre' => $ci, 'vacantes' => $limpias];
        }
        if ($errores) {
            throw new ValidationException($errores);
        }

        $pdo->beginTransaction();
        foreach ($planes as $tipo => $p) {
            if (array_key_exists('borrar', $p)) {
                if ($p['borrar']) {
                    $pdo->prepare('DELETE FROM periodo_inscripcion WHERE id = ?')->execute([$p['borrar']]);
                }
                continue;
            }
            $id = $p['id'];
            if ($id) {
                $pdo->prepare('UPDATE periodo_inscripcion SET apertura = ?, cierre = ? WHERE id = ?')->execute([$p['apertura'], $p['cierre'], $id]);
            } else {
                $pdo->prepare('INSERT INTO periodo_inscripcion (tipo, ciclo_lectivo, apertura, cierre) VALUES (?, ?, ?, ?)')
                    ->execute([$tipo, $ciclo, $p['apertura'], $p['cierre']]);
                $id = (int) $pdo->lastInsertId();
            }
            $pdo->prepare('DELETE FROM vacante WHERE periodo_id = ?')->execute([$id]);
            $ins = $pdo->prepare('INSERT INTO vacante (periodo_id, anio, cantidad) VALUES (?, ?, ?)');
            foreach ($p['vacantes'] as $anio => $cant) {
                $ins->execute([$id, $anio, $cant]);
            }
            if ($tipo === 'reinscripcion') {
                (new ReinscripcionService())->guardarLugares($id, $lugares);
            }
        }
        $pdo->commit();
        Response::json(['ok' => true]);
    }

    // ------------------------------------------------------------ configuración

    /** Claves de config que se editan en la pantalla Configuración, con su regla. */
    public const array CLAVES = [
        'contacto_telefono' => 'string:60',
        'contacto_email'    => 'email:150',
        'horario_atencion'  => 'string:150',
        'direccion'         => 'string:200',
        'mapa_url'          => 'url',
        'instagram_url'     => 'url',
        'facebook_url'      => 'url',
        'youtube_url'       => 'url',
    ];

    public function configuracion(): void
    {
        $config = Database::pdo()->query('SELECT clave, valor FROM config')->fetchAll(\PDO::FETCH_KEY_PAIR);
        Response::vista('admin/configuracion', ['valores' => $config]);
    }

    public function guardarConfiguracion(): void
    {
        $datos = Validator::validar($_POST, self::CLAVES);
        $pdo = Database::pdo();
        $actual = $pdo->query('SELECT clave, valor FROM config')->fetchAll(\PDO::FETCH_KEY_PAIR);

        // Video de la Home y la foto que se ve mientras carga (o si el video no anda)
        $aBorrar = [];
        foreach (['home_video_url' => ['video', 'home'], 'home_video_poster' => ['imagen', 'home']] as $clave => [$tipo, $carpeta]) {
            $file = Request::file($clave);
            if ($file) {
                $datos[$clave] = Upload::guardar($file, $tipo, $carpeta, $clave);
                $aBorrar[] = $actual[$clave] ?? null;
            }
        }

        $st = $pdo->prepare('INSERT INTO config (clave, valor) VALUES (?, ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)');
        foreach ($datos as $clave => $valor) {
            $st->execute([$clave, $valor]);
        }
        array_walk($aBorrar, fn ($url) => Upload::borrar($url));
        Response::json(['ok' => true]);
    }
}
