<?php
/**
 * Novedades · Álbum (/galeria/{slug}). No tiene diseño propio: reusa el mosaico de la Galería con las fotos del álbum
 * y un visor para verlas grandes.
 * @var array $album  id, titulo, slug, fecha, categoria, media[{tipo,url,alt}]
 */
$titulo = $album['titulo'];
$css = ['css/paginas.css', 'css/galeria.css'];
$js = ['js/galeria.js'];

$fotos = [];
foreach ($album['media'] as $m) {
    if ($m['tipo'] === 'foto' && ($img = imagen($m['url']))) {
        $fotos[] = ['url' => $img, 'alt' => $m['alt'] ?? ''];
    }
}
$videos = array_values(array_filter($album['media'], fn ($m) => $m['tipo'] === 'video'));
// Videos subidos al sitio (se ven acá con reproductor) y links de YouTube/Vimeo (botón que abre el video)
$subidos = array_values(array_filter($videos, fn ($m) => str_starts_with($m['url'], '/uploads/')));
$links = array_values(array_filter($videos, fn ($m) => !str_starts_with($m['url'], '/uploads/')));
$n = count($fotos);
?>
<header class="arranque">
  <div class="contenedor">
    <p class="miga"><a href="/">Inicio</a> / <a href="/noticias">Novedades</a> / <a href="/galeria">Galería</a> / <?= e($album['titulo']) ?></p>
    <h1 class="d titulo-pagina al-titulo"><?= e($album['titulo']) ?></h1>
    <p class="meta al-meta">
      <?php if ($album['categoria']): ?><a class="tag" href="/galeria?categoria=<?= e(rawurlencode($album['categoria'])) ?>"><?= e($album['categoria']) ?></a><?php endif ?>
      <?= e(fecha($album['fecha'], 'd / m / Y')) ?> · <?= $n ?> <?= $n === 1 ? 'foto' : 'fotos' ?><?= $videos ? ' · ' . count($videos) . (count($videos) === 1 ? ' video' : ' videos') : '' ?>
    </p>
  </div>
</header>

<section class="seccion seccion--profundo oscuro ga ga--pegada">
  <div class="contenedor">
    <?php if ($subidos): ?>
    <div class="al-reproductores">
      <?php foreach ($subidos as $v): ?>
      <figure>
        <video src="<?= e($v['url']) ?>" controls preload="metadata" playsinline<?= $v['alt'] ? ' aria-label="' . e($v['alt']) . '"' : '' ?>></video>
        <?php if ($v['alt']): ?><figcaption><?= e($v['alt']) ?></figcaption><?php endif ?>
      </figure>
      <?php endforeach ?>
    </div>
    <?php endif ?>
    <?php if ($links): ?>
    <div class="al-videos">
      <?php foreach ($links as $v): ?>
      <a class="bt bt--borde-claro" href="<?= e($v['url']) ?>" target="_blank" rel="noopener">▶ Ver el video<?= $v['alt'] ? ': ' . e($v['alt']) : '' ?></a>
      <?php endforeach ?>
    </div>
    <?php endif ?>

    <?php if ($fotos): ?>
    <ul class="mosaico mosaico--fotos" data-visor-lista>
      <?php foreach ($fotos as $i => $f): ?>
      <li><a href="<?= e($f['url']) ?>" class="mosaico__item" data-visor="<?= $i ?>" aria-label="Ver foto <?= $i + 1 ?> de <?= $n ?><?= $f['alt'] ? ': ' . e($f['alt']) : '' ?>">
        <img src="<?= e($f['url']) ?>" alt="<?= e($f['alt']) ?>" loading="lazy">
      </a></li>
      <?php endforeach ?>
    </ul>
    <?php else: ?>
    <p class="bajada">Este álbum todavía no tiene fotos.</p>
    <?php endif ?>

    <div class="ga-mas"><a href="/galeria" class="bt bt--borde-claro">← Toda la galería</a></div>
  </div>
</section>

<?php if ($fotos): ?>
<dialog class="visor" aria-label="Fotos de <?= e($album['titulo']) ?>">
  <figure class="visor__figura">
    <img src="" alt="" data-visor-img>
    <figcaption class="visor__pie"><span data-visor-alt></span><span class="visor__n" data-visor-n></span></figcaption>
  </figure>
  <button type="button" class="flecha-circulo visor__ant" data-visor-ant aria-label="Foto anterior">←</button>
  <button type="button" class="flecha-circulo visor__sig" data-visor-sig aria-label="Foto siguiente">→</button>
  <button type="button" class="bt bt--chico bt--borde-claro visor__cerrar" data-visor-cerrar>Cerrar</button>
</dialog>
<?php endif ?>
