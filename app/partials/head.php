<?php
/** @var string $titulo  Título de la página (opcional) */
/** @var string[] $estilos  CSS extra de la página (opcional) */
$titulo = isset($titulo) ? $titulo . ' · ' . SITIO_NOMBRE : SITIO_NOMBRE;
$estilos = $estilos ?? [];
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo) ?></title>
<link rel="icon" href="<?= asset('assets/img/escudo.png') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,400..900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('assets/css/tokens.css') ?>">
<link rel="stylesheet" href="<?= asset('assets/css/base.css') ?>">
<link rel="stylesheet" href="<?= asset('assets/css/components.css') ?>">
<?php foreach ($estilos as $css): ?>
<link rel="stylesheet" href="<?= asset($css) ?>">
<?php endforeach; ?>
</head>
<body>
