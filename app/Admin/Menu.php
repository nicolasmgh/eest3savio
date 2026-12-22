<?php
declare(strict_types=1);

namespace App\Admin;

use App\Core\Database;
use App\Core\Rol;

/** Menú lateral del panel (AdminSide del canvas): ítems según el rol y sus conteos. */
final class Menu
{
    /** Ítems del menú: [nombre, href, rol requerido, clave del conteo]. */
    private const array ITEMS = [
        ['Inicio', '/admin', null, null],
        ['Noticias', '/admin/noticias', Rol::Editor, 'noticias'],
        ['Agenda', '/admin/eventos', Rol::Editor, 'eventos_proximos'],
        ['Galería', '/admin/albumes', Rol::Editor, null],
        ['Trámites', '/admin/tramites', Rol::Editor, null],
        ['Páginas', '/admin/paginas', Rol::Editor, 'paginas_sin_publicar'],
        // Escuela = Especialidades + Materias + Cursos y horarios (solapas)
        ['Escuela', '/admin/especialidades', Rol::Editor, null],
        ['Inscripciones', '/admin/inscripciones', Rol::Admin, 'inscripciones_nuevas'],
        // Mensajes = Contacto y empresas + Sugerencias y errores + Suscripciones (solapas)
        ['Mensajes', '/admin/mensajes', Rol::Admin, 'mensajes_pendientes'],
        ['Usuarios', '/admin/alumnos', Rol::Admin, null],
        ['Configuración', '/admin/configuracion', Rol::Admin, null],
    ];

    /**
     * Solapas de cada ítem del menú agrupado (arriba de la pantalla): [nombre, href, rol, conteo].
     * El conteo se muestra como "Nombre · N".
     */
    private const array SOLAPAS = [
        'Noticias' => [['Noticias', '/admin/noticias', Rol::Editor, null], ['Categorías', '/admin/categorias', Rol::Editor, null]],
        'Trámites' => [['Trámites', '/admin/tramites', Rol::Editor, null], ['Formularios', '/admin/archivos', Rol::Editor, null], ['Preguntas frecuentes', '/admin/faq', Rol::Editor, null]],
        'Escuela' => [['Especialidades', '/admin/especialidades', Rol::Editor, null], ['Materias', '/admin/materias', Rol::Editor, null], ['Cursos y horarios', '/admin/cursos', Rol::Admin, null]],
        'Inscripciones' => [['A la escuela', '/admin/inscripciones', Rol::Admin, null], ['Reinscripciones', '/admin/reinscripciones', Rol::Admin, null], ['A mesas', '/admin/mesas', Rol::Admin, null], ['Fechas y vacantes', '/admin/fechas', Rol::Admin, null]],
        'Mensajes' => [['Contacto y empresas', '/admin/mensajes', Rol::Admin, 'mensajes_sin_responder'], ['Sugerencias y errores', '/admin/sugerencias', Rol::Admin, 'sugerencias_pendientes'], ['Suscripciones', '/admin/suscripciones', Rol::Admin, null]],
    ];

    /** @return list<array{nombre:string, href:string, activo:bool}> */
    public static function solapas(string $grupo, string $activa, array $admin): array
    {
        $rol = Rol::from($admin['rol']);
        $conteos = self::conteos();
        $lista = [];
        foreach (self::SOLAPAS[$grupo] ?? [] as [$nombre, $href, $requiere, $clave]) {
            if ($requiere && !$rol->puede($requiere)) {
                continue;
            }
            $lista[] = ['nombre' => $clave ? $nombre . ' · ' . ($conteos[$clave] ?? 0) : $nombre, 'href' => $href, 'activo' => $nombre === $activa];
        }
        return $lista;
    }

    /** @return list<array{nombre:string, href:string, activo:bool, conteo:?int}> */
    public static function items(string $activo, array $admin): array
    {
        $rol = Rol::from($admin['rol']);
        $conteos = self::conteos();
        $items = [];
        foreach (self::ITEMS as [$nombre, $href, $requiere, $clave]) {
            if ($requiere && !$rol->puede($requiere)) {
                continue;
            }
            $n = $clave ? ($conteos[$clave] ?? 0) : null;
            $items[] = ['nombre' => $nombre, 'href' => $href, 'activo' => $nombre === $activo, 'conteo' => $n ?: null];
        }
        return $items;
    }

    /** Pendientes y conteos (los usa también el Inicio del panel). */
    public static function conteos(): array
    {
        static $c = null;
        if ($c !== null) {
            return $c;
        }
        $pdo = Database::pdo();
        $n = fn (string $sql): int => (int) $pdo->query($sql)->fetchColumn();
        $c = [
            'noticias'             => $n('SELECT COUNT(*) FROM noticia'),
            'eventos_proximos'     => $n('SELECT COUNT(*) FROM evento WHERE COALESCE(fin, inicio) >= CURDATE()'),
            'inscripciones_nuevas' => $n("SELECT COUNT(*) FROM inscripcion WHERE estado = 'nueva'"),
            'sugerencias_nuevas'   => $n("SELECT COUNT(*) FROM sugerencia WHERE estado = 'nueva'"),
            'mensajes_sin_leer'    => $n('SELECT COUNT(*) FROM mensaje_contacto WHERE leido = 0'),
            'mensajes_sin_responder' => $n('SELECT COUNT(*) FROM mensaje_contacto WHERE respondido_en IS NULL'),
            'sugerencias_pendientes' => $n("SELECT COUNT(*) FROM sugerencia WHERE estado <> 'resuelta'"),
            'paginas_sin_publicar' => $n("SELECT COUNT(*) FROM pagina WHERE estado = 'cambios_sin_publicar'"),
            'noticias_borrador'    => $n("SELECT COUNT(*) FROM noticia WHERE estado = 'borrador'"),
        ];
        $c['mensajes_pendientes'] = $c['mensajes_sin_responder'] + $c['sugerencias_pendientes'];
        return $c;
    }
}
