<?php
/**
 * Panel · Subir / editar un formulario o anexo (sin diseño propio: piezas del editor).
 * @var ?array $fila
 * @var array<int,string> $grupos
 * @var array<string,string> $tipos
 */
$layout = 'panel';
$panel = 'Trámites';
$nuevo = $fila === null;
$a = $fila ?? ['titulo' => '', 'descripcion' => '', 'tipo' => 'formulario', 'grupo_id' => null, 'requiere_aprobacion' => 0, 'ruta' => null];
$titulo = $nuevo ? 'Subir formulario' : $a['titulo'];
$tiposUno = ['formulario' => 'Formulario', 'anexo' => 'Anexo', 'horario' => 'Horario de un curso', 'curricular' => 'Diseño curricular', 'convivencia' => 'Código de convivencia'];
?>
<p class="pn-miga"><a href="/admin/archivos">Formularios y anexos</a> / <?= $nuevo ? 'Subir' : e($a['titulo']) ?></p>
<h1 class="d pn-titulo pn-titulo--ficha"><?= $nuevo ? 'Subir formulario' : 'Editar formulario' ?></h1>

<form class="pn-form pn-form-cols" method="post" action="<?= $nuevo ? '/admin/archivos' : '/admin/archivos/' . (int) $a['id'] ?>" enctype="multipart/form-data" data-panel data-volver="/admin/archivos" data-ok="<?= $nuevo ? 'Formulario subido.' : 'Cambios guardados.' ?>">
  <div class="pn-form-principal">
    <div class="campo" data-campo="titulo"><label class="lb" for="ar-titulo">Nombre</label><input id="ar-titulo" class="in" name="titulo" maxlength="150" required value="<?= e($a['titulo']) ?>" placeholder="Ej: Autorización de salida educativa"></div>
    <div class="campo" data-campo="descripcion"><label class="lb" for="ar-desc">Para qué sirve</label><textarea id="ar-desc" class="in" name="descripcion" rows="2" maxlength="300" placeholder="Una línea que explique cuándo se usa"><?= e($a['descripcion'] ?? '') ?></textarea></div>
    <div class="campo" data-campo="ruta">
      <span class="lb" id="ar-pdf-lb">Archivo PDF</span>
      <label class="pn-soltar">
        <input type="file" name="ruta" accept="application/pdf" aria-labelledby="ar-pdf-lb"<?= $nuevo ? ' required' : '' ?> data-pdf-input>
        <span class="d pn-pdf" aria-hidden="true">PDF</span>
        <span data-pdf-nombre><?= $nuevo ? 'Arrastrá el PDF o <u>elegilo de tu compu</u>.<br>Hasta 15 MB.' : 'Para reemplazarlo, arrastrá otro PDF o <u>elegilo de tu compu</u>.' ?></span>
      </label>
      <?php if (!$nuevo): ?><p class="hint"><a class="link-en-texto" href="<?= e($a['ruta']) ?>" target="_blank" rel="noopener">Ver el PDF actual ↗</a></p><?php endif ?>
    </div>
  </div>
  <aside class="pn-form-lado">
    <div class="pn-lado-campos">
      <div class="campo" data-campo="tipo"><label class="lb" for="ar-tipo">Tipo</label>
        <select id="ar-tipo" class="in" name="tipo"><?php foreach ($tiposUno as $v => $t): ?><option value="<?= $v ?>"<?= $a['tipo'] === $v ? ' selected' : '' ?>><?= e($t) ?></option><?php endforeach ?></select>
      </div>
      <div class="campo" data-campo="grupo_id"><label class="lb" for="ar-grupo">Categoría en Formularios</label>
        <select id="ar-grupo" class="in" name="grupo_id"><option value="">Sin categoría</option><?php foreach ($grupos as $id => $n): ?><option value="<?= (int) $id ?>"<?= (int) $a['grupo_id'] === (int) $id ? ' selected' : '' ?>><?= e($n) ?></option><?php endforeach ?></select>
      </div>
      <label class="pn-switch"><span>Requiere aprobación<small>Lo firma o aprueba la escuela.</small></span>
        <input type="hidden" name="requiere_aprobacion" value="0">
        <input type="checkbox" name="requiere_aprobacion" value="1"<?= $a['requiere_aprobacion'] ? ' checked' : '' ?>>
        <span class="pn-switch__pista" aria-hidden="true"></span>
      </label>
      <button type="submit" class="bt bt--amarillo pn-bt-ancho"><?= $nuevo ? 'Subir' : 'Guardar' ?></button>
    </div>
    <?php if (!$nuevo): ?><div class="pn-zona-borrar"><button type="submit" form="ar-borrar" class="pn-accion pn-accion--rojo">Borrar el formulario</button></div><?php endif ?>
  </aside>
</form>
<?php if (!$nuevo): ?>
<form id="ar-borrar" method="post" action="/admin/archivos/<?= (int) $a['id'] ?>/borrar" data-panel data-confirmar="¿Borrar este formulario? Se saca también de los trámites que lo usan." data-volver="/admin/archivos" data-ok="Formulario borrado." hidden></form>
<?php endif ?>
