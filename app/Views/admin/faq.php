<?php
/**
 * Panel · Trámites → Preguntas frecuentes (AdminFaq): temas a la izquierda, preguntas del tema a la derecha.
 * @var list<array{clave:string, nombre:string, cant:int}> $temas
 * @var ?string $tema  clave del tema abierto
 * @var list<array> $preguntas
 */
$layout = 'panel';
$panel = 'Trámites';
$titulo = 'Preguntas frecuentes';
$css = ['css/panel-config.css', 'css/panel-tramites.css'];
$js = ['js/panel-listas.js'];
$cant = static fn (int $n): string => $n === 0 ? 'Sin preguntas' : ($n === 1 ? '1 pregunta' : "$n preguntas");
// Páginas que muestran las preguntas de un tema (además de Preguntas frecuentes)
$donde = ['inscripciones' => 'Inscripciones', 'familias' => 'Familias', 'especialidades' => 'Termino 3º y elijo', 'practicas' => 'Prácticas profesionalizantes'];
$abierto = null;
foreach ($temas as $i => $t) {
    if ($t['clave'] === $tema) {
        $abierto = $t + ['i' => $i];
    }
}
$opcionesTema = static function (string $actual) use ($temas): string {
    $html = '';
    foreach ($temas as $t) {
        $html .= '<option value="' . e($t['clave']) . '"' . ($t['clave'] === $actual ? ' selected' : '') . '>' . e($t['nombre']) . '</option>';
    }
    return $html;
};
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Trámites', 'activa' => 'Preguntas frecuentes']) ?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Preguntas frecuentes</h1>
  <?php if ($abierto): ?><button type="button" class="bt bt--amarillo" data-abrir="fq-nueva">+ Nueva pregunta</button><?php endif ?>
</div>

<div class="fq-panel">
  <div class="fq-temas">
    <nav aria-label="Temas">
      <?php foreach ($temas as $t): ?>
      <a href="/admin/faq?tema=<?= e(rawurlencode($t['clave'])) ?>" class="fq-tema"<?= $t['clave'] === $tema ? ' aria-current="page"' : '' ?>><strong><?= e($t['nombre']) ?></strong><span><?= $cant((int) $t['cant']) ?></span></a>
      <?php endforeach ?>
    </nav>
    <button type="button" class="pc-agregar fq-temas__nuevo" data-abrir="fq-nuevo-tema">+ Nuevo tema</button>
    <form id="fq-nuevo-tema" class="fq-nuevo-tema" method="post" action="/admin/faq/temas" data-panel data-ok="Tema creado." data-volver="/admin/faq?tema={id}" hidden>
      <div class="campo" data-campo="nombre"><label class="lb" for="fq-tn">Nombre del tema nuevo</label><input id="fq-tn" class="in" name="nombre" maxlength="80" required></div>
      <button type="submit" class="bt bt--navy bt--chico">Crear</button>
    </form>
  </div>

  <section class="fq-tema-abierto">
    <?php if (!$abierto): ?>
    <p class="pn-vacio">Todavía no hay temas. Creá uno para empezar a cargar preguntas.</p>
    <?php else: ?>
    <div class="fq-cab">
      <form class="campo fq-nombre" method="post" action="/admin/faq/temas/<?= e(rawurlencode($abierto['clave'])) ?>" data-panel data-ok="Tema renombrado." data-campo="nombre">
        <label class="lb" for="fq-nombre">Tema</label>
        <input id="fq-nombre" class="in d" name="nombre" maxlength="80" required value="<?= e($abierto['nombre']) ?>" data-enviar-al-cambiar>
      </form>
      <span class="pt-flechas">
        <?php foreach (['subir' => ['↑', 'Subir el tema', $abierto['i'] === 0], 'bajar' => ['↓', 'Bajar el tema', $abierto['i'] === count($temas) - 1]] as $dir => [$f, $txt, $tope]): ?>
        <form method="post" action="/admin/orden/temas/<?= e(rawurlencode($abierto['clave'])) ?>/<?= $dir ?>" data-panel data-ok="Orden guardado."><button type="submit" class="pt-flecha" aria-label="<?= $txt ?>"<?= $tope ? ' disabled' : '' ?>><?= $f ?></button></form>
        <?php endforeach ?>
      </span>
    </div>
    <p class="fq-donde">Sale en Preguntas frecuentes<?= isset($donde[$abierto['clave']]) ? ' y en la página ' . e($donde[$abierto['clave']]) : '' ?>.</p>

    <form id="fq-nueva" class="fq-editar" method="post" action="/admin/faq" data-panel data-ok="Pregunta guardada." hidden>
      <input type="hidden" name="categoria" value="<?= e($abierto['clave']) ?>">
      <div class="campo" data-campo="pregunta"><label class="lb" for="fq-p-n">Pregunta nueva</label><input id="fq-p-n" class="in fq-pregunta-in" name="pregunta" maxlength="255" required placeholder="Como la haría una familia"></div>
      <div class="campo" data-campo="respuesta"><label class="lb" for="fq-r-n">Respuesta</label><textarea id="fq-r-n" class="in" name="respuesta" rows="3" required></textarea></div>
      <div class="fq-editar__pie"><button type="submit" class="bt bt--amarillo">Guardar</button><button type="button" class="pn-accion" data-abrir="fq-nueva">Cancelar</button></div>
    </form>

    <div class="fq-preguntas">
      <?php if (!$preguntas): ?>
      <p class="fq-vacio">Este tema no tiene preguntas. Mientras esté vacío no se ve en el sitio.</p>
      <form method="post" action="/admin/faq/temas/<?= e(rawurlencode($abierto['clave'])) ?>/borrar" data-panel data-confirmar="¿Borrar el tema «<?= e($abierto['nombre']) ?>»?" data-ok="Tema borrado." data-volver="/admin/faq">
        <button type="submit" class="pn-accion pn-accion--rojo">Borrar el tema</button>
      </form>
      <?php endif ?>
      <?php foreach ($preguntas as $i => $q): $id = (int) $q['id']; ?>
      <div class="fq-pregunta">
        <div class="fq-fila" id="fq-fila-<?= $id ?>">
          <span class="fq-fila__texto"><strong class="d"><?= e($q['pregunta']) ?></strong><span><?= e($q['respuesta']) ?></span></span>
          <span class="pt-flechas">
            <?php foreach (['subir' => ['↑', 'Subir pregunta', $i === 0], 'bajar' => ['↓', 'Bajar pregunta', $i === count($preguntas) - 1]] as $dir => [$f, $txt, $tope]): ?>
            <form method="post" action="/admin/orden/faq/<?= $id ?>/<?= $dir ?>" data-panel data-ok="Orden guardado."><button type="submit" class="pt-flecha" aria-label="<?= $txt ?>"<?= $tope ? ' disabled' : '' ?>><?= $f ?></button></form>
            <?php endforeach ?>
          </span>
          <button type="button" class="pn-accion" data-abrir="fq-editar-<?= $id ?>" aria-expanded="false">Editar</button>
        </div>
        <form id="fq-editar-<?= $id ?>" class="fq-editar" method="post" action="/admin/faq/<?= $id ?>" data-panel data-ok="Pregunta guardada." hidden>
          <div class="campo" data-campo="pregunta"><label class="lb" for="fq-p-<?= $id ?>">Pregunta</label><input id="fq-p-<?= $id ?>" class="in fq-pregunta-in" name="pregunta" maxlength="255" required value="<?= e($q['pregunta']) ?>"></div>
          <div class="campo" data-campo="respuesta"><label class="lb" for="fq-r-<?= $id ?>">Respuesta</label><textarea id="fq-r-<?= $id ?>" class="in" name="respuesta" rows="3" required><?= e($q['respuesta']) ?></textarea></div>
          <div class="fq-editar__pie">
            <button type="submit" class="bt bt--amarillo">Guardar</button>
            <label class="pn-k fq-mover" for="fq-t-<?= $id ?>">Tema</label>
            <select id="fq-t-<?= $id ?>" class="in fq-mover__sel" name="categoria"><?= $opcionesTema($abierto['clave']) ?></select>
            <button type="submit" form="fq-borrar-<?= $id ?>" class="pn-accion pn-accion--rojo fq-borrar">Borrar</button>
          </div>
        </form>
        <form id="fq-borrar-<?= $id ?>" method="post" action="/admin/faq/<?= $id ?>/borrar" data-panel data-confirmar="¿Borrar esta pregunta?" data-ok="Pregunta borrada." hidden></form>
      </div>
      <?php endforeach ?>
    </div>
    <?php endif ?>
  </section>
</div>
