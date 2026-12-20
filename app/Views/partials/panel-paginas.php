<?php
/**
 * Pie de los listados del panel: "Mostrando 1–20 de 54" + anterior/siguiente.
 * @var array{items:array, total:int, pagina:int, paginas:int} $res
 * @var int $porPagina
 */
$porPagina ??= 20;
$desde = $res['total'] ? ($res['pagina'] - 1) * $porPagina + 1 : 0;
$hasta = ($res['pagina'] - 1) * $porPagina + count($res['items']);
$url = static function (int $pagina): string {
    $q = $_GET;
    $q['pagina'] = $pagina;
    return '?' . http_build_query($q);
};
?>
<div class="pn-pie-tabla">
  <span>Mostrando <?= $desde ?>–<?= $hasta ?> de <?= (int) $res['total'] ?></span>
  <?php if ($res['paginas'] > 1): ?>
  <nav class="pn-paginas" aria-label="Páginas">
    <?php if ($res['pagina'] > 1): ?><a href="<?= e($url($res['pagina'] - 1)) ?>" aria-label="Página anterior">←</a><?php else: ?><span aria-hidden="true">←</span><?php endif ?>
    <?php if ($res['pagina'] < $res['paginas']): ?><a href="<?= e($url($res['pagina'] + 1)) ?>" aria-label="Página siguiente">→</a><?php else: ?><span aria-hidden="true">→</span><?php endif ?>
  </nav>
  <?php endif ?>
</div>
