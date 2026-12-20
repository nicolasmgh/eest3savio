<?php
/**
 * Panel · Editar una página (AdminPaginaEditor): una caja por zona editable. Cada zona se guarda
 * como borrador (POST /admin/paginas/{slug}/zonas/{clave}); "Publicar cambios" pasa los borradores al sitio.
 * @var array $pagina
 * @var list<array> $zonas  pagina_zona (valores decodificados, modificada) + meta (config/zonas.php)
 * @var ?string $editor  nombre de quien editó por última vez
 */
$layout = 'panel';
$panel = 'Páginas';
$titulo = $pagina['titulo'];
$css = ['css/panel-paginas.css'];
$js = ['js/panel-editor.js', 'js/panel-paginas.js'];
$slug = $pagina['slug'];
$tipos = ['texto' => 'Texto', 'texto_formato' => 'Texto con formato', 'imagen' => 'Imagen', 'lista' => 'Lista', 'pdf' => 'PDF'];
$editadas = count(array_filter($zonas, fn ($z) => $z['modificada']));

/** Una fila de lista (también sirve de plantilla con $item = []). */
$fila = function (array $item, array $meta, string $n) {
    ob_start(); ?>
    <?php $textos = count(array_filter($meta['columnas'], fn ($c) => $c[1] !== 'foto')); ?>
    <div class="pg-fila<?= $textos > 2 ? ' pg-fila--doble' : '' ?>" data-fila>
      <?php $abierto = false;
      foreach ($meta['columnas'] as $k => [$etiqueta, $tipo]):
          $v = (string) ($item[$k] ?? '');
          $nombre = e($etiqueta . ' del ' . $meta['item'] . ' ' . $n);
          if ($tipo === 'foto'):
              $img = imagen($v ?: null); ?>
      <label class="pg-foto">
        <img src="<?= e($img ?? '') ?>" alt="" data-foto-previa<?= $img ? '' : ' hidden' ?>>
        <span class="pg-foto__vacia" data-foto-vacia<?= $img ? ' hidden' : '' ?> aria-hidden="true">Sin foto</span>
        <input type="file" accept="image/jpeg,image/png,image/webp" data-col="<?= e($k) ?>" data-tipo="foto" aria-label="<?= $img ? 'Cambiar' : 'Elegir' ?> la foto del <?= e($meta['item'] . ' ' . $n) ?>">
        <input type="hidden" data-col-actual="<?= e($k) ?>" value="<?= e($v) ?>">
        <span class="pg-foto__boton"><?= $img ? 'Cambiar foto' : 'Elegir foto' ?></span>
      </label>
          <?php else:
              if (!$abierto) { echo '<div class="pg-campos">'; $abierto = true; } ?>
      <input class="in<?= $tipo === 'corto' ? ' pg-corto' : '' ?><?= $k === 'anio' ? ' d pg-anio' : '' ?>" value="<?= e($v) ?>" placeholder="<?= e($etiqueta) ?>" data-col="<?= e($k) ?>" aria-label="<?= $nombre ?>"<?= $k === 'anio' ? ' inputmode="numeric" maxlength="4"' : ' maxlength="500"' ?>>
          <?php endif;
      endforeach;
      if ($abierto) echo '</div>' ?>
      <button type="button" class="pg-ib" data-mover="-1" aria-label="Subir">↑</button>
      <button type="button" class="pg-ib" data-mover="1" aria-label="Bajar">↓</button>
      <button type="button" class="pg-ib" data-quitar aria-label="Quitar">✕</button>
    </div>
    <?php return ob_get_clean();
};
?>
<p class="pn-miga"><a href="/admin/paginas">Páginas</a> / <?= e($pagina['titulo']) ?></p>
<div class="pn-cabecera pg-cabecera">
  <h1 class="d pn-titulo"><?= e($pagina['titulo']) ?></h1>
  <a href="/<?= e($slug) ?>" class="pn-accion" target="_blank" rel="noopener">Ver en el sitio ↗</a>
</div>

<div class="pg-cols">
  <div class="pg-zonas">
    <?php if (!$zonas): ?>
    <p class="pn-caja pn-vacio">Esta página todavía no tiene zonas editables.</p>
    <?php endif ?>
    <?php foreach ($zonas as $i => $z):
        $m = $z['meta'];
        $clave = $z['clave'];
        $v = $z['valor_borrador'];
        $uid = 'z-' . $clave;
    ?>
    <form class="pg-zona<?= $z['modificada'] ? ' pg-zona--editada' : '' ?>" id="<?= e($uid) ?>" method="post" action="/admin/paginas/<?= e($slug) ?>/zonas/<?= e($clave) ?>" enctype="multipart/form-data" data-panel data-quedarse data-ok="Guardado como borrador. Publicalo cuando esté listo." data-zona aria-labelledby="<?= e($uid) ?>-t">
      <div class="pg-zona__cab">
        <span class="d pg-zona__n" aria-hidden="true"><?= $i + 1 ?></span>
        <h2 class="d" id="<?= e($uid) ?>-t"><?= e($m['nombre']) ?></h2>
        <span class="pg-zona__estado" data-zona-estado><?= $z['modificada'] ? 'Sin publicar' : '' ?></span>
        <span class="pn-k pg-zona__tipo"><?= e($tipos[$z['tipo']] . (isset($m['columnas']) ? ' · ' . implode(' + ', array_map(fn ($c) => strtolower($c[0]), $m['columnas'])) : '')) ?></span>
      </div>

      <?php if ($z['tipo'] === 'texto'): ?>
      <div class="campo" data-campo="valor">
        <label class="lb" for="<?= e($uid) ?>-in"><?= e($m['etiqueta'] ?? 'Texto') ?></label>
        <input id="<?= e($uid) ?>-in" class="in<?= $clave === 'titular' ? ' d pg-titular' : '' ?>" name="valor" value="<?= e((string) $v) ?>" maxlength="<?= (int) ($m['max'] ?? 2000) ?>" required>
        <?php if (!empty($m['ayuda'])): ?><p class="pg-ayuda-campo"><?= e($m['ayuda']) ?></p><?php endif ?>
      </div>

      <?php elseif ($z['tipo'] === 'texto_formato'): ?>
      <?= \App\Core\View::partial('panel-texto', ['campo' => 'valor', 'id' => $uid . '-tx', 'valor' => (string) $v, 'etiqueta' => 'Texto', 'placeholder' => 'Escribí el texto…']) ?>
      <?php if (!empty($m['ayuda'])): ?><p class="pg-ayuda-campo"><?= e($m['ayuda']) ?></p><?php endif ?>

      <?php elseif ($z['tipo'] === 'imagen'): ?>
      <?= \App\Core\View::partial('panel-imagen', ['campo' => 'archivo', 'uid' => $uid, 'actual' => $v['url'] ?? null, 'etiqueta' => 'Foto', 'quitable' => false, 'ayuda' => $m['ayuda'] ?? null]) ?>
      <div class="campo" data-campo="alt">
        <label class="lb" for="<?= e($uid) ?>-alt">Descripción de la foto</label>
        <input id="<?= e($uid) ?>-alt" class="in" name="alt" value="<?= e((string) ($v['alt'] ?? '')) ?>" maxlength="200" required>
        <p class="pg-ayuda-campo">La leen los lectores de pantalla. Describí qué se ve.</p>
      </div>

      <?php elseif ($z['tipo'] === 'lista'): ?>
      <div class="pg-lista campo" data-lista data-campo="valor">
        <div class="pg-filas" data-filas>
          <?php foreach (is_array($v) ? $v : [] as $n => $item): ?>
          <?= $fila(is_array($item) ? $item : [], $m, (string) ($n + 1)) ?>
          <?php endforeach ?>
        </div>
        <template data-plantilla><?= $fila([], $m, 'nuevo') ?></template>
        <button type="button" class="pg-agregar" data-agregar>+ Agregar <?= e($m['item']) ?></button>
      </div>
      <?php endif ?>

      <div class="pg-zona__pie">
        <button type="submit" class="bt bt--chico bt--navy">Guardar borrador</button>
      </div>
    </form>
    <?php endforeach ?>

    <?php if ($slug === 'institucional'): ?>
    <div class="pg-otra-seccion">
      <span><strong>Documentos</strong> (diseños curriculares y código de convivencia) se cargan en Trámites.</span>
      <a href="/admin/archivos" class="pn-accion">Ir a Trámites ↗</a>
    </div>
    <?php endif ?>
  </div>

  <aside class="pg-lado">
    <div class="pn-caja">
      <span class="lb">Publicación</span>
      <p class="pg-pendientes" data-pendientes><?= $editadas ? $editadas . ($editadas === 1 ? ' zona con cambios sin publicar' : ' zonas con cambios sin publicar') : 'Todo publicado' ?></p>
      <p class="pn-tenue pg-ultima">Última publicación: <?= $pagina['publicado_en'] ? e(fecha($pagina['publicado_en'], 'd/m/Y')) : 'todavía no' ?><?= $editor ? '<br>Última edición: ' . e(fecha($pagina['editado_en'], 'd/m')) . ' · ' . e($editor) : '' ?></p>
      <form method="post" action="/admin/paginas/<?= e($slug) ?>/publicar" data-panel data-ok="Cambios publicados: ya se ven en el sitio." data-publicar>
        <button type="submit" class="bt bt--amarillo pg-ancho">Publicar cambios</button>
      </form>
      <a href="/admin/paginas/<?= e($slug) ?>/previa" class="bt bt--borde pg-ancho" target="_blank" rel="noopener" data-previa>Vista previa</a>
      <form method="post" action="/admin/paginas/<?= e($slug) ?>/descartar" data-panel data-confirmar="¿Descartar los cambios sin publicar? La página vuelve a como está en el sitio." data-ok="Cambios descartados.">
        <button type="submit" class="pg-descartar">Descartar cambios</button>
      </form>
    </div>
    <?php if (count($zonas) > 1): ?>
    <nav class="pn-caja pg-indice" aria-label="Zonas de la página">
      <span class="lb">Zonas de esta página</span>
      <?php foreach ($zonas as $i => $z): ?>
      <a href="#z-<?= e($z['clave']) ?>" data-indice="z-<?= e($z['clave']) ?>"<?= $z['modificada'] ? ' class="pg-indice--editada"' : '' ?>><span class="d"><?= $i + 1 ?></span><?= e($z['meta']['nombre']) ?><em>Editada</em></a>
      <?php endforeach ?>
    </nav>
    <?php endif ?>
  </aside>
</div>
