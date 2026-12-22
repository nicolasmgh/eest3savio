<?php
/**
 * Panel · Nuevo / editar trámite (AdminTramite).
 * @var ?array $fila  el trámite con sus archivos (null = nuevo)
 * @var list<array{id:int, titulo:string, ruta:string}> $pdfs  todos los PDF de Formularios
 */
$layout = 'panel';
$panel = 'Trámites';
$t = $fila ?? ['titulo' => '', 'bajada' => '', 'quien' => '', 'plazo' => '', 'donde_ir' => '', 'como' => '', 'pasos' => '', 'requisitos' => '',
    'publico' => 'ambos', 'etiqueta' => '', 'destacado' => 0, 'enlace' => '', 'slug' => '', 'archivos' => []];
$nuevo = $fila === null;
$titulo = $nuevo ? 'Nuevo trámite' : 'Editar trámite';
$css = ['css/panel-config.css', 'css/panel-tramites.css'];
$js = ['js/panel-listas.js'];
$accion = $nuevo ? '/admin/tramites' : '/admin/tramites/' . (int) $t['id'];

// Pasos y "qué llevar" guardados como lista HTML: <li><strong>Paso</strong> detalle</li>
$items = static function (?string $html): array {
    preg_match_all('#<li[^>]*>(.*?)</li>#si', (string) $html, $m);
    return array_map(static function (string $li): array {
        if (preg_match('#^\s*<(strong|b)>(.*?)</\1>(.*)$#si', $li, $p)) {
            return [html_entity_decode(trim(strip_tags($p[2]))), html_entity_decode(trim(strip_tags($p[3])))];
        }
        return [html_entity_decode(trim(strip_tags($li))), ''];
    }, $m[1]);
};
$pasos = $items($t['pasos']) ?: [['', '']];
$llevar = array_column($items($t['requisitos']), 0) ?: [''];
$usados = array_map('intval', array_column($t['archivos'], 'id'));
$campo = static fn (string $c, string $etiqueta, string $placeholder = '', string $ayuda = '', int $max = 200): string =>
    '<div class="campo" data-campo="' . $c . '"><label class="lb" for="tr-' . $c . '">' . e($etiqueta) . '</label>'
    . '<input id="tr-' . $c . '" class="in" name="' . $c . '" maxlength="' . $max . '" value="' . e((string) ($t[$c] ?? '')) . '" placeholder="' . e($placeholder) . '">'
    . ($ayuda ? '<p class="pc-ayuda">' . e($ayuda) . '</p>' : '') . '</div>';
$filaHtml = static fn (string $flechas, string $contenido): string => '<div class="pt-fila" data-fila>' . $contenido . $flechas . '</div>';
$botones = static fn (bool $mover): string => '<span class="pt-flechas">'
    . ($mover ? '<button type="button" class="pt-flecha" data-subir aria-label="Subir">↑</button><button type="button" class="pt-flecha" data-bajar aria-label="Bajar">↓</button>' : '')
    . '<button type="button" class="pt-flecha" data-quitar aria-label="Quitar">✕</button></span>';
?>
<p class="pn-miga"><a href="/admin/tramites">Trámites</a> / <?= $nuevo ? 'Nuevo' : e($t['titulo']) ?></p>
<div class="pn-cabecera pn-titulo--ficha">
  <h1 class="d pn-titulo"><?= e($titulo) ?></h1>
  <?php if (!$nuevo): ?><a class="pn-accion" href="<?= e($t['enlace'] ?: '/tramites/' . $t['slug']) ?>" target="_blank" rel="noopener">Ver en el sitio ↗</a><?php endif ?>
</div>

<form class="pn-form pt-ficha" method="post" action="<?= e($accion) ?>" data-panel data-ok="Trámite guardado." data-volver="<?= $nuevo ? '/admin/tramites/{id}' : '' ?>">
  <input type="hidden" name="pasos_lista" value="1">
  <input type="hidden" name="archivos[]" value="">
  <div class="pt-secciones">
    <section class="pc-sec">
      <div class="campo" data-campo="titulo">
        <label class="lb" for="tr-titulo">Nombre del trámite</label>
        <input id="tr-titulo" class="in d pn-in-titulo" name="titulo" maxlength="150" required value="<?= e($t['titulo']) ?>" placeholder="Ej: Constancia de alumno regular">
      </div>
      <?= $campo('bajada', 'Para qué sirve', 'Para presentar en otra institución, en ANSES o en el trabajo.', '', 300) ?>
    </section>

    <section class="pc-sec">
      <h2 class="d pt-h">Lo importante</h2>
      <div class="pc-dos">
        <?= $campo('quien', 'Quién lo hace', 'El alumno o un adulto responsable', '', 150) ?>
        <?= $campo('plazo', 'Cuándo', 'Se entrega en 48 h hábiles', '', 150) ?>
        <?= $campo('donde_ir', 'Dónde', 'Secretaría') ?>
        <?= $campo('como', 'Por dónde', 'Presencial en secretaría', 'Se ve en la pestaña de Familias.') ?>
      </div>
    </section>

    <section class="pc-sec" data-lista="pasos">
      <h2 class="d pt-h">Paso a paso</h2>
      <div class="pt-filas" data-filas>
        <?php foreach ($pasos as [$p, $d]): ?>
        <?= $filaHtml($botones(true), '<span class="d pt-num" data-num></span><div class="pt-paso"><input class="in" name="paso_titulo[]" value="' . e($p) . '" placeholder="Qué hay que hacer" aria-label="Paso"><input class="in" name="paso_detalle[]" value="' . e($d) . '" placeholder="Detalle (opcional)" aria-label="Detalle del paso"></div>') ?>
        <?php endforeach ?>
      </div>
      <template><?= $filaHtml($botones(true), '<span class="d pt-num" data-num></span><div class="pt-paso"><input class="in" name="paso_titulo[]" placeholder="Qué hay que hacer" aria-label="Paso"><input class="in" name="paso_detalle[]" placeholder="Detalle (opcional)" aria-label="Detalle del paso"></div>') ?></template>
      <button type="button" class="pc-agregar" data-agregar>+ Agregar paso</button>
    </section>

    <section class="pc-sec" data-lista="llevar">
      <h2 class="d pt-h">Qué tenés que llevar</h2>
      <div class="pt-filas" data-filas>
        <?php foreach ($llevar as $l): ?>
        <?= $filaHtml($botones(false), '<input class="in" name="llevar[]" value="' . e($l) . '" placeholder="Ej: DNI del alumno" aria-label="Qué llevar">') ?>
        <?php endforeach ?>
      </div>
      <template><?= $filaHtml($botones(false), '<input class="in" name="llevar[]" placeholder="Ej: DNI del alumno" aria-label="Qué llevar">') ?></template>
      <button type="button" class="pc-agregar" data-agregar>+ Agregar</button>
    </section>

    <section class="pc-sec" data-pdfs>
      <div class="pc-sec__cab"><h2 class="d pt-h">Formularios para descargar</h2><a href="/admin/archivos" class="pn-accion">Ver todos los PDF</a></div>
      <div class="pt-filas" data-pdf-lista>
        <?php foreach ($t['archivos'] as $a): ?>
        <div class="pt-pdf" data-fila><span class="d pn-pdf">PDF</span><strong><?= e($a['titulo']) ?></strong><input type="hidden" name="archivos[]" value="<?= (int) $a['id'] ?>"><button type="button" class="pt-flecha" data-quitar aria-label="Quitar <?= e($a['titulo']) ?>">✕</button></div>
        <?php endforeach ?>
      </div>
      <select class="in" aria-label="Sumar un formulario" data-pdf-sumar>
        <option value="">Sumar un formulario…</option>
        <?php foreach ($pdfs as $a): ?>
        <option value="<?= (int) $a['id'] ?>"<?= in_array((int) $a['id'], $usados, true) ? ' hidden' : '' ?>><?= e($a['titulo']) ?></option>
        <?php endforeach ?>
      </select>
    </section>
  </div>

  <aside class="pc-conf__lado">
    <div class="pc-conf__guardar">
      <button type="submit" class="bt bt--amarillo">Guardar</button>
      <p class="pc-ayuda">Al guardar, el cambio ya se ve en el sitio.</p>
    </div>
    <div class="pc-conf__guardar pn-lado-campos">
      <div class="campo" data-campo="publico">
        <label class="lb" for="tr-publico">Para</label>
        <select id="tr-publico" class="in" name="publico">
          <?php foreach (['ambos' => 'Alumnos y familias', 'alumnos' => 'Solo alumnos', 'familias' => 'Solo familias'] as $v => $txt): ?>
          <option value="<?= $v ?>"<?= $t['publico'] === $v ? ' selected' : '' ?>><?= $txt ?></option>
          <?php endforeach ?>
        </select>
      </div>
      <?= $campo('etiqueta', 'Rótulo', 'Constancias', 'La palabra corta que va arriba del nombre en la pestaña.', 40) ?>
      <label class="pn-switch"><span>Destacado<small>Sale primero y puede entrar en la Home.</small></span>
        <input type="hidden" name="destacado" value="0">
        <input type="checkbox" name="destacado" value="1"<?= $t['destacado'] ? ' checked' : '' ?>>
        <span class="pn-switch__pista" aria-hidden="true"></span>
      </label>
    </div>
    <div class="pc-conf__guardar">
      <div class="campo" data-campo="enlace">
        <label class="lb" for="tr-enlace">Enlace propio</label>
        <input id="tr-enlace" class="in" type="url" name="enlace" value="<?= e($t['enlace'] ?? '') ?>" placeholder="https://">
        <p class="pc-ayuda">Solo si el trámite se hace en otra página. Si lo dejás vacío, se abre esta.</p>
      </div>
    </div>
    <?php if (!$nuevo): ?>
    <div class="pn-zona-borrar"><button type="submit" form="tr-borrar" class="pn-accion pn-accion--rojo">Borrar el trámite</button></div>
    <?php endif ?>
  </aside>
</form>
<?php if (!$nuevo): ?>
<form id="tr-borrar" method="post" action="/admin/tramites/<?= (int) $t['id'] ?>/borrar" data-panel data-confirmar="¿Borrar este trámite? Deja de verse en el sitio y no se puede deshacer." data-volver="/admin/tramites" data-ok="Trámite borrado." hidden></form>
<?php endif ?>
