<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;

final class AlumnoRepository
{
    private const COLS = 'id, legajo, dni, nombre, apellido, email, curso_id, password_hash,
                          debe_cambiar_pass, activo, ultimo_ingreso';

    public function find(int $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT ' . self::COLS . ' FROM alumno WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public function findByLegajo(string $legajo): ?array
    {
        $st = Database::pdo()->prepare('SELECT ' . self::COLS . ' FROM alumno WHERE legajo = ?');
        $st->execute([$legajo]);
        return $st->fetch() ?: null;
    }

    public function registrarIngreso(int $id): void
    {
        Database::pdo()->prepare('UPDATE alumno SET ultimo_ingreso = NOW() WHERE id = ?')->execute([$id]);
    }

    public function actualizarHash(int $id, string $hash): void
    {
        Database::pdo()->prepare('UPDATE alumno SET password_hash = ? WHERE id = ?')->execute([$hash, $id]);
    }

    /** Cambio hecho por el alumno: deja de estar obligado a cambiarla. */
    public function cambiarPassword(int $id, string $nueva): void
    {
        Database::pdo()
            ->prepare('UPDATE alumno SET password_hash = ?, debe_cambiar_pass = 0 WHERE id = ?')
            ->execute([password_hash($nueva, PASSWORD_DEFAULT), $id]);
    }

    /** Reset desde el admin: la contraseña vuelve a ser el DNI y se exige cambiarla. */
    public function resetPassword(int $id): bool
    {
        $a = $this->find($id);
        if (!$a) {
            return false;
        }
        Database::pdo()
            ->prepare('UPDATE alumno SET password_hash = ?, debe_cambiar_pass = 1 WHERE id = ?')
            ->execute([password_hash($a['dni'], PASSWORD_DEFAULT), $id]);
        return true;
    }
}
