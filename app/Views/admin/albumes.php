<?php
/**
 * Panel · Galería (AdminGaleria): subir fotos a un álbum, filtrar por categoría y ver los álbumes.
 * @var array{items:list<array>, total:int, pagina:int, paginas:int} $res
 * @var array<int, array{portada:?string, fotos:int, videos:int}> $media  por id de álbum
 * @var list<string> $categorias
 * @var list<array{id:int, titulo:string}> $todos  todos los álbumes (destino de la subida)
 */
$layout = 'panel';
$panel = 'Galería';
$titulo = 'Galería';
$css = ['css/panel-galeria.css'];
$js = ['js/panel-galeria.js'];
$actual = $_GET['categoria'] ?? '';
$cuenta = static function (int $n, string $uno, string $varios): string {
    return $n . ' ' . ($n === 1 ? $uno : $varios);
};
?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Galería</h1>
  <a href="/admin/albumes/nueva" class="bt bt--amarillo">+ Nuevo álbum</a>
</div>

<?php if ($todos): ?>
<div class="ga-subir" data-subir>
  <label class="ga-subir__zona" data-subir-zona>
    <input type="file" accept="image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime" multiple data-subir-input>
    <strong class="d">Arrastrá fotos o videos acá</strong>
    <span>O hacé clic para elegirlos. Fotos JPG o PNG hasta 5 MB; videos MP4, WebM o MOV hasta <?= (int) round(\App\Support\Upload::limite('video') / 1048576) ?> MB. Los links de YouTube se suman desde el álbum.</span>
  </label>
  <div class="ga-subir__destino">
    <label class="lb" for="ga-destino">Se suben al álbum</label>
    <select id="ga-destino" class="in" data-subir-album>
      <?php foreach ($todos as $a): ?><option value="<?= (int) $a['id'] ?>"><?= e($a['titulo']) ?></option><?php endforeach ?>
    </select>
  </div>
  <p class="ga-subir__estado" role="status" aria-live="polite" data-subir-estado></p>
</div>
<?php endif ?>

<?php if ($categorias): ?>
<nav class="pn-pildoras ga-filtros" aria-label="Filtrar por categoría">
  <a href="/admin/albumes" class="bt bt--borde"<?= $actual === '' ? ' aria-current="true"' : '' ?>>Todos</a>
  <?php foreach ($categorias as $c): ?>
  <a href="/admin/albumes?categoria=<?= e(rawurlencode($c)) ?>" class="bt bt--borde"<?= $actual === $c ? ' aria-current="true"' : '' ?>><?= e($c) ?></a>
  <?php endforeach ?>
</nav>
<?php endif ?>

<?php if ($res['items']): ?>
<ul class="ga-albumes">
  <?php foreach ($res['items'] as $a): $m = $media[$a['id']] ?? ['portada' => null, 'fotos' => 0, 'videos' => 0]; ?>
  <li><a href="/admin/albumes/<?= (int) $a['id'] ?>" class="ga-album">
    <span class="ga-album__foto">
      <?php if ($img = imagen($m['portada'])): ?><img src="<?= e($img) ?>" alt=""><?php else: ?><span class="falta-foto">Sin fotos</span><?php endif ?>
      <span class="pn-k ga-album__cuenta"><?= e(implode(' · ', array_filter([$m['fotos'] ? $cuenta((int) $m['fotos'], 'foto', 'fotos') : null, $m['videos'] ? $cuenta((int) $m['videos'], 'video', 'videos') : null])) ?: 'Vacío') ?></span>
      <?php if (!$a['publicado']): ?><span class="pn-k ga-album__borrador">Sin publicar</span><?php endif ?>
    </span>
    <span class="ga-album__texto">
      <strong class="d"><?= e($a['titulo']) ?></strong>
      <small><?= e(implode(' · ', array_filter([$a['categoria'], fecha($a['fecha'], 'd/m/Y')]))) ?></small>
    </span>
  </a></li>
  <?php endforeach ?>
</ul>
<div class="pn-caja ga-pie"><?= \App\Core\View::partial('panel-paginas', ['res' => $res]) ?></div>
<?php else: ?>
<p class="pn-caja pn-vacio">Todavía no hay álbumes<?= $actual ? ' en esta categoría' : '' ?>. Creá el primero con "Nuevo álbum".</p>
<?php endif ?>
