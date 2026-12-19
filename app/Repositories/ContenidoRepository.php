<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

/** Lecturas del sitio público. Solo devuelve lo publicado. */
final class ContenidoRepository
{
    private function filas(string $sql, array $params = []): array
    {
        $st = Database::pdo()->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    private function fila(string $sql, array $params = []): ?array
    {
        return $this->filas($sql, $params)[0] ?? null;
    }

    // ------------------------------------------------------------ noticias

    private const string NOTICIA_COLS = 'n.id, n.titulo, n.slug, n.bajada, n.portada, n.importante, n.publicada_en,
                                          c.nombre AS categoria, c.slug AS categoria_slug';

    public function ultimasNoticias(int $n = 3): array
    {
        return $this->filas(
            'SELECT ' . self::NOTICIA_COLS . ' FROM noticia n JOIN categoria c ON c.id = n.categoria_id
              WHERE n.estado = \'publicada\' ORDER BY n.importante DESC, n.publicada_en DESC LIMIT ' . $n
        );
    }

    public function noticias(?string $categoriaSlug, int $pagina, int $porPagina = 12): array
    {
        $where = 'n.estado = \'publicada\'';
        $params = [];
        if ($categoriaSlug) {
            $where .= ' AND c.slug = ?';
            $params[] = $categoriaSlug;
        }
        return Tabla::paginar(
            "FROM noticia n JOIN categoria c ON c.id = n.categoria_id WHERE $where",
            $params, 'n.publicada_en DESC', $pagina, $porPagina, self::NOTICIA_COLS
        );
    }

    public function noticia(string $slug): ?array
    {
        $n = $this->fila(
            'SELECT n.*, c.nombre AS categoria, c.slug AS categoria_slug, a.nombre AS autor
               FROM noticia n JOIN categoria c ON c.id = n.categoria_id LEFT JOIN admin a ON a.id = n.autor_id
              WHERE n.slug = ? AND n.estado = \'publicada\'',
            [$slug]
        );
        if ($n) {
            $n['fotos'] = $n['album_id'] ? $this->mediaPublica((int) $n['album_id']) : [];
            $n['relacionadas'] = $this->filas(
                'SELECT ' . self::NOTICIA_COLS . ' FROM noticia n JOIN categoria c ON c.id = n.categoria_id
                  WHERE n.estado = \'publicada\' AND n.categoria_id = ? AND n.id <> ? ORDER BY n.publicada_en DESC LIMIT 3',
                [$n['categoria_id'], $n['id']]
            );
            unset($n['autor_id'], $n['estado']);
        }
        return $n;
    }

    public function categorias(): array
    {
        return $this->filas(
            'SELECT c.nombre, c.slug, COUNT(n.id) AS cantidad FROM categoria c
               LEFT JOIN noticia n ON n.categoria_id = c.id AND n.estado = \'publicada\'
              GROUP BY c.id ORDER BY c.nombre'
        );
    }

    // ------------------------------------------------------------ agenda

    private const string EVENTO_COLS = 'id, titulo, slug, inicio, fin, todo_el_dia, lugar, portada';

    public function proximosEventos(int $n = 4): array
    {
        return $this->filas(
            'SELECT ' . self::EVENTO_COLS . ' FROM evento WHERE COALESCE(fin, inicio) >= NOW() ORDER BY inicio LIMIT ' . $n
        );
    }

    public function agenda(bool $pasados, int $pagina): array
    {
        return $pasados
            ? Tabla::paginar('FROM evento WHERE COALESCE(fin, inicio) < NOW()', [], 'inicio DESC', $pagina, 20, self::EVENTO_COLS)
            : Tabla::paginar('FROM evento WHERE COALESCE(fin, inicio) >= NOW()', [], 'inicio', $pagina, 20, self::EVENTO_COLS);
    }

    public function evento(string $slug): ?array
    {
        $e = $this->fila('SELECT * FROM evento WHERE slug = ?', [$slug]);
        if ($e) {
            $e['fotos'] = $e['album_id'] ? $this->mediaPublica((int) $e['album_id']) : [];
            unset($e['autor_id']);
        }
        return $e;
    }

    /** Para el feed .ics: próximos y los de los últimos 3 meses. */
    public function eventosCalendario(): array
    {
        return $this->filas('SELECT * FROM evento WHERE COALESCE(fin, inicio) >= NOW() - INTERVAL 3 MONTH ORDER BY inicio');
    }

    // ------------------------------------------------------------ galería

    public function albumes(int $pagina): array
    {
        return Tabla::paginar(
            'FROM album a WHERE a.publicado = 1', [], 'a.fecha DESC', $pagina, 12,
            'a.id, a.titulo, a.slug, a.fecha,
             (SELECT url FROM media m WHERE m.album_id = a.id AND m.tipo = \'foto\' ORDER BY m.orden, m.id LIMIT 1) AS portada,
             (SELECT COUNT(*) FROM media m WHERE m.album_id = a.id) AS cantidad'
        );
    }

    public function album(string $slug): ?array
    {
        $a = $this->fila('SELECT id, titulo, slug, fecha FROM album WHERE slug = ? AND publicado = 1', [$slug]);
        if ($a) {
            $a['media'] = $this->mediaPublica((int) $a['id']);
        }
        return $a;
    }

    /** Últimas fotos de álbumes publicados, con su álbum (tira de la home). */
    public function fotosRecientes(int $n = 8): array
    {
        return $this->filas(
            'SELECT m.url, m.alt, a.titulo AS album, a.slug AS album_slug
               FROM media m JOIN album a ON a.id = m.album_id
              WHERE a.publicado = 1 AND m.tipo = \'foto\'
              ORDER BY a.fecha DESC, m.orden, m.id LIMIT ' . $n
        );
    }

    /** Fotos de un álbum, solo si el álbum está publicado. */
    private function mediaPublica(int $albumId): array
    {
        return $this->filas(
            'SELECT m.tipo, m.url, m.alt FROM media m JOIN album a ON a.id = m.album_id
              WHERE m.album_id = ? AND a.publicado = 1 ORDER BY m.orden, m.id',
            [$albumId]
        );
    }

    // ------------------------------------------------------------ trámites, formularios y FAQ

    /** @param ?string $publico alumnos | familias | null (todos) */
    public function tramites(?string $publico = null, bool $soloDestacados = false): array
    {
        $where = ['1'];
        $params = [];
        if ($publico) {
            $where[] = '(publico = ? OR publico = \'ambos\')';
            $params[] = $publico;
        }
        if ($soloDestacados) {
            $where[] = 'destacado = 1';
        }
        return $this->filas(
            'SELECT id, titulo, slug, publico, donde_ir, destacado FROM tramite WHERE ' . implode(' AND ', $where) . ' ORDER BY destacado DESC, titulo',
            $params
        );
    }

    public function tramite(string $slug): ?array
    {
        $t = $this->fila('SELECT * FROM tramite WHERE slug = ?', [$slug]);
        if ($t) {
            $t['archivos'] = $this->filas(
                'SELECT a.id, a.titulo, a.tipo, a.ruta FROM archivo a JOIN tramite_archivo ta ON ta.archivo_id = a.id
                  WHERE ta.tramite_id = ? ORDER BY a.titulo',
                [$t['id']]
            );
        }
        return $t;
    }

    public function archivos(?string $tipo): array
    {
        return $tipo
            ? $this->filas('SELECT id, titulo, tipo, ruta, subido_en FROM archivo WHERE tipo = ? ORDER BY titulo', [$tipo])
            : $this->filas('SELECT id, titulo, tipo, ruta, subido_en FROM archivo ORDER BY tipo, titulo');
    }

    public function archivo(int $id): ?array
    {
        return $this->fila('SELECT id, titulo, tipo, ruta FROM archivo WHERE id = ?', [$id]);
    }

    /** @return array<string, list<array>> preguntas agrupadas por categoría */
    public function faq(): array
    {
        $grupos = [];
        foreach ($this->filas('SELECT pregunta, respuesta, categoria FROM faq ORDER BY categoria, orden, id') as $f) {
            $grupos[$f['categoria'] ?? 'general'][] = ['pregunta' => $f['pregunta'], 'respuesta' => $f['respuesta']];
        }
        return $grupos;
    }

    // ------------------------------------------------------------ especialidades

    public function especialidades(): array
    {
        return $this->filas('SELECT id, nombre, slug, descripcion, titulo_otorgado, imagen FROM especialidad ORDER BY orden, nombre');
    }

    public function especialidad(string $slug): ?array
    {
        $e = $this->fila('SELECT * FROM especialidad WHERE slug = ?', [$slug]);
        if ($e) {
            $e['diseno_curricular'] = $e['diseno_archivo_id'] ? $this->archivo((int) $e['diseno_archivo_id']) : null;
            $e['materias_por_anio'] = [];
            foreach ($this->filas('SELECT nombre, anio FROM materia WHERE especialidad_id = ? ORDER BY anio, nombre', [$e['id']]) as $m) {
                $e['materias_por_anio'][$m['anio']][] = $m['nombre'];
            }
            unset($e['diseno_archivo_id']);
        }
        return $e;
    }

    // ------------------------------------------------------------ inscripciones

    /** Períodos abiertos hoy y los que abren más adelante. */
    public function periodosVigentes(): array
    {
        $periodos = $this->filas(
            'SELECT id, tipo, ciclo_lectivo, apertura, cierre, (CURDATE() BETWEEN apertura AND cierre) AS abierto
               FROM periodo_inscripcion WHERE cierre >= CURDATE() ORDER BY apertura'
        );
        foreach ($periodos as &$p) {
            $p['abierto'] = (bool) $p['abierto'];
            $p['vacantes'] = $this->vacantes((int) $p['id']);
        }
        return $periodos;
    }

    /** @return array<int, int> año => cantidad */
    public function vacantes(int $periodoId): array
    {
        $st = Database::pdo()->prepare('SELECT anio, cantidad FROM vacante WHERE periodo_id = ? ORDER BY anio');
        $st->execute([$periodoId]);
        return $st->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    // ------------------------------------------------------------ búsqueda y config

    public function buscar(string $q): array
    {
        $like = Tabla::like($q);
        return [
            'noticias' => $this->filas(
                'SELECT titulo, slug, bajada, publicada_en FROM noticia
                  WHERE estado = \'publicada\' AND (titulo LIKE ? OR bajada LIKE ? OR cuerpo LIKE ?)
                  ORDER BY publicada_en DESC LIMIT 10',
                [$like, $like, $like]
            ),
            'tramites' => $this->filas(
                'SELECT titulo, slug, publico FROM tramite WHERE titulo LIKE ? OR pasos LIKE ? OR requisitos LIKE ? ORDER BY titulo LIMIT 10',
                [$like, $like, $like]
            ),
            'especialidades' => $this->filas(
                'SELECT nombre, slug FROM especialidad WHERE nombre LIKE ? OR descripcion LIKE ? ORDER BY orden LIMIT 10',
                [$like, $like]
            ),
            'faq' => $this->filas(
                'SELECT pregunta, respuesta, categoria FROM faq WHERE pregunta LIKE ? OR respuesta LIKE ? ORDER BY orden LIMIT 10',
                [$like, $like]
            ),
            'eventos' => $this->filas(
                'SELECT titulo, slug, inicio FROM evento WHERE titulo LIKE ? OR descripcion LIKE ? ORDER BY inicio DESC LIMIT 10',
                [$like, $like]
            ),
        ];
    }

    /** @return array<string, ?string> */
    public function config(): array
    {
        return Database::pdo()->query('SELECT clave, valor FROM config')->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
