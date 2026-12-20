<?php
/**
 * Un trámite (/tramites/{slug}): ficha quién/cuándo/dónde, paso a paso, qué llevar y formularios.
 * Va sin la franja "¿Dudas?": la ayuda va al costado.
 * @var array $tramite  con 'archivos'
 * @var list<array> $relacionados
 * @var array $config
 */
$t = $tramite;
$titulo = $t['titulo'];
$css = ['css/paginas.css', 'css/tramite.css'];
$cierre = false;

$seccion = $t['publico'] === 'alumnos' ? ['Alumnos', '/alumnos'] : ['Familias', '/familias'];
$telefono = $config['contacto_telefono'] ?? '[teléfono]';
$horario = en_oracion($config['horario_atencion'] ?? '[horario]');

/** Ítems de una lista guardada como HTML (<li>…</li>). Si el ítem arranca en negrita, eso es el título. */
$items = static function (?string $html): array {
    preg_match_all('#<li[^>]*>(.*?)</li>#si', (string) $html, $m);
    return array_map(static function (string $li): array {
        if (preg_match('#^\s*<(strong|b)>(.*?)</\1>(.*)$#si', $li, $p)) {
            return [trim(strip_tags($p[2])), trim(strip_tags($p[3]))];
        }
        return [trim(strip_tags($li)), ''];
    }, $m[1]);
};
$pasos = $items($t['pasos'] ?? null);
$llevar = array_column($items($t['requisitos'] ?? null), 0);

/** Peso del PDF si está en el servidor ("PDF · 120 KB"). */
$peso = static function (string $ruta): string {
    $f = BASE_PATH . '/public' . $ruta;
    if (!str_starts_with($ruta, '/uploads/') || str_contains($ruta, '..') || !is_file($f)) {
        return 'PDF';
    }
    $kb = filesize($f) / 1024;
    return 'PDF · ' . ($kb >= 1024 ? number_format($kb / 1024, 1, ',', '.') . ' MB' : max(1, (int) round($kb)) . ' KB');
};
?>
<div class="contenedor tr">
  <p class="miga"><a href="/">Inicio</a> / <a href="<?= $seccion[1] ?>"><?= $seccion[0] ?></a> / <?= e($t['titulo']) ?></p>
  <h1 class="d titulo-pagina tr__titulo"><?= e($t['titulo']) ?></h1>

  <dl class="tr-ficha">
    <div><dt class="etiqueta">Quién</dt><dd class="d"><?= e($t['quien'] ?: '[Quién lo hace]') ?></dd></div>
    <div><dt class="etiqueta">Cuándo</dt><dd class="d"><?= e($t['plazo'] ?: '[Plazo]') ?></dd></div>
    <div><dt class="etiqueta">Dónde</dt><dd class="d"><?= e($t['donde_ir'] ?: '[Dónde]') ?></dd></div>
  </dl>

  <div class="tr__cuerpo">
    <div class="tr__principal">
      <h2 class="d titulo-seccion tr__h2">Paso a paso</h2>
      <ol class="tr-pasos">
        <?php foreach ($pasos as $n => [$paso, $detalle]): ?>
        <li class="tr-paso">
          <span class="tr-paso__marca" aria-hidden="true"><?= $n + 1 ?></span>
          <h3 class="d tr-paso__titulo"><?= e($paso) ?></h3>
          <?php if ($detalle !== ''): ?><p><?= e($detalle) ?></p><?php endif ?>
        </li>
        <?php endforeach ?>
        <li class="tr-paso tr-paso--fin">
          <span class="tr-paso__marca" aria-hidden="true">✓</span>
          <h3 class="d tr-paso__titulo">Listo</h3>
        </li>
      </ol>

      <?php if ($llevar): ?>
      <h2 class="d titulo-seccion tr__h2 tr__h2--sig">Qué tenés que llevar</h2>
      <ul class="lista-cuadros">
        <?php foreach ($llevar as $l): ?><li><?= e($l) ?></li><?php endforeach ?>
      </ul>
      <?php endif ?>

      <?php if ($t['archivos']): ?>
      <h2 class="d titulo-seccion tr__h2 tr__h2--sig">Formularios</h2>
      <?php foreach ($t['archivos'] as $a): ?>
      <a href="<?= e($a['ruta']) ?>" class="tr-form" download>
        <span><strong><?= e($a['titulo']) ?></strong><span class="tr-form__peso"><?= e($peso($a['ruta'])) ?></span></span>
        <span class="etiqueta tr-form__bajar">Descargar ↓</span>
      </a>
      <?php endforeach ?>
      <?php endif ?>
    </div>

    <aside class="tr__lado">
      <div class="tr-dudas">
        <h2 class="d tr-dudas__titulo">¿Dudas?</h2>
        <p>Consultá en <?= e(en_oracion($t['donde_ir'] ?: 'secretaría')) ?>: <?= e($telefono) ?> · <?= e($horario) ?>.</p>
        <a href="/contacto" class="link tr-dudas__link">Ir a contacto</a>
      </div>
      <?php if ($relacionados): ?>
      <nav class="tr-rel" aria-label="Trámites relacionados">
        <h2 class="etiqueta tr-rel__titulo">Trámites relacionados</h2>
        <?php foreach ($relacionados as $r): ?>
        <a href="<?= e($r['enlace'] ?: '/tramites/' . $r['slug']) ?>" class="d"><?= e($r['titulo']) ?> <span class="flecha" aria-hidden="true">↘</span></a>
        <?php endforeach ?>
      </nav>
      <?php endif ?>
    </aside>
  </div>
</div>
