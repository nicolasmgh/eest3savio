<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Response;
use App\Support\Slug;
use App\Support\ValidationException;

/**
 * Orden con flechas ↑ ↓ (trámites, preguntas, temas, grupos), temas de Preguntas frecuentes
 * y Grupos de formularios (se guardan todos juntos).
 */
final class ListasController
{
    /**
     * Listas que se ordenan: tabla, columna clave y la columna que separa listas (las flechas
     * mueven dentro de su lista: destacados y demás, las preguntas de un tema).
     */
    private const array LISTAS = [
        'tramites' => ['tramite', 'id', 'destacado', 'orden, titulo'],
        'faq'      => ['faq', 'id', 'categoria', 'orden, id'],
        'temas'    => ['faq_tema', 'clave', null, 'orden, nombre'],
        'grupos'   => ['archivo_grupo', 'id', null, 'orden, nombre'],
        'especialidades' => ['especialidad', 'id', null, 'orden, nombre'],
    ];

    /** POST /admin/orden/{lista}/{id}/{subir|bajar}: lo cambia de lugar con el de al lado. */
    public function mover(string $lista, string $id, string $dir): void
    {
        [$tabla, $clave, $grupo, $orden] = self::LISTAS[$lista] ?? Response::noEncontrado();
        if (!in_array($dir, ['subir', 'bajar'], true)) {
            Response::noEncontrado();
        }
        $pdo = Database::pdo();
        $st = $pdo->prepare("SELECT * FROM `$tabla` WHERE `$clave` = ?");
        $st->execute([$id]);
        $fila = $st->fetch() ?: Response::noEncontrado();

        $where = $grupo ? "WHERE `$grupo` <=> ?" : '';
        $st = $pdo->prepare("SELECT `$clave` FROM `$tabla` $where ORDER BY $orden");
        $st->execute($grupo ? [$fila[$grupo]] : []);
        $ids = array_map('strval', $st->fetchAll(\PDO::FETCH_COLUMN));
        $i = array_search((string) $id, $ids, true);
        $j = $dir === 'subir' ? $i - 1 : $i + 1;
        if ($i !== false && isset($ids[$j])) {
            [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
        }
        // Se renumera toda la lista (1, 2, 3…) para que no queden empates.
        $pdo->beginTransaction();
        $upd = $pdo->prepare("UPDATE `$tabla` SET orden = ? WHERE `$clave` = ?");
        foreach ($ids as $n => $k) {
            $upd->execute([$n + 1, $k]);
        }
        $pdo->commit();
        Response::json(['ok' => true]);
    }

    // ------------------------------------------------------------ temas de preguntas frecuentes

    public function crearTema(): void
    {
        $nombre = $this->nombreTema();
        $pdo = Database::pdo();
        $clave = Slug::crear($nombre) ?: 'tema';
        $base = $clave;
        $existe = $pdo->prepare('SELECT 1 FROM faq_tema WHERE clave = ?');
        for ($n = 2; $existe->execute([$clave]) && $existe->fetchColumn(); $n++) {
            $clave = "$base-$n";
        }
        $orden = (int) $pdo->query('SELECT COALESCE(MAX(orden), 0) + 1 FROM faq_tema')->fetchColumn();
        $pdo->prepare('INSERT INTO faq_tema (clave, nombre, orden) VALUES (?, ?, ?)')->execute([$clave, $nombre, $orden]);
        Response::json(['ok' => true, 'id' => $clave], 201);
    }

    public function renombrarTema(string $clave): void
    {
        $nombre = $this->nombreTema($clave);
        $st = Database::pdo()->prepare('UPDATE faq_tema SET nombre = ? WHERE clave = ?');
        $st->execute([$nombre, $clave]);
        Response::json(['ok' => true, 'id' => $clave]);
    }

    /** Solo se borra un tema vacío (las preguntas se pasan antes a otro). */
    public function borrarTema(string $clave): void
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare('SELECT COUNT(*) FROM faq WHERE categoria = ?');
        $st->execute([$clave]);
        if ((int) $st->fetchColumn() > 0) {
            throw ValidationException::campo('nombre', 'Este tema tiene preguntas: pasalas a otro tema antes de borrarlo.');
        }
        $pdo->prepare('DELETE FROM faq_tema WHERE clave = ?')->execute([$clave]);
        Response::json(['ok' => true]);
    }

    private function nombreTema(?string $clave = null): string
    {
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        if ($nombre === '') {
            throw ValidationException::campo('nombre', 'Ponele un nombre al tema.');
        }
        if (preg_match_all('/./su', $nombre) > 80) {
            throw ValidationException::campo('nombre', 'Máximo 80 caracteres.');
        }
        $st = Database::pdo()->prepare('SELECT 1 FROM faq_tema WHERE LOWER(nombre) = LOWER(?) AND clave <> ?');
        $st->execute([$nombre, $clave ?? '']);
        if ($st->fetchColumn()) {
            throw ValidationException::campo('nombre', 'Ya hay un tema con ese nombre.');
        }
        return $nombre;
    }

    // ------------------------------------------------------------ grupos de formularios

    /**
     * Todos juntos: grupos[id][nombre|descripcion], nuevos[n][nombre|descripcion], orden[]=id|nuevo-n
     * (el orden de la pantalla), borrar[]=id, archivo[archivoId]=grupoId (o vacío = sin grupo).
     */
    public function guardarGrupos(): void
    {
        $pdo = Database::pdo();
        $actuales = $pdo->query('SELECT id, nombre FROM archivo_grupo')->fetchAll(\PDO::FETCH_KEY_PAIR);
        $arr = static fn (string $k): array => is_array($_POST[$k] ?? null) ? $_POST[$k] : [];
        $grupos = $arr('grupos');
        $nuevos = $arr('nuevos');
        $borrar = array_map('intval', $arr('borrar'));
        $orden = array_map('strval', $arr('orden'));
        $archivos = $arr('archivo');

        $errores = [];
        $datos = [];
        foreach ($actuales as $id => $n) {
            if (in_array($id, $borrar, true)) {
                continue;
            }
            $datos[(string) $id] = $this->grupo($grupos[$id] ?? ['nombre' => $n], "grupos[$id]", $errores);
        }
        foreach ($nuevos as $k => $g) {
            $g = is_array($g) ? $g : [];
            if (trim((string) ($g['nombre'] ?? '')) === '' && trim((string) ($g['descripcion'] ?? '')) === '') {
                continue; // grupo nuevo que quedó vacío
            }
            $datos["nuevo-$k"] = $this->grupo($g, "nuevos[$k]", $errores);
        }
        if ($errores) {
            throw new ValidationException($errores);
        }

        $pdo->beginTransaction();
        $posicion = array_flip(array_values(array_filter($orden, fn ($k) => isset($datos[$k]))));
        $posicion = array_combine(array_map('strval', array_keys($posicion)), $posicion);
        $ids = [];
        foreach ($datos as $k => $g) {
            $k = (string) $k; // las claves numéricas quedan como int en el array
            $n = ($posicion[$k] ?? count($posicion)) + 1;
            if (str_starts_with($k, 'nuevo-')) {
                $pdo->prepare('INSERT INTO archivo_grupo (nombre, descripcion, orden) VALUES (?, ?, ?)')->execute([$g['nombre'], $g['descripcion'], $n]);
                $ids[$k] = (int) $pdo->lastInsertId();
            } else {
                $pdo->prepare('UPDATE archivo_grupo SET nombre = ?, descripcion = ?, orden = ? WHERE id = ?')->execute([$g['nombre'], $g['descripcion'], $n, (int) $k]);
                $ids[$k] = (int) $k;
            }
        }
        // Los PDF de un grupo borrado quedan sin grupo (la FK los pone en NULL).
        foreach ($borrar as $id) {
            $pdo->prepare('DELETE FROM archivo_grupo WHERE id = ?')->execute([$id]);
        }
        $mover = $pdo->prepare('UPDATE archivo SET grupo_id = ? WHERE id = ?');
        foreach ($archivos as $archivoId => $grupo) {
            $grupo = (string) $grupo;
            $mover->execute([$ids[$grupo] ?? null, (int) $archivoId]);
        }
        $pdo->commit();
        Response::json(['ok' => true]);
    }

    /** @param array<string,string> $errores */
    private function grupo(mixed $g, string $campo, array &$errores): array
    {
        $g = is_array($g) ? $g : [];
        $nombre = trim((string) ($g['nombre'] ?? ''));
        $desc = trim((string) ($g['descripcion'] ?? ''));
        if ($nombre === '') {
            $errores["{$campo}[nombre]"] = 'Le falta el nombre.';
        } elseif (preg_match_all('/./su', $nombre) > 100) {
            $errores["{$campo}[nombre]"] = 'Máximo 100 caracteres.';
        }
        if (preg_match_all('/./su', $desc) > 300) {
            $errores["{$campo}[descripcion]"] = 'Máximo 300 caracteres.';
        }
        return ['nombre' => $nombre, 'descripcion' => $desc !== '' ? $desc : null];
    }
}
