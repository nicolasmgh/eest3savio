<?php
declare(strict_types=1);

namespace App\Core;

use PDO;

/** Conexión PDO única (lazy). PDO::connect devuelve el driver específico (Pdo\Mysql). */
final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $c = (require BASE_PATH . '/config/app.php')['db'];
            $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $c['host'], $c['port'], $c['name']);
            self::$pdo = PDO::connect($dsn, $c['user'], $c['pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            // Misma hora en PHP y en la base (NOW(), CURDATE(), DEFAULT CURRENT_TIMESTAMP).
            self::$pdo->exec("SET time_zone = '" . (new \DateTimeImmutable())->format('P') . "'");
        }
        return self::$pdo;
    }
}
