<?php
declare(strict_types=1);

namespace App\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Repositories\Tabla;
use App\Support\Slug;
use App\Support\Upload;
use App\Support\ValidationException;
use App\Support\Validator;

/**
 * ABM genérico del panel. Los GET renderizan la vista app/Views/admin/{nombre}.php (listado) o
 * admin/{nombre}-ficha.php (ver / nueva) si existe; con Accept: application/json o ?formato=json
 * devuelven los datos en JSON. Los POST responden siempre JSON (el panel los manda con fetch).
 * Los datos extra de cada vista (categorías, conteos) están en config/panel.php.
 */
final class RecursoController
{
    public function __construct(private readonly Recurso $r, private readonly string $nombre = '')
    {
    }

    public function listar(): void
    {
        $where = ['1'];
        $params = [];
        foreach ($this->r->filtros as $param => $col) {
            $v = Request::query($param);
            if ($v !== '') {
                $where[] = "`$col` = ?";
                $params[] = $v;
            }
        }
        $q = Request::query('q');
        if ($q !== '' && $this->r->busqueda) {
            $where[] = '(' . implode(' OR ', array_map(fn ($c) => "`$c` LIKE ?", $this->r->busqueda)) . ')';
            array_push($params, ...array_fill(0, count($this->r->busqueda), Tabla::like($q)));
        }
        $res = $this->r->tabla->listar(implode(' AND ', $where), $params, $this->r->orden, Request::pagina());
        $res['items'] = array_map($this->r->limpiar(...), $res['items']);
        $this->responder('', $res, ['res' => $res]);
    }

    public function ver(string $id): void
    {
        // "nueva": el formulario vacío (solo si el recurso permite crear y tiene vista)
        if ($id === 'nueva' && $this->r->puede('crear') && $this->vista('-ficha')) {
            $this->responder('-ficha', null, ['fila' => null]);
        }
        $fila = $this->buscar($id);
        if ($this->r->detalle) {
            $fila = ($this->r->detalle)($fila);
        }
        $fila = $this->r->limpiar($fila);
        $this->responder('-ficha', $fila, ['fila' => $fila]);
    }

    /** Vista del panel si existe y el pedido no es JSON; si no, los datos en JSON. */
    private function responder(string $sufijo, mixed $json, array $datos): never
    {
        $vista = $this->vista($sufijo);
        $quiereJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') || Request::query('formato') === 'json';
        if (!$vista || $quiereJson) {
            Response::datos($json);
        }
        $extras = (require BASE_PATH . '/config/panel.php')[$this->nombre . $sufijo] ?? null;
        Response::vista($vista, $datos + ['recurso' => $this->nombre] + ($extras ? $extras($datos) : []));
    }

    private function vista(string $sufijo): ?string
    {
        $vista = "admin/{$this->nombre}$sufijo";
        return $this->nombre !== '' && is_file(BASE_PATH . "/app/Views/$vista.php") ? $vista : null;
    }

    public function crear(): void
    {
        $datos = $this->preparar(null);
        $id = $this->r->tabla->insert($datos);
        if ($this->r->despuesDeGuardar) {
            ($this->r->despuesDeGuardar)($id, $_POST);
        }
        Response::json(['ok' => true, 'id' => $id], 201);
    }

    public function editar(string $id): void
    {
        $actual = $this->buscar($id);
        $datos = $this->preparar($actual);
        $this->r->tabla->update((int) $actual['id'], $datos);
        if ($this->r->despuesDeGuardar) {
            ($this->r->despuesDeGuardar)((int) $actual['id'], $_POST);
        }
        Response::json(['ok' => true, 'id' => (int) $actual['id']]);
    }

    public function borrar(string $id): void
    {
        $actual = $this->buscar($id);
        if ($this->r->antesDeBorrar) {
            ($this->r->antesDeBorrar)($actual);
        }
        $this->r->tabla->delete((int) $actual['id']);
        foreach (array_keys($this->r->subidas) as $campo) {
            Upload::borrar($actual[$campo] ?? null);
        }
        Response::json(['ok' => true]);
    }

    private function buscar(string $id): array
    {
        return (ctype_digit($id) ? $this->r->tabla->find((int) $id) : null) ?? Response::noEncontrado();
    }

    /** Valida, procesa archivos, arma el slug y corre el hook del recurso. */
    private function preparar(?array $actual): array
    {
        $datos = Validator::validar($_POST, $this->r->reglas);
        $aBorrar = [];
        $nuevos = [];

        try {
            foreach ($this->r->subidas as $campo => $def) {
                [$tipo, $carpeta] = $def;
                $obligatorio = $def[2] ?? false;
                $file = Request::file($campo);
                if ($file) {
                    $datos[$campo] = $nuevos[] = Upload::guardar($file, $tipo, $carpeta, $campo);
                    $aBorrar[] = $actual[$campo] ?? null;
                } elseif ($actual && !$obligatorio && Request::str("quitar_$campo") === '1') {
                    $datos[$campo] = null;
                    $aBorrar[] = $actual[$campo];
                } elseif (!$actual && $obligatorio) {
                    throw ValidationException::campo($campo, 'Falta el archivo.');
                }
            }

            if ($this->r->slugDesde) {
                // Al editar, el slug (la URL) no cambia salvo que lo manden: así no se rompen links compartidos.
                $base = ($datos['slug'] ?? null) ?: ($actual['slug'] ?? null) ?: $datos[$this->r->slugDesde];
                $datos['slug'] = Slug::unico($this->r->tabla->nombre, (string) $base, $actual ? (int) $actual['id'] : null);
            }

            if ($this->r->antesDeGuardar) {
                $datos = ($this->r->antesDeGuardar)($datos, $actual);
            }
        } catch (\Throwable $e) {
            array_walk($nuevos, fn ($url) => Upload::borrar($url)); // si algo falló, no quedan archivos huérfanos
            throw $e;
        }

        // Los archivos reemplazados se borran recién cuando todo validó.
        array_walk($aBorrar, fn ($url) => Upload::borrar($url));
        return $datos;
    }
}
