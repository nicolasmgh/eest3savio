<?php
/**
 * Buscador (/buscar?q=...): resultados agrupados (Trámites, Páginas, Noticias y agenda).
 * @var string $q
 * @var bool   $corta   menos de 3 letras: no se busca
 * @var array<string, list<array{t:string, d:string, url:string}>> $grupos
 * @var int    $total
 * @var list<array{0:string, 1:string}> $atajos  píldoras si no hay resultados
 */
$titulo = $q !== '' ? "Buscar: $q" : 'Buscar';
$css = ['css/paginas.css', 'css/buscar.css'];
$sinResultados = !$corta && $total === 0;
?>
<header class="arranque arranque--navy">
  <div class="contenedor">
    <p class="miga"><a href="/">Inicio</a> / Buscar</p>
    <form class="bu-form" role="search" action="/buscar" method="get">
      <label class="visually-hidden" for="bu-q">Buscar</label>
      <input id="bu-q" class="d" type="search" name="q" value="<?= e($q) ?>" placeholder="¿Qué buscás?" maxlength="100" autocomplete="off"<?= $q === '' ? ' autofocus' : '' ?>>
      <button type="submit" class="bu-form__ir" aria-label="Buscar"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg></button>
    </form>
    <p class="bu-cuenta" role="status">
      <?php if ($corta): ?><?= $q === '' ? 'Escribí lo que buscás: un trámite, una fecha, una página.' : 'Escribí al menos 3 letras.' ?>
      <?php else: ?><?= $total ?> <?= $total === 1 ? 'resultado' : 'resultados' ?><?php endif ?>
    </p>
  </div>
</header>

<section class="seccion">
  <div class="contenedor">
    <?php if ($grupos): ?>
    <div class="bu-grupos">
      <?php foreach ($grupos as $nombre => $items): ?>
      <div>
        <h2 class="etiqueta bu-grupo__titulo"><?= e($nombre) ?></h2>
        <ul class="bu-lista">
          <?php foreach ($items as $i): ?>
          <li><a href="<?= e($i['url']) ?>">
            <span><strong class="d"><?= e($i['t']) ?></strong><?php if ($i['d'] !== ''): ?><span><?= e($i['d']) ?></span><?php endif ?></span>
            <span class="bu-lista__ar" aria-hidden="true">↘</span>
          </a></li>
          <?php endforeach ?>
        </ul>
      </div>
      <?php endforeach ?>
    </div>
    <?php else: ?>
    <div class="bu-nada">
      <?php if ($sinResultados): ?>
      <h2 class="d titulo-bloque">No encontramos nada para eso.</h2>
      <p class="bajada">Probá con otras palabras, o mirá lo que más se busca:</p>
      <?php else: ?>
      <h2 class="etiqueta bu-grupo__titulo">Lo más buscado</h2>
      <?php endif ?>
      <div class="bu-atajos">
        <?php foreach ($atajos as [$texto, $url]): ?>
        <a class="bt bt--borde" href="<?= e($url) ?>"><?= e($texto) ?></a>
        <?php endforeach ?>
      </div>
    </div>
    <?php endif ?>
  </div>
</section>
