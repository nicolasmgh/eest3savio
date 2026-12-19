<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\ContenidoRepository;
use App\Repositories\PaginaRepository;
use App\Support\Ics;

/**
 * Sitio público. PLACEHOLDER: cada acción devuelve en JSON los datos que va a usar
 * su pantalla; cuando el diseño esté cerrado, renderiza la vista con esos mismos datos.
 */
final class SitioController
{
    private ContenidoRepository $c;

    public function __construct()
    {
        $this->c = new ContenidoRepository();
    }

    public function home(): void
    {
        $config = $this->c->config();
        Response::vista('sitio/home', [
            'config'              => $config,
            'video'               => $config['home_video_url'] ?? null,
            'inscripciones'       => $this->c->periodosVigentes(),
            'tramites_destacados' => $this->c->tramites(null, true),
            'especialidades'      => $this->c->especialidades(),
            'noticias'            => $this->c->ultimasNoticias(3),
            'agenda'              => $this->c->proximosEventos(4),
            'galeria'             => $this->c->fotosRecientes(8),
        ]);
    }

    // ------------------------------------------------------------ páginas con zonas editables

    public function pagina(string $slug): void
    {
        $p = (new PaginaRepository())->publicada($slug) ?? Response::noEncontrado();
        // Las zonas pdf guardan solo el id: se resuelve el archivo.
        foreach ($p['zonas'] as $clave => $valor) {
            if (is_array($valor) && isset($valor['archivo_id'])) {
                $p['zonas'][$clave] = $this->c->archivo((int) $valor['archivo_id']);
            }
        }
        // Pases e Inscripciones muestran períodos y vacantes (una sola fuente: tabla vacante).
        if (in_array($slug, ['pases', 'inscripciones', 'ciclo-basico'], true)) {
            $p['periodos'] = $this->c->periodosVigentes();
        }
        Response::datos($p);
    }

    public function institucional(): void { $this->pagina('institucional'); }
    public function cicloBasico(): void   { $this->pagina('ciclo-basico'); }
    public function pases(): void         { $this->pagina('pases'); }
    public function inscripciones(): void { $this->pagina('inscripciones'); }

    // ------------------------------------------------------------ noticias

    public function noticias(): void
    {
        Response::datos([
            'categorias' => $this->c->categorias(),
            'categoria'  => Request::query('categoria') ?: null,
            'noticias'   => $this->c->noticias(Request::query('categoria') ?: null, Request::pagina()),
            'csrf'       => Csrf::token(), // para el formulario de suscripción
        ]);
    }

    public function noticia(string $slug): void
    {
        Response::datos($this->c->noticia($slug) ?? Response::noEncontrado());
    }

    // ------------------------------------------------------------ agenda

    public function agenda(): void
    {
        $pasados = Request::query('pasados') === '1';
        Response::datos(['pasados' => $pasados, 'eventos' => $this->c->agenda($pasados, Request::pagina())]);
    }

    public function evento(string $slug): void
    {
        Response::datos($this->c->evento($slug) ?? Response::noEncontrado());
    }

    /** "Agregar al calendario" de un evento. */
    public function eventoIcs(string $slug): void
    {
        $e = $this->c->evento($slug) ?? Response::noEncontrado();
        $ics = Ics::calendario([$e], $e['titulo'], $this->baseUrl());
        Response::archivo($ics, 'text/calendar; charset=utf-8', $e['slug'] . '.ics');
    }

    /** Feed para suscribirse a toda la agenda (webcal://.../agenda.ics). */
    public function agendaIcs(): void
    {
        header('Content-Type: text/calendar; charset=utf-8');
        header('Cache-Control: public, max-age=900');
        echo Ics::calendario($this->c->eventosCalendario(), 'EEST Nº 3 — Agenda', $this->baseUrl());
        exit;
    }

    // ------------------------------------------------------------ galería

    public function galeria(): void
    {
        Response::datos($this->c->albumes(Request::pagina()));
    }

    public function album(string $slug): void
    {
        Response::datos($this->c->album($slug) ?? Response::noEncontrado());
    }

    // ------------------------------------------------------------ trámites

    public function alumnos(): void
    {
        Response::datos(['tramites' => $this->c->tramites('alumnos')]);
    }

    public function familias(): void
    {
        Response::datos(['tramites' => $this->c->tramites('familias')]);
    }

    public function tramites(): void
    {
        $publico = Request::query('publico');
        Response::datos(['tramites' => $this->c->tramites(in_array($publico, ['alumnos', 'familias'], true) ? $publico : null)]);
    }

    public function tramite(string $slug): void
    {
        Response::datos($this->c->tramite($slug) ?? Response::noEncontrado());
    }

    public function formularios(): void
    {
        $tipo = Request::query('tipo');
        $tipos = ['formulario', 'anexo', 'curricular', 'convivencia', 'horario'];
        Response::datos(['tipos' => $tipos, 'archivos' => $this->c->archivos(in_array($tipo, $tipos, true) ? $tipo : null)]);
    }

    public function faq(): void
    {
        Response::datos($this->c->faq());
    }

    // ------------------------------------------------------------ especialidades

    public function especialidades(): void
    {
        Response::datos($this->c->especialidades());
    }

    public function especialidad(string $slug): void
    {
        Response::datos($this->c->especialidad($slug) ?? Response::noEncontrado());
    }

    // ------------------------------------------------------------ búsqueda y contacto

    public function buscar(): void
    {
        $q = Request::query('q');
        if (preg_match_all('/./su', $q) < 3) {
            Response::datos(['q' => $q, 'resultados' => null, 'aviso' => 'Escribí al menos 3 letras.']);
        }
        Response::datos(['q' => $q, 'resultados' => $this->c->buscar(substr($q, 0, 100))]);
    }

    public function contacto(): void
    {
        $cfg = $this->c->config();
        Response::datos([
            'direccion' => $cfg['direccion'] ?? null,
            'telefono'  => $cfg['contacto_telefono'] ?? null,
            'email'     => $cfg['contacto_email'] ?? null,
            'horario'   => $cfg['horario_atencion'] ?? null,
            'csrf'      => Csrf::token(),
        ]);
    }

    private function baseUrl(): string
    {
        $url = (require BASE_PATH . '/config/app.php')['url'];
        return $url ?: 'http://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    }
}
