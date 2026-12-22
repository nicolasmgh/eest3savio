<?php
/**
 * Panel · Escuela → Curso (AdminCurso): datos del curso y su horario de la semana.
 * @var ?array $fila  el curso (null = nuevo)
 * @var list<array> $especialidades
 * @var list<array{id:int, titulo:string}> $pdfs  horarios en PDF de Formularios
 * @var list<array> $bloques  horario_bloque del curso
 * @var ?array $anterior
 * @var ?array $siguiente
 * @var list<array> $otros  los demás cursos (para copiar el horario)
 * @var list<string> $materias  materias del año y la especialidad (sugerencias)
 */
$layout = 'panel';
$panel = 'Escuela';
$c = $fila ?? ['id' => null, 'anio' => '', 'division' => '', 'turno' => 'manana', 'entrada' => null, 'salida' => null, 'contraturno' => '',
    'taller' => '', 'preceptor' => '', 'especialidad_id' => null, 'horario_archivo_id' => null];
$nuevo = $fila === null;
$nombre = $nuevo ? '' : (int) $c['anio'] . 'º' . (int) $c['division'];
$titulo = $nuevo ? 'Nuevo curso' : 'Curso ' . $nombre;
$css = ['css/panel-config.css', 'css/panel-escuela.css'];
$js = ['js/panel-escuela.js'];
$hora = static fn (?string $h): string => $h ? substr($h, 0, 5) : '';
$cn = static fn (array $o): string => (int) $o['anio'] . 'º' . (int) $o['division'];
$dias = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes'];

// Filas de la grilla: cada franja horaria (inicio–fin) que usa alguna hora del curso
$filas = [];
foreach ($bloques as $b) {
    $filas[$hora($b['inicio']) . '-' . $hora($b['fin'])][(int) $b['dia']] = $b;
}
ksort($filas);
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Escuela', 'activa' => 'Cursos y horarios']) ?>
<p class="pn-miga"><a href="/admin/cursos">Cursos y horarios</a> / <?= $nuevo ? 'Nuevo' : e($nombre) ?></p>
<div class="pn-cabecera">
  <h1 class="d pn-titulo"><?= e($titulo) ?></h1>
  <?php if (!$nuevo): ?>
  <span class="pn-pildoras">
    <?php if ($anterior): ?><a href="/admin/cursos/<?= (int) $anterior['id'] ?>" class="bt bt--borde">← <?= $cn($anterior) ?></a><?php endif ?>
    <?php if ($siguiente): ?><a href="/admin/cursos/<?= (int) $siguiente['id'] ?>" class="bt bt--borde"><?= $cn($siguiente) ?> →</a><?php endif ?>
  </span>
  <?php endif ?>
</div>

<form class="pc-sec es-datos" method="post" action="/admin/cursos<?= $nuevo ? '' : '/' . (int) $c['id'] ?>" data-panel data-ok="<?= $nuevo ? 'Curso creado.' : 'Datos guardados.' ?>" data-volver="<?= $nuevo ? '/admin/cursos/{id}' : '' ?>" data-curso>
  <div class="es-datos__grilla">
    <?php if ($nuevo): ?>
    <div class="campo" data-campo="anio"><label class="lb" for="cu-anio">Año</label>
      <select id="cu-anio" class="in" name="anio" required data-curso-anio><option value="">Elegí</option><?php for ($a = 1; $a <= 7; $a++): ?><option value="<?= $a ?>"><?= $a ?>º</option><?php endfor ?></select></div>
    <div class="campo" data-campo="division"><label class="lb" for="cu-division">División</label><input id="cu-division" class="in" type="number" name="division" min="1" max="30" required></div>
    <?php else: ?>
    <input type="hidden" name="anio" value="<?= (int) $c['anio'] ?>" data-curso-anio><input type="hidden" name="division" value="<?= (int) $c['division'] ?>">
    <?php endif ?>
    <div class="campo" data-campo="turno"><label class="lb" for="cu-turno">Turno</label>
      <select id="cu-turno" class="in" name="turno"><?php foreach (['manana' => 'Mañana', 'tarde' => 'Tarde', 'vespertino' => 'Vespertino'] as $v => $t): ?><option value="<?= $v ?>"<?= $c['turno'] === $v ? ' selected' : '' ?>><?= $t ?></option><?php endforeach ?></select></div>
    <div class="campo" data-campo="entrada"><label class="lb" for="cu-entrada">Entrada</label><input id="cu-entrada" class="in" type="time" name="entrada" value="<?= $hora($c['entrada']) ?>"></div>
    <div class="campo" data-campo="salida"><label class="lb" for="cu-salida">Salida</label><input id="cu-salida" class="in" type="time" name="salida" value="<?= $hora($c['salida']) ?>"></div>
    <div class="campo" data-campo="especialidad_id"><label class="lb" for="cu-esp">Especialidad</label>
      <select id="cu-esp" class="in" name="especialidad_id" data-curso-esp<?= !$nuevo && $c['anio'] <= 3 ? ' disabled' : '' ?>>
        <option value=""><?= !$nuevo && $c['anio'] <= 3 ? 'Ciclo Básico' : 'Elegí' ?></option>
        <?php foreach ($especialidades as $e): ?><option value="<?= (int) $e['id'] ?>"<?= (int) $e['id'] === (int) $c['especialidad_id'] ? ' selected' : '' ?>><?= e($e['nombre']) ?></option><?php endforeach ?>
      </select></div>
    <div class="campo" data-campo="preceptor"><label class="lb" for="cu-prec">Preceptor/a</label><input id="cu-prec" class="in" name="preceptor" maxlength="120" value="<?= e((string) $c['preceptor']) ?>" placeholder="Nombre y apellido"></div>
    <div class="campo" data-campo="taller"><label class="lb" for="cu-taller">Taller</label><input id="cu-taller" class="in" name="taller" maxlength="150" value="<?= e((string) $c['taller']) ?>"></div>
    <div class="campo" data-campo="contraturno"><label class="lb" for="cu-contra">Contraturno</label><input id="cu-contra" class="in" name="contraturno" maxlength="150" value="<?= e((string) $c['contraturno']) ?>" placeholder="Martes y jueves, 13:30 a 16:30"></div>
    <div class="campo" data-campo="horario_archivo_id"><label class="lb" for="cu-pdf">Horario en PDF</label>
      <select id="cu-pdf" class="in" name="horario_archivo_id"><option value="">Sin PDF</option><?php foreach ($pdfs as $a): ?><option value="<?= (int) $a['id'] ?>"<?= (int) $a['id'] === (int) $c['horario_archivo_id'] ? ' selected' : '' ?>><?= e($a['titulo']) ?></option><?php endforeach ?></select></div>
  </div>
  <div class="es-datos__pie">
    <button type="submit" class="bt bt--amarillo"><?= $nuevo ? 'Crear curso' : 'Guardar datos' ?></button>
    <span class="pc-ayuda">De 4º a 7º el curso lleva especialidad. En 1º, 2º y 3º es Ciclo Básico.</span>
  </div>
</form>

<?php if (!$nuevo): ?>
<div class="es-horario">
  <section class="es-semana">
    <div class="pc-sec__cab">
      <h2 class="d pt-h">Horario de la semana</h2>
      <?php if ($otros): ?>
      <form method="post" action="/admin/cursos/<?= (int) $c['id'] ?>/copiar-horario" data-panel data-ok="Horario copiado." data-confirmar="<?= $bloques ? 'Se reemplaza el horario de ' . $nombre . ' por el del curso que elegiste. ¿Seguimos?' : '' ?>">
        <select class="in es-copiar" name="desde" aria-label="Copiar el horario de otro curso" data-enviar-al-cambiar>
          <option value="">Copiar de otro curso…</option>
          <?php foreach ($otros as $o): ?><option value="<?= (int) $o['id'] ?>"><?= $cn($o) ?></option><?php endforeach ?>
        </select>
      </form>
      <?php endif ?>
    </div>
    <?php if (!$filas): ?>
    <p class="pn-vacio">Todavía sin horario. Sumá la primera hora con el formulario de al lado, o copiá el de otro curso.</p>
    <?php else: ?>
    <table class="es-grilla">
      <thead><tr><th scope="col">Hora</th><?php foreach ($dias as $d): ?><th scope="col"><?= $d ?></th><?php endforeach ?></tr></thead>
      <tbody>
        <?php foreach ($filas as $franja => $celdas): [$ini, $fin] = explode('-', $franja); ?>
        <tr>
          <td><?= $ini ?><br><?= $fin ?></td>
          <?php foreach ($dias as $n => $d): $b = $celdas[$n] ?? null; ?>
          <td>
            <?php if ($b): ?>
            <button type="button" class="es-hora<?= $b['tipo'] === 'taller' ? ' es-hora--taller' : '' ?>" data-hora='<?= e(json_encode(['id' => (int) $b['id'], 'materia' => $b['materia'], 'dia' => $n, 'inicio' => $ini, 'fin' => $fin, 'taller' => $b['tipo'] === 'taller'], JSON_UNESCAPED_UNICODE)) ?>' aria-label="Editar <?= e($b['materia']) ?>, <?= $d ?> de <?= $ini ?> a <?= $fin ?>"><?= e($b['materia']) ?></button>
            <?php else: ?>
            <button type="button" class="es-hora es-hora--vacia" data-hora='<?= e(json_encode(['id' => null, 'materia' => '', 'dia' => $n, 'inicio' => $ini, 'fin' => $fin, 'taller' => false])) ?>' aria-label="Sumar una hora el <?= $d ?> de <?= $ini ?> a <?= $fin ?>">+</button>
            <?php endif ?>
          </td>
          <?php endforeach ?>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
    <p class="es-ref es-ref--chica"><span><i class="es-ref__ed"></i>La que estás editando</span><span><i class="es-ref__tl"></i>Taller o contraturno</span></p>
    <?php endif ?>
  </section>

  <form class="es-editar" method="post" action="/admin/horarios" data-panel data-ok="Horario guardado." data-hora-form>
    <h2 class="d pt-h" data-hora-titulo>Nueva hora</h2>
    <input type="hidden" name="curso_id" value="<?= (int) $c['id'] ?>">
    <input type="hidden" name="tipo" value="clase" data-hora-tipo>
    <div class="campo" data-campo="materia"><label class="lb" for="hr-materia">Materia</label>
      <input id="hr-materia" class="in" name="materia" list="hr-materias" maxlength="120" required placeholder="Escribí o elegí">
      <datalist id="hr-materias"><?php foreach ($materias as $m): ?><option value="<?= e($m) ?>"></option><?php endforeach ?></datalist></div>
    <div class="campo" data-campo="dia"><label class="lb" for="hr-dia">Día</label>
      <select id="hr-dia" class="in" name="dia"><?php foreach ($dias as $n => $d): ?><option value="<?= $n ?>"><?= $d ?></option><?php endforeach ?></select></div>
    <div class="pc-dos es-editar__horas">
      <div class="campo" data-campo="inicio"><label class="lb" for="hr-ini">Desde</label><input id="hr-ini" class="in" type="time" name="inicio" required></div>
      <div class="campo" data-campo="fin"><label class="lb" for="hr-fin">Hasta</label><input id="hr-fin" class="in" type="time" name="fin" required></div>
    </div>
    <label class="es-editar__check"><input type="checkbox" data-hora-taller>Es taller o contraturno</label>
    <button type="submit" class="bt bt--amarillo" data-hora-boton>Agregar al horario</button>
    <div class="es-editar__acciones" data-hora-acciones hidden>
      <button type="submit" form="hr-borrar" class="pn-accion">Quitar</button>
      <button type="button" class="pn-accion" data-hora-nueva>Sumar otra</button>
    </div>
    <p class="es-editar__nota">Los alumnos de <?= e($nombre) ?> lo ven así en el Campus. Si la grilla está vacía, ven el PDF.</p>
  </form>
  <form id="hr-borrar" method="post" action="" data-panel data-ok="Hora quitada." data-confirmar="¿Quitar esta hora del horario?" hidden></form>
</div>
<?php endif ?>
