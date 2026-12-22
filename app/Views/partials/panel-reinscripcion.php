<?php
/**
 * Arriba de las pantallas de Reinscripciones del panel: solapas, título, botones,
 * franja con las fechas, los cuatro números y Por curso / Pasan a 4º / No siguen.
 * @var ?array  $periodo
 * @var string  $activa   'Por curso' | 'Pasan a 4º' | 'No siguen'
 * @var list<array{0:int|string, 1:string, 2:string}> $totales  [número, rótulo, modificador]
 */
$totales ??= [];
$ciclo = $periodo ? (int) $periodo['ciclo_lectivo'] : null;
$exportar = '/admin/reinscripciones/exportar' . ($ciclo ? '?ciclo=' . $ciclo : '');
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Inscripciones', 'activa' => 'Reinscripciones']) ?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Reinscripción<?= $ciclo ? ' ' . $ciclo : '' ?></h1>
  <?php if ($periodo): ?>
  <div class="rn-botones">
    <a href="<?= e($exportar) ?>" class="bt bt--borde">Exportar planilla ↓</a>
  </div>
  <?php endif ?>
</div>
<?php if ($periodo):
    $hoy = date('Y-m-d');
    $del = 'del ' . fecha($periodo['apertura'], 'd/m') . ' al ' . fecha($periodo['cierre'], 'd/m');
    [$fuerte, $resto] = match (true) {
        $hoy < $periodo['apertura'] => ['La reinscripción todavía no abrió.', ' Va ' . $del . '.'],
        $hoy > $periodo['cierre']   => ['La reinscripción cerró', ' el ' . fecha($periodo['cierre'], 'd/m') . '. Se pueden seguir revisando y cargando en papel.'],
        default                     => ['La reinscripción está abierta', ' ' . $del . '. Después se cierra sola.'],
    };
?>
<div class="rn-franja">
  <p><strong><?= e($fuerte) ?></strong><?= e($resto) ?></p>
  <a href="/admin/fechas?ciclo=<?= $ciclo ?>" class="pn-accion">Cambiar fechas</a>
</div>

<?php if ($totales): ?>
<div class="is-resumen">
  <?php foreach ($totales as [$n, $rotulo, $mod]): ?>
  <div class="is-dato<?= $mod ? ' is-dato--' . $mod : '' ?>"><span class="d"><?= e((string) $n) ?></span><span class="pn-k"><?= e($rotulo) ?></span></div>
  <?php endforeach ?>
</div>
<?php endif ?>

<nav class="pn-pildoras rn-sub" aria-label="Ver reinscripciones">
  <?php foreach (['Por curso' => '/admin/reinscripciones', 'Pasan a 4º' => '/admin/reinscripciones/cuarto', 'No siguen' => '/admin/reinscripciones/no-siguen'] as $t => $u): ?>
  <a href="<?= $u ?>" class="bt bt--borde"<?= $t === $activa ? ' aria-current="page"' : '' ?>><?= e($t) ?></a>
  <?php endforeach ?>
</nav>
<?php endif ?>
