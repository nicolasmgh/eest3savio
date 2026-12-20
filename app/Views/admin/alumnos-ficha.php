<?php
/**
 * Panel · Alta / edición de un alumno (sin diseño propio: piezas del panel).
 * @var ?array $fila
 * @var array<int, array{nombre:string, especialidad:string}> $cursos
 */
$layout = 'panel';
$panel = 'Usuarios';
$css = ['css/panel-usuarios.css'];
$nuevo = $fila === null;
$a = $fila ?? ['legajo' => '', 'dni' => '', 'nombre' => '', 'apellido' => '', 'email' => '', 'curso_id' => null, 'activo' => 1, 'debe_cambiar_pass' => 1, 'ultimo_ingreso' => null];
$titulo = $nuevo ? 'Nuevo alumno' : $a['apellido'] . ', ' . $a['nombre'];
?>
<p class="pn-miga"><a href="/admin/alumnos">Usuarios</a> / <?= $nuevo ? 'Nuevo alumno' : e($titulo) ?></p>
<h1 class="d pn-titulo pn-titulo--ficha"><?= e($titulo) ?></h1>

<form class="pn-form pn-form-cols" method="post" action="<?= $nuevo ? '/admin/alumnos' : '/admin/alumnos/' . (int) $a['id'] ?>" data-panel data-volver="/admin/alumnos" data-ok="<?= $nuevo ? 'Alumno creado. Entra con su legajo y su DNI.' : 'Cambios guardados.' ?>">
  <div class="pn-form-principal us-campos">
    <div class="campo" data-campo="apellido"><label class="lb" for="al-apellido">Apellido</label><input id="al-apellido" class="in" name="apellido" maxlength="80" required value="<?= e($a['apellido']) ?>"></div>
    <div class="campo" data-campo="nombre"><label class="lb" for="al-nombre">Nombre</label><input id="al-nombre" class="in" name="nombre" maxlength="80" required value="<?= e($a['nombre']) ?>"></div>
    <div class="campo" data-campo="legajo"><label class="lb" for="al-legajo">Legajo</label><input id="al-legajo" class="in" name="legajo" maxlength="20" required value="<?= e($a['legajo']) ?>"></div>
    <div class="campo" data-campo="dni"><label class="lb" for="al-dni">DNI</label><input id="al-dni" class="in" name="dni" inputmode="numeric" maxlength="10" required value="<?= e($a['dni']) ?>"><?php if ($nuevo): ?><p class="hint">Es su contraseña inicial.</p><?php endif ?></div>
    <div class="campo" data-campo="curso_id"><label class="lb" for="al-curso">Curso</label>
      <select id="al-curso" class="in" name="curso_id" required>
        <option value="">Elegí el curso</option>
        <?php foreach ($cursos as $id => $c): ?><option value="<?= (int) $id ?>"<?= $a['curso_id'] !== null && (int) $a['curso_id'] === (int) $id ? ' selected' : '' ?>><?= e($c['nombre'] . ' · ' . $c['especialidad']) ?></option><?php endforeach ?>
      </select>
    </div>
    <div class="campo" data-campo="email"><label class="lb" for="al-email">Correo <small>(opcional)</small></label><input id="al-email" class="in" name="email" type="email" maxlength="150" value="<?= e((string) $a['email']) ?>"></div>
  </div>
  <aside class="pn-form-lado">
    <div class="pn-lado-campos">
      <?php if (!$nuevo): ?>
      <p class="us-estado">
        <?php if ($a['debe_cambiar_pass']): ?><span class="pn-estado pn-estado--nuevo">Contraseña inicial</span><br><small>Todavía no la cambió: entra con su DNI.</small>
        <?php else: ?><span class="pn-estado pn-estado--ok">Ya cambió su contraseña</span><?php endif ?>
        <br><small>Último ingreso: <?= $a['ultimo_ingreso'] ? e(fecha($a['ultimo_ingreso'], 'd/m/Y H:i')) : 'nunca' ?></small>
      </p>
      <?php endif ?>
      <label class="pn-switch"><span>Puede entrar al Campus<small>Si lo apagás, no puede ingresar.</small></span>
        <input type="hidden" name="activo" value="0">
        <input type="checkbox" name="activo" value="1"<?= $a['activo'] ? ' checked' : '' ?>>
        <span class="pn-switch__pista" aria-hidden="true"></span>
      </label>
      <button type="submit" class="bt bt--amarillo pn-bt-ancho"><?= $nuevo ? 'Crear alumno' : 'Guardar' ?></button>
      <?php if (!$nuevo && !$a['debe_cambiar_pass']): ?>
      <button type="submit" form="al-reset" class="pn-accion">Restablecer contraseña</button>
      <?php endif ?>
    </div>
    <?php if (!$nuevo): ?><div class="pn-zona-borrar"><button type="submit" form="al-borrar" class="pn-accion pn-accion--rojo">Borrar el alumno</button></div><?php endif ?>
  </aside>
</form>
<?php if (!$nuevo): ?>
<form id="al-reset" method="post" action="/admin/alumnos/<?= (int) $a['id'] ?>/reset-clave" data-panel data-confirmar="¿Restablecer la contraseña? Vuelve a ser su DNI y la tiene que cambiar al entrar." data-ok="Contraseña restablecida: ahora es su DNI." hidden></form>
<form id="al-borrar" method="post" action="/admin/alumnos/<?= (int) $a['id'] ?>/borrar" data-panel data-confirmar="¿Borrar a este alumno? Ya no va a poder entrar al Campus. Si solo querés que no entre, apagá «Puede entrar al Campus»." data-volver="/admin/alumnos" data-ok="Alumno borrado." hidden></form>
<?php endif ?>
