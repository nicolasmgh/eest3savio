<?php

/**
 * Data Access Layer para Suscriptores del Newsletter
 * 
 * Maneja todas las operaciones de base de datos relacionadas
 * con la tabla newsletter_suscriptores.
 * 
 * @package App\Models\DAL
 */
class SuscriptorDAL extends DAL
{
    /**
     * Convierte un registro de BD en objeto Suscriptor
     * 
     * @param array $row Fila de la base de datos
     * @return Suscriptor
     */
    protected function doLoad(array $row): Suscriptor
    {
        return new Suscriptor(
            $row['email'],
            (int) $row['id'],
            new DateTime($row['fecha_suscripcion']),
            (bool) $row['activo'],
            $row['token_baja'] ?? null
        );
    }

    /**
     * Inserta un nuevo suscriptor
     */
    public function insertSuscriptor(Suscriptor $suscriptor): bool
    {
        return $this->execute(
            "INSERT INTO newsletter_suscriptores (email, token_baja) 
             VALUES (:email, :token_baja)",
            [
                'email' => $suscriptor->getEmail(),
                'token_baja' => $suscriptor->getTokenBaja()
            ]
        );
    }

    /**
     * Obtiene todos los suscriptores activos
     */
    public function getSuscriptoresActivos(): array
    {
        $pdo = $this->conectar();
        $stmt = $pdo->query("SELECT * FROM newsletter_suscriptores WHERE activo = 1 ORDER BY fecha_suscripcion DESC");
        
        $suscriptores = [];
        while ($fila = $stmt->fetch()) {
            $suscriptores[] = $this->doLoad($fila);
        }

        return $suscriptores;
    }

    /**
     * Obtiene todos los suscriptores (activos e inactivos)
     */
    public function getAllSuscriptores(): array
    {
        $pdo = $this->conectar();
        $stmt = $pdo->query("SELECT * FROM newsletter_suscriptores ORDER BY fecha_suscripcion DESC");
        
        $suscriptores = [];
        while ($fila = $stmt->fetch()) {
            $suscriptores[] = $this->doLoad($fila);
        }

        return $suscriptores;
    }

    /**
     * Busca un suscriptor por email
     */
    public function getSuscriptorByEmail(string $email): ?Suscriptor
    {
        return $this->getOne(
            "SELECT * FROM newsletter_suscriptores WHERE email = :email",
            ['email' => $email]
        );
    }

    /**
     * Busca un suscriptor por token de baja
     */
    public function getSuscriptorByToken(string $token): ?Suscriptor
    {
        return $this->getOne(
            "SELECT * FROM newsletter_suscriptores WHERE token_baja = :token",
            ['token' => $token]
        );
    }

    /**
     * Da de baja un suscriptor (lo marca como inactivo)
     */
    public function darDeBaja(string $token): bool
    {
        return $this->execute(
            "UPDATE newsletter_suscriptores SET activo = 0 WHERE token_baja = :token",
            ['token' => $token]
        );
    }

    /**
     * Reactiva un suscriptor
     */
    public function reactivar(string $email): bool
    {
        return $this->execute(
            "UPDATE newsletter_suscriptores SET activo = 1 WHERE email = :email",
            ['email' => $email]
        );
    }

    /**
     * Elimina un suscriptor permanentemente
     */
    public function eliminarSuscriptor(int $id): bool
    {
        return $this->execute(
            "DELETE FROM newsletter_suscriptores WHERE id = :id",
            ['id' => $id]
        );
    }

    /**
     * Verifica si un email ya está suscrito
     */
    public function existeEmail(string $email): bool
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM newsletter_suscriptores WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetchColumn() > 0;
    }

    /**
     * Cuenta los suscriptores activos
     */
    public function contarActivos(): int
    {
        $pdo = $this->conectar();
        $stmt = $pdo->query("SELECT COUNT(*) FROM newsletter_suscriptores WHERE activo = 1");
        return (int) $stmt->fetchColumn();
    }
}
