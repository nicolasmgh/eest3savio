<?php
/**
 * Novedades · Agenda (/agenda?mes=AAAA-MM): calendario del mes y la lista de sus eventos.
 * @var int $anio
 * @var int $mes
 * @var list<array> $eventos  los que tocan el mes (también los de varios días)
 */
$titulo = 'Agenda';
$css = ['css/paginas.css', 'css/agenda.css'];

$meses = [1 => 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
$primero = new DateTimeImmutable(sprintf('%04d-%02d-01', $anio, $mes));
$dias = (int) $primero->format('t');
$hueco = (int) $primero->format('N') - 1; // la semana arranca el lunes
$hoy = date('Y-m-d');
$anterior = $primero->modify('-1 month')->format('Y-m');
$siguiente = $primero->modify('+1 month')->format('Y-m');

// Qué eventos caen en cada día del mes
$porDia = [];
foreach ($eventos as $ev) {
    $desde = max(1, (new DateTimeImmutable($ev['inicio']))->format('Y-m') === $primero->format('Y-m') ? (int) substr($ev['inicio'], 8, 2) : 1);
    $finEv = $ev['fin'] ?: $ev['inicio'];
    $hasta = (new DateTimeImmutable($finEv))->format('Y-m') === $primero->format('Y-m') ? (int) substr($finEv, 8, 2) : $dias;
    for ($d = $desde; $d <= $hasta; $d++) {
        $porDia[$d][] = $ev;
    }
}
?>
<header class="arranque arranque--subnav">
  <div class="contenedor">
    <p class="miga"><a href="/">Inicio</a> / Novedades</p>
    <h1 class="d titulo-pagina">Novedades</h1>
    <?= \App\Core\View::partial('novedades-nav', ['actual' => 'agenda']) ?>
  </div>
</header>

<section class="contenedor ag">
  <div class="ag__mes">
    <div class="ag__cabecera">
      <h2 class="d titulo-seccion"><?= $meses[$mes] ?> <?= $anio ?></h2>
      <span class="ag__flechas">
        <a href="/agenda?mes=<?= $anterior ?>" class="flecha-circulo" aria-label="Mes anterior">←</a>
        <a href="/agenda?mes=<?= $siguiente ?>" class="flecha-circulo" aria-label="Mes siguiente">→</a>
      </span>
    </div>
    <div class="ag-cal" role="grid" aria-label="<?= $meses[$mes] ?> <?= $anio ?>">
      <?php foreach (['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $d): ?>
      <span class="etiqueta ag-cal__dia" role="columnheader"><?= $d ?></span>
      <?php endforeach ?>
      <?php for ($i = 0; $i < $hueco; $i++): ?><span class="ag-cal__vacia" aria-hidden="true"></span><?php endfor ?>
      <?php for ($d = 1; $d <= $dias; $d++):
        $fechaDia = $primero->format('Y-m-') . sprintf('%02d', $d);
        $evs = $porDia[$d] ?? [];
        $clase = $evs ? ' ag-cal__celda--evento' : ($fechaDia === $hoy ? ' ag-cal__celda--hoy' : ''); ?>
      <div class="ag-cal__celda<?= $clase ?>" role="gridcell"<?= $fechaDia === $hoy ? ' aria-current="date"' : '' ?>>
        <span class="d ag-cal__n"><?= $d ?></span>
        <?php if ($evs): ?>
        <a href="/agenda/<?= e($evs[0]['slug']) ?>" class="ag-cal__ev"><?= e($evs[0]['titulo']) ?><?= count($evs) > 1 ? ' y ' . (count($evs) - 1) . ' más' : '' ?></a>
        <?php endif ?>
      </div>
      <?php endfor ?>
      <?php for ($i = ($hueco + $dias) % 7; $i > 0 && $i < 7; $i++): ?><span class="ag-cal__vacia" aria-hidden="true"></span><?php endfor ?>
    </div>
  </div>

  <aside class="ag__lado">
    <h2 class="d titulo-bloque ag__lado-titulo">Este mes</h2>
    <?php if ($eventos): ?>
    <div class="ag-lista">
      <?php foreach ($eventos as $ev): $d = new DateTimeImmutable($ev['inicio']); ?>
      <a href="/agenda/<?= e($ev['slug']) ?>">
        <span class="fecha-cuadro"><b><?= $d->format('d') ?></b><span><?= e(mes_corto((int) $d->format('n'))) ?></span></span>
        <span class="ag-lista__texto"><strong class="d"><?= e($ev['titulo']) ?></strong><?php if ($ev['lugar']): ?><span><?= e($ev['lugar']) ?></span><?php endif ?></span>
      </a>
      <?php endforeach ?>
    </div>
    <?php else: ?>
    <p class="bajada">No hay eventos cargados este mes.</p>
    <?php endif ?>
    <a href="/agenda.ics" class="bt bt--borde ag__ics">Agregar a mi calendario</a>
  </aside>
</section>
