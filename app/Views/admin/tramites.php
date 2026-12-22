<?php
/**
 * Panel · Trámites (AdminTramites): destacados y los demás, cada lista con su orden (↑ ↓).
 * @var list<array> $destacados
 * @var list<array> $demas
 * @var string $para  '' | alumnos | familias
 * @var bool $filtrado  con filtro o búsqueda no se puede ordenar
 */
$layout = 'panel';
$panel = 'Trámites';
$titulo = 'Trámites';
$css = ['css/panel-tramites.css'];
$publicos = ['ambos' => 'Todos', 'alumnos' => 'Alumnos', 'familias' => 'Familias'];
$tabla = static function (array $lista) use ($publicos, $filtrado): string {
    ob_start();
    if (!$lista): ?>
    <p class="pn-vacio"><?= $filtrado ? 'Ningún trámite con ese filtro.' : 'No hay trámites en esta lista.' ?></p>
    <?php return (string) ob_get_clean(); endif ?>
    <table class="pn-tabla pt-tabla">
      <thead><tr><th style="width: 11%">Orden</th><th style="width: 41%">Trámite</th><th style="width: 14%">Para</th><th style="width: 20%">Plazo</th><th><span class="visually-hidden">Acciones</span></th></tr></thead>
      <tbody>
        <?php foreach ($lista as $i => $t): $ver = $t['enlace'] ?: '/tramites/' . $t['slug']; ?>
        <tr>
          <td>
            <span class="pt-flechas">
              <?php foreach (['subir' => ['↑', 'Subir', $i === 0], 'bajar' => ['↓', 'Bajar', $i === count($lista) - 1]] as $dir => [$f, $txt, $tope]): ?>
              <form method="post" action="/admin/orden/tramites/<?= (int) $t['id'] ?>/<?= $dir ?>" data-panel data-ok="Orden guardado.">
                <button type="submit" class="pt-flecha" aria-label="<?= $txt ?> <?= e($t['titulo']) ?>"<?= $tope || $filtrado ? ' disabled' : '' ?>><?= $f ?></button>
              </form>
              <?php endforeach ?>
            </span>
          </td>
          <td><a href="/admin/tramites/<?= (int) $t['id'] ?>" class="pt-nombre"><strong><?= e($t['titulo']) ?></strong></a><span class="pn-tenue pt-bajada"><?= e($t['bajada'] ?? '') ?></span></td>
          <td><?= e($publicos[$t['publico']] ?? '') ?></td>
          <td><?= e($t['plazo'] ?? '') ?></td>
          <td class="pn-acciones"><a href="<?= e($ver) ?>" target="_blank" rel="noopener" class="pn-accion">Ver ↗</a><a href="/admin/tramites/<?= (int) $t['id'] ?>" class="pn-accion">Editar</a></td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
    <?php return (string) ob_get_clean();
};
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Trámites', 'activa' => 'Trámites']) ?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Trámites</h1>
  <a href="/admin/tramites/nueva" class="bt bt--amarillo">+ Nuevo trámite</a>
</div>

<div class="pn-filtros">
  <nav class="pn-pildoras" aria-label="Filtrar por público">
    <?php foreach (['' => 'Todos', 'alumnos' => 'Alumnos', 'familias' => 'Familias'] as $v => $t): ?>
    <a href="/admin/tramites<?= $v ? '?para=' . $v : '' ?>" class="bt bt--borde"<?= $para === $v ? ' aria-current="true"' : '' ?>><?= $t ?></a>
    <?php endforeach ?>
  </nav>
  <?= \App\Core\View::partial('panel-buscar', ['placeholder' => 'Buscar trámite', 'etiqueta' => 'Buscar trámite']) ?>
</div>
<?php if ($filtrado): ?><p class="pc-ayuda pt-aviso">Para cambiar el orden, sacá el filtro.</p><?php endif ?>

<section class="pt-lista" aria-labelledby="pt-dest">
  <div class="pt-lista__cab"><h2 class="d pn-caja__titulo" id="pt-dest">Destacados</h2><span>Salen primero. En la Home y en Familias entran los primeros cuatro.</span></div>
  <?= $tabla($destacados) ?>
</section>
<section class="pt-lista" aria-labelledby="pt-demas">
  <div class="pt-lista__cab"><h2 class="d pn-caja__titulo" id="pt-demas">Los demás</h2></div>
  <?= $tabla($demas) ?>
</section>
