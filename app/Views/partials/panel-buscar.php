<?php
/**
 * Buscador de los listados del panel (GET ?q=, conserva los filtros). Busca con Enter.
 * @var string $placeholder
 * @var string $etiqueta
 */
$q = $_GET['q'] ?? '';
?>
<form class="pn-buscar" method="get" role="search">
  <?php foreach ($_GET as $k => $v): if ($k === 'q' || $k === 'pagina' || !is_string($v)) continue; ?>
  <input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>">
  <?php endforeach ?>
  <label class="visually-hidden" for="pn-q"><?= e($etiqueta) ?></label>
  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><path d="M20 20l-4-4"></path></svg>
  <input id="pn-q" type="search" name="q" value="<?= e(is_string($q) ? $q : '') ?>" placeholder="<?= e($placeholder) ?>">
</form>
