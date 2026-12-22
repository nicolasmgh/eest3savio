<?php
/**
 * Panel · Reinscripciones → Pasan a 4º (AdminRein-Cuarto): cuántos eligieron cada especialidad,
 * lugares, y la asignación cuando hay más pedidos que lugares (?esp= abre una).
 * @var array $periodo
 * @var array $totales {no_eligieron, eligieron, lugares, asignados}
 * @var list<array> $especialidades  [{id, nombre, eligieron, lugares, quedan, pedidos_de_mas, alumnos[]}]
 */
$layout = 'panel';
$panel = 'Inscripciones';
$titulo = 'Pasan a 4º';
$css = ['css/panel-inscripciones.css', 'css/panel-reinscripciones.css'];
$js = ['js/panel-reinscripciones.js'];
$abierta = (int) ($_GET['esp'] ?? 0);
$porNombre = array_column($especialidades, 'id', 'nombre');
?>
<?= \App\Core\View::partial('panel-reinscripcion', [
    'periodo' => $periodo,
    'activa'  => 'Pasan a 4º',
    'totales' => [
        [$totales['no_eligieron'], 'Todavía no eligieron', 'amarillo'],
        [$totales['eligieron'], 'Ya eligieron', 'navy'],
        [$totales['lugares'] ?? 'Sin tope', 'Lugares en 4º', ''],
        [$totales['asignados'], 'Asignados', ''],
    ],
]) ?>

<form method="post" action="/admin/reinscripciones/asignaciones" data-panel data-ok="Asignaciones guardadas.">
  <div class="pn-caja">
    <?php if ($especialidades): ?>
    <table class="pn-tabla rn-cursos">
      <thead><tr><th>Especialidad</th><th>La eligieron</th><th>Lugares</th><th>Quedan</th><th><span class="visually-hidden">Acciones</span></th></tr></thead>
      <?php foreach ($especialidades as $esp): $esAbierta = (int) $esp['id'] === $abierta; ?>
      <tbody<?= $esAbierta ? ' class="is-abierto" id="esp"' : '' ?>>
        <tr class="rn-curso">
          <th scope="row" class="d"><?= e($esp['nombre']) ?></th>
          <td><?= (int) $esp['eligieron'] ?></td>
          <td><?= $esp['lugares'] === null ? 'Sin tope' : (int) $esp['lugares'] ?></td>
          <td>
            <?php if ($esp['pedidos_de_mas'] > 0): ?>
            <span class="rn-chip"><?= (int) $esp['pedidos_de_mas'] ?> pedido<?= $esp['pedidos_de_mas'] > 1 ? 's' : '' ?> de más</span>
            <?php else: ?>
            <?= $esp['quedan'] === null ? '—' : (int) $esp['quedan'] ?>
            <?php endif ?>
          </td>
          <td class="pn-acciones">
            <?php if ($esAbierta): ?>
            <a href="/admin/reinscripciones/cuarto" class="pn-accion">Cerrar</a>
            <?php elseif ($esp['alumnos']): ?>
            <a href="/admin/reinscripciones/cuarto?esp=<?= (int) $esp['id'] ?>#esp" class="pn-accion">Ver quiénes</a>
            <?php endif ?>
          </td>
        </tr>
        <?php if ($esAbierta): ?>
        <tr class="rn-detalle"><td colspan="5">
          <table class="rn-alumnos">
            <caption class="visually-hidden">Eligieron <?= e($esp['nombre']) ?></caption>
            <thead class="visually-hidden"><tr><th>Estudiante</th><th>Curso</th><th>Segunda opción</th><th>Asignación</th></tr></thead>
            <tbody>
              <?php foreach ($esp['alumnos'] as $a):
                  $segundaId = $a['segunda'] !== null ? ($porNombre[$a['segunda']] ?? null) : null; ?>
              <tr>
                <td><strong><?= e($a['apellido'] . ', ' . $a['nombre']) ?></strong></td>
                <td><?= e($a['curso']) ?></td>
                <td><?= $a['segunda'] ? 'Segunda: ' . e($a['segunda']) : '<span class="pn-tenue">Sin segunda opción</span>' ?></td>
                <td>
                  <label class="visually-hidden" for="as-<?= (int) $a['id'] ?>">Asignación de <?= e($a['apellido']) ?></label>
                  <select id="as-<?= (int) $a['id'] ?>" class="in" name="asignaciones[<?= (int) $a['id'] ?>]">
                    <option value="">Sin asignar</option>
                    <option value="<?= (int) $esp['id'] ?>"<?= (int) $a['asignada_id'] === (int) $esp['id'] ? ' selected' : '' ?>>Queda en <?= e($esp['nombre']) ?></option>
                    <?php if ($segundaId): ?>
                    <option value="<?= (int) $segundaId ?>"<?= (int) $a['asignada_id'] === (int) $segundaId ? ' selected' : '' ?>>Pasa a <?= e($a['segunda']) ?></option>
                    <?php endif ?>
                    <?php foreach ($especialidades as $otra): if ((int) $otra['id'] === (int) $esp['id'] || (int) $otra['id'] === (int) $segundaId) continue; ?>
                    <option value="<?= (int) $otra['id'] ?>"<?= (int) $a['asignada_id'] === (int) $otra['id'] ? ' selected' : '' ?>>Pasa a <?= e($otra['nombre']) ?></option>
                    <?php endforeach ?>
                  </select>
                </td>
              </tr>
              <?php endforeach ?>
            </tbody>
          </table>
          <?php if ($esp['pedidos_de_mas'] > 0): ?>
          <p class="rn-criterio">[Con qué criterio se asigna cuando hay más pedidos que lugares: lo define la escuela.]</p>
          <?php endif ?>
        </td></tr>
        <?php endif ?>
      </tbody>
      <?php endforeach ?>
    </table>
    <?php else: ?>
    <p class="pn-vacio">Todavía no hay especialidades cargadas.</p>
    <?php endif ?>
  </div>
  <?php if ($abierta): ?>
  <div class="rn-guardar">
    <button type="submit" class="bt bt--amarillo">Guardar asignaciones</button>
    <span>Los estudiantes la ven en el Campus recién cuando confirmás su reinscripción.</span>
  </div>
  <?php endif ?>
</form>
