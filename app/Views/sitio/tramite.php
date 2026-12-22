<?php
/**
 * Un trámite (/tramites/{slug}): ficha quién/cuándo/dónde, paso a paso, qué llevar y formularios.
 * Va sin la franja "¿Dudas?": la ayuda va al costado.
 * @var array $tramite  con 'archivos'
 * @var list<array> $relacionados
 * @var array $config
 * @var ?array $mesas  solo en "Anotarse a mesas": vigente (turno o null) y proximos
 * @var string $csrf
 */
$t = $tramite;
$titulo = $t['titulo'];
$css = ['css/paginas.css', 'css/tramite.css'];
if ($mesas !== null) {
    $css[] = 'css/formulario.css';
    $js = ['js/suscripcion.js'];
    $vigente = $mesas['vigente'];
    $estadoMesas = $vigente['estado'] ?? null;
    $cuando = match ($estadoMesas) {
        'abierta' => 'Hasta el ' . fecha($vigente['inscripcion_hasta'], 'd/m'),
        'proxima' => 'Desde el ' . fecha($vigente['inscripcion_desde'], 'd/m'),
        default   => $t['plazo'] ?: '[Plazo]',
    };
    $rango = static fn (?string $desde, ?string $hasta): string => $desde
        ? fecha($desde, 'd/m') . ($hasta && $hasta !== $desde ? ' al ' . fecha($hasta, 'd/m') : '')
        : 'A confirmar';
}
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
  <?php if ($mesas === null): ?>
  <h1 class="d titulo-pagina tr__titulo"><?= e($t['titulo']) ?></h1>
  <?php else: ?>
  <div class="tr-mesas-cabeza">
    <h1 class="d titulo-pagina"><?= e($t['titulo']) ?></h1>
    <div class="tr-mesas-estado" data-sus-bloque>
      <?php if ($estadoMesas === 'abierta'): ?>
      <p class="estado">Abierta hasta el <?= e(fecha($vigente['inscripcion_hasta'], 'd/m')) ?></p>
      <p class="bajada">Elegís las materias, te anotás y te queda el comprobante con el día de cada mesa.</p>
      <a href="/mesas/anotarse" class="bt bt--amarillo">Anotarme online</a>
      <?php else: ?>
      <p class="estado estado--prox"><?= $estadoMesas === 'proxima' ? 'Abre el ' . e(fecha($vigente['inscripcion_desde'], 'd/m')) : 'Todavía sin fecha' ?></p>
      <?= \App\Core\View::partial('suscripcion-revisa', ['titulo' => 'Revisá tu correo', 'clase' => 'tr-revisa']) ?>
      <p class="bajada" data-sus-antes>Todavía no te podés anotar. Dejanos tu correo y te avisamos cuando abra.</p>
      <form data-sus-antes class="tr-avisar" method="post" action="/suscripcion" novalidate data-suscripcion>
        <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
        <input type="hidden" name="noticias" value="0"><input type="hidden" name="eventos" value="1">
        <div class="fi-trampa" aria-hidden="true"><label for="tm-web">No completar</label><input id="tm-web" name="sitio_web" tabindex="-1" autocomplete="off"></div>
        <label class="lb" for="tm-email">Correo electrónico</label>
        <input class="in" id="tm-email" type="email" name="email" autocomplete="email" required>
        <button type="submit" class="bt bt--navy">Avisarme</button>
        <p class="suscribir__msj" role="status" data-suscripcion-msj hidden></p>
        <?= \App\Core\View::partial('aviso-datos', ['texto' => 'Te llegan también los demás eventos de la escuela. Te das de baja cuando quieras.', 'clase' => 'tr-aviso-datos']) ?>
      </form>
      <?php endif ?>
    </div>
  </div>
  <?php endif ?>

  <dl class="tr-ficha">
    <div><dt class="etiqueta">Quién</dt><dd class="d"><?= e($t['quien'] ?: '[Quién lo hace]') ?></dd></div>
    <div><dt class="etiqueta">Cuándo</dt><dd class="d"><?= e($mesas !== null ? $cuando : ($t['plazo'] ?: '[Plazo]')) ?></dd></div>
    <div><dt class="etiqueta">Dónde</dt><dd class="d"><?= e($mesas !== null ? ($t['como'] ?: 'Online o en preceptoría') : ($t['donde_ir'] ?: '[Dónde]')) ?></dd></div>
  </dl>

  <div class="tr__cuerpo">
    <div class="tr__principal">
      <?php if ($mesas !== null): ?>
      <h2 class="d titulo-seccion tr__h2">¿Te tenés que anotar?</h2>
      <div class="tr-quien">
        <div><h3 class="d titulo-tarjeta">Ya terminaste de cursar</h3><p>Sí. Rendís ante una comisión evaluadora, desde abril del año siguiente al que terminaste. Te anotás con tu DNI.</p></div>
        <div><h3 class="d titulo-tarjeta">Seguís cursando</h3><p>Primero recuperás en los períodos de intensificación de diciembre y febrero-marzo. Si además rendís en mesa, te anotás con tu legajo.</p></div>
      </div>

      <?php if ($mesas['proximos']): ?>
      <h2 class="d titulo-seccion tr__h2 tr__h2--sig">Próximas mesas</h2>
      <table class="tr-tabla">
        <thead><tr><th>Mesas</th><th>Te anotás</th><th>Se rinde</th><th><span class="visually-hidden">Estado</span></th></tr></thead>
        <tbody>
          <?php foreach ($mesas['proximos'] as $p): ?>
          <tr>
            <td class="d"><?= e($p['nombre']) ?></td>
            <td><?= e($rango($p['inscripcion_desde'], $p['inscripcion_hasta'])) ?></td>
            <td><?= e($rango($p['rinde_desde'], $p['rinde_hasta'])) ?></td>
            <td class="tr-tabla__estado"><span class="estado<?= $p['estado'] === 'abierta' ? '' : ' estado--prox' ?>"><?= ['abierta' => 'Abierta', 'proxima' => 'Próximamente', 'cerrada' => 'Cerrada'][$p['estado']] ?></span></td>
          </tr>
          <?php endforeach ?>
        </tbody>
      </table>
      <?php endif ?>
      <h2 class="d titulo-seccion tr__h2 tr__h2--sig">Paso a paso</h2>
      <?php else: ?>
      <h2 class="d titulo-seccion tr__h2">Paso a paso</h2>
      <?php endif ?>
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
          <h3 class="d tr-paso__titulo"><?= $mesas !== null ? 'Rendís' : 'Listo' ?></h3>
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
        <p>Consultá en <?= e(en_oracion($mesas !== null ? 'preceptoría' : ($t['donde_ir'] ?: 'secretaría'))) ?>: <?= e($telefono) ?> · <?= e($horario) ?>.</p>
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
