<?php
/**
 * Institucional (/institucional): titular con escudo, foto, proyecto, historia, talleres, equipo directivo y documentos.
 * Todo sale de las zonas editables de la página "institucional" del panel.
 * @var array $zonas  titular, portada{url,alt}, proyecto (html), historia[{anio,texto}], talleres[{foto,nombre}],
 *                    equipo[{cargo,nombre,perfil,foto}], convivencia (archivo)
 * @var list<array> $documentos  diseños curriculares
 */
$titulo = 'Institucional';
$css = ['css/paginas.css', 'css/institucional.css'];

$titular = zona($zonas, 'titular', 'Una escuela técnica en Maquinista Savio.');
$portada = zona($zonas, 'portada', null);
$fotoPortada = imagen($portada['url'] ?? null);
$historia = zona($zonas, 'historia', []) ?: [];
$talleres = zona($zonas, 'talleres', []) ?: [];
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

<?php if ($historia): ?>
<section id="historia" class="seccion seccion--profundo oscuro">
  <div class="contenedor">
    <h2 class="d titulo-seccion in-titulo">Historia</h2>
    <ol class="in-hitos">
      <?php foreach ($historia as $h): ?>
      <li><span class="d"><?= e((string) ($h['anio'] ?? '')) ?></span><p><?= e($h['texto'] ?? '') ?></p></li>
      <?php endforeach ?>
    </ol>
  </div>
</section>
<?php endif ?>

<?php if ($talleres): ?>
<section id="talleres" class="seccion">
  <div class="contenedor">
    <h2 class="d titulo-seccion in-titulo">Talleres y laboratorios</h2>
    <ul class="in-talleres">
      <?php foreach ($talleres as $t): ?>
      <li>
        <?php if ($img = imagen($t['foto'] ?? null)): ?><img src="<?= e($img) ?>" alt="" loading="lazy"><?php else: ?><span class="falta-foto">[Foto]</span><?php endif ?>
        <strong class="d"><?= e($t['nombre'] ?? '') ?></strong>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
</section>
<?php endif ?>

<?php if ($equipo): ?>
<section id="equipo" class="seccion<?= $talleres ? ' in-pegada' : '' ?>">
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
