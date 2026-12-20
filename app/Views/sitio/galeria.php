<?php
/**
 * Novedades · Galería (/galeria): mosaico de álbumes sobre fondo profundo, filtros por categoría y videos.
 * @var array{items:list<array>, pagina:int, paginas:int} $albumes
 * @var list<array{categoria:string, cantidad:int}> $categorias
 * @var ?string $categoria
 * @var bool $videos
 */
$titulo = 'Galería';
$css = ['css/paginas.css', 'css/galeria.css'];
$js = ['js/galeria.js'];

// Filtros: links (andan sin JS)
$filtros = [['Todo', '/galeria', !$categoria && !$videos]];
foreach ($categorias as $c) {
    $filtros[] = [$c['categoria'], '/galeria?categoria=' . rawurlencode($c['categoria']), $categoria === $c['categoria']];
}
$filtros[] = ['Videos', '/galeria?videos=1', $videos];

$query = array_filter(['categoria' => $categoria, 'videos' => $videos ? '1' : null]);
$siguiente = $albumes['pagina'] < $albumes['paginas'] ? '/galeria?' . http_build_query($query + ['pagina' => $albumes['pagina'] + 1]) : null;
?>
<header class="arranque arranque--subnav">
  <div class="contenedor">
    <p class="miga"><a href="/">Inicio</a> / Novedades</p>
    <h1 class="d titulo-pagina">Novedades</h1>
    <?= \App\Core\View::partial('novedades-nav', ['actual' => 'galeria']) ?>
  </div>
</header>

<section class="seccion seccion--profundo oscuro ga" id="galeria">
  <div class="contenedor">
    <nav class="ga-filtros" aria-label="Filtrar la galería">
      <?php foreach ($filtros as [$texto, $href, $activo]): ?>
      <a href="<?= e($href) ?>#galeria" class="bt ga-filtro"<?= $activo ? ' aria-current="true"' : '' ?>><?= e($texto) ?></a>
      <?php endforeach ?>
    </nav>

    <?php if ($albumes['items']): ?>
    <ul class="mosaico" data-mosaico>
      <?php foreach ($albumes['items'] as $a): ?>
      <li><a href="/galeria/<?= e($a['slug']) ?>" class="mosaico__item">
        <?php if ($img = imagen($a['portada'])): ?>
        <img src="<?= e($img) ?>" alt="" loading="lazy">
        <?php else: ?>
        <span class="falta-foto">[Foto]</span>
        <?php endif ?>
        <span class="d mosaico__placa"><?= e($a['titulo']) ?><small><?= (int) $a['cantidad'] ?> <?= $a['cantidad'] == 1 ? 'archivo' : 'archivos' ?><?= $a['tiene_video'] ? ' · con video' : '' ?></small></span>
      </a></li>
      <?php endforeach ?>
    </ul>
    <?php else: ?>
    <p class="bajada">Todavía no hay álbumes en esta categoría.</p>
    <?php endif ?>

    <?php if ($siguiente): ?>
    <div class="ga-mas"><a href="<?= e($siguiente) ?>#galeria" class="bt bt--borde-claro" data-mas>Cargar más</a></div>
    <?php endif ?>
  </div>
</section>
