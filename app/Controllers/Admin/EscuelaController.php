<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Response;
use App\Support\Slug;
use App\Support\Upload;
use App\Support\ValidationException;

/**
 * Panel · Escuela: la página de cada especialidad (todo junto), las materias en lote y copiar
 * el horario de otro curso. Los listados y los datos del curso usan los recursos genéricos.
 */
final class EscuelaController
{
    /** Contenido de la página de la especialidad: lo que antes estaba en config/especialidades.php. */
    public static function extra(array $e): array
    {
        static $config = null;
        $config ??= require BASE_PATH . '/config/especialidades.php';
        $base = $config[$e['slug'] ?? ''] ?? [];
        $panel = json_decode((string) ($e['extra'] ?? ''), true);
        return is_array($panel) ? array_replace($base, $panel) : $base;
    }

    /** Partes de la página que todavía tienen texto [entre corchetes] o están vacías. */
    public static function faltan(array $e, array $x): array
    {
        $vacio = static function (mixed $v) use (&$vacio): bool {
            if (is_array($v)) {
                return $v === [] || array_filter($v, fn ($i) => $vacio($i)) !== [];
            }
            $v = trim((string) $v);
            return $v === '' || str_contains($v, '[');
        };
        $partes = [
            'presentación' => [$x['bajada'] ?? '', $e['descripcion'] ?? '', $e['imagen'] ?? ''],
            'lo que vas a hacer' => $x['hacer'] ?? [],
            'año por año' => $x['anios'] ?? [],
            'con el título podés' => [$e['titulo_otorgado'] ?? '', $x['trabajar'] ?? [], $x['estudiar'] ?? []],
            'perfil del egresado' => [$x['egresado']['sabe'] ?? '', $x['egresado']['concreto'] ?? [], $x['egresado']['donde'] ?? []],
            'para comparar en 3º' => [$x['area'] ?? '', $x['taller'] ?? '', $x['trabajo'] ?? ''],
            'proyectos de alumnos' => $x['proyectos'] ?? [],
        ];
        return array_keys(array_filter($partes, $vacio));
    }

    /** POST /admin/especialidades/guardar (nueva) o /admin/especialidades/{id}/guardar. */
    public function guardarEspecialidad(?string $id = null): void
    {
        $pdo = Database::pdo();
        $actual = null;
        if ($id !== null) {
            $st = $pdo->prepare('SELECT * FROM especialidad WHERE id = ?');
            $st->execute([(int) $id]);
            $actual = $st->fetch() ?: Response::noEncontrado();
        }
        $txt = static fn (mixed $v, int $max = 300): string => recortar(trim(is_string($v) ? $v : ''), $max);
        $lista = static fn (mixed $v): array => array_values(array_filter(array_map(fn ($i) => $txt($i, 200), is_array($v) ? $v : []), fn ($i) => $i !== ''));
        $pares = static function (mixed $a, mixed $b) use ($txt): array {
            $a = is_array($a) ? array_values($a) : [];
            $b = is_array($b) ? array_values($b) : [];
            $r = [];
            foreach ($a as $i => $t) {
                $r[] = [$txt($t, 200), $txt($b[$i] ?? '', 300)];
            }
            return $r;
        };

        $nombre = $txt($_POST['nombre'] ?? '', 100);
        if ($nombre === '') {
            throw ValidationException::campo('nombre', 'Le falta el nombre.');
        }
        $diseno = filter_var($_POST['diseno_archivo_id'] ?? '', FILTER_VALIDATE_INT) ?: null;

        // Proyectos de alumnos: foto nueva (proyecto_foto[i]), la que tenía (proyecto_foto_actual[i]) o ninguna.
        $nuevas = [];
        $proyectos = [];
        $fotos = $_FILES['proyecto_foto'] ?? null;
        foreach (array_values(is_array($_POST['proyecto_nombre'] ?? null) ? $_POST['proyecto_nombre'] : []) as $i => $n) {
            $p = [
                'nombre' => $txt($n, 150),
                'curso' => $txt($_POST['proyecto_curso'][$i] ?? '', 20),
                'anio' => $txt($_POST['proyecto_anio'][$i] ?? '', 4),
                'desc' => $txt($_POST['proyecto_desc'][$i] ?? '', 300),
                'autores' => $txt($_POST['proyecto_autores'][$i] ?? '', 300),
                'foto' => $txt($_POST['proyecto_foto_actual'][$i] ?? '', 255),
            ];
            if (is_array($fotos) && ($fotos['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $file = ['name' => $fotos['name'][$i], 'type' => $fotos['type'][$i], 'tmp_name' => $fotos['tmp_name'][$i], 'error' => $fotos['error'][$i], 'size' => $fotos['size'][$i]];
                $p['foto'] = $nuevas[] = Upload::guardar($file, 'imagen', 'proyectos', "proyecto_foto[$i]");
            }
            if (implode('', $p) !== '') {
                $proyectos[] = $p;
            }
        }

        $extra = [
            'prefijo' => $txt($_POST['prefijo'] ?? '', 40),
            'bajada' => $txt($_POST['bajada'] ?? '', 400),
            'hacer' => $pares($_POST['hacer_titulo'] ?? [], $_POST['hacer_texto'] ?? []),
            'anios' => $pares($_POST['anio_eje'] ?? [], $_POST['anio_taller'] ?? []),
            'trabajar' => $lista($_POST['trabajar'] ?? []),
            'estudiar' => $lista($_POST['estudiar'] ?? []),
            'egresado' => ['sabe' => $txt($_POST['egresado_sabe'] ?? '', 120), 'concreto' => $lista($_POST['egresado_concreto'] ?? []), 'donde' => $lista($_POST['egresado_donde'] ?? [])],
            'area' => $txt($_POST['area'] ?? '', 40),
            'taller' => $txt($_POST['comparar_taller'] ?? '', 300),
            'trabajo' => $txt($_POST['comparar_trabajo'] ?? '', 300),
            'proyectos' => $proyectos,
        ];
        $datos = [
            'nombre' => $nombre,
            'descripcion' => $txt($_POST['descripcion'] ?? '', 300) ?: null,
            'titulo_otorgado' => $txt($_POST['titulo_otorgado'] ?? '', 150) ?: null,
            'diseno_archivo_id' => $diseno,
            'extra' => json_encode($extra, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ];
        try {
            $foto = $_FILES['imagen'] ?? null;
            if (is_array($foto) && ($foto['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $datos['imagen'] = $nuevas[] = Upload::guardar($foto, 'imagen', 'especialidades', 'imagen');
            }
        } catch (\Throwable $e) {
            array_walk($nuevas, fn ($u) => Upload::borrar($u));
            throw $e;
        }

        if ($actual) {
            $sets = implode(', ', array_map(fn ($c) => "`$c` = ?", array_keys($datos)));
            $pdo->prepare("UPDATE especialidad SET $sets WHERE id = ?")->execute([...array_values($datos), $actual['id']]);
            // Fotos que ya no se usan
            $antes = array_column(self::extra($actual)['proyectos'] ?? [], 'foto');
            $ahora = array_column($proyectos, 'foto');
            foreach (array_diff($antes, $ahora) as $vieja) {
                Upload::borrar($vieja);
            }
            if (isset($datos['imagen'])) {
                Upload::borrar($actual['imagen']);
            }
            $nuevoId = (int) $actual['id'];
        } else {
            $datos['slug'] = Slug::unico('especialidad', $nombre);
            $datos['orden'] = (int) $pdo->query('SELECT COALESCE(MAX(orden), 0) + 1 FROM especialidad')->fetchColumn();
            $cols = implode(', ', array_map(fn ($c) => "`$c`", array_keys($datos)));
            $pdo->prepare("INSERT INTO especialidad ($cols) VALUES (" . implode(', ', array_fill(0, count($datos), '?')) . ')')->execute(array_values($datos));
            $nuevoId = (int) $pdo->lastInsertId();
        }
        Response::json(['ok' => true, 'id' => $nuevoId], $actual ? 200 : 201);
    }

    /**
     * Materias de un plan (Ciclo Básico o una especialidad), todas juntas:
     * nombres[id]=..., borrar[]=id, nuevas[anio][]=nombre.
     */
    public function guardarMaterias(): void
    {
        $pdo = Database::pdo();
        $esp = filter_var($_POST['especialidad_id'] ?? '', FILTER_VALIDATE_INT) ?: null;
        $st = $pdo->prepare('SELECT m.id, m.nombre, m.anio, (SELECT COUNT(*) FROM mesa x WHERE x.materia_id = m.id) AS mesas FROM materia m WHERE m.especialidad_id <=> ?');
        $st->execute([$esp]);
        $actuales = $st->fetchAll(\PDO::FETCH_UNIQUE);
        $nombres = is_array($_POST['nombres'] ?? null) ? $_POST['nombres'] : [];
        $borrar = array_map('intval', is_array($_POST['borrar'] ?? null) ? $_POST['borrar'] : []);
        $nuevas = is_array($_POST['nuevas'] ?? null) ? $_POST['nuevas'] : [];
        $anios = $esp ? [4, 5, 6, 7] : [1, 2, 3];

        $errores = [];
        foreach ($actuales as $id => $m) {
            if (in_array($id, $borrar, true) && $m['mesas'] > 0) {
                $errores["nombres[$id]"] = "«{$m['nombre']}» está en mesas: le podés cambiar el nombre, pero no borrarla.";
            }
            $n = trim((string) ($nombres[$id] ?? $m['nombre']));
            if (!in_array($id, $borrar, true) && $n === '') {
                $errores["nombres[$id]"] = 'Le falta el nombre.';
            }
        }
        if ($errores) {
            throw new ValidationException($errores);
        }

        $pdo->beginTransaction();
        foreach ($actuales as $id => $m) {
            if (in_array($id, $borrar, true)) {
                $pdo->prepare('DELETE FROM materia WHERE id = ?')->execute([$id]);
            } elseif (($n = recortar(trim((string) ($nombres[$id] ?? $m['nombre'])), 120)) !== $m['nombre']) {
                $pdo->prepare('UPDATE materia SET nombre = ? WHERE id = ?')->execute([$n, $id]);
            }
        }
        $ins = $pdo->prepare('INSERT INTO materia (nombre, anio, especialidad_id) VALUES (?, ?, ?)');
        foreach ($nuevas as $anio => $lista) {
            if (!in_array((int) $anio, $anios, true) || !is_array($lista)) {
                continue;
            }
            foreach ($lista as $n) {
                $n = recortar(trim((string) $n), 120);
                if ($n !== '') {
                    $ins->execute([$n, (int) $anio, $esp]);
                }
            }
        }
        $pdo->commit();
        Response::json(['ok' => true]);
    }

    /** POST /admin/cursos/{id}/copiar-horario: reemplaza el horario por el de otro curso (desde=id). */
    public function copiarHorario(string $id): void
    {
        $pdo = Database::pdo();
        $desde = filter_var($_POST['desde'] ?? '', FILTER_VALIDATE_INT);
        $st = $pdo->prepare('SELECT COUNT(*) FROM curso WHERE id IN (?, ?)');
        $st->execute([(int) $id, (int) $desde]);
        if (!$desde || (int) $desde === (int) $id || (int) $st->fetchColumn() !== 2) {
            throw ValidationException::campo('desde', 'Elegí otro curso.');
        }
        $pdo->beginTransaction();
        $pdo->prepare('DELETE FROM horario_bloque WHERE curso_id = ?')->execute([(int) $id]);
        $pdo->prepare('INSERT INTO horario_bloque (curso_id, dia, inicio, fin, materia, tipo) SELECT ?, dia, inicio, fin, materia, tipo FROM horario_bloque WHERE curso_id = ?')
            ->execute([(int) $id, (int) $desde]);
        $pdo->commit();
        Response::json(['ok' => true]);
    }
}
