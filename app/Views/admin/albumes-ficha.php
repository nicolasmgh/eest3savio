<?php
/**
 * Panel · Álbum (sin diseño propio: usa las piezas de Galería y del editor).
 * Datos del álbum, fotos con su descripción (alt) y orden, videos por link y subida de fotos.
 * @var ?array $fila  album + media[] (null = nuevo)
 * @var list<string> $categorias
 */
$layout = 'panel';
$panel = 'Galería';
$nuevo = $fila === null;
$a = $fila ?? ['titulo' => '', 'fecha' => date('Y-m-d'), 'categoria' => '', 'publicado' => 1, 'slug' => '', 'media' => []];
$titulo = $nuevo ? 'Nuevo álbum' : $a['titulo'];
$css = ['css/panel-galeria.css'];
$js = ['js/panel-galeria.js'];
$fotos = array_values(array_filter($a['media'], fn ($m) => $m['tipo'] === 'foto'));
$videos = array_values(array_filter($a['media'], fn ($m) => $m['tipo'] === 'video'));
?>
<p class="pn-miga"><a href="/admin/albumes">Galería</a> / <?= $nuevo ? 'Nuevo álbum' : e($a['titulo']) ?></p>
<h1 class="d pn-titulo pn-titulo--ficha"><?= $nuevo ? 'Nuevo álbum' : e($a['titulo']) ?></h1>

<div class="pn-form-cols">
  <div class="pn-form-principal ga-ficha">
    <?php if ($nuevo): ?>
    <p class="pn-bajada">Primero creá el álbum. Después vas a poder subirle fotos y sumar videos.</p>
    <?php else: ?>
    <div class="ga-subir ga-subir--ficha" data-subir data-subir-recargar>
      <label class="ga-subir__zona" data-subir-zona>
        <input type="file" accept="image/jpeg,image/png,image/webp" multiple data-subir-input>
        <strong class="d">Arrastrá fotos acá</strong>
        <span>O hacé clic para elegirlas. JPG o PNG, hasta 5 MB cada una.</span>
      </label>
      <input type="hidden" value="<?= (int) $a['id'] ?>" data-subir-album>
      <p class="ga-subir__estado" role="status" aria-live="polite" data-subir-estado></p>
    </div>

    <section>
      <h2 class="d pn-caja__titulo ga-ficha__titulo">Fotos · <?= count($fotos) ?></h2>
      <?php if ($fotos): ?>
      <ul class="ga-fotos">
        <?php foreach ($fotos as $m): ?>
        <li>
          <?php if ($img = imagen($m['url'])): ?><img src="<?= e($img) ?>" alt=""><?php else: ?><span class="falta-foto">Falta el archivo</span><?php endif ?>
          <form method="post" action="/admin/media/<?= (int) $m['id'] ?>" data-panel data-quedarse data-ok="Foto guardada.">
            <label class="visually-hidden" for="alt-<?= (int) $m['id'] ?>">Qué se ve en la foto</label>
            <input id="alt-<?= (int) $m['id'] ?>" class="in ga-fotos__alt" name="alt" maxlength="200" value="<?= e($m['alt'] ?? '') ?>" placeholder="Qué se ve en la foto">
            <span class="ga-fotos__fila">
              <label class="ga-fotos__orden">Orden <input class="in" type="number" name="orden" min="0" value="<?= (int) $m['orden'] ?>"></label>
              <button type="submit" class="pn-accion">Guardar</button>
              <button type="submit" form="borrar-media-<?= (int) $m['id'] ?>" class="pn-borrar" aria-label="Borrar la foto">✕</button>
            </span>
          </form>
          <form id="borrar-media-<?= (int) $m['id'] ?>" method="post" action="/admin/media/<?= (int) $m['id'] ?>/borrar" data-panel data-confirmar="¿Borrar esta foto?" data-ok="Foto borrada." hidden></form>
        </li>
        <?php endforeach ?>
      </ul>
      <p class="ga-ficha__ayuda">La descripción la leen los lectores de pantalla: contá en pocas palabras qué se ve.</p>
      <?php else: ?>
      <p class="pn-vacio">Todavía no tiene fotos.</p>
      <?php endif ?>
    </section>

    <section>
      <h2 class="d pn-caja__titulo ga-ficha__titulo">Videos · <?= count($videos) ?></h2>
      <?php foreach ($videos as $m): ?>
      <div class="ga-video">
        <a href="<?= e($m['url']) ?>" target="_blank" rel="noopener"><strong><?= e($m['alt'] ?: 'Video') ?></strong><small><?= e($m['url']) ?></small></a>
        <form method="post" action="/admin/media/<?= (int) $m['id'] ?>/borrar" data-panel data-confirmar="¿Sacar este video del álbum?" data-ok="Video quitado."><button type="submit" class="pn-borrar" aria-label="Quitar el video">✕</button></form>
      </div>
      <?php endforeach ?>
      <form class="ga-video-nuevo" method="post" action="/admin/albumes/<?= (int) $a['id'] ?>/media" data-panel data-ok="Video agregado.">
        <input type="hidden" name="tipo" value="video">
        <div class="campo" data-campo="url"><label class="lb" for="vi-url">Link de YouTube o Vimeo</label><input id="vi-url" class="in" name="url" type="url" required placeholder="https://www.youtube.com/watch?v=…"></div>
        <div class="campo" data-campo="alt"><label class="lb" for="vi-alt">Título</label><input id="vi-alt" class="in" name="alt" maxlength="200" placeholder="Ej: Resumen del viaje"></div>
        <button type="submit" class="bt bt--chico bt--borde">Agregar video</button>
      </form>
    </section>
    <?php endif ?>
  </div>

  <form class="pn-form pn-form-lado" method="post" action="<?= $nuevo ? '/admin/albumes' : '/admin/albumes/' . (int) $a['id'] ?>" data-panel data-volver="<?= $nuevo ? '/admin/albumes/{id}' : '' ?>" data-ok="<?= $nuevo ? 'Álbum creado. Ahora subile fotos.' : 'Álbum guardado.' ?>">
    <div class="pn-lado-campos">
      <div class="campo" data-campo="titulo"><label class="lb" for="al-titulo">Nombre del álbum</label><input id="al-titulo" class="in" name="titulo" maxlength="150" required value="<?= e($a['titulo']) ?>" placeholder="Ej: Salida al río"></div>
      <div class="campo" data-campo="fecha"><label class="lb" for="al-fecha">Fecha</label><input id="al-fecha" class="in" type="date" name="fecha" required value="<?= e(substr((string) $a['fecha'], 0, 10)) ?>"></div>
      <div class="campo" data-campo="categoria">
        <label class="lb" for="al-cat">Categoría</label>
        <input id="al-cat" class="in" name="categoria" maxlength="40" list="al-cats" value="<?= e($a['categoria'] ?? '') ?>" placeholder="Ej: Salidas, Talleres, Actos">
        <datalist id="al-cats"><?php foreach ($categorias as $c): ?><option value="<?= e($c) ?>"><?php endforeach ?></datalist>
      </div>
      <label class="pn-switch"><span>Publicado<small>Si lo apagás, no se ve en el sitio.</small></span>
        <input type="hidden" name="publicado" value="0">
        <input type="checkbox" name="publicado" value="1"<?= $a['publicado'] ? ' checked' : '' ?>>
        <span class="pn-switch__pista" aria-hidden="true"></span>
      </label>
      <button type="submit" class="bt bt--amarillo pn-bt-ancho"><?= $nuevo ? 'Crear álbum' : 'Guardar' ?></button>
      <?php if (!$nuevo && $a['publicado']): ?><a class="pn-accion" href="/galeria/<?= e($a['slug']) ?>" target="_blank" rel="noopener">Ver en el sitio ↗</a><?php endif ?>
    </div>
    <?php if (!$nuevo): ?>
    <div class="pn-zona-borrar"><button type="submit" form="al-borrar" class="pn-accion pn-accion--rojo">Borrar el álbum y sus fotos</button></div>
    <?php endif ?>
  </form>
</div>
<?php if (!$nuevo): ?>
<form id="al-borrar" method="post" action="/admin/albumes/<?= (int) $a['id'] ?>/borrar" data-panel data-confirmar="¿Borrar el álbum y todas sus fotos? No se puede deshacer." data-volver="/admin/albumes" data-ok="Álbum borrado." hidden></form>
<?php endif ?>
