<?php
/**
 * Panel · Noticias → Categorías (AdminCategorias): se editan todas juntas y se guardan con un botón.
 * @var array{items:list<array>} $res
 * @var array<int,int> $cantidades  categoria_id => noticias
 * @var array<int,int> $publicadas  categoria_id => noticias publicadas (las que salen en el menú)
 * @var list<array> $todas
 */
$layout = 'panel';
$panel = 'Noticias';
$titulo = 'Categorías';
$css = ['css/panel-config.css'];
$js = ['js/panel-config.js'];
$cant = static fn (int $n): string => $n === 0 ? 'Sin noticias' : ($n === 1 ? '1 noticia' : "$n noticias");
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Noticias', 'activa' => 'Categorías']) ?>
<div class="pn-cabecera"><h1 class="d pn-titulo">Categorías</h1></div>
<p class="pn-bajada pc-bajada">Cada noticia lleva una. En el menú Novedades aparecen solo las que tienen algo publicado.</p>

<div class="pc-cat">
  <form class="pc-cat__lista" method="post" action="/admin/categorias/lote" data-panel data-ok="Categorías guardadas." data-categorias>
    <div data-cat-filas>
      <?php foreach ($todas as $c): $n = $cantidades[(int) $c['id']] ?? 0; ?>
      <div class="pc-cat__fila" data-campo="nombres[<?= (int) $c['id'] ?>]" data-publicadas="<?= (int) ($publicadas[(int) $c['id']] ?? 0) ?>">
        <input class="pc-cat__nombre" name="nombres[<?= (int) $c['id'] ?>]" value="<?= e($c['nombre']) ?>" aria-label="Nombre de la categoría" placeholder="Nombre" maxlength="50" required>
        <span class="pc-cat__cant"><?= $cant($n) ?></span>
        <span class="pc-cat__borrar"><?php if ($n === 0): ?><button type="button" class="pn-accion" data-cat-borrar="<?= (int) $c['id'] ?>">Borrar</button><?php endif ?></span>
      </div>
      <?php endforeach ?>
    </div>
    <template data-cat-nueva>
      <div class="pc-cat__fila" data-publicadas="0">
        <input class="pc-cat__nombre" name="nuevas[]" aria-label="Nombre de la categoría nueva" placeholder="Nombre" maxlength="50">
        <span class="pc-cat__cant">Sin noticias</span>
        <span class="pc-cat__borrar"><button type="button" class="pn-accion" data-cat-borrar>Borrar</button></span>
      </div>
    </template>
    <button type="button" class="pc-agregar" data-cat-agregar>+ Agregar categoría</button>
    <p class="pc-nota">Para borrar una categoría, primero pasá sus noticias a otra.</p>
    <button type="submit" class="bt bt--amarillo">Guardar</button>
  </form>

  <section class="pc-menu" aria-label="Así queda el menú">
    <span class="pn-k">Así queda el menú Novedades</span>
    <ul data-cat-menu>
      <li class="d">Todas</li>
      <li class="d">Importantes</li>
      <?php foreach ($todas as $c): if (($publicadas[(int) $c['id']] ?? 0) > 0): ?>
      <li class="d"><?= e($c['nombre']) ?></li>
      <?php endif; endforeach ?>
    </ul>
  </section>
</div>
