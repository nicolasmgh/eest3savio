<?php
/**
 * Institucional (/institucional): titular con escudo, foto, proyecto, historia con Eva Perón, infraestructura
 * (espacios + biblioteca), equipo directivo y documentos. Todo sale de las zonas editables de la página.
 * @var array $zonas  titular, portada{url,alt}, proyecto (html), historia[{anio,texto}],
 *                    eva_foto{url,alt}, eva_credito, eva_bajada, eva_texto (html), eva_porque,
 *                    infra_intro, espacios[{grupo,nombre,foto,texto,quienes}],
 *                    biblioteca_texto, biblioteca_datos[{dato,texto}], biblioteca_foto{url,alt}, tambien,
 *                    equipo[{cargo,nombre,perfil,foto}], convivencia (archivo)
 * @var list<array> $documentos  diseños curriculares
 */
$titulo = 'Institucional';
$css = ['css/paginas.css', 'css/institucional.css'];
$js = ['js/institucional.js'];

$titular = zona($zonas, 'titular', 'Una escuela técnica en Maquinista Savio.');
$portada = zona($zonas, 'portada', null);
$fotoPortada = imagen($portada['url'] ?? null);
$historia = zona($zonas, 'historia', []) ?: [];
$evaFoto = zona($zonas, 'eva_foto', null);
$evaTexto = zona($zonas, 'eva_texto', '');
$espacios = zona($zonas, 'espacios', []) ?: [];
$grupos = [];  // espacios agrupados por "grupo", en el orden en que aparecen
foreach ($espacios as $i => $esp) {
    $grupos[trim($esp['grupo'] ?? '') ?: 'Espacios'][$i] = $esp;
}
$biblioFoto = zona($zonas, 'biblioteca_foto', null);
$biblioDatos = zona($zonas, 'biblioteca_datos', []) ?: [];
$equipo = zona($zonas, 'equipo', []) ?: [];
$docs = array_merge(array_filter([zona($zonas, 'convivencia', null)]), $documentos);

// Iniciales para el cuadro del equipo cuando no hay foto
$iniciales = static function (string $nombre): string {
    preg_match_all('/(?:^|\s)(\p{L})/u', $nombre, $m);
    return implode('', array_slice($m[1], 0, 2));
};
?>
<header class="arranque arranque--navy in-arranque">
  <div class="contenedor in-arranque__grilla">
    <div>
      <p class="miga"><a href="/">Inicio</a> / Institucional</p>
      <h1 class="d titulo-pagina"><?= e($titular) ?></h1>
    </div>
    <img class="in-escudo" src="<?= e(asset('img/escudo.png')) ?>" alt="Escudo de la EEST Nº 3">
  </div>
</header>

<?php if ($fotoPortada): ?>
<img class="in-portada" src="<?= e($fotoPortada) ?>" alt="<?= e($portada['alt'] ?? '') ?>">
<?php else: ?>
<div class="in-portada falta-foto">[Foto de la escuela]</div>
<?php endif ?>

<?php if ($proyecto = zona($zonas, 'proyecto', '')): ?>
<section id="proyecto" class="seccion">
  <div class="contenedor columnas">
    <h2 class="d titulo-seccion">Proyecto institucional</h2>
    <div class="in-texto"><?= $proyecto /* HTML ya limpiado al guardar (Html::limpiar) */ ?></div>
  </div>
</section>
<?php endif ?>

<section id="historia" class="seccion seccion--profundo oscuro">
  <div class="contenedor">
    <?php if ($historia): ?>
    <h2 class="d titulo-seccion in-titulo">Historia</h2>
    <ol class="in-hitos">
      <?php foreach ($historia as $h): ?>
      <li><span class="d"><?= e((string) ($h['anio'] ?? '')) ?></span><p><?= e($h['texto'] ?? '') ?></p></li>
      <?php endforeach ?>
    </ol>
    <?php endif ?>

    <?php if ($evaTexto): ?>
    <article id="eva-peron" class="in-eva">
      <?php if ($img = imagen($evaFoto['url'] ?? null)): ?>
      <figure class="in-eva__figura">
        <img class="in-eva__retrato" src="<?= e($img) ?>" alt="<?= e($evaFoto['alt'] ?? '') ?>" loading="lazy">
        <?php if ($credito = zona($zonas, 'eva_credito', '')): ?><figcaption><?= e($credito) ?></figcaption><?php endif ?>
      </figure>
      <?php else: ?>
      <div class="in-eva__foto in-falta">[Retrato de Eva Perón, vertical, con el crédito del archivo]</div>
      <?php endif ?>
      <div class="in-eva__texto">
        <h3 class="d titulo-seccion">¿Quién fue Eva Perón?</h3>
        <?php if ($bajada = zona($zonas, 'eva_bajada', '')): ?><p class="bajada-grande in-eva__bajada"><?= e($bajada) ?></p><?php endif ?>
        <div class="in-eva__cuerpo"><?= $evaTexto /* HTML ya limpiado al guardar */ ?></div>
        <?php if ($porque = zona($zonas, 'eva_porque', '')): ?>
        <div class="in-eva__porque">
          <h4 class="d titulo-tarjeta">Por qué la escuela lleva su nombre</h4>
          <p><?= e($porque) ?></p>
        </div>
        <?php endif ?>
      </div>
    </article>
    <?php endif ?>
  </div>
</section>

<section id="infraestructura" class="seccion">
  <div class="contenedor">
    <div class="columnas columnas--abajo in-infra__cabeza">
      <h2 class="d titulo-seccion">Infraestructura</h2>
      <?php if ($intro = zona($zonas, 'infra_intro', '')): ?><p class="in-infra__intro"><?= e($intro) ?></p><?php endif ?>
    </div>

    <?php if ($espacios): ?>
    <div class="in-espacios" data-espacios>
      <div class="in-espacios__lista">
        <?php foreach ($grupos as $grupo => $items): ?>
        <p class="in-espacios__grupo"><?= e($grupo) ?></p>
        <?php foreach ($items as $i => $esp): ?>
        <button type="button" class="d in-espacio" aria-pressed="<?= $i === 0 ? 'true' : 'false' ?>" aria-controls="espacio-<?= $i ?>"><?= e($esp['nombre'] ?? '') ?></button>
        <?php endforeach ?>
        <?php endforeach ?>
      </div>
      <div aria-live="polite">
        <?php foreach ($espacios as $i => $esp): ?>
        <div class="in-espacios__panel" id="espacio-<?= $i ?>"<?= $i === 0 ? '' : ' hidden' ?>>
          <?php if ($img = imagen($esp['foto'] ?? null)): ?>
          <img src="<?= e($img) ?>" alt="<?= e($esp['nombre'] ?? '') ?>" loading="lazy">
          <?php else: ?>
          <div class="in-falta">[Foto: <?= e($esp['nombre'] ?? '') ?>]</div>
          <?php endif ?>
          <div class="in-espacios__texto">
            <p><?= e($esp['texto'] ?? '') ?></p>
            <?php if (!empty($esp['quienes'])): ?><p><span>Quiénes lo usan</span><?= e($esp['quienes']) ?></p><?php endif ?>
          </div>
        </div>
        <?php endforeach ?>
      </div>
    </div>
    <?php endif ?>

    <?php if ($biblio = zona($zonas, 'biblioteca_texto', '')): ?>
    <article id="biblioteca" class="in-biblio">
      <div>
        <h3 class="d titulo-bloque">Biblioteca Tilo Wenner</h3>
        <p class="in-biblio__texto"><?= e($biblio) ?></p>
        <?php if ($biblioDatos): ?>
        <dl class="in-biblio__datos">
          <?php foreach ($biblioDatos as $b): ?>
          <div><dt class="d"><?= e($b['dato'] ?? '') ?></dt><dd><?= e($b['texto'] ?? '') ?></dd></div>
          <?php endforeach ?>
        </dl>
        <?php endif ?>
      </div>
      <?php if ($img = imagen($biblioFoto['url'] ?? null)): ?>
      <img class="in-biblio__foto" src="<?= e($img) ?>" alt="<?= e($biblioFoto['alt'] ?? '') ?>" loading="lazy">
      <?php else: ?>
      <div class="in-biblio__foto in-falta">[Foto de la biblioteca]</div>
      <?php endif ?>
    </article>
    <?php endif ?>

    <?php if ($tambien = zona($zonas, 'tambien', '')): ?>
    <p class="in-tambien"><strong>También hay</strong> <?= e($tambien) ?></p>
    <?php endif ?>
  </div>
</section>

<?php if ($equipo): ?>
<section id="equipo" class="seccion in-pegada">
  <div class="contenedor">
    <h2 class="d titulo-seccion in-titulo">Equipo directivo</h2>
    <ul class="in-equipo">
      <?php foreach ($equipo as $p): ?>
      <li>
        <?php if ($img = imagen($p['foto'] ?? null)): ?>
        <img class="in-equipo__foto" src="<?= e($img) ?>" alt="" loading="lazy">
        <?php else: ?>
        <span class="d in-equipo__foto in-equipo__foto--vacia" aria-hidden="true"><?= e($iniciales($p['nombre'] ?? '')) ?></span>
        <?php endif ?>
        <span class="etiqueta"><?= e($p['cargo'] ?? '') ?></span>
        <strong class="d"><?= e($p['nombre'] ?? '') ?></strong>
        <?php if (!empty($p['perfil'])): ?><span class="in-equipo__perfil"><?= e($p['perfil']) ?></span><?php endif ?>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
</section>
<?php endif ?>

<?php if ($docs): ?>
<section id="documentos" class="seccion seccion--celeste">
  <div class="contenedor columnas">
    <h2 class="d titulo-seccion">Documentos</h2>
    <ul class="filas">
      <?php foreach ($docs as $d): ?>
      <li><a href="<?= e($d['ruta']) ?>" download><strong><?= e($d['titulo']) ?></strong><span class="in-pdf">PDF ↓</span></a></li>
      <?php endforeach ?>
    </ul>
  </div>
</section>
<?php endif ?>
