<?php
/**
 * Panel · Inscripciones → A mesas (AdminMesas): estado del turno, resumen, por materia o por estudiante.
 * @var list<array> $turnos  todos, el más nuevo primero
 * @var ?array $turno  el que se está viendo (con estado)
 * @var list<array> $mesas  con anotados: id, nombre, anio, especialidad, fecha, aula, anotados, lista[]
 * @var list<array> $inscripciones  del turno, con materias[]
 * @var bool $porEstudiante
 * @var list<array> $sinAsociar  materia escrita a mano, pendiente de asociar
 * @var list<array> $paraRevisar  llegadas en tanda desde una misma conexión: no cuentan hasta confirmarlas
 * @var int $revisarPorHora
 * @var list<array> $materias  todas (id, nombre, anio, especialidad_id, especialidad), para asociar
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
$sinAsociar ??= [];
$paraRevisar ??= [];
$materias ??= [];
// Materias agrupadas para el selector: "1º año", ..., "4º · Programación"
$grupos = [];
foreach ($materias as $m) {
    $grupos[$m['anio'] . 'º' . ($m['especialidad'] ? ' · ' . $m['especialidad'] : ' año')][] = $m;
}
$minus = static fn (string $t): string => strtolower(strtr(trim($t), 'ÁÉÍÓÚÑÜ', 'áéíóúñü'));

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
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Inscripciones', 'activa' => 'A mesas']) ?>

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

<details class="pm-estado pm-estado--nuevo">
  <summary><p>Si llegan más de <strong><?= (int) $revisarPorHora ?> inscripciones en una hora</strong> desde una misma conexión, quedan para revisar.</p><span class="pn-accion">Cambiar</span></summary>
  <form class="pm-turno-form" method="post" action="/admin/mesas/ajustes" data-panel data-ok="Listo, cambiamos el límite.">
    <div class="campo"><label class="lb" for="pm-por-hora">Por hora, desde una misma conexión</label><input class="in" id="pm-por-hora" type="number" min="1" max="5000" name="revisar_por_hora" value="<?= (int) $revisarPorHora ?>" required></div>
    <button type="submit" class="bt bt--navy bt--chico">Guardar</button>
  </form>
</details>

<div class="is-resumen">
  <div class="is-dato is-dato--amarillo"><span class="d"><?= $sinFecha ?></span><span class="pn-k">Mesas sin fecha</span></div>
  <div class="is-dato is-dato--navy"><span class="d"><?= count($inscripciones) ?></span><span class="pn-k">Anotados</span></div>
  <div class="is-dato"><span class="d"><?= count($mesas) ?></span><span class="pn-k">Materias</span></div>
  <div class="is-dato"><span class="d"><?= $dias === null ? '—' : $dias ?></span><span class="pn-k">Días para el cierre</span></div>
</div>

<?php if ($sinAsociar): ?>
<section class="pn-caja pm-resolver" aria-labelledby="pm-a-mano">
  <h2 class="d pn-caja__titulo" id="pm-a-mano">Materias escritas a mano · <?= count($sinAsociar) ?></h2>
  <p class="pn-bajada">No encontraron su materia en la lista y la escribieron. Elegí cuál es: queda anotado en esa mesa y le llega un correo. Si no corresponde, descartala.</p>
  <table class="pn-tabla pm-tabla-resolver">
    <tbody>
      <?php foreach ($sinAsociar as $a): $sugerida = null;
          foreach ($materias as $m) { if ($minus($m['nombre']) === $minus($a['otra_materia'])) { $sugerida = (int) $m['id']; break; } } ?>
      <tr>
        <td><strong><?= e($a['apellido'] . ', ' . $a['nombre']) ?></strong><br><span class="pn-tenue"><?= e($situacion($a)) ?><?= $a['especialidad'] ? ' · ' . e($a['especialidad']) : '' ?><?= $a['otras_materias'] ? ' · ' . (int) $a['otras_materias'] . ' materia' . ($a['otras_materias'] > 1 ? 's' : '') . ' más' : '' ?></span></td>
        <td><span class="pm-otra">Escribió: <?= e($a['otra_materia']) ?></span></td>
        <td class="pn-acciones">
          <form method="post" action="/admin/mesas/inscripciones/<?= (int) $a['id'] ?>/otra-materia" class="pm-asociar" data-panel data-ok="Lo anotamos en esa mesa y le avisamos.">
            <label class="visually-hidden" for="pm-mat-<?= (int) $a['id'] ?>">Materia para <?= e($a['apellido']) ?></label>
            <span class="campo pm-asociar__campo" data-campo="materia_id">
            <select class="in" id="pm-mat-<?= (int) $a['id'] ?>" name="materia_id">
              <option value="">Elegí la materia</option>
              <?php foreach ($grupos as $g => $lista): ?>
              <optgroup label="<?= e($g) ?>">
                <?php foreach ($lista as $m): ?><option value="<?= (int) $m['id'] ?>"<?= $sugerida === (int) $m['id'] ? ' selected' : '' ?>><?= e($m['nombre']) ?></option><?php endforeach ?>
              </optgroup>
              <?php endforeach ?>
            </select>
            </span>
            <button type="submit" name="accion" value="asociar" class="bt bt--navy bt--chico">Asociar</button>
            <button type="submit" name="accion" value="descartar" class="pn-accion" data-ok="Descartada." data-confirmar="¿Descartamos la materia que escribió <?= e($a['nombre']) ?>? Sus otras materias siguen.">Descartar</button>
          </form>
        </td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</section>
<?php endif ?>

<?php if ($paraRevisar): ?>
<section class="pn-caja pm-resolver" aria-labelledby="pm-revisar">
  <h2 class="d pn-caja__titulo" id="pm-revisar">Para revisar · <?= count($paraRevisar) ?></h2>
  <p class="pn-bajada">Llegaron muchas seguidas desde una misma conexión y no tienen cuenta del Campus. No cuentan hasta que las confirmes.</p>
  <form method="post" action="/admin/mesas/revisar" data-panel data-pm-revisar>
    <table class="pn-tabla pm-tabla-resolver">
      <thead><tr><th><label class="pn-check"><input type="checkbox" data-pm-todas aria-label="Elegir todas"></label></th><th>Estudiante</th><th>Materias</th><th>Contacto</th><th>Llegó</th></tr></thead>
      <tbody>
        <?php foreach ($paraRevisar as $i): ?>
        <tr>
          <td><label class="pn-check"><input type="checkbox" name="ids[]" value="<?= (int) $i['id'] ?>" aria-label="Elegir a <?= e($i['apellido'] . ', ' . $i['nombre']) ?>"></label></td>
          <td><strong><?= e($i['apellido'] . ', ' . $i['nombre']) ?></strong><br><span class="pn-tenue">DNI <?= e($dni($i['dni'])) ?><?= $i['especialidad'] ? ' · ' . e($i['especialidad']) : '' ?></span></td>
          <td><?= e($i['materias'] ?: '—') ?><?= $i['otra_materia'] ? '<br><span class="pm-otra">Escribió: ' . e($i['otra_materia']) . '</span>' : '' ?></td>
          <td><?= e($i['telefono']) ?><br><span class="pn-tenue"><?= e($i['email']) ?></span></td>
          <td class="pn-tenue"><?= e(fecha($i['creada_en'], 'd/m · H:i')) ?></td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
    <div class="pm-revisar-pie">
      <button type="submit" name="accion" value="confirmar" class="bt bt--amarillo bt--chico">Confirmar las elegidas</button>
      <button type="submit" name="accion" value="borrar" class="bt bt--borde bt--chico" data-confirmar="¿Borramos las elegidas? No se puede deshacer.">Borrar las elegidas</button>
    </div>
  </form>
</section>
<?php endif ?>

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
          <form class="pm-fecha" method="post" action="/admin/mesas/<?= $id ?>/fecha" data-panel data-ok="Fecha guardada." data-pm-fecha>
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
        <td class="pn-acciones">
          <a href="/mesas/comprobante/<?= e($i['codigo']) ?>" class="pn-accion" target="_blank" rel="noopener"><?= e($i['codigo']) ?></a>
          <form method="post" action="/admin/mesas/inscripciones/<?= (int) $i['id'] ?>/borrar" class="pm-borrar" data-panel data-ok="Inscripción borrada."
                data-confirmar="¿Borramos la inscripción de <?= e($i['nombre'] . ' ' . $i['apellido']) ?> a todas sus mesas? No se puede deshacer.">
            <button type="submit" class="pn-accion pn-accion--rojo">Borrar</button>
          </form>
        </td>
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
