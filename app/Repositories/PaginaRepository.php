<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

/**
 * Páginas con diseño fijo y "zonas editables". El panel escribe en valor_borrador;
 * "publicar" lo copia a valor_publicado, que es lo único que lee el sitio.
 */
final class PaginaRepository
{
    public function todas(): array
    {
        return Database::pdo()->query('SELECT * FROM pagina ORDER BY titulo')->fetchAll();
    }

    /** Para el listado del panel: cada página con el nombre de quien la editó por última vez. */
    public function resumen(): array
    {
        return Database::pdo()->query(
            'SELECT p.*, a.nombre AS editado_por_nombre FROM pagina p LEFT JOIN admin a ON a.id = p.editado_por ORDER BY p.id'
        )->fetchAll();
    }

    public function porSlug(string $slug): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM pagina WHERE slug = ?');
        $st->execute([$slug]);
        return $st->fetch() ?: null;
    }

    /** @return list<array> zonas con sus valores ya decodificados */
    public function zonas(int $paginaId): array
    {
        $st = Database::pdo()->prepare('SELECT * FROM pagina_zona WHERE pagina_id = ? ORDER BY orden, id');
        $st->execute([$paginaId]);
        return array_map(function (array $z): array {
            $z['valor_borrador'] = json_decode((string) $z['valor_borrador'], true);
            $z['valor_publicado'] = json_decode((string) $z['valor_publicado'], true);
            $z['modificada'] = $z['valor_borrador'] !== $z['valor_publicado'];
            return $z;
        }, $st->fetchAll());
    }

    /** Lo que ve el público: [clave => valor publicado]. Con $borrador, la vista previa del panel. */
    public function publicada(string $slug, bool $borrador = false): ?array
    {
        $pagina = $this->porSlug($slug);
        if (!$pagina) {
            return null;
        }
        $zonas = [];
        foreach ($this->zonas((int) $pagina['id']) as $z) {
            $zonas[$z['clave']] = $borrador ? $z['valor_borrador'] : $z['valor_publicado'];
        }
        return ['titulo' => $pagina['titulo'], 'zonas' => $zonas];
    }

    public function zona(int $paginaId, string $clave): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM pagina_zona WHERE pagina_id = ? AND clave = ?');
        $st->execute([$paginaId, $clave]);
        return $st->fetch() ?: null;
    }

    public function guardarBorrador(int $paginaId, int $zonaId, mixed $valor, int $adminId): void
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE pagina_zona SET valor_borrador = ? WHERE id = ?')
            ->execute([json_encode($valor, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), $zonaId]);
        $this->recalcularEstado($paginaId, $adminId);
        $pdo->commit();
    }

    public function publicar(int $paginaId, int $adminId): void
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE pagina_zona SET valor_publicado = valor_borrador WHERE pagina_id = ?')->execute([$paginaId]);
        $pdo->prepare("UPDATE pagina SET estado = 'publicada', editado_por = ?, editado_en = NOW(), publicado_en = NOW() WHERE id = ?")
            ->execute([$adminId, $paginaId]);
        $pdo->commit();
    }

    public function descartar(int $paginaId, int $adminId): void
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        $pdo->prepare('UPDATE pagina_zona SET valor_borrador = valor_publicado WHERE pagina_id = ?')->execute([$paginaId]);
        $this->recalcularEstado($paginaId, $adminId);
        $pdo->commit();
    }

    private function recalcularEstado(int $paginaId, int $adminId): void
    {
        // JSON_EXTRACT normaliza el JSON para comparar valores y no textos.
        $st = Database::pdo()->prepare(
            'SELECT COUNT(*) FROM pagina_zona WHERE pagina_id = ?
               AND NOT (JSON_EXTRACT(valor_borrador, \'$\') <=> JSON_EXTRACT(valor_publicado, \'$\'))'
        );
        $st->execute([$paginaId]);
        $estado = $st->fetchColumn() > 0 ? 'cambios_sin_publicar' : 'publicada';
        Database::pdo()
            ->prepare('UPDATE pagina SET estado = ?, editado_por = ?, editado_en = NOW() WHERE id = ?')
            ->execute([$estado, $adminId, $paginaId]);
    }
}
