<?php
/**
 * Panel · Sugerencias y errores (AdminSugerencias): lo que llega desde el formulario de sugerencias del sitio.
 * @var string $ver  pendientes | resueltas | todas
 * @var list<array> $lista  sugerencia
 * @var int $pendientes
 */
$layout = 'panel';
$panel = 'Mensajes';
$conteos = \App\Admin\Menu::conteos();
$titulo = 'Sugerencias y errores';
$css = ['css/panel-sugerencias.css'];
$filtros = ['pendientes' => 'Pendientes · ' . $pendientes, 'resueltas' => 'Resueltas', 'todas' => 'Todas'];
// Sección del sitio desde donde se mandó (primer tramo de la dirección)
$secciones = ['' => 'Inicio', 'campus' => 'Campus', 'galeria' => 'Galería', 'ciclo-basico' => 'Ciclo Básico', 'preguntas-frecuentes' => 'Preguntas frecuentes', 'tramites' => 'Trámites'];
$seccion = function (?string $url) use ($secciones): ?string {
    if ($url === null || $url === '') {
        return null;
    }
    $tramo = explode('/', trim((string) parse_url($url, PHP_URL_PATH), '/'))[0];
    return $secciones[$tramo] ?? ucfirst(str_replace('-', ' ', $tramo));
};
?>
<nav class="pn-pildoras" aria-label="Mensajes" style="margin-bottom: 24px">
  <a href="/admin/mensajes" class="bt bt--borde">Contacto y empresas · <?= (int) $conteos['mensajes_sin_responder'] ?></a>
  <a href="/admin/sugerencias" class="bt bt--borde" aria-current="true">Sugerencias y errores · <?= (int) $conteos['sugerencias_pendientes'] ?></a>
</nav>

<h1 class="d pn-titulo sg-titulo">Sugerencias y errores</h1>

<nav class="pn-pildoras sg-filtros" aria-label="Filtrar">
  <?php foreach ($filtros as $v => $t): ?>
  <a href="/admin/sugerencias<?= $v === 'pendientes' ? '' : '?ver=' . $v ?>" class="bt bt--chico bt--borde"<?= $ver === $v ? ' aria-current="true"' : '' ?>><?= e($t) ?></a>
  <?php endforeach ?>
</nav>

<?php if (!$lista): ?>
<p class="pn-caja pn-vacio"><?= $ver === 'pendientes' ? 'No hay nada pendiente.' : 'No hay sugerencias acá.' ?></p>
<?php endif ?>

<ul class="sg-lista">
  <?php foreach ($lista as $s):
      $resuelta = $s['estado'] === 'resuelta';
      $clase = $resuelta ? 'sg--resuelta' : ($s['tipo'] === 'error' ? 'sg--error' : 'sg--sugerencia');
      $donde = $seccion($s['url_origen']);
  ?>
  <li class="sg <?= $clase ?>">
    <div class="sg__texto">
      <span class="pn-k sg__tipo"><?= $s['tipo'] === 'error' ? 'Algo no funciona' : 'Sugerencia' ?><?php if ($donde): ?> · <a href="<?= e($s['url_origen']) ?>" target="_blank" rel="noopener"><?= e($donde) ?></a><?php endif ?></span>
      <p><?= nl2br(e($s['texto'])) ?></p>
      <span class="sg__meta">
        <?php if ($s['email']): ?><a href="mailto:<?= e($s['email']) ?>"><?= e($s['email']) ?></a><?php else: ?>Anónimo<?php endif ?>
        · <?= e(fecha($s['creada_en'], 'd/m')) ?>
      </span>
    </div>
    <div class="sg__acciones">
      <span class="sg__estado"><?= $resuelta ? 'Resuelta' : ($s['estado'] === 'nueva' ? 'Nueva' : 'Pendiente') ?></span>
      <?php if (!$resuelta): ?>
      <form method="post" action="/admin/sugerencias/<?= (int) $s['id'] ?>" data-panel data-ok="Marcada como resuelta.">
        <input type="hidden" name="estado" value="resuelta"><button type="submit" class="pn-accion">Marcar resuelta</button>
      </form>
      <?php endif ?>
      <?php if ($s['estado'] === 'nueva'): ?>
      <form method="post" action="/admin/sugerencias/<?= (int) $s['id'] ?>" data-panel data-ok="Marcada como leída.">
        <input type="hidden" name="estado" value="leida"><button type="submit" class="pn-accion">Marcar leída</button>
      </form>
      <?php endif ?>
      <?php if ($resuelta): ?>
      <form method="post" action="/admin/sugerencias/<?= (int) $s['id'] ?>" data-panel data-ok="Volvió a pendientes.">
        <input type="hidden" name="estado" value="leida"><button type="submit" class="pn-accion">Volver a pendientes</button>
      </form>
      <?php endif ?>
      <form method="post" action="/admin/sugerencias/<?= (int) $s['id'] ?>/borrar" data-panel data-confirmar="¿Borrar esta sugerencia?" data-ok="Sugerencia borrada.">
        <button type="submit" class="pn-accion pn-accion--rojo">Borrar</button>
      </form>
    </div>
  </li>
  <?php endforeach ?>
</ul>
