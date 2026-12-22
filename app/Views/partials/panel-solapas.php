<?php
/**
 * Solapas del menú agrupado del panel (Noticias, Trámites, Escuela, Inscripciones, Mensajes).
 * @var string $grupo   ítem del menú lateral
 * @var string $activa  solapa actual (nombre sin conteo)
 */
$solapas = \App\Admin\Menu::solapas($grupo, $activa, \App\Core\Auth::admin());
if (count($solapas) < 2) {
    return;
}
?>
<nav class="pn-pildoras pn-solapas" aria-label="<?= e($grupo) ?>">
  <?php foreach ($solapas as $s): ?>
  <a href="<?= e($s['href']) ?>" class="bt bt--borde"<?= $s['activo'] ? ' aria-current="page"' : '' ?>><?= e($s['nombre']) ?></a>
  <?php endforeach ?>
</nav>
