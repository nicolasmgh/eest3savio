<?php
/**
 * Panel · Usuarios · Administradores: quién entra al panel de gestión.
 * @var array{items:list<array>, total:int, pagina:int, paginas:int} $res
 */
$layout = 'panel';
$panel = 'Usuarios';
$titulo = 'Usuarios · Administradores';
$css = ['css/panel-usuarios.css'];
$roles = ['admin' => 'Administración', 'editor' => 'Contenidos'];
$yo = (int) (\App\Core\Auth::admin()['id'] ?? 0);
?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Usuarios</h1>
  <a href="/admin/usuarios/nueva" class="bt bt--amarillo">+ Nuevo administrador</a>
</div>
<?= \App\Core\View::partial('panel-usuarios', ['actual' => 'usuarios']) ?>
<p class="us-ayuda">Quiénes entran al panel. «Contenidos» edita noticias, agenda, galería, trámites y páginas; «Administración» además ve inscripciones, sugerencias y usuarios.</p>

<div class="pn-caja pn-caja--tabla">
  <table class="pn-tabla">
    <thead><tr><th>Nombre</th><th>Correo</th><th>Permisos</th><th>Estado</th><th>Último ingreso</th><th><span class="visually-hidden">Acciones</span></th></tr></thead>
    <tbody>
      <?php foreach ($res['items'] as $u): ?>
      <tr>
        <td><strong><?= e($u['nombre']) ?></strong><?= (int) $u['id'] === $yo ? ' <span class="pn-tenue">(vos)</span>' : '' ?></td>
        <td class="pn-tenue"><?= e($u['email']) ?></td>
        <td><?= e($roles[$u['rol']] ?? $u['rol']) ?></td>
        <td><span class="pn-estado <?= $u['activo'] ? 'pn-estado--ok' : 'pn-estado--apagado' ?>"><?= $u['activo'] ? 'Activo' : 'Inactivo' ?></span></td>
        <td class="pn-tenue"><?= $u['ultimo_ingreso'] ? e(fecha($u['ultimo_ingreso'], 'd/m/Y')) : 'Nunca' ?></td>
        <td class="pn-acciones"><a href="/admin/usuarios/<?= (int) $u['id'] ?>" class="pn-accion">Editar</a></td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
  <?= \App\Core\View::partial('panel-paginas', ['res' => $res]) ?>
</div>
