<?php
/** Subnav de Novedades (Noticias / Agenda / Galería). @var string $actual  noticias | agenda | galeria */
$items = ['noticias' => ['Noticias', '/noticias'], 'agenda' => ['Agenda', '/agenda'], 'galeria' => ['Galería', '/galeria']];
?>
<nav class="subnav d" aria-label="Novedades">
  <?php foreach ($items as $clave => [$texto, $href]): ?>
  <a href="<?= $href ?>"<?= $clave === $actual ? ' aria-current="page"' : '' ?>><?= $texto ?></a>
  <?php endforeach ?>
</nav>
