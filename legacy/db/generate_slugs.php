<?php
/**
 * Script para generar slugs de noticias y eventos existentes
 * Ejecutar UNA vez después de correr add_slugs.sql
 * 
 * Uso: php generate_slugs.php
 */

require_once __DIR__ . '/../app/config/require.php';

echo "Generando slugs...\n\n";

// Noticias
$noticiaDAL = new NoticiaDAL();
$pdo = new PDO("mysql:host=localhost;dbname=eest3savio;charset=utf8mb4", "root", "0906");

$stmt = $pdo->query("SELECT id, titulo FROM noticias WHERE slug IS NULL OR slug = ''");
$noticias = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "Noticias sin slug: " . count($noticias) . "\n";

foreach ($noticias as $noticia) {
    $slug = generarSlug($noticia['titulo']);
    $update = $pdo->prepare("UPDATE noticias SET slug = :slug WHERE id = :id");
    $update->execute(['slug' => $slug, 'id' => $noticia['id']]);
    echo "  [{$noticia['id']}] {$noticia['titulo']} → {$slug}\n";
}

// Eventos
$stmt = $pdo->query("SELECT id, titulo FROM eventos WHERE slug IS NULL OR slug = ''");
$eventos = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "\nEventos sin slug: " . count($eventos) . "\n";

foreach ($eventos as $evento) {
    $slug = generarSlug($evento['titulo']);
    $update = $pdo->prepare("UPDATE eventos SET slug = :slug WHERE id = :id");
    $update->execute(['slug' => $slug, 'id' => $evento['id']]);
    echo "  [{$evento['id']}] {$evento['titulo']} → {$slug}\n";
}

echo "\n✅ Listo!\n";
