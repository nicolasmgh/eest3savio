<?php
/**
 * Panel · Alta / edición de un administrador (sin diseño propio: piezas del panel).
 * @var ?array $fila
 */
$layout = 'panel';
$panel = 'Usuarios';
$css = ['css/panel-usuarios.css'];
$nuevo = $fila === null;
$u = $fila ?? ['nombre' => '', 'email' => '', 'rol' => 'editor', 'activo' => 1, 'ultimo_ingreso' => null];
$titulo = $nuevo ? 'Nuevo administrador' : $u['nombre'];
$yo = !$nuevo && (int) $u['id'] === (int) (\App\Core\Auth::admin()['id'] ?? 0);
$roles = [
    'editor' => ['Contenidos', 'Noticias, agenda, galería, trámites y páginas.'],
    'admin'  => ['Administración', 'Todo lo anterior, más inscripciones, sugerencias y usuarios.'],
];
?>
<p class="pn-miga"><a href="/admin/usuarios">Usuarios</a> / <?= $nuevo ? 'Nuevo administrador' : e($u['nombre']) ?></p>
<h1 class="d pn-titulo pn-titulo--ficha"><?= e($titulo) ?></h1>

<form class="pn-form pn-form-cols" method="post" action="<?= $nuevo ? '/admin/usuarios' : '/admin/usuarios/' . (int) $u['id'] ?>" data-panel data-volver="/admin/usuarios" data-ok="<?= $nuevo ? 'Usuario creado.' : 'Cambios guardados.' ?>">
  <div class="pn-form-principal">
    <div class="campo" data-campo="nombre"><label class="lb" for="us-nombre">Nombre y apellido</label><input id="us-nombre" class="in" name="nombre" maxlength="120" required value="<?= e($u['nombre']) ?>"></div>
    <div class="campo" data-campo="email"><label class="lb" for="us-email">Correo</label><input id="us-email" class="in" name="email" type="email" maxlength="150" required autocomplete="off" value="<?= e($u['email']) ?>"><p class="hint">Con este correo entra al panel.</p></div>
    <div class="campo" data-campo="password"><label class="lb" for="us-pass"><?= $nuevo ? 'Contraseña' : 'Nueva contraseña' ?></label><input id="us-pass" class="in" name="password" type="password" minlength="8" maxlength="200" autocomplete="new-password"<?= $nuevo ? ' required' : '' ?>><p class="hint"><?= $nuevo ? 'Mínimo 8 caracteres. Pasásela en persona o por un medio seguro.' : 'Dejala vacía para no cambiarla.' ?></p></div>
    <fieldset class="campo" data-campo="rol">
      <legend class="lb">Permisos</legend>
      <div class="fi-ops">
        <?php foreach ($roles as $v => [$t, $d]): ?>
        <label class="op us-op"><input type="radio" class="op__input" name="rol" value="<?= $v ?>"<?= $u['rol'] === $v ? ' checked' : '' ?><?= $yo && $v !== 'admin' ? ' disabled' : '' ?>><span class="op__radio" aria-hidden="true"></span><span><strong><?= e($t) ?></strong><small><?= e($d) ?></small></span></label>
        <?php endforeach ?>
      </div>
      <?php if ($yo): ?><p class="hint">No podés quitarte el permiso de administración.</p><?php endif ?>
    </fieldset>
  </div>
  <aside class="pn-form-lado">
    <div class="pn-lado-campos">
      <?php if (!$nuevo): ?><p class="us-estado"><small>Último ingreso: <?= $u['ultimo_ingreso'] ? e(fecha($u['ultimo_ingreso'], 'd/m/Y H:i')) : 'nunca' ?></small></p><?php endif ?>
      <?php if ($yo): ?>
      <input type="hidden" name="activo" value="1">
      <?php else: ?>
      <label class="pn-switch"><span>Puede entrar al panel<small>Si lo apagás, no puede ingresar.</small></span>
        <input type="hidden" name="activo" value="0">
        <input type="checkbox" name="activo" value="1"<?= $u['activo'] ? ' checked' : '' ?>>
        <span class="pn-switch__pista" aria-hidden="true"></span>
      </label>
      <?php endif ?>
      <button type="submit" class="bt bt--amarillo pn-bt-ancho"><?= $nuevo ? 'Crear usuario' : 'Guardar' ?></button>
    </div>
    <?php if (!$nuevo && !$yo): ?><div class="pn-zona-borrar"><button type="submit" form="us-borrar" class="pn-accion pn-accion--rojo">Borrar el usuario</button></div><?php endif ?>
  </aside>
</form>
<?php if (!$nuevo && !$yo): ?>
<form id="us-borrar" method="post" action="/admin/usuarios/<?= (int) $u['id'] ?>/borrar" data-panel data-confirmar="¿Borrar a <?= e($u['nombre']) ?>? Ya no va a poder entrar al panel." data-volver="/admin/usuarios" data-ok="Usuario borrado." hidden></form>
<?php endif ?>
