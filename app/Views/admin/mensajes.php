<?php
/**
 * Panel · Mensajes → Contacto y empresas (AdminMensajes): lista + mensaje abierto.
 * @var list<array> $lista  mensaje_contacto
 * @var ?array $abierto
 * @var string $ver  pendientes | respondidos | todos
 * @var string $destino  clave de MensajesController::DESTINOS o ''
 * @var string $tema
 * @var bool $filtrado
 */
use App\Controllers\Admin\MensajesController as M;

$layout = 'panel';
$panel = 'Mensajes';
$titulo = 'Mensajes';
$css = ['css/panel-mensajes.css'];
$conteos = \App\Admin\Menu::conteos();

// Las cartas de /empresas: "Empresas · Recibir una visita"; el resto, el motivo de Contacto.
$esCarta = static fn (array $m): bool => str_starts_with($m['asunto'], 'Empresas:');
$tituloDe = static fn (array $m): string => $esCarta($m)
    ? 'Empresas · ' . ucfirst(trim(substr($m['asunto'], strlen('Empresas:'))))
    : $m['asunto'];
// Mantiene los filtros en los links
$url = static function (array $cambios = []) use ($ver, $destino, $tema): string {
    $q = array_filter(array_merge(['ver' => $ver === 'pendientes' ? '' : $ver, 'destino' => $destino, 'tema' => $tema], $cambios), fn ($v) => $v !== '' && $v !== null);
    return '/admin/mensajes' . ($q ? '?' . http_build_query($q) : '');
};
$filtros = ['pendientes' => 'Sin responder', 'respondidos' => 'Respondidos', 'todos' => 'Todos'];
?>
<nav class="pn-pildoras ms-solapas" aria-label="Mensajes">
  <a href="/admin/mensajes" class="bt bt--borde" aria-current="true">Contacto y empresas · <?= (int) $conteos['mensajes_sin_responder'] ?></a>
  <a href="/admin/sugerencias" class="bt bt--borde">Sugerencias y errores · <?= (int) $conteos['sugerencias_pendientes'] ?></a>
</nav>

<h1 class="d pn-titulo ms-titulo">Mensajes</h1>

<div class="ms-barra">
  <nav class="pn-pildoras" aria-label="Filtrar por estado">
    <?php foreach ($filtros as $v => $t): ?>
    <a href="<?= e($url(['ver' => $v === 'pendientes' ? '' : $v])) ?>" class="bt bt--borde"<?= $ver === $v ? ' aria-current="true"' : '' ?>><?= e($t) ?></a>
    <?php endforeach ?>
  </nav>
  <form class="ms-filtros" method="get" action="/admin/mensajes">
    <?php if ($ver !== 'pendientes'): ?><input type="hidden" name="ver" value="<?= e($ver) ?>"><?php endif ?>
    <label class="pn-k" for="ms-destino">Para</label>
    <select class="in" id="ms-destino" name="destino" data-enviar-al-cambiar>
      <option value="">Todos</option>
      <?php foreach (M::DESTINOS as $k => $t): ?><option value="<?= e($k) ?>"<?= $destino === $k ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach ?>
    </select>
    <label class="pn-k" for="ms-tema">Tema</label>
    <select class="in ms-filtros__tema" id="ms-tema" name="tema" data-enviar-al-cambiar>
      <option value="">Todos</option>
      <?php foreach (M::TEMAS as $t): ?><option<?= $tema === $t ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach ?>
    </select>
    <noscript><button type="submit" class="bt bt--chico bt--borde">Filtrar</button></noscript>
  </form>
</div>

<?php if (!$abierto): ?>
<p class="pn-caja pn-vacio"><?= $filtrado ? 'No hay mensajes con este filtro.' : ($ver === 'pendientes' ? 'No queda nada sin responder.' : 'Todavía no hay mensajes acá.') ?></p>
<?php else: $a = $abierto; $id = (int) $a['id']; ?>
<div class="ms-bandeja">
  <nav class="ms-lista" aria-label="Mensajes">
    <?php foreach ($lista as $m): $on = (int) $m['id'] === $id; ?>
    <a class="ms-item<?= $on ? ' is-abierto' : '' ?><?= $m['leido'] ? '' : ' is-nuevo' ?>" href="<?= e($url(['id' => $m['id']])) ?>"<?= $on ? ' aria-current="true"' : '' ?>>
      <span class="ms-item__fila">
        <span class="ms-item__quien"><?php if (!$m['leido']): ?><span class="ms-punto" role="img" aria-label="Sin leer"></span><?php endif ?><?= e($m['empresa'] ?: $m['nombre']) ?></span>
        <span class="ms-item__fecha"><?= e(fecha($m['creado_en'], 'd/m')) ?></span>
      </span>
      <span class="ms-item__tema"><?= e($tituloDe($m)) ?></span>
      <span class="ms-item__resumen"><?= e(preg_replace('/\s+/', ' ', $m['mensaje'])) ?></span>
    </a>
    <?php endforeach ?>
  </nav>

  <article class="ms-abierto">
    <div class="ms-abierto__cabeza">
      <span class="pn-k"><?= e($tituloDe($a)) ?></span>
      <span class="ms-abierto__fecha"><?= e(fecha($a['creado_en'], 'd/m · H:i')) ?></span>
    </div>
    <h2 class="d ms-abierto__quien"><?= e($a['empresa'] ? $a['nombre'] . ', de ' . $a['empresa'] : $a['nombre']) ?></h2>
    <div class="ms-abierto__datos">
      <a href="mailto:<?= e($a['email']) ?>"><?= e($a['email']) ?></a>
      <form class="ms-pasar" method="post" action="/admin/mensajes/<?= $id ?>" data-panel data-ok="Pasado de área.">
        <input type="hidden" name="accion" value="pasar">
        <label class="pn-k" for="ms-pasar">Le toca a</label>
        <select class="in" id="ms-pasar" name="destino" data-enviar-al-cambiar>
          <?php foreach (M::DESTINOS as $k => $t): ?><option value="<?= e($k) ?>"<?= $a['destino'] === $k ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach ?>
        </select>
        <noscript><button type="submit" class="bt bt--chico bt--borde">Pasar</button></noscript>
      </form>
    </div>
    <div class="<?= $esCarta($a) ? 'ms-abierto__carta' : 'ms-abierto__texto' ?>"><?= nl2br(e($a['mensaje'])) ?></div>

    <div class="ms-abierto__pie">
      <?php if ($a['respondido_en']): ?>
      <p class="ms-respondido"><span aria-hidden="true"></span>Respondido el <?= e(fecha($a['respondido_en'], 'd/m')) ?></p>
      <?php endif ?>
      <div class="ms-acciones">
        <a class="bt bt--amarillo" href="mailto:<?= e($a['email']) ?>?subject=<?= rawurlencode('Re: ' . $a['asunto']) ?>">Responder por correo</a>
        <form method="post" action="/admin/mensajes/<?= $id ?>" data-panel data-ok="<?= $a['respondido_en'] ? 'Volvió a sin responder.' : 'Marcado como respondido.' ?>">
          <input type="hidden" name="accion" value="<?= $a['respondido_en'] ? 'pendiente' : 'respondido' ?>">
          <button type="submit" class="pn-accion"><?= $a['respondido_en'] ? 'Volver a sin responder' : 'Marcar respondido' ?></button>
        </form>
        <?php if ($a['leido']): ?>
        <form method="post" action="/admin/mensajes/<?= $id ?>" data-panel data-ok="Quedó sin leer." data-volver="<?= e($url()) ?>">
          <input type="hidden" name="accion" value="sin_leer">
          <button type="submit" class="pn-accion">Dejar sin leer</button>
        </form>
        <?php endif ?>
        <form class="ms-borrar" method="post" action="/admin/mensajes/<?= $id ?>/borrar" data-panel data-confirmar="¿Borrar el mensaje de <?= e($a['nombre']) ?>? No se puede deshacer." data-ok="Mensaje borrado." data-volver="<?= e($url()) ?>">
          <button type="submit" class="pn-accion pn-accion--rojo">Borrar</button>
        </form>
      </div>
      <p class="ms-ayuda">Se abre tu correo con la dirección y el asunto ya puestos.</p>
    </div>
  </article>
</div>
<?php endif ?>
