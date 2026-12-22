<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\Tabla;
use App\Support\Upload;
use App\Support\ValidationException;
use App\Support\Validator;

/** Lo del panel que no es un ABM simple: resumen, galería, vacantes, config y exportaciones. */
final class GestionController
{
    /** AdminInicio: accesos, borradores, próximos eventos, pendientes y últimos cambios. */
    public function inicio(): void
    {
        $pdo = Database::pdo();
        $a = Auth::admin();
        $datos = [
            'usuario'    => ['nombre' => $a['nombre'], 'rol' => $a['rol']],
            'csrf'       => \App\Core\Csrf::token(),
            'pendientes' => \App\Admin\Menu::conteos(),
            'borradores' => $pdo->query(
                "SELECT id, titulo, actualizado_en FROM noticia WHERE estado = 'borrador' ORDER BY actualizado_en DESC LIMIT 3"
            )->fetchAll(),
            'eventos' => $pdo->query(
                'SELECT id, titulo, inicio, lugar, publico FROM evento WHERE COALESCE(fin, inicio) >= CURDATE() ORDER BY inicio LIMIT 3'
            )->fetchAll(),
            'ultimos_cambios' => $pdo->query(
                "(SELECT 'noticia' AS tipo, id, slug, titulo, actualizado_en FROM noticia)
                 UNION ALL (SELECT 'evento', id, slug, titulo, actualizado_en FROM evento)
                 UNION ALL (SELECT 'tramite', id, slug, titulo, actualizado_en FROM tramite)
                 UNION ALL (SELECT 'pagina', id, slug, titulo, editado_en FROM pagina WHERE editado_en IS NOT NULL)
                 ORDER BY actualizado_en DESC LIMIT 8"
            )->fetchAll(),
        ];
        if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') || Request::query('formato') === 'json') {
            Response::datos($datos);
        }
        Response::vista('admin/inicio', $datos);
    }

    // ------------------------------------------------------------ galería

    /** Foto (archivo) o video (url de YouTube/Vimeo) dentro de un álbum. */
    public function agregarMedia(string $id): void
    {
        $album = ctype_digit($id) ? (new Tabla('album'))->find((int) $id) : null;
        $album ?? Response::noEncontrado('Álbum inexistente');

        $d = Validator::validar($_POST, [
            'tipo' => 'required|in:foto,video',
            'url'  => 'url',
            'alt'  => 'string:200',
            'orden' => 'int|min:0',
        ]);
        $file = Request::file('archivo');
        if ($d['tipo'] === 'foto') {
            $file ?? throw ValidationException::campo('archivo', 'Subí una foto.');
            $d['url'] = Upload::guardar($file, 'imagen', 'galeria', 'archivo');
        } elseif ($file) {
            // Video subido como archivo (mp4, webm o mov); si no, link de YouTube o Vimeo.
            $d['url'] = Upload::guardar($file, 'video', 'galeria', 'archivo');
        } elseif (!$d['url']) {
            throw ValidationException::campo('archivo', 'Subí el video o pegá el link de YouTube o Vimeo.');
        } elseif (!self::esVideo($d['url'])) {
            throw ValidationException::campo('url', 'El link tiene que ser de YouTube o Vimeo.');
        }
        if ($d['orden'] === null) {
            $st = Database::pdo()->prepare('SELECT COALESCE(MAX(orden), 0) + 1 FROM media WHERE album_id = ?');
            $st->execute([$album['id']]);
            $d['orden'] = (int) $st->fetchColumn();
        }
        $id = (new Tabla('media'))->insert(['album_id' => $album['id']] + $d);
        Response::json(['ok' => true, 'id' => $id, 'url' => $d['url']], 201);
    }

    public function editarMedia(string $id): void
    {
        $tabla = new Tabla('media');
        $m = ctype_digit($id) ? $tabla->find((int) $id) : null;
        $m ?? Response::noEncontrado();
        $tabla->update((int) $m['id'], Validator::validar($_POST, ['alt' => 'string:200', 'orden' => 'required|int|min:0']));
        Response::json(['ok' => true]);
    }

    public function borrarMedia(string $id): void
    {
        $tabla = new Tabla('media');
        $m = ctype_digit($id) ? $tabla->find((int) $id) : null;
        $m ?? Response::noEncontrado();
        $tabla->delete((int) $m['id']);
        Upload::borrar($m['url']);
        Response::json(['ok' => true]);
    }

    private static function esVideo(string $url): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        return in_array(preg_replace('/^www\./', '', $host), ['youtube.com', 'youtu.be', 'm.youtube.com', 'vimeo.com'], true);
    }

    // ------------------------------------------------------------ vacantes

    /** vacantes[anio]=cantidad. Reemplaza las vacantes del período. */
    public function guardarVacantes(string $id): void
    {
        $p = ctype_digit($id) ? (new Tabla('periodo_inscripcion'))->find((int) $id) : null;
        $p ?? Response::noEncontrado('Período inexistente');

        $vacantes = $_POST['vacantes'] ?? [];
        if (!is_array($vacantes)) {
            throw ValidationException::campo('vacantes', 'Formato inválido.');
        }
        $limpias = [];
        foreach ($vacantes as $anio => $cantidad) {
            $anio = filter_var($anio, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 7]]);
            $cantidad = filter_var($cantidad, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 9999]]);
            if ($anio === false || $cantidad === false) {
                throw ValidationException::campo('vacantes', 'Año (1 a 7) o cantidad inválidos.');
            }
            $limpias[$anio] = $cantidad;
        }

        $pdo = Database::pdo();
        $pdo->beginTransaction();
        $pdo->prepare('DELETE FROM vacante WHERE periodo_id = ?')->execute([$p['id']]);
        $ins = $pdo->prepare('INSERT INTO vacante (periodo_id, anio, cantidad) VALUES (?, ?, ?)');
        foreach ($limpias as $anio => $cantidad) {
            $ins->execute([$p['id'], $anio, $cantidad]);
        }
        $pdo->commit();
        Response::json(['ok' => true, 'vacantes' => $limpias]);
    }

    // ------------------------------------------------------------ config

    public function config(): void
    {
        Response::datos(Database::pdo()->query('SELECT clave, valor FROM config ORDER BY clave')->fetchAll(\PDO::FETCH_KEY_PAIR));
    }

    /** valores[clave]=valor. Solo claves que ya existen. */
    public function guardarConfig(): void
    {
        $valores = $_POST['valores'] ?? null;
        if (!is_array($valores)) {
            throw ValidationException::campo('valores', 'Formato inválido.');
        }
        $st = Database::pdo()->prepare('UPDATE config SET valor = ? WHERE clave = ?');
        $existentes = Database::pdo()->query('SELECT clave FROM config')->fetchAll(\PDO::FETCH_COLUMN);
        foreach ($valores as $clave => $valor) {
            if (!in_array($clave, $existentes, true) || !is_string($valor) || strlen($valor) > 5000) {
                throw ValidationException::campo("valores[$clave]", 'Clave o valor inválido.');
            }
            $st->execute([trim($valor), $clave]);
        }
        Response::json(['ok' => true]);
    }

    // ------------------------------------------------------------ exportaciones (Excel)

    public function exportarInscripciones(): void
    {
        $where = ['1'];
        $params = [];
        foreach (['periodo' => 'i.periodo_id', 'estado' => 'i.estado'] as $param => $col) {
            if (($v = Request::query($param)) !== '') {
                $where[] = "$col = ?";
                $params[] = $v;
            }
        }
        $st = Database::pdo()->prepare(
            'SELECT i.codigo, p.tipo AS periodo, p.ciclo_lectivo, i.anio, e.nombre AS especialidad,
                    i.aspirante_apellido, i.aspirante_nombre, i.aspirante_dni, i.aspirante_nacimiento,
                    i.escuela_procedencia, i.estado, i.creada_en,
                    GROUP_CONCAT(CONCAT(r.nombre, \' (\', r.vinculo, \') \', r.telefono, IF(r.email IS NULL, \'\', CONCAT(\' \', r.email)))
                                 ORDER BY r.id SEPARATOR \' | \') AS responsables
               FROM inscripcion i
               JOIN periodo_inscripcion p ON p.id = i.periodo_id
               LEFT JOIN especialidad e ON e.id = i.especialidad_id
               LEFT JOIN responsable r ON r.inscripcion_id = i.id
              WHERE ' . implode(' AND ', $where) . '
              GROUP BY i.id ORDER BY i.creada_en'
        );
        $st->execute($params);
        Response::archivo(self::csv($st->fetchAll()), 'text/csv; charset=utf-8', 'inscripciones-' . date('Y-m-d') . '.csv');
    }

    public function exportarSuscripciones(): void
    {
        $filas = Database::pdo()
            ->query('SELECT email, noticias, eventos, creada_en FROM suscripcion WHERE confirmada = 1 ORDER BY email')
            ->fetchAll();
        Response::archivo(self::csv($filas), 'text/csv; charset=utf-8', 'suscripciones-' . date('Y-m-d') . '.csv');
    }

    /** CSV que Excel abre bien: BOM UTF-8 y separador ";". Evita inyección de fórmulas. */
    /** Planilla para Excel: UTF-8 con BOM, separada por ";" y sin fórmulas. */
    public static function csv(array $filas): string
    {
        $out = fopen('php://temp', 'r+');
        fwrite($out, "\xEF\xBB\xBF");
        if ($filas) {
            fputcsv($out, array_keys($filas[0]), ';', '"', '');
        }
        foreach ($filas as $f) {
            $f = array_map(fn ($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v, $f);
            fputcsv($out, $f, ';', '"', '');
        }
        rewind($out);
        return (string) stream_get_contents($out);
    }
}
