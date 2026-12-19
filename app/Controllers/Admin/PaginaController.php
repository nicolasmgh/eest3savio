<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Auth;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\PaginaRepository;
use App\Support\Upload;
use App\Support\ValidationException;
use App\Support\Validator;

/** Contenido editable: las zonas de cada página (borrador → publicar). */
final class PaginaController
{
    private PaginaRepository $repo;

    public function __construct()
    {
        $this->repo = new PaginaRepository();
    }

    public function listar(): void
    {
        Response::datos($this->repo->todas());
    }

    public function ver(string $slug): void
    {
        $p = $this->pagina($slug);
        Response::datos($p + ['zonas' => $this->repo->zonas((int) $p['id'])]);
    }

    /** Vista previa: la página como quedaría con el borrador. */
    public function previa(string $slug): void
    {
        $p = $this->pagina($slug);
        $zonas = array_column($this->repo->zonas((int) $p['id']), 'valor_borrador', 'clave');
        Response::datos(['titulo' => $p['titulo'], 'zonas' => $zonas, 'previa' => true]);
    }

    public function guardarZona(string $slug, string $clave): void
    {
        $p = $this->pagina($slug);
        $zona = $this->repo->zona((int) $p['id'], $clave) ?? Response::noEncontrado('Zona inexistente');

        $valor = match ($zona['tipo']) {
            'texto'         => Validator::validar($_POST, ['valor' => 'required|string:2000'])['valor'],
            'texto_formato' => Validator::validar($_POST, ['valor' => 'required|html'])['valor'],
            'imagen'        => $this->imagen(json_decode((string) $zona['valor_borrador'], true)),
            'lista'         => $this->lista(),
            'pdf'           => ['archivo_id' => Validator::validar($_POST, ['archivo_id' => 'required|int|exists:archivo'])['archivo_id']],
        };

        $this->repo->guardarBorrador((int) $p['id'], (int) $zona['id'], $valor, (int) Auth::admin()['id']);
        Response::json(['ok' => true, 'valor' => $valor]);
    }

    public function publicar(string $slug): void
    {
        $p = $this->pagina($slug);
        $this->repo->publicar((int) $p['id'], (int) Auth::admin()['id']);
        Response::json(['ok' => true]);
    }

    public function descartar(string $slug): void
    {
        $p = $this->pagina($slug);
        $this->repo->descartar((int) $p['id'], (int) Auth::admin()['id']);
        Response::json(['ok' => true]);
    }

    private function pagina(string $slug): array
    {
        return $this->repo->porSlug($slug) ?? Response::noEncontrado('Página inexistente');
    }

    /** Imagen: se sube un archivo nuevo o se indica una URL; el alt es obligatorio (accesibilidad). */
    private function imagen(?array $anterior): array
    {
        $d = Validator::validar($_POST, ['url' => 'url', 'alt' => 'required|string:200']);
        $file = Request::file('archivo');
        $url = $file ? Upload::guardar($file, 'imagen', 'paginas', 'archivo') : ($d['url'] ?? $anterior['url'] ?? null);
        if (!$url) {
            throw ValidationException::campo('archivo', 'Subí una imagen.');
        }
        return ['url' => $url, 'alt' => $d['alt']];
    }

    /** Lista: JSON con un array de objetos de valores simples (texto o número). */
    private function lista(): array
    {
        $items = json_decode(Request::str('valor'), true);
        if (!is_array($items) || !array_is_list($items) || count($items) > 100) {
            throw ValidationException::campo('valor', 'Tiene que ser una lista (máximo 100 elementos).');
        }
        foreach ($items as $i => $item) {
            if (!is_array($item) || array_is_list($item)) {
                throw ValidationException::campo('valor', "El elemento $i tiene que ser un objeto.");
            }
            foreach ($item as $k => $v) {
                if (!preg_match('/^\w{1,40}$/', (string) $k) || !(is_string($v) || is_int($v)) || (is_string($v) && strlen($v) > 5000)) {
                    throw ValidationException::campo('valor', "El elemento $i tiene un dato inválido ($k).");
                }
                if (is_string($v)) {
                    $items[$i][$k] = strip_tags(trim($v));
                }
            }
        }
        return $items;
    }
}
