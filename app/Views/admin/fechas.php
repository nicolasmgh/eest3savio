<?php
/**
 * Panel · Inscripciones → Fechas y vacantes (AdminFechas, AdminFechas-Reinscripcion): 1º año, reinscripción y pases
 * de un ciclo lectivo, con sus vacantes por año.
 * @var int $ciclo
 * @var list<int> $ciclos
 * @var array<string, array> $periodos  tipo => periodo_inscripcion + vacantes [anio => cantidad] (+ lugares [especialidad_id => cantidad] en reinscripción)
 * @var list<array{id:int, nombre:string}> $especialidades
 */
use App\Controllers\Admin\ConfigController;

$layout = 'panel';
$panel = 'Inscripciones';
$titulo = 'Fechas y vacantes';
$css = ['css/panel-config.css'];
$js = ['js/panel-config.js'];
$hoy = date('Y-m-d');
$anio = (int) date('Y');
$nombreCiclo = static fn (int $c): string => $c . ($c === $anio + 1 ? " · el que viene" : ($c === $anio ? " · este año" : ""));
$corto = ['Maestro Mayor de Obras' => 'MMO', 'Electromecánica' => 'Electrom.', 'Programación' => 'Program.', 'Informática' => 'Inform.'];
$notas = ['reinscripcion' => 'Los lugares son por especialidad y cuentan solo para los que pasan a 4º. [Confirmar con la escuela si hay cupo.]', 'pase' => 'En la página de Inscripciones los pases figuran “Todo el año”. El formulario online anda solo entre estas fechas.'];
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Inscripciones', 'activa' => 'Fechas y vacantes']) ?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Fechas y vacantes</h1>
  <form class="pc-ciclo" method="get" action="/admin/fechas">
    <label class="lb" for="ci">Ciclo lectivo</label>
    <select id="ci" class="in" name="ciclo" data-enviar-al-cambiar>
      <?php foreach ($ciclos as $c): ?>
      <option value="<?= $c ?>"<?= $c === $ciclo ? ' selected' : '' ?>><?= e($nombreCiclo($c)) ?></option>
      <?php endforeach ?>
    </select>
    <noscript><button type="submit" class="bt bt--borde bt--chico">Ver</button></noscript>
  </form>
</div>
<p class="pn-bajada pc-bajada">El formulario online se abre y se cierra solo con estas fechas, y el sitio las muestra en cada página.</p>

<form method="post" action="/admin/fechas" data-panel data-ok="Fechas y vacantes guardadas." data-fechas>
  <input type="hidden" name="ciclo" value="<?= $ciclo ?>">
  <div class="pc-tipos">
    <?php foreach (ConfigController::TIPOS as $tipo => [$nombre, $sub, $anios]):
      $p = $periodos[$tipo] ?? null;
      $a = $p['apertura'] ?? '';
      $c = $p['cierre'] ?? '';
      if (!$p) {
          [$estado, $mod] = ['Sin fechas', ''];
      } elseif ($hoy >= $a && $hoy <= $c) {
          [$estado, $mod] = ['Abierta hasta el ' . fecha($c, 'd/m'), 'abierta'];
      } elseif ($hoy < $a) {
          [$estado, $mod] = ['Abre el ' . fecha($a, 'd/m'), 'fecha'];
      } else {
          [$estado, $mod] = ['Cerró el ' . fecha($c, 'd/m'), 'fecha'];
      }
    ?>
    <section class="pc-tipo" aria-labelledby="t-<?= $tipo ?>">
      <div class="pc-tipo__lado<?= $mod ? ' pc-tipo__lado--' . $mod : '' ?>">
        <h2 class="d" id="t-<?= $tipo ?>"><?= e($nombre) ?></h2>
        <span><?= e($sub) ?></span>
        <strong><?= e($estado) ?></strong>
      </div>
      <div class="pc-tipo__campos">
        <div class="pc-fechas">
          <div class="campo" data-campo="tipos[<?= $tipo ?>][apertura]"><label class="lb" for="fa-<?= $tipo ?>">Abre</label><input id="fa-<?= $tipo ?>" type="date" class="in" name="tipos[<?= $tipo ?>][apertura]" value="<?= e($a) ?>"></div>
          <div class="campo" data-campo="tipos[<?= $tipo ?>][cierre]"><label class="lb" for="fc-<?= $tipo ?>">Cierra</label><input id="fc-<?= $tipo ?>" type="date" class="in" name="tipos[<?= $tipo ?>][cierre]" value="<?= e($c) ?>"></div>
        </div>
        <?php if ($tipo === 'reinscripcion'): ?>
        <div class="campo" data-campo="lugares">
          <span class="lb">Vacantes</span>
          <div class="pc-vacantes">
            <?php foreach ($especialidades as $esp): $lug = $p['lugares'][$esp['id']] ?? null; $nom = $corto[$esp['nombre']] ?? $esp['nombre']; ?>
            <label title="<?= e($esp['nombre']) ?>">
              <input class="in" inputmode="numeric" pattern="[0-9]*" maxlength="3" name="lugares[<?= (int) $esp['id'] ?>]" value="<?= $lug === null ? '' : (int) $lug ?>" placeholder="–" aria-label="Lugares en 4º de <?= e($esp['nombre']) ?>" data-vacante>
              <span<?= $lug === 0 ? ' class="sin-lugar"' : '' ?> data-vacante-texto="<?= e($nom) ?>"><?= $lug === 0 ? 'Sin lugar' : e($nom) ?></span>
            </label>
            <?php endforeach ?>
          </div>
        </div>
        <?php else: ?>
        <div class="campo" data-campo="vacantes[<?= $tipo ?>]">
          <span class="lb">Vacantes</span>
          <div class="pc-vacantes">
            <?php foreach ($anios as $n): $vac = $p['vacantes'][$n] ?? null; ?>
            <label>
              <input class="in" inputmode="numeric" pattern="[0-9]*" maxlength="3" name="vacantes[<?= $tipo ?>][<?= $n ?>]" value="<?= $vac === null ? '' : (int) $vac ?>" placeholder="–" aria-label="Vacantes de <?= $n ?>º" data-vacante>
              <span<?= $vac === 0 ? ' class="sin-lugar"' : '' ?> data-vacante-texto="<?= $n ?>º año"><?= $vac === 0 ? 'Sin lugar' : $n . 'º año' ?></span>
            </label>
            <?php endforeach ?>
          </div>
        </div>
        <?php endif ?>
        <?php if (isset($notas[$tipo])): ?><p class="pc-ayuda"><?= e($notas[$tipo]) ?></p><?php endif ?>
      </div>
    </section>
    <?php endforeach ?>
  </div>
  <div class="pc-guardar">
    <button type="submit" class="bt bt--amarillo">Guardar</button>
    <span>Con 0, nadie se puede anotar a ese año. Vacío, se pueden anotar y no se muestra la cantidad.<br>El número no baja solo con cada inscripción: lo cambian ustedes.</span>
  </div>
</form>
