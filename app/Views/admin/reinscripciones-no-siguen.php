<?php
/**
 * Panel · Reinscripciones → No siguen: los que avisaron que dejan la escuela.
 * (Sin tablero propio: piezas de Por curso.)
 * @var array $periodo
 * @var list<array> $alumnos [{id, codigo, legajo, apellido, nombre, curso, creada_en, origen}]
 */
$layout = 'panel';
$panel = 'Inscripciones';
$titulo = 'No siguen';
$css = ['css/panel-inscripciones.css', 'css/panel-reinscripciones.css'];
?>
<?= \App\Core\View::partial('panel-reinscripcion', ['periodo' => $periodo, 'activa' => 'No siguen']) ?>

<div class="pn-caja pn-caja--tabla">
  <?php if ($alumnos): ?>
  <table class="pn-tabla">
    <thead><tr><th>Estudiante</th><th>Curso</th><th>Legajo</th><th>Avisó</th><th>N.º</th><th><span class="visually-hidden">Acciones</span></th></tr></thead>
    <tbody>
      <?php foreach ($alumnos as $a): ?>
      <tr>
        <td><a href="/admin/reinscripciones/<?= (int) $a['id'] ?>"><strong><?= e($a['apellido'] . ', ' . $a['nombre']) ?></strong></a></td>
        <td><?= e($a['curso'] ?? '—') ?></td>
        <td class="pn-tenue"><?= e($a['legajo']) ?></td>
        <td><?= e(fecha($a['creada_en'], 'd/m')) ?><?= $a['origen'] === 'papel' ? ' <span class="pn-tenue">· en papel</span>' : '' ?></td>
        <td class="pn-tenue"><?= e($a['codigo']) ?></td>
        <td class="pn-acciones"><a href="/admin/reinscripciones/<?= (int) $a['id'] ?>" class="pn-accion">Ver</a></td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
  <p class="rn-criterio">Si alguno se equivocó, abrilo y borrá la reinscripción: así la puede volver a hacer.</p>
  <?php else: ?>
  <p class="pn-vacio">Nadie avisó que deja la escuela.</p>
  <?php endif ?>
</div>
