<?php
/**
 * Familias (/familias).
 * Zonas: intro (texto con formato), imagen, areas (lista {titulo, texto, telefono, horario}), cooperadora (texto con formato).
 * @var array $zonas
 * @var list<array> $pestanas  trámites destacados de familias (hasta 4), completos
 * @var list<array> $faq  categoría familias
 * @var array $config
 */
$titulo = 'Familias';
$css = ['css/paginas.css', 'css/familias.css'];
$js = ['js/paginas.js'];
$cierre = false;

// Textos de zonas: HTML ya limpio desde el panel.
$intro = zona($zonas, 'intro', '<p>Todo lo que necesitás para acompañar a tu hijo o hija en la escuela.</p>');
$imagen = zona($zonas, 'imagen');
$cooperadora = zona($zonas, 'cooperadora', '<p>[Qué hace la cooperadora y cómo colaborar con la escuela.]</p>');
$areas = zona($zonas, 'areas') ?: [
    ['titulo' => 'Preceptoría', 'texto' => 'Asistencia, horarios y comunicación diaria.', 'telefono' => '', 'horario' => ''],
    ['titulo' => 'Secretaría', 'texto' => 'Inscripciones, certificados y documentación.', 'telefono' => '', 'horario' => ''],
    ['titulo' => 'Dirección', 'texto' => 'Temas institucionales y entrevistas.', 'telefono' => '', 'horario' => 'Con turno previo'],
];

// Una imagen local que no está en el servidor se muestra como falta, no como imagen rota.
if ($imagen && str_starts_with($imagen['url'] ?? '', '/') && !is_file(BASE_PATH . '/public' . $imagen['url'])) {
    $imagen = null;
}

/** Pasos guardados como <ol><li>…</li></ol>: se muestran en la lista numerada del panel. */
$pasosDe = static function (?string $html): array {
    preg_match_all('#<li[^>]*>(.*?)</li>#si', (string) $html, $m);
    return array_map(static fn ($p) => trim(strip_tags($p)), $m[1]);
};

$faq = $faq ?: [
    ['pregunta' => '¿Hay uniforme?', 'respuesta' => '[Qué uniforme usan, si es obligatorio y dónde se consigue.]'],
    ['pregunta' => '¿Qué materiales necesita para el taller?', 'respuesta' => '[Lista de materiales por año.]'],
    ['pregunta' => '¿Cómo me entero de las reuniones de padres?', 'respuesta' => '[Por dónde avisa la escuela.]'],
];
?>
<!-- ARRANQUE blanco, foto al costado -->
<header class="arranque">
  <div class="contenedor">
    <p class="miga"><a href="/">Inicio</a> / Familias</p>
    <div class="fa-arranque">
      <div>
        <h1 class="d titulo-pagina">Familias</h1>
        <div class="bajada-grande fa-arranque__bajada"><?= $intro ?></div>
      </div>
      <?php if ($imagen && !empty($imagen['url'])): ?>
      <img class="fa-arranque__foto" src="<?= e($imagen['url']) ?>" alt="<?= e($imagen['alt'] ?? '') ?>">
      <?php else: ?>
      <div class="fa-arranque__foto fa-arranque__foto--falta">[Foto]</div>
      <?php endif ?>
    </div>
  </div>
</header>

<!-- ¿QUÉ NECESITÁS HACER? pestañas + panel navy -->
<?php if ($pestanas): ?>
<section class="seccion seccion--celeste" id="tramites">
  <div class="contenedor">
    <div class="cabecera-col">
      <h2 class="d titulo-seccion">¿Qué necesitás hacer?</h2>
      <p class="bajada">Lo que más nos consultan las familias, con quién lo hacés y en qué plazo.</p>
    </div>
    <div class="pestanas" role="tablist" aria-label="Trámites de familias" style="--n: <?= count($pestanas) ?>">
      <?php foreach ($pestanas as $i => $t): ?>
      <button type="button" role="tab" class="pestana" id="tab-<?= e($t['slug']) ?>" aria-controls="panel-<?= e($t['slug']) ?>"
              aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"<?= $i === 0 ? '' : ' tabindex="-1"' ?>>
        <span class="etiqueta"><?= e($t['etiqueta'] ?: 'Trámite') ?></span><strong><?= e($t['titulo']) ?></strong>
      </button>
      <?php endforeach ?>
    </div>
    <?php foreach ($pestanas as $i => $t): $pasos = $pasosDe($t['pasos'] ?? null); ?>
    <div class="panel fa-panel oscuro" role="tabpanel" id="panel-<?= e($t['slug']) ?>" aria-labelledby="tab-<?= e($t['slug']) ?>"<?= $i === 0 ? '' : ' hidden' ?>>
      <div>
        <h3 class="d titulo-bloque fa-panel__titulo"><?= e($t['titulo']) ?></h3>
        <?php if ($t['bajada']): ?><p class="bajada fa-panel__bajada"><?= e($t['bajada']) ?></p><?php endif ?>
        <?php if ($pasos): ?>
        <ol class="fa-pasos">
          <?php foreach ($pasos as $n => $p): ?>
          <li><b><?= $n + 1 ?></b><span><?= e($p) ?></span></li>
          <?php endforeach ?>
        </ol>
        <?php endif ?>
      </div>
      <div class="fa-panel__lado">
        <dl class="fa-datos">
          <div><dt class="etiqueta">Lo recibe</dt><dd><?= e($t['donde_ir'] ?: '[Dónde]') ?></dd></div>
          <div><dt class="etiqueta">Plazo</dt><dd><?= e($t['plazo'] ?: '[Plazo]') ?></dd></div>
          <div><dt class="etiqueta">Por dónde</dt><dd><?= e($t['como'] ?: '[Por dónde]') ?></dd></div>
        </dl>
        <div class="fa-panel__bt"><a href="<?= e($t['enlace'] ?: '/tramites/' . $t['slug']) ?>" class="bt bt--amarillo">Ver el trámite</a></div>
      </div>
    </div>
    <?php endforeach ?>
  </div>
</section>
<?php endif ?>

<!-- ¿CON QUIÉN HABLO? -->
<section class="seccion" id="con-quien-hablo">
  <div class="contenedor columnas">
    <div>
      <h2 class="d titulo-seccion">¿Con quién hablo?</h2>
      <p class="bajada fa-quien__bajada">Cada tema tiene su lugar. Si no sabés a quién, empezá por preceptoría.</p>
    </div>
    <ul class="fa-areas">
      <?php foreach ($areas as $a): ?>
      <li>
        <span><strong><?= e($a['titulo'] ?? '') ?></strong><small><?= e($a['texto'] ?? '') ?></small></span>
        <span class="fa-areas__dato"><b><?= e(($a['telefono'] ?? '') ?: '[Teléfono]') ?></b><?= e(($a['horario'] ?? '') ?: '[Días y horario]') ?></span>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
</section>

<!-- COOPERADORA: franja celeste -->
<section class="fa-coop" id="cooperadora">
  <div class="contenedor fa-coop__fila">
    <h2 class="d titulo-seccion">Cooperadora</h2>
    <div class="cabecera-col__der fa-coop__der">
      <div class="bajada fa-coop__texto"><?= $cooperadora ?></div>
      <a href="/contacto" class="bt bt--borde">Cómo colaborar</a>
    </div>
  </div>
</section>

<!-- CIERRE profundo: preguntas de familias -->
<section class="seccion seccion--profundo oscuro" id="preguntas">
  <div class="contenedor columnas">
    <div>
      <h2 class="d titulo-seccion">Preguntas de familias</h2>
      <p class="bajada fa-preg__bajada">Las que más llegan a secretaría.</p>
      <a href="/faq" class="link fa-preg__link">Todas las preguntas</a>
    </div>
    <?= \App\Core\View::partial('faq', ['preguntas' => $faq, 'amarillo' => true, 'tarjeta' => true, 'abrirPrimera' => true]) ?>
  </div>
</section>
<div class="filete"></div>
