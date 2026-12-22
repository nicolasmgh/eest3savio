<?php
/**
 * Un evento (/agenda/{slug}): fecha grande, datos, descripción y "agregalo a tu calendario".
 * @var array $evento  con fotos del álbum
 * @var string $csrf
 */
$ev = $evento;
$titulo = $ev['titulo'];
$css = ['css/paginas.css', 'css/evento.css'];
$js = ['js/suscripcion.js'];

$dias = ['', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
$ini = new DateTimeImmutable($ev['inicio']);
$fin = $ev['fin'] ? new DateTimeImmutable($ev['fin']) : null;
$variosDias = $fin && $fin->format('Y-m-d') !== $ini->format('Y-m-d');
if ($variosDias) {
    $cuando = ['Del ' . $ini->format('d/m') . ' al ' . $fin->format('d/m'), $ev['todo_el_dia'] ? '' : $ini->format('H:i') . ' a ' . $fin->format('H:i')];
} else {
    $cuando = [$dias[(int) $ini->format('N')] . ' ' . $ini->format('d/m'), $ev['todo_el_dia'] ? 'Todo el día' : $ini->format('H:i') . ($fin ? ' a ' . $fin->format('H:i') : ' h')];
}
$paraQuien = ['todos' => 'Toda la comunidad', 'alumnos' => 'Alumnos', 'familias' => 'Familias'][$ev['publico'] ?? 'todos'] ?? 'Toda la comunidad';

// Google Calendar: fechas en UTC (las de la base están en hora de Argentina)
$utc = static fn (DateTimeImmutable $d): string => $d->setTimezone(new DateTimeZone('UTC'))->format('Ymd\THis\Z');
$gFechas = $ev['todo_el_dia']
    ? $ini->format('Ymd') . '/' . ($fin ?? $ini)->modify('+1 day')->format('Ymd')
    : $utc($ini) . '/' . $utc($fin ?? $ini->modify('+1 hour'));
$google = 'https://calendar.google.com/calendar/render?' . http_build_query([
    'action' => 'TEMPLATE', 'text' => $ev['titulo'], 'dates' => $gFechas,
    'details' => (string) $ev['descripcion'], 'location' => (string) $ev['lugar'],
]);
$foto = imagen($ev['portada']) ?? (array_values(array_filter($ev['fotos'], fn ($f) => $f['tipo'] === 'foto' && imagen($f['url'])))[0]['url'] ?? null);
?>
<header class="arranque arranque--navy">
  <div class="contenedor ev-arranque">
    <div class="d ev-fecha" aria-hidden="true"><span><?= $ini->format('d') ?></span><span><?= e(mes_corto((int) $ini->format('n'))) ?></span></div>
    <div class="ev-arranque__texto">
      <p class="miga"><a href="/">Inicio</a> / <a href="/noticias">Novedades</a> / <a href="/agenda">Agenda</a> / <?= e($ev['titulo']) ?></p>
      <h1 class="d titulo-pagina ev-titulo"><?= e($ev['titulo']) ?></h1>
      <?php if (!empty($ev['etiqueta'])): ?><p class="bajada"><?= e($ev['etiqueta']) ?></p><?php endif ?>
    </div>
  </div>
</header>

<section class="contenedor ev-cuerpo">
  <div class="ev-principal">
    <dl class="ev-datos">
      <div><dt class="etiqueta">Cuándo</dt><dd class="d"><?= e($cuando[0]) ?><?php if ($cuando[1] !== ''): ?><br><?= e($cuando[1]) ?><?php endif ?></dd></div>
      <div><dt class="etiqueta">Dónde</dt><dd class="d"><?= e($ev['lugar'] ?: '[Lugar]') ?></dd></div>
      <div><dt class="etiqueta">Para quién</dt><dd class="d"><?= e($paraQuien) ?></dd></div>
    </dl>
    <?php if ($ev['descripcion']): ?><p class="ev-texto"><?= nl2br(e($ev['descripcion'])) ?></p><?php endif ?>
    <?php if ($foto): ?><img class="ev-foto" src="<?= e($foto) ?>" alt=""><?php endif ?>
  </div>
  <aside class="ev-lado">
    <div class="ev-cal">
      <h2 class="d ev-lado__titulo">Agregalo a tu calendario</h2>
      <div class="ev-cal__botones">
        <a href="<?= e($google) ?>" class="bt bt--navy" target="_blank" rel="noopener">Google Calendar</a>
        <a href="/agenda/<?= e($ev['slug']) ?>.ics" class="bt bt--borde">Outlook / Apple (.ics)</a>
      </div>
    </div>
    <div class="ev-avisos" data-sus-bloque>
      <h2 class="d ev-lado__titulo ev-avisos__titulo"><span data-sus-antes>Avisame de los próximos</span><span data-sus-despues hidden>Revisá tu correo</span></h2>
      <div data-sus-antes>
        <p>Te mandamos un correo cuando se publiquen eventos o noticias.</p>
        <?= \App\Core\View::partial('suscripcion', ['csrf' => $csrf, 'id' => 'ev-sus', 'apilado' => true, 'boton' => 'bt--navy']) ?>
      </div>
      <?= \App\Core\View::partial('suscripcion-revisa', ['clase' => 'sus-revisa--chico']) ?>
    </div>
  </aside>
</section>
