<?php
declare(strict_types=1);

/*
 * Aplica las migraciones pendientes de db/migraciones/ a la base del .env.
 *   php bin/migrar.php            aplica las nuevas
 *   php bin/migrar.php --estado   solo muestra cuáles faltan
 *
 * Cada archivo NNN_nombre.sql se aplica una sola vez y queda anotado en la
 * tabla `migracion`. Antes de aplicar, verifica que la base sea la del sitio
 * nuevo (que tenga la tabla pagina_zona), para no tocar la base del sitio viejo.
 */

use App\Core\Database;

if (PHP_SAPI !== 'cli') {
    exit("Solo por consola.\n");
}

require dirname(__DIR__) . '/app/bootstrap.php';

$pdo = Database::pdo();
$base = $pdo->query('SELECT DATABASE()')->fetchColumn();
$soloEstado = in_array('--estado', $argv, true);

$tablas = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('pagina_zona', $tablas, true)) {
    fwrite(STDERR, "La base \"$base\" no parece la del sitio nuevo (no tiene pagina_zona). No se toca nada.\n"
        . "Revisá DB_NAME en el .env, o instalá desde cero con db/schema.sql.\n");
    exit(1);
}

$pdo->exec('CREATE TABLE IF NOT EXISTS migracion (
    nombre VARCHAR(150) NOT NULL,
    aplicada_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (nombre)
) ENGINE=InnoDB');

$aplicadas = $pdo->query('SELECT nombre FROM migracion')->fetchAll(PDO::FETCH_COLUMN);
$archivos = glob(BASE_PATH . '/db/migraciones/*.sql') ?: [];
sort($archivos);
$pendientes = array_filter($archivos, fn ($f) => !in_array(basename($f, '.sql'), $aplicadas, true));

echo "Base: $base\n";
if (!$pendientes) {
    echo "No hay migraciones pendientes.\n";
    exit(0);
}
foreach ($pendientes as $f) {
    echo ($soloEstado ? 'Pendiente: ' : 'Aplicando: ') . basename($f) . "\n";
}
if ($soloEstado) {
    exit(0);
}

foreach ($pendientes as $f) {
    $nombre = basename($f, '.sql');
    // Sin comentarios, separado por ";" al final de línea. (MySQL confirma solo cada
    // ALTER/CREATE, así que si una falla a la mitad hay que revisar a mano.)
    $sql = preg_replace('/^\s*--.*$/m', '', (string) file_get_contents($f));
    $sentencias = array_filter(array_map('trim', preg_split('/;\s*$/m', $sql)));
    try {
        foreach ($sentencias as $s) {
            $pdo->exec($s);
        }
    } catch (PDOException $e) {
        fwrite(STDERR, "\nFalló $nombre: {$e->getMessage()}\nSe frenó acá; las anteriores quedaron aplicadas.\n");
        exit(1);
    }
    $pdo->prepare('INSERT INTO migracion (nombre) VALUES (?)')->execute([$nombre]);
    echo "  ok\n";
}
echo "Listo.\n";
