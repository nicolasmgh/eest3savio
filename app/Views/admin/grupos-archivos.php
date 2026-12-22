<?php
/**
 * Panel · Trámites → Formularios → Grupos (AdminGrupos): cómo se ordena la página Formularios.
 * Se guardan todos juntos (nombre, línea, orden, borrar y a qué grupo va cada PDF).
 * @var list<array> $grupos
 * @var list<array{id:int, titulo:string, ruta:string, grupo_id:?int}> $archivos
 */
$layout = 'panel';
$panel = 'Trámites';
$titulo = 'Grupos de formularios';
$css = ['css/panel-tramites.css', 'css/panel-config.css'];
$js = ['js/panel-listas.js'];
$porGrupo = [];
foreach ($archivos as $a) {
    $porGrupo[(int) ($a['grupo_id'] ?? 0)][] = $a;
}
$opciones = static function (?int $actual) use ($grupos): string {
    $html = '';
    foreach ($grupos as $g) {
        $html .= '<option value="' . (int) $g['id'] . '"' . ((int) $g['id'] === $actual ? ' selected' : '') . '>' . e($g['nombre']) . '</option>';
    }
    return $html . '<option value=""' . ($actual === null ? ' selected' : '') . '>Sin grupo</option>';
};
$tarjeta = static function (?array $g, string $clave) use ($porGrupo, $opciones): string {
    $pre = $g ? 'grupos[' . (int) $g['id'] . ']' : 'nuevos[' . $clave . ']';
    $pdfs = $g ? ($porGrupo[(int) $g['id']] ?? []) : [];
    ob_start(); ?>
    <section class="gr-grupo" data-fila>
      <input type="hidden" name="orden[]" value="<?= e($g ? (string) $g['id'] : 'nuevo-' . $clave) ?>">
      <div class="gr-grupo__datos">
        <div class="campo" data-campo="<?= $pre ?>[nombre]"><label class="lb" for="gn-<?= e($clave) ?>">Nombre</label><input id="gn-<?= e($clave) ?>" class="in d gr-nombre" name="<?= $pre ?>[nombre]" maxlength="100" value="<?= e($g['nombre'] ?? '') ?>" placeholder="Ej: Asistencia"></div>
        <div class="campo" data-campo="<?= $pre ?>[descripcion]"><label class="lb" for="gd-<?= e($clave) ?>">Una línea que lo explique</label><textarea id="gd-<?= e($clave) ?>" class="in" rows="2" maxlength="300" name="<?= $pre ?>[descripcion]"><?= e($g['descripcion'] ?? '') ?></textarea></div>
        <div class="gr-grupo__acciones">
          <span class="pt-flechas"><button type="button" class="pt-flecha" data-subir aria-label="Subir grupo">↑</button><button type="button" class="pt-flecha" data-bajar aria-label="Bajar grupo">↓</button></span>
          <button type="button" class="pn-accion" data-grupo-borrar<?= $g ? ' data-id="' . (int) $g['id'] . '"' : '' ?>>Borrar grupo</button>
        </div>
      </div>
      <div class="gr-grupo__pdfs">
        <?php if (!$pdfs): ?>
        <p class="pc-ayuda gr-vacio"><?= $g ? 'Todavía no tiene formularios. Mientras esté vacío no se ve en el sitio.' : 'Guardá el grupo nuevo y después pasale formularios.' ?></p>
        <?php endif ?>
        <?php foreach ($pdfs as $a): ?>
        <div class="gr-pdf">
          <a href="<?= e($a['ruta']) ?>" target="_blank" rel="noopener" class="d pn-pdf" aria-label="Abrir el PDF">PDF</a>
          <strong><?= e($a['titulo']) ?></strong>
          <select class="in" name="archivo[<?= (int) $a['id'] ?>]" aria-label="Grupo de «<?= e($a['titulo']) ?>»"><?= $opciones((int) $g['id']) ?></select>
        </div>
        <?php endforeach ?>
      </div>
    </section>
    <?php return (string) ob_get_clean();
};
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Trámites', 'activa' => 'Formularios']) ?>
<p class="pn-miga"><a href="/admin/archivos">Formularios y anexos</a> / Grupos</p>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Grupos de formularios</h1>
  <button type="button" class="bt bt--amarillo" data-grupo-nuevo>+ Nuevo grupo</button>
</div>
<p class="pn-bajada pc-bajada">Así se ordena la página <a href="/formularios" target="_blank" rel="noopener">Formularios</a>. Para pasar un PDF a otro grupo, elegilo en la lista de la derecha.</p>

<form method="post" action="/admin/grupos-archivos/lote" data-panel data-ok="Grupos guardados." data-lista="grupos" class="gr-form">
  <div class="gr-grupos" data-filas>
    <?php foreach ($grupos as $g): ?><?= $tarjeta($g, (string) $g['id']) ?><?php endforeach ?>
  </div>
  <template data-grupo-plantilla><?= $tarjeta(null, '__N__') ?></template>
  <?php if (!empty($porGrupo[0])): ?>
  <section class="gr-grupo gr-grupo--suelto">
    <div class="gr-grupo__datos"><h2 class="d pt-h">Sin grupo</h2><p class="pc-ayuda">No aparecen en Formularios, pero se siguen bajando desde cada trámite.</p></div>
    <div class="gr-grupo__pdfs">
      <?php foreach ($porGrupo[0] as $a): ?>
      <div class="gr-pdf"><a href="<?= e($a['ruta']) ?>" target="_blank" rel="noopener" class="d pn-pdf" aria-label="Abrir el PDF">PDF</a><strong><?= e($a['titulo']) ?></strong><select class="in" name="archivo[<?= (int) $a['id'] ?>]" aria-label="Grupo de «<?= e($a['titulo']) ?>»"><?= $opciones(null) ?></select></div>
      <?php endforeach ?>
    </div>
  </section>
  <?php endif ?>
  <p class="pc-nota">Si borrás un grupo, sus PDF no se borran: quedan en Formularios sin grupo y se siguen bajando desde cada trámite.</p>
  <div class="pc-guardar"><button type="submit" class="bt bt--amarillo">Guardar</button></div>
</form>
