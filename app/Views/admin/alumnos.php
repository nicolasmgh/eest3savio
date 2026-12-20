<?php
/**
 * Panel · Usuarios · Alumnos (AdminUsuarios): quién entra al Campus con su legajo.
 * @var array{items:list<array>, total:int, pagina:int, paginas:int} $res
 * @var array<int, array{nombre:string, especialidad:string}> $cursos  por id
 */
$layout = 'panel';
$panel = 'Usuarios';
$titulo = 'Usuarios · Alumnos';
$css = ['css/panel-usuarios.css'];
$cursoActual = $_GET['curso'] ?? '';
?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Usuarios</h1>
  <a href="/admin/alumnos/nueva" class="bt bt--amarillo">+ Nuevo alumno</a>
</div>
<?= \App\Core\View::partial('panel-usuarios', ['actual' => 'alumnos']) ?>
<p class="us-ayuda">Cada alumno entra con su legajo. La contraseña inicial es su DNI y la cambia en el primer ingreso.</p>

<div class="pn-filtros">
  <form class="us-curso" method="get" action="/admin/alumnos">
    <label class="visually-hidden" for="us-curso">Curso</label>
    <select id="us-curso" class="in" name="curso" data-enviar-al-cambiar>
      <option value="">Todos los cursos</option>
      <?php foreach ($cursos as $id => $c): ?><option value="<?= (int) $id ?>"<?= (string) $id === $cursoActual ? ' selected' : '' ?>><?= e($c['nombre']) ?></option><?php endforeach ?>
    </select>
    <?php if (($_GET['q'] ?? '') !== ''): ?><input type="hidden" name="q" value="<?= e($_GET['q']) ?>"><?php endif ?>
    <noscript><button class="bt bt--chico bt--borde">Ver</button></noscript>
  </form>
  <?= \App\Core\View::partial('panel-buscar', ['placeholder' => 'Buscar por legajo, apellido o DNI', 'etiqueta' => 'Buscar alumno']) ?>
</div>

<div class="pn-caja pn-caja--tabla">
  <?php if ($res['items']): ?>
  <table class="pn-tabla">
    <thead><tr><th>Legajo</th><th>Alumno</th><th>Curso</th><th>Especialidad</th><th>Estado</th><th><span class="visually-hidden">Acciones</span></th></tr></thead>
    <tbody>
      <?php foreach ($res['items'] as $a):
          $c = $cursos[$a['curso_id']] ?? null;
          [$estado, $clase] = !$a['activo'] ? ['Inactivo', 'pn-estado--apagado'] : ($a['debe_cambiar_pass'] ? ['Contraseña inicial', 'pn-estado--nuevo'] : ['Activo', 'pn-estado--ok']);
      ?>
      <tr>
        <td class="pn-tenue"><?= e($a['legajo']) ?></td>
        <td><strong><?= e($a['apellido'] . ', ' . $a['nombre']) ?></strong></td>
        <td><?= e($c['nombre'] ?? '—') ?></td>
        <td><?= e($c['especialidad'] ?? '—') ?></td>
        <td><span class="pn-estado <?= $clase ?>"><?= $estado ?></span></td>
        <td class="pn-acciones">
          <form method="post" action="/admin/alumnos/<?= (int) $a['id'] ?>/reset-clave" data-panel data-confirmar="¿Restablecer la contraseña de <?= e($a['nombre'] . ' ' . $a['apellido']) ?>? Vuelve a ser su DNI y la tiene que cambiar al entrar." data-ok="Contraseña restablecida: ahora es su DNI.">
            <button type="submit" class="pn-accion">Restablecer contraseña</button>
          </form>
          <a href="/admin/alumnos/<?= (int) $a['id'] ?>" class="pn-accion">Editar</a>
        </td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
  <?= \App\Core\View::partial('panel-paginas', ['res' => $res]) ?>
  <?php else: ?>
  <p class="pn-vacio">No hay alumnos<?= $cursoActual !== '' || ($_GET['q'] ?? '') !== '' ? ' con ese filtro' : ' cargados' ?>.</p>
  <?php endif ?>
</div>
