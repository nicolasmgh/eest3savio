<?php
/**
 * Panel · Nueva / editar noticia (AdminEditor).
 * @var ?array $fila  la noticia (null = nueva)
 * @var array<int,string> $categorias
 * @var list<array{id:int, titulo:string}> $albumes
 */
$layout = 'panel';
$panel = 'Noticias';
$n = $fila ?? ['titulo' => '', 'bajada' => '', 'cuerpo' => '', 'portada' => null, 'categoria_id' => null, 'importante' => 0, 'estado' => 'borrador', 'publicada_en' => null, 'album_id' => null, 'slug' => ''];
$nueva = $fila === null;
$pub = $n['estado'] === 'publicada';
$titulo = $nueva ? 'Nueva noticia' : 'Editar noticia';
$js = ['js/panel-editor.js'];
$accion = $nueva ? '/admin/noticias' : '/admin/noticias/' . (int) $n['id'];
$volver = $nueva ? '/admin/noticias/{id}' : '';
$catActual = ($n['categoria_id'] !== null ? $categorias[$n['categoria_id']] ?? null : null) ?? (reset($categorias) ?: '');
?>
<p class="pn-miga"><a href="/admin/noticias">Noticias</a> / <?= $nueva ? 'Nueva' : e($n['titulo']) ?></p>
<h1 class="d pn-titulo pn-titulo--ficha"><?= $nueva ? 'Nueva noticia' : 'Editar noticia' ?></h1>

<form class="pn-form pn-form-cols" method="post" action="<?= e($accion) ?>" enctype="multipart/form-data" data-panel data-volver="<?= e($volver) ?>" data-vista-previa>
  <div class="pn-form-principal">
    <div class="campo" data-campo="titulo">
      <label class="lb" for="no-titulo">Título</label>
      <input id="no-titulo" class="in d pn-in-titulo" name="titulo" maxlength="200" required value="<?= e($n['titulo']) ?>" placeholder="Escribí un título corto y claro" data-previa-titulo>
    </div>
    <div class="campo" data-campo="bajada">
      <label class="lb" for="no-bajada">Bajada</label>
      <textarea id="no-bajada" class="in" name="bajada" rows="2" maxlength="300" placeholder="Una o dos oraciones que resuman la nota"><?= e($n['bajada'] ?? '') ?></textarea>
    </div>
    <?= \App\Core\View::partial('panel-imagen', ['campo' => 'portada', 'actual' => $n['portada'], 'etiqueta' => 'Imagen principal']) ?>
    <?= \App\Core\View::partial('panel-texto', ['campo' => 'cuerpo', 'valor' => $n['cuerpo'], 'etiqueta' => 'Texto', 'placeholder' => 'Escribí acá el cuerpo de la noticia. Podés sumar subtítulos, listas y enlaces.']) ?>
  </div>

  <aside class="pn-form-lado">
    <div>
      <span class="lb">Publicación</span>
      <p class="pn-estado-largo"><span class="pn-estado<?= $pub ? ' pn-estado--ok' : '' ?>"><?= $pub ? 'Publicada el ' . e(fecha($n['publicada_en'], 'd/m/Y')) : 'Borrador · sin publicar' ?></span></p>
      <?php if ($pub): ?>
      <button type="submit" name="estado" value="publicada" class="bt bt--amarillo pn-bt-ancho" data-ok="Cambios publicados.">Guardar cambios</button>
      <button type="submit" name="estado" value="borrador" class="bt bt--borde pn-bt-ancho" data-ok="La noticia pasó a borrador.">Pasar a borrador</button>
      <a class="pn-accion pn-ver-sitio" href="/noticias/<?= e($n['slug']) ?>" target="_blank" rel="noopener">Ver en el sitio ↗</a>
      <?php else: ?>
      <button type="submit" name="estado" value="publicada" class="bt bt--amarillo pn-bt-ancho" data-ok="Noticia publicada. Se avisó a los suscriptores.">Publicar</button>
      <button type="submit" name="estado" value="borrador" class="bt bt--borde pn-bt-ancho" data-ok="Borrador guardado.">Guardar borrador</button>
      <?php endif ?>
    </div>
    <div class="pn-lado-campos">
      <div class="campo" data-campo="categoria_id">
        <label class="lb" for="no-cat">Categoría</label>
        <select id="no-cat" class="in" name="categoria_id" required data-previa-categoria>
          <?php foreach ($categorias as $id => $nombre): ?>
          <option value="<?= (int) $id ?>"<?= (int) $n['categoria_id'] === (int) $id ? ' selected' : '' ?>><?= e($nombre) ?></option>
          <?php endforeach ?>
        </select>
      </div>
      <label class="pn-switch"><span>Marcar como Importante<small>Lleva la etiqueta roja en el sitio.</small></span>
        <input type="hidden" name="importante" value="0">
        <input type="checkbox" name="importante" value="1"<?= $n['importante'] ? ' checked' : '' ?> data-previa-importante>
        <span class="pn-switch__pista" aria-hidden="true"></span>
      </label>
      <div class="campo" data-campo="album_id">
        <label class="lb" for="no-album">Fotos de la galería</label>
        <select id="no-album" class="in" name="album_id">
          <option value="">Sin álbum</option>
          <?php foreach ($albumes as $a): ?>
          <option value="<?= (int) $a['id'] ?>"<?= (int) $n['album_id'] === (int) $a['id'] ? ' selected' : '' ?>><?= e($a['titulo']) ?></option>
          <?php endforeach ?>
        </select>
      </div>
    </div>
    <div>
      <span class="lb">Así se va a ver</span>
      <div class="pn-previa">
        <img src="<?= e(imagen($n['portada']) ?? '') ?>" alt="" data-previa-img<?= imagen($n['portada']) ? '' : ' hidden' ?>>
        <div>
          <span class="tag<?= $n['importante'] ? ' tag--importante' : '' ?>" data-previa-tag data-categoria="<?= e($catActual) ?>"><?= $n['importante'] ? 'Importante' : e($catActual) ?></span>
          <strong class="d" data-previa-titulo-texto><?= e($n['titulo'] ?: 'Título de la noticia') ?></strong>
        </div>
      </div>
    </div>
    <?php if (!$nueva): ?>
    <div class="pn-zona-borrar">
      <button type="submit" form="no-borrar" class="pn-accion pn-accion--rojo">Borrar la noticia</button>
    </div>
    <?php endif ?>
  </aside>
</form>
<?php if (!$nueva): ?>
<form id="no-borrar" method="post" action="/admin/noticias/<?= (int) $n['id'] ?>/borrar" data-panel data-confirmar="¿Borrar esta noticia? No se puede deshacer." data-volver="/admin/noticias" data-ok="Noticia borrada." hidden></form>
<?php endif ?>
