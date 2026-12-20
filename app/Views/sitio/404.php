<?php
/**
 * 404 "Buscador primero": buscador grande + lo más buscado.
 */
$titulo = 'No encontramos esta página';
$css = ['css/paginas.css', 'css/buscar.css'];
$masBuscado = (require BASE_PATH . '/config/buscador.php')['mas_buscado'];
?>
<section class="e4">
  <div class="contenedor e4__grilla">
    <div>
      <p class="etiqueta e4__k">Error 404</p>
      <h1 class="d titulo-pagina e4__titulo">No encontramos esta página.</h1>
      <p class="bajada e4__bajada">Puede que se haya mudado o que el enlace tenga un error. Buscá lo que necesitabas:</p>
      <form class="e4-buscar" role="search" action="/buscar" method="get">
        <label class="visually-hidden" for="e4-q">Buscar</label>
        <input id="e4-q" type="search" name="q" placeholder="Ej.: mesas de diciembre" maxlength="100" autocomplete="off">
        <button type="submit" class="bt bt--amarillo">Buscar</button>
      </form>
      <p class="e4__inicio">O <a href="/" class="link-en-texto">volvé al inicio</a>.</p>
    </div>
    <div>
      <p class="etiqueta e4__k e4__k--chica">Lo más buscado</p>
      <ul class="bu-lista bu-lista--fuerte">
        <?php foreach ($masBuscado as [$texto, $url]): ?>
        <li><a href="<?= e($url) ?>"><span><strong class="d"><?= e($texto) ?></strong></span><span class="bu-lista__ar" aria-hidden="true">↘</span></a></li>
        <?php endforeach ?>
      </ul>
    </div>
  </div>
</section>
