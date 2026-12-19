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

/** ABM genérico del panel. Responde JSON (placeholder hasta que estén las vistas). */
final class RecursoController
{
    public function __construct(private readonly Recurso $r)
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
        Response::datos($res);
    }

    public function ver(string $id): void
    {
        $fila = $this->buscar($id);
        if ($this->r->detalle) {
            $fila = ($this->r->detalle)($fila);
        }
        Response::datos($this->r->limpiar($fila));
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
