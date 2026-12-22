<?php
/**
 * Panel · Inscripciones → A mesas (AdminMesas): estado del turno, resumen, por materia o por estudiante.
 * @var list<array> $turnos  todos, el más nuevo primero
 * @var ?array $turno  el que se está viendo (con estado)
 * @var list<array> $mesas  con anotados: id, nombre, anio, especialidad, fecha, aula, anotados, lista[]
 * @var list<array> $inscripciones  del turno, con materias[]
 * @var bool $porEstudiante
 */
$layout = 'panel';
$panel = 'Inscripciones';
$titulo = 'Mesas de examen';
$css = ['css/panel-inscripciones.css', 'css/panel-mesas.css'];
$js = ['js/panel-mesas.js'];

$q = $turno ? '?turno=' . (int) $turno['id'] : '';
$sinFecha = count(array_filter($mesas, fn ($m) => !$m['fecha']));
$dias = $turno && $turno['estado'] === 'abierta'
    ? (int) (new DateTimeImmutable('today'))->diff(new DateTimeImmutable($turno['inscripcion_hasta']))->days : null;
$situacion = static fn (array $a): string => $a['curso_anio'] !== null
    ? 'Cursa ' . $a['curso_anio'] . 'º' . $a['curso_division']
    : 'Terminó' . ($a['ultimo_anio'] ? ' en ' . $a['ultimo_anio'] : '');
$dni = static fn (string $d): string => number_format((int) $d, 0, ',', '.');

/** Formulario de un turno (nuevo o existente). */
$formTurno = static function (?array $t) use ($q): string {
    ob_start(); ?>
    <form class="pm-turno-form" method="post" action="/admin/mesas/turnos<?= $t ? '/' . (int) $t['id'] : '' ?>" data-panel
          data-ok="<?= $t ? 'Fechas guardadas.' : 'Mesas creadas.' ?>"<?= $t ? '' : ' data-volver="/admin/mesas?turno={id}"' ?>>
      <div class="campo pm-turno-form__nombre"><label class="lb" for="t<?= $t['id'] ?? 'n' ?>-nombre">Nombre</label><input class="in" id="t<?= $t['id'] ?? 'n' ?>-nombre" name="nombre" maxlength="80" placeholder="Ej.: Abril <?= (int) date('Y') + 1 ?>" value="<?= e($t['nombre'] ?? '') ?>" required></div>
      <div class="campo"><label class="lb" for="t<?= $t['id'] ?? 'n' ?>-id">Se anotan desde</label><input class="in" type="date" id="t<?= $t['id'] ?? 'n' ?>-id" name="inscripcion_desde" value="<?= e($t['inscripcion_desde'] ?? '') ?>" required></div>
      <div class="campo"><label class="lb" for="t<?= $t['id'] ?? 'n' ?>-ih">Hasta</label><input class="in" type="date" id="t<?= $t['id'] ?? 'n' ?>-ih" name="inscripcion_hasta" value="<?= e($t['inscripcion_hasta'] ?? '') ?>" required></div>
      <div class="campo"><label class="lb" for="t<?= $t['id'] ?? 'n' ?>-rd">Mesas desde</label><input class="in" type="date" id="t<?= $t['id'] ?? 'n' ?>-rd" name="rinde_desde" value="<?= e($t['rinde_desde'] ?? '') ?>"></div>
      <div class="campo"><label class="lb" for="t<?= $t['id'] ?? 'n' ?>-rh">Hasta</label><input class="in" type="date" id="t<?= $t['id'] ?? 'n' ?>-rh" name="rinde_hasta" value="<?= e($t['rinde_hasta'] ?? '') ?>"></div>
      <button type="submit" class="bt bt--navy bt--chico"><?= $t ? 'Guardar' : 'Crear mesas' ?></button>
    </form>
    <?php return (string) ob_get_clean();
};
?>
<nav class="pn-pildoras pm-tabs" aria-label="Inscripciones">
  <a href="/admin/inscripciones" class="bt bt--borde">A la escuela</a>
  <a href="/admin/mesas" class="bt bt--borde" aria-current="true">A mesas</a>
</nav>

<?php if (!$turno): ?>
<div class="pn-cabecera"><h1 class="d pn-titulo">Mesas de examen</h1></div>
<div class="pn-caja">
  <h2 class="pn-caja__titulo">Todavía no hay mesas</h2>
  <p class="pn-bajada">Poné el nombre y las fechas: la inscripción online se abre y se cierra sola en esos días.</p>
  <?= $formTurno(null) ?>
</div>
<?php else: ?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Mesas de <?= e($turno['nombre']) ?></h1>
  <div class="pm-cabecera-der">
    <?php if (count($turnos) > 1): ?>
    <form method="get" action="/admin/mesas" class="pm-elegir">
      <label class="visually-hidden" for="pm-turno">Ver otras mesas</label>
      <select class="in" id="pm-turno" name="turno" data-enviar-al-cambiar>
        <?php foreach ($turnos as $t): ?><option value="<?= (int) $t['id'] ?>"<?= (int) $t['id'] === (int) $turno['id'] ? ' selected' : '' ?>><?= e($t['nombre']) ?></option><?php endforeach ?>
      </select>
    </form>
    <?php endif ?>
    <a href="/admin/mesas/exportar<?= $q ?>" class="bt bt--borde">Exportar planilla ↓</a>
  </div>
</div>

<details class="pm-estado">
  <summary>
    <p>
      <?php if ($turno['estado'] === 'abierta'): ?>
      <strong>La inscripción está abierta</strong> del <?= e(fecha($turno['inscripcion_desde'], 'd/m')) ?> al <?= e(fecha($turno['inscripcion_hasta'], 'd/m')) ?>. Después se cierra sola.
      <?php elseif ($turno['estado'] === 'proxima'): ?>
      <strong>La inscripción abre el <?= e(fecha($turno['inscripcion_desde'], 'd/m')) ?></strong> y cierra el <?= e(fecha($turno['inscripcion_hasta'], 'd/m')) ?>. Se abre sola.
      <?php else: ?>
      <strong>La inscripción cerró</strong> el <?= e(fecha($turno['inscripcion_hasta'], 'd/m')) ?>.
      <?php endif ?>
      <?php if ($turno['rinde_desde']): ?>Las mesas son del <?= e(fecha($turno['rinde_desde'], 'd/m')) ?><?= $turno['rinde_hasta'] ? ' al ' . e(fecha($turno['rinde_hasta'], 'd/m')) : '' ?>.<?php endif ?>
    </p>
    <span class="pn-accion">Cambiar fechas</span>
  </summary>
  <?= $formTurno($turno) ?>
</details>
<details class="pm-estado pm-estado--nuevo">
  <summary><p>¿Ya tenés las fechas de las próximas mesas?</p><span class="pn-accion">Crear otras mesas</span></summary>
  <?= $formTurno(null) ?>
</details>

<div class="is-resumen">
  <div class="is-dato is-dato--amarillo"><span class="d"><?= $sinFecha ?></span><span class="pn-k">Mesas sin fecha</span></div>
  <div class="is-dato is-dato--navy"><span class="d"><?= count($inscripciones) ?></span><span class="pn-k">Anotados</span></div>
  <div class="is-dato"><span class="d"><?= count($mesas) ?></span><span class="pn-k">Materias</span></div>
  <div class="is-dato"><span class="d"><?= $dias === null ? '—' : $dias ?></span><span class="pn-k">Días para el cierre</span></div>
</div>

<nav class="pn-pildoras pm-vistas" aria-label="Ver">
  <a href="/admin/mesas<?= $q ?>" class="bt bt--borde"<?= $porEstudiante ? '' : ' aria-current="true"' ?>>Por materia</a>
  <a href="/admin/mesas<?= $q ? $q . '&amp;' : '?' ?>vista=estudiantes" class="bt bt--borde"<?= $porEstudiante ? ' aria-current="true"' : '' ?>>Por estudiante</a>
</nav>

<div class="pn-caja pn-caja--tabla">
<?php if (!$porEstudiante): ?>
  <?php if ($mesas): ?>
  <table class="pn-tabla pm-tabla">
    <thead><tr><th>Materia</th><th>Año</th><th>Día, hora y aula</th><th>Anotados</th><th><span class="visually-hidden">Acciones</span></th></tr></thead>
    <tbody>
      <?php foreach ($mesas as $m): $id = (int) $m['id']; ?>
      <tr>
        <td><strong><?= e($m['nombre']) ?></strong><?= $m['especialidad'] ? ' <span class="pn-tenue">· ' . e($m['especialidad']) . '</span>' : '' ?></td>
        <td><?= (int) $m['anio'] ?>º</td>
        <td>
          <?php if ($m['fecha']): ?>
          <?= e(fecha($m['fecha'], 'd/m · H:i')) ?><?= $m['aula'] ? ' · Aula ' . e($m['aula']) : '' ?>
          <button type="button" class="pn-accion pm-cambiar" aria-expanded="false" aria-controls="pm-fecha-<?= $id ?>">Cambiar</button>
          <?php else: ?>
          <button type="button" class="pn-accion" aria-expanded="false" aria-controls="pm-fecha-<?= $id ?>">Poner fecha</button>
          <?php endif ?>
        </td>
        <td><?= (int) $m['anotados'] ?></td>
        <td class="pn-acciones"><button type="button" class="pn-accion" aria-expanded="false" aria-controls="pm-lista-<?= $id ?>" data-texto-abierto="Cerrar">Ver anotados</button></td>
      </tr>
      <tr class="pm-sub" id="pm-fecha-<?= $id ?>" hidden>
        <td colspan="5">
          <form class="pm-fecha" method="post" action="/admin/mesas/<?= $id ?>/fecha" data-panel data-ok="Fecha guardada.">
            <div class="campo"><label class="lb" for="pm-dia-<?= $id ?>">Día</label><input class="in" type="date" id="pm-dia-<?= $id ?>" name="dia" value="<?= e($m['fecha'] ? substr($m['fecha'], 0, 10) : ($turno['rinde_desde'] ?? '')) ?>"></div>
            <div class="campo"><label class="lb" for="pm-hora-<?= $id ?>">Hora</label><input class="in" type="time" id="pm-hora-<?= $id ?>" name="hora" value="<?= e($m['fecha'] ? substr($m['fecha'], 11, 5) : '') ?>"></div>
            <div class="campo"><label class="lb" for="pm-aula-<?= $id ?>">Aula</label><input class="in" id="pm-aula-<?= $id ?>" name="aula" maxlength="40" value="<?= e($m['aula'] ?? '') ?>"></div>
            <button type="submit" class="bt bt--navy bt--chico">Guardar</button>
          </form>
        </td>
      </tr>
      <tr class="pm-sub" id="pm-lista-<?= $id ?>" hidden>
        <td colspan="5">
          <table class="pm-anotados">
            <tbody>
              <?php foreach ($m['lista'] as $a): ?>
              <tr>
                <td><strong><?= e($a['apellido'] . ', ' . $a['nombre']) ?></strong></td>
                <td><?= e($dni($a['dni'])) ?></td>
                <td><?= e($situacion($a)) ?></td>
                <td><?= e($a['telefono']) ?></td>
                <td class="pn-acciones">
                  <form method="post" action="/admin/mesas/<?= $id ?>/baja/<?= (int) $a['id'] ?>" data-panel data-ok="Lo sacamos de la mesa."
                        data-confirmar="¿Sacar a <?= e($a['nombre'] . ' ' . $a['apellido']) ?> de <?= e($m['nombre']) ?>?">
                    <button type="submit" class="pn-accion">Dar de baja</button>
                  </form>
                </td>
              </tr>
              <?php endforeach ?>
            </tbody>
          </table>
          <p class="pm-imprimir"><a href="/admin/mesas/<?= $id ?>/lista" class="pn-accion" target="_blank" rel="noopener">Imprimir la lista de esta mesa ↓</a></p>
        </td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
  <?php else: ?>
  <p class="pn-vacio">Todavía no se anotó nadie<?= $turno['estado'] === 'abierta' ? '. La inscripción está abierta en /mesas/anotarse' : '' ?>.</p>
  <?php endif ?>
<?php else: ?>
  <?php if ($inscripciones): ?>
  <table class="pn-tabla">
    <thead><tr><th>Estudiante</th><th>DNI</th><th>Situación</th><th>Materias</th><th>Contacto</th><th><span class="visually-hidden">Comprobante</span></th></tr></thead>
    <tbody>
      <?php foreach ($inscripciones as $i): ?>
      <tr>
        <td><strong><?= e($i['apellido'] . ', ' . $i['nombre']) ?></strong><?= $i['especialidad'] ? '<br><span class="pn-tenue">' . e($i['especialidad']) . '</span>' : '' ?></td>
        <td><?= e($dni($i['dni'])) ?></td>
        <td><?= e($situacion($i)) ?></td>
        <td class="pm-materias">
          <?php foreach ($i['materias'] as $m): ?><span><?= e($m['nombre']) ?> <span class="pn-tenue"><?= (int) $m['anio'] ?>º</span></span><?php endforeach ?>
          <?php if ($i['otra_materia']): ?><span class="pm-otra">Escribió: <?= e($i['otra_materia']) ?></span><?php endif ?>
        </td>
        <td><?= e($i['telefono']) ?><br><a href="mailto:<?= e($i['email']) ?>" class="pn-tenue"><?= e($i['email']) ?></a></td>
        <td class="pn-acciones"><a href="/mesas/comprobante/<?= e($i['codigo']) ?>" class="pn-accion" target="_blank" rel="noopener"><?= e($i['codigo']) ?></a></td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
  <?php else: ?>
  <p class="pn-vacio">Todavía no se anotó nadie.</p>
  <?php endif ?>
<?php endif ?>
</div>
<?php endif ?>
