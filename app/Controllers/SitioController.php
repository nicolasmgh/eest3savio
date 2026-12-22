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
 * Sitio público. Las pantallas con diseño cerrado renderizan su vista; el resto
 * todavía devuelve en JSON los datos que va a usar (PLACEHOLDER).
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
        $p = (new PaginaRepository())->publicada($slug, en_previa()) ?? Response::noEncontrado();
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
        // Institucional lista los diseños curriculares junto al código de convivencia.
        if ($slug === 'institucional') {
            $p['documentos'] = $this->c->archivos('curricular');
        }
        if (!is_file(BASE_PATH . "/app/Views/sitio/$slug.php")) {
            Response::datos($p); // pantalla sin diseño cerrado todavía
        }
        Response::vista("sitio/$slug", [
            'pagina'         => $p,
            'zonas'          => $p['zonas'],
            'periodos'       => $p['periodos'] ?? [],
            'documentos'     => $p['documentos'] ?? [],
            'especialidades' => array_map($this->conExtras(...), $this->c->especialidades()),
            'faq'            => $this->c->faq()[$slug] ?? [],
            'config'         => $this->c->config(),
            'csrf'           => Csrf::token(),
        ]);
    }

    public function institucional(): void { $this->pagina('institucional'); }
    public function perfilEgresado(): void { $this->pagina('perfil-egresado'); }
    public function practicas(): void      { $this->pagina('practicas'); }
    public function empresas(): void       { $this->pagina('empresas'); }
    public function expotecnica(): void    { $this->pagina('expotecnica'); }
    public function cicloBasico(): void   { $this->pagina('ciclo-basico'); }
    public function pases(): void         { $this->pagina('pases'); }
    public function inscripciones(): void { $this->pagina('inscripciones'); }

    /** /privacidad: qué hace el sitio con los datos (texto fijo; lo valida la escuela). */
    public function privacidad(): void { Response::vista('sitio/privacidad'); }

    // ------------------------------------------------------------ noticias

    public function noticias(): void
    {
        $categoria = Request::query('categoria') ?: null;
        $importantes = Request::query('importantes') === '1';
        Response::vista('sitio/noticias', [
            'portada'     => $this->c->ultimasNoticias(5),
            'notas'       => $this->c->noticias($categoria, Request::pagina(), 12, $importantes),
            'categorias'  => $this->c->categorias(),
            'categoria'   => $categoria,
            'importantes' => $importantes,
            'eventos'     => $this->c->proximosEventos(3),
            'csrf'        => Csrf::token(),
            'config'      => $this->c->config(),
        ]);
    }

    public function noticia(string $slug): void
    {
        Response::vista('sitio/noticia', [
            'nota'   => $this->c->noticia($slug) ?? Response::noEncontrado(),
            'url'    => $this->baseUrl() . '/noticias/' . rawurlencode($slug),
            'config' => $this->c->config(),
        ]);
    }

    // ------------------------------------------------------------ agenda

    public function agenda(): void
    {
        // ?mes=AAAA-MM (por defecto, el mes actual)
        $mes = preg_match('/^(\d{4})-(\d{2})$/', Request::query('mes'), $m) && (int) $m[2] >= 1 && (int) $m[2] <= 12
            ? [(int) $m[1], (int) $m[2]] : [(int) date('Y'), (int) date('n')];
        Response::vista('sitio/agenda', [
            'anio'    => $mes[0],
            'mes'     => $mes[1],
            'eventos' => $this->c->eventosDelMes($mes[0], $mes[1]),
            'config'  => $this->c->config(),
        ]);
    }

    public function evento(string $slug): void
    {
        Response::vista('sitio/evento', [
            'evento' => $this->c->evento($slug) ?? Response::noEncontrado(),
            'csrf'   => Csrf::token(),
            'config' => $this->c->config(),
        ]);
    }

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
        $categoria = Request::query('categoria') ?: null;
        $videos = Request::query('videos') === '1';
        Response::vista('sitio/galeria', [
            // 9 por página: el mosaico repite su dibujo cada 9 fotos
            'albumes'    => $this->c->albumes(Request::pagina(), $categoria, $videos, 9),
            'categorias' => $this->c->categoriasGaleria(),
            'categoria'  => $categoria,
            'videos'     => $videos,
            'config'     => $this->c->config(),
        ]);
    }

    public function album(string $slug): void
    {
        $album = $this->c->album($slug);
        if (!$album) {
            Response::noEncontrado();
        }
        Response::vista('sitio/album', ['album' => $album, 'config' => $this->c->config()]);
    }

    // ------------------------------------------------------------ trámites

    /** Zonas publicadas de una página (vacío si la página todavía no existe en la base). */
    private function zonas(string $slug): array
    {
        return (new PaginaRepository())->publicada($slug, en_previa())['zonas'] ?? [];
    }

    public function alumnos(): void
    {
        $convivencia = $this->c->archivos('convivencia')[0] ?? null;
        Response::vista('sitio/alumnos', [
            'zonas'       => $this->zonas('alumnos'),
            'eventos'     => $this->c->proximosEventos(4, 'alumnos'),
            'mesas'       => $this->c->proximoEventoConEtiqueta('Mesas'),
            'cursos'      => $this->c->cursos(),
            'tramites'    => $this->c->tramites('alumnos'),
            'convivencia' => $convivencia,
            'config'      => $this->c->config(),
        ]);
    }

    public function familias(): void
    {
        // Las pestañas muestran los pasos: se trae el trámite completo de los destacados (hasta 4).
        $tramites = $this->c->tramites('familias');
        $destacados = array_slice(array_values(array_filter($tramites, fn ($t) => $t['destacado'])) ?: $tramites, 0, 4);
        Response::vista('sitio/familias', [
            'zonas'    => $this->zonas('familias'),
            'pestanas' => array_map(fn ($t) => $this->c->tramite($t['slug']) + $t, $destacados),
            'faq'      => $this->c->faq()['familias'] ?? [],
            'config'   => $this->c->config(),
        ]);
    }

    public function tramites(): void
    {
        $publico = Request::query('publico');
        if (!Request::pideJson()) {
            // ?etiqueta=Mesas lleva directo al trámite con ese rótulo (lo usan el menú y el footer).
            $etiqueta = Request::query('etiqueta');
            foreach ($etiqueta !== '' ? $this->c->tramites() : [] as $t) {
                if (strcasecmp((string) $t['etiqueta'], $etiqueta) === 0) {
                    Response::redirect('/tramites/' . rawurlencode($t['slug']), 302);
                }
            }
            // No hay pantalla de índice: los trámites se listan en Alumnos y en Familias.
            Response::redirect($publico === 'familias' ? '/familias#tramites' : '/alumnos#tramites', 302);
        }
        Response::datos(['tramites' => $this->c->tramites(in_array($publico, ['alumnos', 'familias'], true) ? $publico : null)]);
    }

    public function tramite(string $slug): void
    {
        $t = $this->c->tramite($slug) ?? Response::noEncontrado();
        // Relacionados: otros del mismo público (los de "ambos" valen para los dos).
        $publico = $t['publico'] === 'ambos' ? null : $t['publico'];
        $relacionados = array_values(array_filter($this->c->tramites($publico), fn ($r) => $r['slug'] !== $t['slug']));
        // Mesas de examen: estado de la inscripción online y próximos turnos.
        $mesas = null;
        if ($t['slug'] === 'anotarse-mesas') {
            $m = new \App\Repositories\MesaRepository();
            $mesas = ['vigente' => $m->turnoVigente(), 'proximos' => $m->proximos(3)];
        }
        Response::vista('sitio/tramite', [
            'tramite'      => $t,
            'relacionados' => array_slice($relacionados, 0, 2),
            'config'       => $this->c->config(),
            'mesas'        => $mesas,
            'csrf'         => Csrf::token(),
        ]);
    }

    public function formularios(): void
    {
        Response::vista('sitio/formularios', [
            'grupos' => array_values(array_filter($this->c->archivosPorGrupo(), fn ($g) => $g['archivos'])),
            'config' => $this->c->config(),
        ]);
    }

    public function faq(): void
    {
        Response::vista('sitio/faq', ['grupos' => $this->c->faq(), 'temas' => $this->c->faqTemas(), 'config' => $this->c->config()]);
    }

    // ------------------------------------------------------------ especialidades

    /** "Termino 3º y elijo especialidad". */
    public function especialidades(): void
    {
        $periodos = $this->c->periodosVigentes();
        Response::vista('sitio/especialidades', [
            'especialidades' => array_map($this->conExtras(...), $this->c->especialidades()),
            'periodo'        => array_values(array_filter($periodos, fn ($p) => $p['tipo'] === 'reinscripcion'))[0] ?? null,
            'faq'            => $this->c->faq()['especialidades'] ?? [],
            'config'         => $this->c->config(),
        ]);
    }

    public function especialidad(string $slug): void
    {
        $e = $this->c->especialidad($slug) ?? Response::noEncontrado();
        Response::vista('sitio/especialidad', [
            'e'              => $this->conExtras($e),
            'especialidades' => $this->c->especialidades(),
            'config'         => $this->c->config(),
        ]);
    }

    /** Suma el contenido que todavía no está en la base (config/especialidades.php). */
    private function conExtras(array $e): array
    {
        // Lo que se cargó en el panel (especialidad.extra) pisa al contenido de config/especialidades.php.
        $x = \App\Controllers\Admin\EscuelaController::extra($e);
        unset($e['extra']);
        return $e + ['extra' => $x];
    }

    // ------------------------------------------------------------ búsqueda y contacto

    public function buscar(): void
    {
        $q = trim(Request::query('q'));
        $corta = preg_match_all('/./su', $q) < 3;
        $r = $corta ? null : $this->c->buscar(substr($q, 0, 100));
        if (Request::pideJson()) {
            Response::datos($corta
                ? ['q' => $q, 'resultados' => null, 'aviso' => 'Escribí al menos 3 letras.']
                : ['q' => $q, 'resultados' => $r]);
        }
        $cfg = require BASE_PATH . '/config/buscador.php';
        $grupos = [];
        if ($r !== null) {
            $publico = ['alumnos' => 'Alumnos', 'familias' => 'Familias', 'ambos' => 'Alumnos y familias'];
            $grupos['Trámites'] = array_map(fn ($t) => [
                't' => $t['titulo'], 'url' => '/tramites/' . $t['slug'],
                'd' => implode(' · ', array_filter([$publico[$t['publico']] ?? null, $t['etiqueta'] ?: $t['bajada']])),
            ], $r['tramites']);
            $grupos['Páginas'] = array_merge(
                $this->paginasQueCoinciden($q, $cfg['paginas']),
                array_map(fn ($e) => ['t' => $e['nombre'], 'url' => '/especialidades/' . $e['slug'], 'd' => 'Especialidad'], $r['especialidades']),
                array_map(fn ($f) => ['t' => $f['pregunta'], 'url' => '/faq?q=' . rawurlencode($q), 'd' => 'Preguntas frecuentes'], $r['faq']),
            );
            $grupos['Noticias y agenda'] = array_merge(
                array_map(fn ($n) => ['t' => $n['titulo'], 'url' => '/noticias/' . $n['slug'], 'd' => 'Noticia · ' . fecha($n['publicada_en'], 'd/m/Y')], $r['noticias']),
                array_map(fn ($e) => ['t' => $e['titulo'], 'url' => '/agenda/' . $e['slug'], 'd' => 'Agenda · ' . fecha($e['inicio'], 'j') . ' ' . mes_corto((int) fecha($e['inicio'], 'n'))], $r['eventos']),
            );
            $grupos = array_filter($grupos);
        }
        Response::vista('sitio/buscar', [
            'q'      => $q,
            'corta'  => $corta,
            'grupos' => $grupos,
            'total'  => array_sum(array_map('count', $grupos)),
            'atajos' => $cfg['atajos'],
            'config' => $this->c->config(),
        ]);
    }

    /** Páginas fijas (config/buscador.php) cuyo título, descripción o palabras contienen todas las palabras buscadas. */
    private function paginasQueCoinciden(string $q, array $paginas): array
    {
        $plano = static fn (string $s): string => strtolower(strtr($s, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
            'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u', 'Ñ' => 'n', 'º' => '',
        ]));
        $palabras = array_filter(preg_split('/\s+/', $plano($q)), fn ($p) => strlen($p) >= 3);
        $salida = [];
        foreach ($paginas as [$titulo, $url, $desc, $claves]) {
            $texto = $plano("$titulo $desc $claves");
            $ok = $palabras !== [];
            foreach ($palabras as $p) {
                $ok = $ok && str_contains($texto, $p);
            }
            if ($ok) {
                $salida[] = ['t' => $titulo, 'url' => $url, 'd' => $desc];
            }
        }
        return $salida;
    }

    public function contacto(): void
    {
        Response::vista('sitio/contacto', [
            'zonas'  => $this->zonas('contacto'),
            'csrf'   => Csrf::token(),
            'config' => $this->c->config(),
        ]);
    }

    private function baseUrl(): string
    {
        return url_sitio();
    }
}
