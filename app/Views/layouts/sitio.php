<?php
/**
 * Layout del sitio público.
 * @var string $contenido  HTML de la vista
 * @var ?string $titulo
 * @var ?array $css  hojas extra (rutas dentro de public/)
 * @var ?array $js   scripts extra
 * @var ?array $config  tabla config (contacto, redes)
 * @var ?bool $navSobre  nav transparente sobre el hero (home)
 * @var ?bool $cierre  false: la página cierra con su propia franja y el footer va sin "¿Dudas?"
 */
$config ??= [];
$titulo = isset($titulo) && $titulo ? $titulo . ' · EEST Nº 3 "Eva Perón"' : 'EEST Nº 3 "Eva Perón" · Maquinista Savio';
?>
<!doctype html>
<html lang="es-AR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($titulo) ?></title>
<link rel="icon" href="<?= e(asset('img/escudo.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Chivo:wght@100..900&family=Asap:wght@400..700&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/components.css')) ?>">
<?php foreach ($css ?? [] as $hoja): ?>
<link rel="stylesheet" href="<?= e(asset($hoja)) ?>">
<?php endforeach ?>
</head>
<body>
<?= \App\Core\View::partial('nav', ['sobre' => $navSobre ?? false, 'menu' => \App\Support\Menu::principal($especialidades ?? null)]) ?>
<main id="contenido">
<?= $contenido ?>
</main>
<?= \App\Core\View::partial('footer', ['config' => $config, 'cierre' => $cierre ?? true]) ?>
<?php if (en_previa()): ?>
<div class="aviso-previa" role="status"><strong>Vista previa</strong> Así se vería la página con los cambios sin publicar. <a href="/admin/paginas">Volver al panel</a></div>
<?php endif ?>
<script src="<?= e(asset('js/sesion.js')) ?>" defer></script>
<script src="<?= e(asset('js/sitio.js')) ?>" defer></script>
<?php foreach ($js ?? [] as $script): ?>
<script src="<?= e(asset($script)) ?>" defer></script>
<?php endforeach ?>
</body>
</html>
