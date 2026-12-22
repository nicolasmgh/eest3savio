<?php
/**
 * Novedades · Noticias (/noticias): portada (una grande y cuatro al costado), lo que viene, todas las notas y suscripción.
 * @var list<array> $portada  últimas notas (la primera es la grande)
 * @var array{items:list<array>, pagina:int, paginas:int} $notas  lista paginada (filtrada)
 * @var list<array> $categorias
 * @var ?string $categoria  slug elegido
 * @var bool $importantes  filtro "Importante"
 * @var list<array> $eventos
 * @var string $csrf
 */
$titulo = 'Noticias';
$css = ['css/paginas.css', 'css/noticias.css'];
$js = ['js/noticias.js', 'js/suscripcion.js'];
$cierre = false;

$tag = static fn (array $n): string => \App\Core\View::partial('tag-noticia', ['n' => $n]);
$destacada = $portada[0] ?? null;
$tambien = array_slice($portada, 1, 4);

// Filtros: links (andan sin JS) que llevan a la lista
$filtros = [['Todas', '/noticias', !$categoria && !$importantes], ['Importante', '/noticias?importantes=1', $importantes]];
foreach ($categorias as $c) {
    if ($c['cantidad'] > 0) {
        $filtros[] = [$c['nombre'], '/noticias?categoria=' . rawurlencode($c['slug']), $categoria === $c['slug']];
    }
}
$query = array_filter(['categoria' => $categoria, 'importantes' => $importantes ? '1' : null]);
$siguiente = $notas['pagina'] < $notas['paginas'] ? '/noticias?' . http_build_query($query + ['pagina' => $notas['pagina'] + 1]) . '#notas' : null;
?>
<header class="arranque arranque--subnav">
  <div class="contenedor">
    <p class="miga"><a href="/">Inicio</a> / Novedades</p>
    <h1 class="d titulo-pagina">Novedades</h1>
    <?= \App\Core\View::partial('novedades-nav', ['actual' => 'noticias']) ?>
  </div>
</header>

<?php if ($destacada): ?>
<!-- PORTADA: una grande y las que siguen al costado -->
<section class="contenedor no-portada">
  <a href="/noticias/<?= e($destacada['slug']) ?>" class="no-destacada">
    <?php if ($img = imagen($destacada['portada'])): ?>
    <img src="<?= e($img) ?>" alt="">
    <?php else: ?>
    <span class="falta-foto no-destacada__falta">[Foto de la nota]</span>
    <?php endif ?>
    <span class="meta no-destacada__meta"><?= $tag($destacada) ?><?= e(fecha($destacada['publicada_en'], 'd / m / Y')) ?></span>
    <strong class="d titulo-seccion no-destacada__titulo"><?= e($destacada['titulo']) ?></strong>
    <?php if ($destacada['bajada']): ?><span class="bajada no-destacada__bajada"><?= e($destacada['bajada']) ?></span><?php endif ?>
  </a>
  <?php if ($tambien): ?>
  <div>
    <span class="etiqueta no-tambien__titulo">También</span>
    <ul class="no-tambien">
      <?php foreach ($tambien as $n): ?>
      <li><a href="/noticias/<?= e($n['slug']) ?>"><span class="meta"><?= $tag($n) ?><?= e(fecha($n['publicada_en'], 'd / m')) ?></span><strong><?= e($n['titulo']) ?></strong><?php if ($n['bajada']): ?><small><?= e($n['bajada']) ?></small><?php endif ?></a></li>
      <?php endforeach ?>
    </ul>
  </div>
  <?php endif ?>
</section>
<?php endif ?>

<!-- LO QUE VIENE: sale de la agenda -->
<section class="seccion seccion--celeste">
  <div class="contenedor columnas">
    <div>
      <h2 class="d titulo-seccion">Lo que viene</h2>
      <p class="bajada no-viene__bajada">Lo próximo de la agenda de la escuela.</p>
      <a href="/agenda" class="bt bt--chico bt--borde">Ver agenda</a>
    </div>
    <?php if ($eventos): ?>
    <ul class="agenda-lista">
      <?php foreach ($eventos as $ev): $d = new DateTimeImmutable($ev['inicio']); ?>
      <li>
        <span class="fecha-cuadro"><b><?= $d->format('d') ?></b><span><?= e(mes_corto((int) $d->format('n'))) ?></span></span>
        <a href="/agenda/<?= e($ev['slug']) ?>"><strong><?= e($ev['titulo']) ?></strong><?php if ($ev['lugar']): ?><small><?= e($ev['lugar']) ?></small><?php endif ?></a>
        <?php if (!empty($ev['etiqueta'])): ?><span class="tag"><?= e($ev['etiqueta']) ?></span><?php else: ?><span></span><?php endif ?>
      </li>
      <?php endforeach ?>
    </ul>
    <?php else: ?>
    <p class="bajada">No hay fechas cargadas por ahora.</p>
    <?php endif ?>
  </div>
</section>

<!-- TODAS LAS NOTAS -->
<section class="seccion" id="notas">
  <div class="contenedor">
    <div class="no-todas__cabecera">
      <h2 class="d titulo-seccion">Todas las notas</h2>
      <nav class="no-filtros" aria-label="Filtrar notas">
        <?php foreach ($filtros as [$texto, $href, $activo]): ?>
        <a href="<?= e($href) ?>#notas" class="bt no-filtro"<?= $activo ? ' aria-current="true"' : '' ?>><?= e($texto) ?></a>
        <?php endforeach ?>
      </nav>
    </div>
    <?php if ($notas['items']): ?>
    <ul class="no-lista" data-notas>
      <?php foreach ($notas['items'] as $n): ?>
      <li><a href="/noticias/<?= e($n['slug']) ?>">
        <?php if ($img = imagen($n['portada'])): ?><img src="<?= e($img) ?>" alt="" loading="lazy"><?php else: ?><span class="falta-foto no-lista__falta">[Foto]</span><?php endif ?>
        <span><span class="meta"><?= $tag($n) ?><?= e(fecha($n['publicada_en'], 'd / m / Y')) ?></span><strong><?= e($n['titulo']) ?></strong><?php if ($n['bajada']): ?><small><?= e($n['bajada']) ?></small><?php endif ?></span>
        <span class="flecha" aria-hidden="true">↘</span>
      </a></li>
      <?php endforeach ?>
    </ul>
    <?php else: ?>
    <p class="bajada">No hay notas en esta categoría todavía.</p>
    <?php endif ?>
    <?php if ($siguiente): ?>
    <div class="no-mas"><a href="<?= e($siguiente) ?>" class="bt bt--borde" data-mas>Cargar más notas</a></div>
    <?php endif ?>
  </div>
</section>

<!-- CIERRE profundo: suscripción -->
<section class="seccion seccion--profundo oscuro" id="suscribirse" data-sus-bloque>
  <div class="contenedor columnas columnas--abajo">
    <h2 class="d titulo-seccion"><span data-sus-antes>Recibí las novedades</span><span data-sus-despues hidden>Revisá<br>tu correo</span></h2>
    <div class="no-sus">
      <div data-sus-antes>
        <p class="bajada no-sus__bajada">Noticias y eventos nuevos en tu correo. Te podés dar de baja cuando quieras.</p>
        <?= \App\Core\View::partial('suscripcion', ['csrf' => $csrf, 'id' => 'no-sus']) ?>
      </div>
      <?= \App\Core\View::partial('suscripcion-revisa') ?>
    </div>
  </div>
</section>
<div class="filete"></div>
