<?php
/**
 * Panel · Inscripciones → Reinscripciones, por curso (AdminReinscripciones).
 * Un año a la vez; el curso elegido (?curso=) se abre con sus estudiantes.
 * @var ?array $periodo
 * @var array  $totales {falta, para_confirmar, falta_papel, confirmadas, no_siguen}
 * @var list<int> $anios
 * @var int    $anio
 * @var list<array> $cursos
 * @var ?array $curso
 * @var list<array> $alumnos
 * @var array<string, array{valor:string, defecto:string, ayuda:string}> $reglas
 */
$layout = 'panel';
$panel = 'Inscripciones';
$titulo = 'Reinscripciones';
$css = ['css/panel-inscripciones.css', 'css/panel-reinscripciones.css'];
$js = ['js/panel-reinscripciones.js'];
$estados = \App\Admin\Estados::REINSCRIPCION;
$nombre = static fn (array $c): string => $c['anio'] . 'º' . $c['division'];
$abierto = is_array($curso) ? ($curso['id'] ?? null) : $curso;
$url = static fn (array $q): string => '/admin/reinscripciones?' . http_build_query($q);
$totales ??= [];
$cursos ??= [];
$alumnos ??= [];
?>
<?= \App\Core\View::partial('panel-reinscripcion', [
    'periodo' => $periodo,
    'activa'  => 'Por curso',
    'totales' => $periodo ? [
        [$totales['falta'], 'Les falta hacerla', 'amarillo'],
        [$totales['para_confirmar'], 'Para confirmar', 'navy'],
        [$totales['confirmadas'], 'Confirmadas', ''],
        [$totales['no_siguen'], 'No siguen', ''],
    ] : [],
]) ?>

<?php if (!$periodo): ?>
<div class="pn-caja">
  <p class="pn-vacio">Todavía no hay fechas de reinscripción. Cargalas en <a href="/admin/fechas">Fechas y vacantes</a> y acá vas a ver cómo va cada curso.</p>
</div>
<?php else: ?>
<div class="pn-caja rn-caja">
  <div class="rn-anios">
    <span class="pn-k">Año que cursan hoy</span>
    <nav class="rn-anios__lista" aria-label="Año que cursan hoy">
      <?php foreach ($anios as $a): ?>
      <a href="<?= e($url(['anio' => $a])) ?>" class="rn-anio"<?= $a === $anio ? ' aria-current="true"' : '' ?>><?= $a ?>º</a>
      <?php endforeach ?>
    </nav>
    <form method="post" action="/admin/reinscripciones/avisar" class="rn-avisar" data-panel data-quedarse data-rn-avisar
          data-confirmar="¿Les mandamos un correo a los de <?= $anio ?>º que todavía no se reinscribieron?">
      <input type="hidden" name="anio" value="<?= $anio ?>">
      <button type="submit" class="pn-accion">Avisar por correo a los que faltan</button>
    </form>
  </div>

  <?php if ($cursos): ?>
  <table class="pn-tabla rn-cursos">
    <thead><tr><th>Curso</th><th>Estudiantes</th><th>Les falta</th><th>Para confirmar</th><th>Confirmadas</th><th><span class="visually-hidden">Acciones</span></th></tr></thead>
    <?php foreach ($cursos as $c): $esAbierto = (int) $c['id'] === (int) $abierto; ?>
    <tbody<?= $esAbierto ? ' class="is-abierto" id="curso"' : '' ?>>
      <tr class="rn-curso">
        <th scope="row" class="d"><?= e($nombre($c)) ?></th>
        <td><?= (int) $c['estudiantes'] ?></td>
        <td><?= (int) $c['falta'] ?></td>
        <td><?= (int) $c['para_confirmar'] ?><?= $c['falta_papel'] ? ' <span class="pn-tenue">· ' . (int) $c['falta_papel'] . ' con papel pendiente</span>' : '' ?></td>
        <td><?= (int) $c['confirmadas'] ?></td>
        <td class="pn-acciones">
          <?php if ($esAbierto): ?>
          <a href="<?= e($url(['anio' => $anio])) ?>" class="pn-accion">Cerrar</a>
          <?php else: ?>
          <a href="<?= e($url(['anio' => $anio, 'curso' => $c['id']])) ?>#curso" class="pn-accion">Ver el curso</a>
          <?php endif ?>
        </td>
      </tr>
      <?php if ($esAbierto): ?>
      <tr class="rn-detalle"><td colspan="6">
        <?php if ($alumnos): ?>
        <table class="rn-alumnos">
          <caption class="visually-hidden">Estudiantes de <?= e($nombre($c)) ?></caption>
          <thead class="visually-hidden"><tr><th>Estudiante</th><th>Estado</th><th>Cambios</th><th>Especialidad</th><th>Acción</th></tr></thead>
          <tbody>
            <?php foreach ($alumnos as $a): $r = $a['reinscripcion'];
                [$texto, $clase] = $estados[$r['estado'] ?? 'falta'] ?? [$r['estado_texto'] ?? '', '']; ?>
            <tr>
              <td><strong><?= e($a['apellido'] . ', ' . $a['nombre']) ?></strong><?= $r && $r['origen'] === 'papel' ? ' <span class="pn-tenue">· en papel</span>' : '' ?></td>
              <td><span class="pn-estado <?= $clase ?>"><?= e($texto) ?></span></td>
              <td><?= $r ? e($r['resumen']) : '—' ?><?= !$r && !$a['tiene_correo'] ? ' <span class="pn-tenue">· sin correo</span>' : '' ?></td>
              <td><?= e($r['especialidad'] ?? '—') ?></td>
              <td class="pn-acciones">
                <?php if (!$r): ?>
                <a href="/admin/reinscripciones/papel/<?= (int) $a['alumno_id'] ?>" class="pn-accion">Cargar en papel</a>
                <?php elseif ($r['estado'] === 'enviada' && !$r['cambios']): ?>
                <form method="post" action="/admin/reinscripciones/<?= (int) $r['id'] ?>" class="rn-en-linea" data-panel data-ok="Reinscripción confirmada.">
                  <input type="hidden" name="accion" value="confirmar">
                  <button type="submit" class="pn-accion">Confirmar</button>
                </form>
                <?php else: ?>
                <a href="/admin/reinscripciones/<?= (int) $r['id'] ?>" class="pn-accion"><?= $r['estado'] === 'enviada' ? 'Revisar' : 'Ver' ?></a>
                <?php endif ?>
              </td>
            </tr>
            <?php endforeach ?>
          </tbody>
        </table>
        <form method="post" action="/admin/reinscripciones/confirmar-sin-cambios" class="rn-juntas" data-panel data-rn-juntas
              data-confirmar="¿Confirmamos todas las de <?= e($nombre($c)) ?> que no cambiaron ningún dato? A cada uno le llega un correo.">
          <input type="hidden" name="curso_id" value="<?= (int) $c['id'] ?>">
          <p>Las que no cambiaron ningún dato se pueden confirmar todas juntas.</p>
          <button type="submit" class="bt bt--amarillo bt--chico">Confirmar las que no tienen cambios</button>
        </form>
        <?php else: ?>
        <p class="pn-vacio">Este curso no tiene estudiantes cargados.</p>
        <?php endif ?>
      </td></tr>
      <?php endif ?>
    </tbody>
    <?php endforeach ?>
  </table>
  <?php else: ?>
  <p class="pn-vacio">No hay cursos de <?= $anio ?>º cargados.</p>
  <?php endif ?>
</div>
<?php endif ?>

<details class="pn-caja rn-reglas">
  <summary class="d">Reglas de la reinscripción</summary>
  <p class="pn-bajada">Valen para todos los cursos. Las que dicen [a definir] las confirma secretaría.</p>
  <form method="post" action="/admin/reinscripciones/reglas" class="pn-form rn-reglas__form" data-panel data-ok="Reglas guardadas.">
    <?php foreach ($reglas as $clave => $r):
        $esLista = str_contains($clave, 'papeles');
        $esSiNo = in_array($clave, ['reinscripcion_segunda_opcion', 'reinscripcion_firma_adulto'], true);
        $rotulo = [
            'reinscripcion_hasta_anio'     => 'Se reinscriben los que cursan hasta',
            'reinscripcion_segunda_opcion' => 'Al pasar a 4º, piden una segunda especialidad',
            'reinscripcion_firma_adulto'   => 'El adulto responsable tiene que dar su conformidad',
            'reinscripcion_papeles'        => 'Papeles de la reinscripción',
            'inscripcion_papeles'          => 'Papeles de la inscripción a 1º y los pases',
            'pase_hasta_anio'              => 'Se pueden pedir pases hasta',
        ][$clave] ?? $clave;
    ?>
    <div class="campo<?= $esLista ? ' rn-reglas__ancho' : '' ?>" data-campo="reglas[<?= e($clave) ?>]">
      <?php if ($esSiNo): ?>
      <input type="hidden" name="reglas[<?= e($clave) ?>]" value="0">
      <label class="pn-switch"><?= e($rotulo) ?>
        <input type="checkbox" name="reglas[<?= e($clave) ?>]" value="1"<?= $r['valor'] === '1' ? ' checked' : '' ?>><span class="pn-switch__pista" aria-hidden="true"></span>
      </label>
      <?php elseif ($esLista): ?>
      <label class="lb" for="rg-<?= e($clave) ?>"><?= e($rotulo) ?></label>
      <textarea id="rg-<?= e($clave) ?>" class="in" name="reglas[<?= e($clave) ?>]" rows="3" placeholder="Uno por línea"><?= e($r['valor']) ?></textarea>
      <?php else: ?>
      <label class="lb" for="rg-<?= e($clave) ?>"><?= e($rotulo) ?></label>
      <select id="rg-<?= e($clave) ?>" class="in" name="reglas[<?= e($clave) ?>]">
        <?php foreach (range(1, 7) as $n): ?>
        <option value="<?= $n ?>"<?= (int) $r['valor'] === $n ? ' selected' : '' ?>><?= $n ?>º año</option>
        <?php endforeach ?>
      </select>
      <?php endif ?>
    </div>
    <?php endforeach ?>
    <div class="rn-reglas__ancho"><button type="submit" class="bt bt--amarillo">Guardar reglas</button></div>
  </form>
</details>
