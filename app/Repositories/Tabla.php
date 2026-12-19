<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

/**
 * Acceso genérico a una tabla (ABM del panel). Los nombres de columnas salen
 * siempre del código (reglas de cada recurso), nunca de lo que manda el usuario.
 */
final class Tabla
{
    public function __construct(public readonly string $nombre, private readonly string $pk = 'id')
    {
        self::ident($nombre);
    }

    public function find(int $id): ?array
    {
        $st = Database::pdo()->prepare("SELECT * FROM `{$this->nombre}` WHERE `{$this->pk}` = ?");
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function insert(array $datos): int
    {
        $cols = array_keys($datos);
        array_walk($cols, self::ident(...));
        $sql = sprintf(
            'INSERT INTO `%s` (`%s`) VALUES (%s)',
            $this->nombre,
            implode('`, `', $cols),
            implode(', ', array_fill(0, count($cols), '?'))
        );
        Database::pdo()->prepare($sql)->execute(array_values($datos));
        return (int) Database::pdo()->lastInsertId();
    }

    public function update(int $id, array $datos): void
    {
        if (!$datos) {
            return;
        }
        $set = implode(', ', array_map(fn ($c) => '`' . self::ident($c) . '` = ?', array_keys($datos)));
        Database::pdo()
            ->prepare("UPDATE `{$this->nombre}` SET $set WHERE `{$this->pk}` = ?")
            ->execute([...array_values($datos), $id]);
    }

    public function delete(int $id): bool
    {
        $st = Database::pdo()->prepare("DELETE FROM `{$this->nombre}` WHERE `{$this->pk}` = ?");
        $st->execute([$id]);
        return $st->rowCount() > 0;
    }

    /**
     * Listado paginado. $where y $orden vienen del código; los valores van en $params.
     * @return array{items: array, total: int, pagina: int, paginas: int}
     */
    public function listar(string $where = '1', array $params = [], string $orden = 'id DESC', int $pagina = 1, int $porPagina = 20): array
    {
        return self::paginar("FROM `{$this->nombre}` WHERE $where", $params, $orden, $pagina, $porPagina);
    }

    /** Pagina cualquier consulta: $desde = "FROM ... WHERE ..." */
    public static function paginar(string $desde, array $params, string $orden, int $pagina, int $porPagina, string $select = '*'): array
    {
        $pdo = Database::pdo();
        $st = $pdo->prepare("SELECT COUNT(*) $desde");
        $st->execute($params);
        $total = (int) $st->fetchColumn();

        $pagina = max(1, $pagina);
        $st = $pdo->prepare("SELECT $select $desde ORDER BY $orden LIMIT ? OFFSET ?");
        foreach (array_values($params) as $i => $v) {
            $st->bindValue($i + 1, $v);
        }
        $st->bindValue(count($params) + 1, $porPagina, PDO::PARAM_INT);
        $st->bindValue(count($params) + 2, ($pagina - 1) * $porPagina, PDO::PARAM_INT);
        $st->execute();

        return [
            'items'   => $st->fetchAll(),
            'total'   => $total,
            'pagina'  => $pagina,
            'paginas' => max(1, (int) ceil($total / $porPagina)),
        ];
    }

    /** Escapa comodines para LIKE. */
    public static function like(string $texto): string
    {
        return '%' . addcslashes($texto, '%_\\') . '%';
    }

    private static function ident(string $nombre): string
    {
        return preg_match('/^\w+$/', $nombre) ? $nombre : throw new \LogicException("Identificador inválido: $nombre");
    }
}
