<?php
/**
 * Panel · Formularios y anexos (AdminFormularios): los PDF que se descargan desde el sitio.
 * @var array{items:list<array>, total:int, pagina:int, paginas:int} $res
 * @var array<int,string> $grupos  id => nombre
 * @var array<string,string> $tipos
 */
$layout = 'panel';
$panel = 'Trámites';
$titulo = 'Formularios y anexos';
$actual = $_GET['tipo'] ?? '';
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Trámites', 'activa' => 'Formularios']) ?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Formularios y anexos</h1>
  <span class="pt-cab-botones"><a href="/admin/grupos-archivos" class="bt bt--borde">Ordenar grupos</a><a href="/admin/archivos/nueva" class="bt bt--amarillo">+ Subir formulario</a></span>
</div>
<p class="pn-bajada">Los PDF que familias y alumnos descargan desde <a href="/formularios" target="_blank" rel="noopener">Formularios</a> y desde cada trámite. Al reemplazar un PDF, las páginas que lo muestran se actualizan solas.</p>

<div class="pn-filtros">
  <nav class="pn-pildoras" aria-label="Filtrar por tipo">
    <a href="/admin/archivos" class="bt bt--chico bt--borde"<?= $actual === '' ? ' aria-current="true"' : '' ?>>Todos</a>
    <?php foreach ($tipos as $v => $t): ?>
    <a href="/admin/archivos?tipo=<?= $v ?>" class="bt bt--chico bt--borde"<?= $actual === $v ? ' aria-current="true"' : '' ?>><?= e($t) ?></a>
    <?php endforeach ?>
  </nav>
  <?= \App\Core\View::partial('panel-buscar', ['placeholder' => 'Buscar por nombre', 'etiqueta' => 'Buscar formulario']) ?>
</div>

<div class="pn-caja pn-caja--tabla">
  <?php if ($res['items']): ?>
  <table class="pn-tabla">
    <thead><tr><th style="width: 48px"><span class="visually-hidden">Archivo</span></th><th>Nombre</th><th>Categoría</th><th>Requiere aprobación</th><th>Actualizado</th><th><span class="visually-hidden">Acciones</span></th></tr></thead>
    <tbody>
      <?php foreach ($res['items'] as $a): ?>
      <tr>
        <td><a href="<?= e($a['ruta']) ?>" target="_blank" rel="noopener" class="d pn-pdf" aria-label="Abrir el PDF">PDF</a></td>
        <td><strong><?= e($a['titulo']) ?></strong></td>
        <td><?= e(($a['grupo_id'] !== null ? $grupos[$a['grupo_id']] ?? null : null) ?? $tipos[$a['tipo']] ?? '') ?></td>
        <td><?= $a['requiere_aprobacion'] ? 'Sí' : 'No' ?></td>
        <td class="pn-tenue"><?= e(fecha($a['subido_en'], 'd/m/Y')) ?></td>
        <td class="pn-acciones">
          <form method="post" action="/admin/archivos/<?= (int) $a['id'] ?>" enctype="multipart/form-data" data-panel data-ok="PDF reemplazado.">
            <?php foreach (['titulo', 'descripcion', 'tipo', 'grupo_id', 'requiere_aprobacion'] as $c): ?>
            <input type="hidden" name="<?= $c ?>" value="<?= e((string) ($a[$c] ?? '')) ?>">
            <?php endforeach ?>
            <label class="pn-accion pn-archivo-boton">Reemplazar PDF<input type="file" name="ruta" accept="application/pdf" data-enviar-al-elegir aria-label="Reemplazar el PDF de «<?= e($a['titulo']) ?>»"></label>
          </form>
          <a href="/admin/archivos/<?= (int) $a['id'] ?>" class="pn-accion">Editar</a>
        </td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
  <?= \App\Core\View::partial('panel-paginas', ['res' => $res]) ?>
  <?php else: ?>
  <p class="pn-vacio">No hay archivos<?= $actual || ($_GET['q'] ?? '') !== '' ? ' con ese filtro' : ' cargados' ?>.</p>
  <?php endif ?>
</div>
