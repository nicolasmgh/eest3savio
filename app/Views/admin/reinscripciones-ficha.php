<?php
/**
 * Panel · Ficha de una reinscripción (AdminRein-Ficha): lo que tenía la escuela al lado de lo que mandó,
 * papeles, nota interna y, al costado, el año que viene y las acciones.
 * @var array $reinscripcion
 * @var list<array{clave:string, etiqueta:string, antes:?string, ahora:?string, cambio:bool}> $datos
 * @var list<array{nombre:string, trajo:bool}> $papeles
 * @var array{anios:list<int>, especialidades:list<array>, cursos:list<array>} $opciones
 */
$layout = 'panel';
$panel = 'Inscripciones';
$r = $reinscripcion;
$titulo = $r['apellido'] . ', ' . $r['nombre'];
$css = ['css/panel-inscripciones.css', 'css/panel-reinscripciones.css'];
$js = ['js/panel-reinscripciones.js'];
[$textoEstado, $claseEstado] = \App\Admin\Estados::REINSCRIPCION[$r['estado']] ?? [$r['estado_texto'], ''];
$id = (int) $r['id'];
$anioActual = (int) $r['anio_actual'];
$volver = '/admin/reinscripciones?' . http_build_query(['anio' => $anioActual, 'curso' => $r['curso_actual_id']]) . '#curso';
$sigue = (bool) $r['sigue'];
// La especialidad se elige al pasar de 3º a 4º; de 4º en adelante sigue la de su curso.
$eligeEsp = $sigue && $anioActual <= 3 && $opciones['especialidades'];
$turnos = ['manana' => 'mañana', 'tarde' => 'tarde', 'vespertino' => 'vespertino', 'noche' => 'noche'];
$sub = array_filter([
    'Legajo ' . $r['legajo'],
    'DNI ' . $r['dni'],
    $r['curso_actual'] ? 'cursa ' . $r['curso_actual'] : null,
    ($r['origen'] === 'papel' ? 'cargada en papel el ' : 'la mandó el ') . fecha($r['creada_en'], 'd/m'),
    $r['codigo'],
]);
?>
<a href="<?= e($volver) ?>" class="rn-volver">← Reinscripciones de <?= e($r['curso_actual'] ?: $anioActual . 'º') ?></a>
<div class="rn-titulo">
  <h1 class="d pn-titulo pn-titulo--ficha"><?= e($titulo) ?></h1>
  <span class="pn-estado <?= $claseEstado ?>"><?= e($textoEstado) ?></span>
</div>
<p class="rn-sub-titulo"><?= e(implode(' · ', $sub)) ?></p>

<form method="post" action="/admin/reinscripciones/<?= $id ?>" class="pn-form pn-form-cols" data-panel data-ok="Guardado.">
  <div class="pn-form-principal">
    <section>
      <h2 class="d pn-caja__titulo is-ficha__titulo">Sus datos</h2>
      <?php if (!$sigue): ?>
      <p class="rn-estado-falta">Avisó que el año que viene no sigue en la escuela.</p>
      <?php else: ?>
      <table class="rn-datos">
        <thead><tr><th>Dato</th><th>Lo que tenía la escuela</th><th>Lo que mandó</th><th><span class="visually-hidden">Cambio</span></th></tr></thead>
        <tbody>
          <?php foreach ($datos as $d): $antes = $d['antes'] ?? ''; $ahora = $d['ahora'] ?? ''; ?>
          <tr<?= $d['cambio'] ? ' class="cambio"' : '' ?>>
            <td><?= e($d['etiqueta']) ?></td>
            <td><?= $antes !== '' ? e($antes) : '<span class="rn-igual">—</span>' ?></td>
            <td><?= $d['cambio'] ? '<strong>' . ($ahora !== '' ? e($ahora) : 'Lo borró') . '</strong>' : '<span class="rn-igual">' . ($antes === '' && $ahora === '' ? '—' : 'Igual') . '</span>' ?></td>
            <td><?= $d['cambio'] ? '<span class="rn-chip">Cambió</span>' : '' ?></td>
          </tr>
          <?php endforeach ?>
        </tbody>
      </table>
      <?php endif ?>
    </section>

    <section>
      <h2 class="d pn-caja__titulo is-ficha__titulo">Papeles</h2>
      <?php if ($papeles): ?>
      <input type="hidden" name="papeles[]" value="">
      <div class="rn-papeles">
        <?php foreach ($papeles as $i => $p): ?>
        <label class="pn-check"><input type="checkbox" name="papeles[]" value="<?= e($p['nombre']) ?>"<?= $p['trajo'] ? ' checked' : '' ?>> <?= e($p['nombre']) ?></label>
        <?php endforeach ?>
      </div>
      <?php else: ?>
      <p class="pn-tenue">[La lista de papeles que pide la escuela, para tildar los que ya trajo. A definir con secretaría.] Se carga en Reglas de la reinscripción, abajo de Por curso.</p>
      <?php endif ?>
    </section>

    <section class="campo" data-campo="nota_interna">
      <label class="lb" for="rn-nota">Nota interna</label>
      <textarea id="rn-nota" class="in" name="nota_interna" rows="3" placeholder="La ve solo secretaría"><?= e($r['nota_interna'] ?? '') ?></textarea>
    </section>
  </div>

  <div class="pn-form-lado">
    <div class="pn-lado-campos rn-lado">
      <h2 class="d pn-caja__titulo">En <?= e($r['ciclo_lectivo']) ?></h2>
      <?php if ($sigue): ?>
      <div class="campo" data-campo="anio_siguiente">
        <label class="lb" for="rn-anio">Año</label>
        <select id="rn-anio" class="in" name="anio_siguiente">
          <?php foreach ($opciones['anios'] as $a): ?>
          <option value="<?= $a ?>"<?= (int) $r['anio_siguiente'] === $a ? ' selected' : '' ?>><?= $a ?>º año<?= $a === $anioActual ? ' (repite)' : '' ?></option>
          <?php endforeach ?>
        </select>
        <p class="pn-tenue">Viene puesto el que sigue. [Cuándo y con qué se confirma si repite: a definir.]</p>
      </div>
      <?php if ($eligeEsp): $asignada = $r['especialidad_asignada_id'] ?? $r['especialidad_id']; ?>
      <div class="campo" data-campo="especialidad_asignada_id">
        <label class="lb" for="rn-esp">Especialidad</label>
        <select id="rn-esp" class="in" name="especialidad_asignada_id">
          <option value="">Sin asignar</option>
          <?php foreach ($opciones['especialidades'] as $esp): ?>
          <option value="<?= (int) $esp['id'] ?>"<?= (int) $asignada === (int) $esp['id'] ? ' selected' : '' ?>><?= e($esp['nombre']) ?></option>
          <?php endforeach ?>
        </select>
        <p class="pn-tenue"><?= $r['especialidad'] ? 'Eligió ' . e($r['especialidad']) . '.' : 'No eligió.' ?><?= $r['especialidad2'] ? ' Segunda opción: ' . e($r['especialidad2']) . '.' : '' ?></p>
      </div>
      <?php endif ?>
      <div class="campo" data-campo="curso_asignado_id">
        <label class="lb" for="rn-curso">Curso</label>
        <select id="rn-curso" class="in" name="curso_asignado_id">
          <option value="">Todavía sin curso</option>
          <?php foreach ($opciones['cursos'] as $c): ?>
          <option value="<?= (int) $c['id'] ?>"<?= (int) $r['curso_asignado_id'] === (int) $c['id'] ? ' selected' : '' ?>><?= e($c['nombre']) ?> · <?= e($turnos[$c['turno']] ?? $c['turno']) ?></option>
          <?php endforeach ?>
        </select>
        <p class="pn-tenue">Se puede poner después.</p>
      </div>
      <?php endif ?>

      <?php if ($r['estado'] === 'falta_papel' && $r['falta_detalle']): ?>
      <p class="rn-estado-falta"><strong>Falta:</strong> <?= e($r['falta_detalle']) ?><?= $r['falta_hasta'] ? '. Hasta el ' . e(fecha($r['falta_hasta'], 'd/m')) : '' ?>.</p>
      <?php endif ?>

      <div class="rn-acciones">
        <?php if ($sigue && $r['estado'] !== 'confirmada' && $r['estado'] !== 'no_sigue'): ?>
        <button type="submit" name="accion" value="confirmar" class="bt bt--amarillo" data-ok="Reinscripción confirmada." data-volver="<?= e($volver) ?>">Confirmar</button>
        <button type="button" class="bt bt--borde" data-rn-falta-abrir aria-expanded="false" aria-controls="rn-falta"><?= $r['estado'] === 'falta_papel' ? 'Cambiar lo que falta' : 'Falta un papel' ?></button>
        <div class="rn-falta" id="rn-falta" data-rn-falta hidden>
          <div class="campo" data-campo="falta_detalle">
            <label class="lb" for="rn-falta-detalle">Qué falta</label>
            <textarea id="rn-falta-detalle" class="in" name="falta_detalle" rows="3" placeholder="Ej: la constancia de alumno regular firmada"><?= e($r['falta_detalle'] ?? '') ?></textarea>
          </div>
          <div class="campo" data-campo="falta_hasta">
            <label class="lb" for="rn-falta-hasta">Hasta cuándo lo puede traer</label>
            <input id="rn-falta-hasta" type="date" class="in" name="falta_hasta" value="<?= e($r['falta_hasta'] ?? '') ?>">
          </div>
          <button type="submit" name="accion" value="falta_papel" class="bt bt--navy" data-ok="Le avisamos qué papel falta.">Avisar que falta</button>
        </div>
        <button type="submit" name="accion" value="no_sigue" class="pn-accion" data-confirmar="¿Lo marcamos como que no sigue en la escuela?" data-ok="Quedó como que no sigue.">No sigue en la escuela</button>
        <p class="rn-nota">Al confirmar se guardan los datos nuevos y le llega un correo.</p>
        <?php elseif ($r['estado'] === 'confirmada'): ?>
        <button type="submit" class="bt bt--amarillo">Guardar cambios</button>
        <button type="submit" name="accion" value="reabrir" class="pn-accion" data-confirmar="¿La volvemos a dejar para confirmar?" data-ok="Quedó para confirmar.">Reabrir</button>
        <p class="rn-nota">Confirmada<?= $r['confirmada_en'] ? ' el ' . e(fecha($r['confirmada_en'], 'd/m')) : '' ?>. Los datos nuevos ya pasaron a su ficha.</p>
        <?php else: ?>
        <button type="submit" class="bt bt--amarillo">Guardar nota</button>
        <?php if ($sigue): ?>
        <button type="submit" name="accion" value="reabrir" class="pn-accion" data-confirmar="¿La volvemos a dejar para confirmar?" data-ok="Quedó para confirmar.">Reabrir</button>
        <?php else: ?>
        <p class="rn-nota">Si se equivocó, borrá la reinscripción: así la puede volver a hacer.</p>
        <?php endif ?>
        <?php endif ?>
      </div>
    </div>
    <div class="rn-borrar">
      <button type="submit" formaction="/admin/reinscripciones/<?= $id ?>/borrar" class="pn-accion pn-accion--rojo"
              data-confirmar="¿Borramos esta reinscripción? No se puede deshacer." data-ok="Reinscripción borrada." data-volver="<?= e($volver) ?>">Borrar reinscripción</button>
    </div>
  </div>
</form>
