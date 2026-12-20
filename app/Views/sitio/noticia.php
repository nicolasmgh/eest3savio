<?php
/**
 * Una nota (/noticias/{slug}).
 * @var array $nota  con cuerpo (HTML limpio desde el panel), fotos y relacionadas
 * @var string $url  dirección pública de la nota, para compartir
 */
$n = $nota;
$titulo = $n['titulo'];
$css = ['css/paginas.css', 'css/noticia.css'];
$js = ['js/noticia.js'];

$portada = imagen($n['portada']);
$fotos = array_values(array_filter($n['fotos'], fn ($f) => $f['tipo'] === 'foto' && imagen($f['url'])));
$videos = array_values(array_filter($n['fotos'], fn ($f) => $f['tipo'] === 'video'));
?>
<article>
  <header class="contenedor nt-arranque">
    <p class="miga"><a href="/">Inicio</a> / <a href="/noticias">Novedades</a> / Noticias</p>
    <p class="meta nt-meta"><?= \App\Core\View::partial('tag-noticia', ['n' => $n]) ?><?= e(fecha($n['publicada_en'], 'd / m / Y')) ?></p>
    <h1 class="d titulo-pagina nt-titulo"><?= e($n['titulo']) ?></h1>
    <?php if ($n['bajada']): ?><p class="bajada-grande nt-bajada"><?= e($n['bajada']) ?></p><?php endif ?>
  </header>

  <?php if ($portada): ?>
  <div class="nt-foto"><img src="<?= e($portada) ?>" alt=""></div>
  <div class="nt-foto__base"></div>
  <?php endif ?>

  <div class="contenedor nt-cuerpo">
    <aside class="nt-compartir" aria-label="Compartir">
      <strong class="etiqueta">Compartir</strong>
      <a class="link" href="https://wa.me/?text=<?= rawurlencode($n['titulo'] . ' ' . $url) ?>" target="_blank" rel="noopener">WhatsApp</a>
      <a class="link" href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($url) ?>" target="_blank" rel="noopener">Facebook</a>
      <button type="button" class="link" data-copiar="<?= e($url) ?>">Copiar enlace</button>
    </aside>
    <div class="nt-texto">
      <?= $n['cuerpo'] ?>
      <?php if ($fotos): ?>
      <div class="nt-fotos">
        <?php foreach ($fotos as $f): ?><img src="<?= e($f['url']) ?>" alt="<?= e($f['alt'] ?? '') ?>" loading="lazy"><?php endforeach ?>
      </div>
      <?php endif ?>
      <?php foreach ($videos as $v): ?>
      <p><a class="link-en-texto" href="<?= e($v['url']) ?>" target="_blank" rel="noopener">Ver el video<?= $v['alt'] ? ': ' . e($v['alt']) : '' ?></a></p>
      <?php endforeach ?>
    </div>
  </div>
</article>

<?php if ($n['relacionadas']): ?>
<section class="seccion seccion--celeste">
  <div class="contenedor">
    <h2 class="d titulo-seccion nt-seguir__titulo">Seguí leyendo</h2>
    <div class="nt-seguir">
      <?php foreach ($n['relacionadas'] as $r): ?>
      <a href="/noticias/<?= e($r['slug']) ?>"><span class="nt-seguir__fecha"><?= e(fecha($r['publicada_en'], 'd / m / Y')) ?></span><strong class="d"><?= e($r['titulo']) ?></strong><span class="flecha" aria-hidden="true">↘</span></a>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>
