<?php
/**
 * Panel · Revisar una inscripción (sin diseño propio: piezas del panel).
 * @var array $fila  inscripcion + responsables[] + periodo
 * @var array<int,string> $especialidades
 */
$layout = 'panel';
$panel = 'Inscripciones';
$i = $fila;
$titulo = $i['aspirante_apellido'] . ', ' . $i['aspirante_nombre'];
$css = ['css/panel-inscripciones.css'];
$estados = \App\Admin\Estados::INSCRIPCION;
$tipos = ['primero' => 'Ingreso a 1º año', 'pase' => 'Pase', 'cuarto' => 'Ingreso a 4º (especialidad)'];
$esp = $i['especialidad_id'] !== null ? $especialidades[$i['especialidad_id']] ?? null : null;
$datos = [
    'DNI' => $i['aspirante_dni'],
    'Nacimiento' => fecha($i['aspirante_nacimiento'], 'd/m/Y'),
    'Ingresa a' => $i['anio'] . 'º año' . ($esp ? ' · ' . $esp : ''),
    'Trámite' => ($tipos[$i['periodo']['tipo'] ?? ''] ?? '') . ($i['periodo'] ? ' ' . $i['periodo']['ciclo_lectivo'] : ''),
    'Escuela de procedencia' => $i['escuela_procedencia'] ?: '—',
    'Recibida' => fecha($i['creada_en'], 'd/m/Y H:i'),
];
?>
<p class="pn-miga"><a href="/admin/inscripciones">Inscripciones</a> / <?= e($i['codigo']) ?></p>
<h1 class="d pn-titulo pn-titulo--ficha"><?= e($titulo) ?></h1>

<div class="pn-form-cols">
  <div class="pn-form-principal">
    <section>
      <h2 class="d pn-caja__titulo is-ficha__titulo">Estudiante</h2>
      <dl class="is-datos">
        <?php foreach ($datos as $k => $v): ?><div><dt class="pn-k"><?= e($k) ?></dt><dd><?= e((string) $v) ?></dd></div><?php endforeach ?>
      </dl>
    </section>
    <section>
      <h2 class="d pn-caja__titulo is-ficha__titulo">Responsables</h2>
      <?php foreach ($i['responsables'] as $r): ?>
      <div class="is-responsable">
        <strong><?= e($r['nombre']) ?></strong> <span class="pn-tenue">· <?= e($r['vinculo']) ?> · DNI <?= e($r['dni']) ?></span>
        <p><a href="tel:<?= e(preg_replace('/[^\d+]/', '', $r['telefono'])) ?>"><?= e($r['telefono']) ?></a><?php if ($r['email']): ?> · <a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a><?php endif ?></p>
      </div>
      <?php endforeach ?>
      <?php if (!$i['responsables']): ?><p class="pn-vacio">Sin responsables cargados.</p><?php endif ?>
    </section>
  </div>

  <form class="pn-form pn-form-lado" method="post" action="/admin/inscripciones/<?= (int) $i['id'] ?>" data-panel data-ok="Inscripción actualizada.">
    <div class="pn-lado-campos">
      <span class="pn-k pn-tenue">N.º <?= e($i['codigo']) ?></span>
      <fieldset class="campo fi-ops" data-campo="estado">
        <legend class="lb">Estado</legend>
        <?php foreach ($estados as $v => [$texto]): ?>
        <label class="op is-op"><input type="radio" class="op__input" name="estado" value="<?= $v ?>"<?= $i['estado'] === $v ? ' checked' : '' ?>><span class="op__radio" aria-hidden="true"></span><strong><?= e($texto) ?></strong></label>
        <?php endforeach ?>
      </fieldset>
      <div class="campo" data-campo="nota_interna">
        <label class="lb" for="is-nota">Nota interna</label>
        <textarea id="is-nota" class="in" name="nota_interna" rows="4" placeholder="Solo la ve el equipo. Ej: falta el boletín."><?= e($i['nota_interna'] ?? '') ?></textarea>
      </div>
      <button type="submit" class="bt bt--amarillo pn-bt-ancho">Guardar</button>
    </div>
  </form>
</div>
