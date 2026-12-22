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

    /** Días que una noticia "Importante" se destaca arriba de las demás. Después sigue publicada como cualquiera. */
    public const int IMPORTANTE_DIAS = 30;

    /** destacada = importante y publicada hace menos de IMPORTANTE_DIAS. */
    private const string NOTICIA_COLS = 'n.id, n.titulo, n.slug, n.bajada, n.portada, n.importante, n.publicada_en,
                                          (n.importante = 1 AND n.publicada_en >= NOW() - INTERVAL ' . self::IMPORTANTE_DIAS . ' DAY) AS destacada,
                                          c.nombre AS categoria, c.slug AS categoria_slug';

    /**
     * Para la Home y la portada de Novedades: primero las importantes vigentes (la más nueva
     * arriba); si no hay ninguna, va primero la última noticia.
     */
    public function ultimasNoticias(int $n = 3): array
    {
        return $this->filas(
            'SELECT ' . self::NOTICIA_COLS . ' FROM noticia n JOIN categoria c ON c.id = n.categoria_id
              WHERE n.estado = \'publicada\' ORDER BY destacada DESC, n.publicada_en DESC LIMIT ' . $n
        );
    }

    /** @param bool $soloImportantes chip "Importante" */
    public function noticias(?string $categoriaSlug, int $pagina, int $porPagina = 12, bool $soloImportantes = false): array
    {
        $where = 'n.estado = \'publicada\'';
        $params = [];
        if ($categoriaSlug) {
            $where .= ' AND c.slug = ?';
            $params[] = $categoriaSlug;
        }
        if ($soloImportantes) {
            $where .= ' AND n.importante = 1';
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

    private const string EVENTO_COLS = 'id, titulo, slug, inicio, fin, todo_el_dia, lugar, portada, publico, etiqueta';

    /** @param ?string $publico alumnos | familias: trae los de ese público y los de "todos". null = todos los eventos. */
    public function proximosEventos(int $n = 4, ?string $publico = null): array
    {
        $where = 'COALESCE(fin, inicio) >= NOW()';
        $params = [];
        if ($publico) {
            $where .= " AND publico IN (?, 'todos')";
            $params[] = $publico;
        }
        return $this->filas('SELECT ' . self::EVENTO_COLS . " FROM evento WHERE $where ORDER BY inicio LIMIT " . $n, $params);
    }

    /** Próximo evento (o en curso) con esa etiqueta. Ej.: 'Mesas' para "Mesas: anotate hasta el DD/MM". */
    public function proximoEventoConEtiqueta(string $etiqueta): ?array
    {
        return $this->fila(
            'SELECT ' . self::EVENTO_COLS . ' FROM evento WHERE etiqueta = ? AND COALESCE(fin, inicio) >= NOW() ORDER BY inicio LIMIT 1',
            [$etiqueta]
        );
    }

    public function agenda(bool $pasados, int $pagina): array
    {
        return $pasados
            ? Tabla::paginar('FROM evento WHERE COALESCE(fin, inicio) < NOW()', [], 'inicio DESC', $pagina, 20, self::EVENTO_COLS)
            : Tabla::paginar('FROM evento WHERE COALESCE(fin, inicio) >= NOW()', [], 'inicio', $pagina, 20, self::EVENTO_COLS);
    }

    /**
     * Calendario: eventos que tocan ese mes (también los de varios días que empiezan
     * antes o terminan después), con descripción.
     */
    public function eventosDelMes(int $anio, int $mes): array
    {
        $desde = sprintf('%04d-%02d-01 00:00:00', $anio, $mes);
        $hasta = (new \DateTimeImmutable($desde))->modify('first day of next month')->format('Y-m-d H:i:s');
        return $this->filas(
            'SELECT ' . self::EVENTO_COLS . ', descripcion FROM evento
              WHERE inicio < ? AND COALESCE(fin, inicio) >= ? ORDER BY inicio',
            [$hasta, $desde]
        );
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

    /**
     * @param ?string $categoria Salidas, Talleres... (null = todas)
     * @param bool $soloConVideo chip "Videos"
     */
    public function albumes(int $pagina = 1, ?string $categoria = null, bool $soloConVideo = false, int $porPagina = 12): array
    {
        $where = 'a.publicado = 1';
        $params = [];
        if ($categoria) {
            $where .= ' AND a.categoria = ?';
            $params[] = $categoria;
        }
        if ($soloConVideo) {
            $where .= ' AND EXISTS (SELECT 1 FROM media v WHERE v.album_id = a.id AND v.tipo = \'video\')';
        }
        $res = Tabla::paginar(
            "FROM album a WHERE $where", $params, 'a.fecha DESC', $pagina, $porPagina,
            'a.id, a.titulo, a.slug, a.fecha, a.categoria,
             (SELECT url FROM media m WHERE m.album_id = a.id AND m.tipo = \'foto\' ORDER BY m.orden, m.id LIMIT 1) AS portada,
             (SELECT COUNT(*) FROM media m WHERE m.album_id = a.id) AS cantidad,
             (SELECT COUNT(*) FROM media m WHERE m.album_id = a.id AND m.tipo = \'video\') AS videos'
        );
        foreach ($res['items'] as &$a) {
            $a['tiene_video'] = $a['videos'] > 0;
        }
        return $res;
    }

    /** Categorías de los álbumes publicados, con cuántos hay de cada una. */
    public function categoriasGaleria(): array
    {
        return $this->filas(
            'SELECT categoria, COUNT(*) AS cantidad FROM album
              WHERE publicado = 1 AND categoria IS NOT NULL GROUP BY categoria ORDER BY categoria'
        );
    }

    public function album(string $slug): ?array
    {
        $a = $this->fila('SELECT id, titulo, slug, fecha, categoria FROM album WHERE slug = ? AND publicado = 1', [$slug]);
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
            'SELECT id, titulo, slug, bajada, etiqueta, publico, quien, plazo, como, enlace, donde_ir, destacado, orden
               FROM tramite WHERE ' . implode(' AND ', $where) . ' ORDER BY destacado DESC, orden, titulo',
            $params
        );
    }

    public function tramite(string $slug): ?array
    {
        $t = $this->fila('SELECT * FROM tramite WHERE slug = ?', [$slug]);
        if ($t) {
            $t['archivos'] = $this->filas(
                'SELECT a.id, a.titulo, a.descripcion, a.tipo, a.requiere_aprobacion, a.ruta FROM archivo a JOIN tramite_archivo ta ON ta.archivo_id = a.id
                  WHERE ta.tramite_id = ? ORDER BY a.titulo',
                [$t['id']]
            );
        }
        return $t;
    }

    private const string ARCHIVO_COLS = 'a.id, a.titulo, a.descripcion, a.tipo, a.requiere_aprobacion, a.ruta, a.subido_en,
                                          a.grupo_id, g.nombre AS grupo';

    public function archivos(?string $tipo): array
    {
        $desde = 'FROM archivo a LEFT JOIN archivo_grupo g ON g.id = a.grupo_id';
        return $tipo
            ? $this->filas('SELECT ' . self::ARCHIVO_COLS . " $desde WHERE a.tipo = ? ORDER BY a.titulo", [$tipo])
            : $this->filas('SELECT ' . self::ARCHIVO_COLS . " $desde ORDER BY a.tipo, a.titulo");
    }

    /**
     * Pantalla Formularios: grupos (Salidas educativas, Asistencia, ...) con sus archivos.
     * @return list<array{id:int, nombre:string, descripcion:?string, archivos:list<array>}>
     */
    public function archivosPorGrupo(): array
    {
        $grupos = $this->filas('SELECT id, nombre, descripcion FROM archivo_grupo ORDER BY orden, nombre');
        $archivos = $this->filas(
            'SELECT ' . self::ARCHIVO_COLS . ' FROM archivo a JOIN archivo_grupo g ON g.id = a.grupo_id ORDER BY a.titulo'
        );
        foreach ($grupos as &$g) {
            $g['archivos'] = array_values(array_filter($archivos, fn ($a) => $a['grupo_id'] === $g['id']));
        }
        return $grupos;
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

    /** @return array<string, string> clave => nombre de los temas de preguntas frecuentes, en orden */
    public function faqTemas(): array
    {
        try {
            return array_column($this->filas('SELECT clave, nombre FROM faq_tema ORDER BY orden, nombre'), 'nombre', 'clave');
        } catch (\PDOException) {
            return []; // base sin la migración 015: la vista usa los nombres de siempre
        }
    }

    // ------------------------------------------------------------ cursos

    /** Cursos con turno, horarios, contraturno, taller, preceptor, especialidad y PDF de horario. */
    public function cursos(?int $anio = null, ?int $id = null): array
    {
        $where = $id ? 'WHERE c.id = ?' : ($anio ? 'WHERE c.anio = ?' : '');
        return $this->filas(
            "SELECT c.id, c.anio, c.division, c.turno, TIME_FORMAT(c.entrada, '%H:%i') AS entrada,
                    TIME_FORMAT(c.salida, '%H:%i') AS salida, c.contraturno, c.taller, c.preceptor,
                    e.nombre AS especialidad, e.slug AS especialidad_slug,
                    ar.titulo AS horario_titulo, ar.ruta AS horario_pdf
               FROM curso c
               LEFT JOIN especialidad e ON e.id = c.especialidad_id
               LEFT JOIN archivo ar ON ar.id = c.horario_archivo_id
               $where ORDER BY c.anio, c.division",
            $id ? [$id] : ($anio ? [$anio] : [])
        );
    }

    // ------------------------------------------------------------ especialidades

    public function especialidades(): array
    {
        return $this->filas('SELECT id, nombre, slug, descripcion, titulo_otorgado, imagen, extra FROM especialidad ORDER BY orden, nombre');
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

    /** Lo mismo, sin vacantes: para la tarjeta del menú (se arma en cada página). */
    public function periodosParaMenu(): array
    {
        return array_map(fn ($p) => ['abierto' => (bool) $p['abierto']] + $p, $this->filas(
            'SELECT ciclo_lectivo, apertura, cierre, (CURDATE() BETWEEN apertura AND cierre) AS abierto
               FROM periodo_inscripcion WHERE cierre >= CURDATE() ORDER BY apertura'
        ));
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
                'SELECT titulo, slug, bajada, etiqueta, publico FROM tramite WHERE titulo LIKE ? OR bajada LIKE ? OR pasos LIKE ? OR requisitos LIKE ? ORDER BY titulo LIMIT 10',
                [$like, $like, $like, $like]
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
                'SELECT titulo, slug, inicio, etiqueta FROM evento WHERE titulo LIKE ? OR descripcion LIKE ? ORDER BY inicio DESC LIMIT 10',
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
