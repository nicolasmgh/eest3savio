<?php
// Conexión directa para setup
$config = parse_ini_file(__DIR__ . '/../app/config/db.ini', true);
$db = $config['database'];

try {
    $pdo = new PDO(
        "mysql:host={$db['host']};dbname={$db['db']};charset=utf8mb4",
        $db['user'],
        $db['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    $sql = file_get_contents(__DIR__ . '/newsletter_suscriptores.sql');
    $pdo->exec($sql);
    echo "Tabla newsletter_suscriptores creada exitosamente.\n";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
