<?php
/**
 * Panel · Mensajes → Suscripciones (AdminSuscripciones): quién recibe las novedades por correo.
 * @var array{items:list<array>, total:int, pagina:int, paginas:int} $res
 * @var array{confirmadas:int, noticias:int, eventos:int} $conteos
 */
$layout = 'panel';
$panel = 'Mensajes';
$titulo = 'Suscripciones';
$css = ['css/panel-config.css'];
$confirmada = $_GET['confirmada'] ?? '';
$filtros = [['Todas', ''], ['Confirmadas', '1'], ['Sin confirmar', '0']];
$recibe = static fn (array $s): string => $s['noticias'] && $s['eventos'] ? 'Noticias y eventos' : ($s['noticias'] ? 'Noticias' : 'Eventos');
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Mensajes', 'activa' => 'Suscripciones']) ?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Suscripciones</h1>
  <a href="/admin/suscripciones/exportar" class="bt bt--borde">Exportar planilla ↓</a>
</div>
<p class="pn-bajada pc-bajada">Gente que pidió recibir las novedades por correo. Se anotan y se dan de baja solos, desde el sitio.</p>

<div class="pc-cifras">
  <div class="pc-cifra pc-cifra--navy"><span class="d"><?= (int) $conteos['confirmadas'] ?></span><span class="pn-k">Reciben los correos</span></div>
  <div class="pc-cifra"><span class="d"><?= (int) $conteos['noticias'] ?></span><span class="pn-k">Noticias</span></div>
  <div class="pc-cifra"><span class="d"><?= (int) $conteos['eventos'] ?></span><span class="pn-k">Eventos</span></div>
</div>

<div class="pn-filtros">
  <nav class="pn-pildoras" aria-label="Filtrar por estado">
    <?php foreach ($filtros as [$texto, $valor]): ?>
    <a href="/admin/suscripciones<?= $valor !== '' ? '?confirmada=' . $valor : '' ?>" class="bt bt--borde"<?= $confirmada === $valor ? ' aria-current="true"' : '' ?>><?= e($texto) ?></a>
    <?php endforeach ?>
  </nav>
  <?= \App\Core\View::partial('panel-buscar', ['placeholder' => 'Buscar correo', 'etiqueta' => 'Buscar correo']) ?>
</div>

<div class="pn-caja pn-caja--tabla">
  <?php if ($res['items']): ?>
  <table class="pn-tabla">
    <thead><tr><th style="width: 38%">Correo</th><th style="width: 20%">Recibe</th><th style="width: 18%">Estado</th><th style="width: 13%">Desde</th><th><span class="visually-hidden">Acciones</span></th></tr></thead>
    <tbody>
      <?php foreach ($res['items'] as $s): ?>
      <tr>
        <td><strong><?= e($s['email']) ?></strong></td>
        <td><?= e($recibe($s)) ?></td>
        <td><span class="pn-estado <?= $s['confirmada'] ? 'pn-estado--ok' : 'pn-estado--nuevo' ?>"><?= $s['confirmada'] ? 'Confirmada' : 'Sin confirmar' ?></span></td>
        <td><?= e(fecha($s['creada_en'], 'd/m/y')) ?></td>
        <td class="pn-acciones">
          <form method="post" action="/admin/suscripciones/<?= (int) $s['id'] ?>/borrar" data-panel data-confirmar="¿Borrar <?= e($s['email']) ?>? Deja de recibir los correos." data-ok="Suscripción borrada.">
            <button type="submit" class="pn-accion">Borrar</button>
          </form>
        </td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
  <?= \App\Core\View::partial('panel-paginas', ['res' => $res]) ?>
  <?php else: ?>
  <p class="pn-vacio"><?= ($_GET['q'] ?? '') !== '' || $confirmada !== '' ? 'No hay ningún correo con esa búsqueda.' : 'Todavía no se suscribió nadie.' ?></p>
  <?php endif ?>
</div>
<p class="pc-nota"><strong>Sin confirmar:</strong> todavía no tocó el enlace que le llegó por correo. Hasta que lo haga no se le manda nada.</p>
