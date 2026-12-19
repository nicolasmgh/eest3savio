<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class AdminRepository
{
    private const COLS = 'id, nombre, email, password_hash, rol, activo, ultimo_ingreso';

    public function find(int $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT ' . self::COLS . ' FROM admin WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $st = Database::pdo()->prepare('SELECT ' . self::COLS . ' FROM admin WHERE email = ?');
        $st->execute([$email]);
        return $st->fetch() ?: null;
    }

    public function registrarIngreso(int $id): void
    {
        Database::pdo()->prepare('UPDATE admin SET ultimo_ingreso = NOW() WHERE id = ?')->execute([$id]);
    }

    public function actualizarHash(int $id, string $hash): void
    {
        Database::pdo()->prepare('UPDATE admin SET password_hash = ? WHERE id = ?')->execute([$hash, $id]);
    }
}
