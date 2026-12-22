<?php
/**
 * Layout del panel de gestión: menú lateral navy (AdminSide) + contenido sobre #F3F6FA.
 * La vista define $titulo, $panel (ítem activo del menú), $css y $js extra.
 * @var string $contenido
 */
$admin = \App\Core\Auth::admin();
$titulo = isset($titulo) && $titulo ? $titulo . ' · Panel EEST Nº 3' : 'Panel EEST Nº 3';
$items = \App\Admin\Menu::items($panel ?? 'Inicio', $admin);
$roles = ['admin' => 'Administración', 'editor' => 'Edición'];
?>
<!doctype html>
<html lang="es-AR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title><?= e($titulo) ?></title>
<link rel="icon" href="<?= e(asset('img/escudo.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Chivo:wght@100..900&family=Asap:wght@400..700&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/paginas.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/formulario.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/panel.css')) ?>">
<?php foreach ($css ?? [] as $hoja): ?>
<link rel="stylesheet" href="<?= e(asset($hoja)) ?>">
<?php endforeach ?>
</head>
<body class="pn">
<a class="pn-saltar" href="#contenido">Ir al contenido</a>
<aside class="pn-lado">
  <a class="pn-marca" href="/admin">
    <img src="<?= e(asset('img/escudo.png')) ?>" alt="">
    <span class="d">EEST Nº 3<small>Panel de gestión</small></span>
  </a>
  <nav aria-label="Panel">
    <?php foreach ($items as $i): ?>
    <a href="<?= e($i['href']) ?>"<?= $i['activo'] ? ' aria-current="page"' : '' ?>><?= e($i['nombre']) ?><?php if ($i['conteo']): ?><span><?= (int) $i['conteo'] ?></span><?php endif ?></a>
    <?php endforeach ?>
  </nav>
  <a class="pn-sitio" href="/">Ir al sitio de la escuela <span aria-hidden="true">↗</span></a>
  <div class="pn-usuario">
    <strong><?= e($admin['nombre']) ?></strong>
    <?= e($roles[$admin['rol']] ?? $admin['rol']) ?> ·
    <form method="post" action="/admin/salir"><?= \App\Core\Csrf::field() ?><button type="submit">Salir</button></form>
  </div>
</aside>
<main class="pn-main" id="contenido" data-csrf="<?= e(\App\Core\Csrf::token()) ?>">
<?= $contenido ?>
</main>
<div class="pn-aviso" role="status" aria-live="polite" hidden></div>
<script src="<?= e(asset('js/sesion.js')) ?>" defer></script>
<script src="<?= e(asset('js/panel.js')) ?>" defer></script>
<?php foreach ($js ?? [] as $script): ?>
<script src="<?= e(asset($script)) ?>" defer></script>
<?php endforeach ?>
</body>
</html>
