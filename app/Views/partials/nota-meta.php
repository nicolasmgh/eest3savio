<?php /** Etiqueta + fecha de una noticia. @var array $n */ ?>
<span class="nota-meta">
  <?php if (!empty($n['importante'])): ?>
  <span class="etiqueta etiqueta--importante">Importante</span>
  <?php else: ?>
  <span class="etiqueta"><?= e($n['categoria']) ?></span>
  <?php endif ?>
  <time datetime="<?= e(fecha($n['publicada_en'], 'Y-m-d')) ?>"><?= e(fecha($n['publicada_en'], 'd / m / Y')) ?></time>
</span>
