<?php
/**
 * Grilla de tarjetas de especialidad (la de la Home), reusada en Ciclo Básico.
 * @var list<array> $especialidades
 * @var array{href:string, etiqueta:string, titulo:string, texto:string} $primera  tarjeta azul del principio
 */
?>
<div class="especialidades">
  <a class="card esp esp--basico" href="<?= e($primera['href']) ?>">
    <span class="eyebrow esp__anios"><?= e($primera['etiqueta']) ?></span>
    <h3 class="d esp__titulo-basico"><?= e($primera['titulo']) ?></h3>
    <p class="esp__texto-basico"><?= e($primera['texto']) ?></p>
    <span class="ar esp__flecha" aria-hidden="true">↘</span>
  </a>
  <?php foreach ($especialidades as $esp): ?>
  <a class="card esp" href="/especialidades/<?= e($esp['slug']) ?>">
    <?php if ($esp['imagen']): ?>
    <img class="esp__img" src="<?= e($esp['imagen']) ?>" alt="" loading="lazy">
    <?php else: ?>
    <span class="esp__img esp__img--vacia" aria-hidden="true"></span>
    <?php endif ?>
    <span class="esp__cuerpo">
      <span class="eyebrow esp__anios">4º a 7º año</span>
      <h3 class="d esp__titulo"><?= e($esp['nombre']) ?></h3>
      <?php if ($esp['descripcion']): ?>
      <p class="esp__texto"><?= e($esp['descripcion']) ?></p>
      <?php endif ?>
      <span class="ar esp__flecha" aria-hidden="true">↘</span>
    </span>
  </a>
  <?php endforeach ?>
</div>
