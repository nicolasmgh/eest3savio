<?php
/**
 * Texto con formato del panel: barra (negrita, cursiva, subtítulo, lista, enlace) y área editable.
 * Al mandar el formulario, el HTML va en el campo $campo (el backend lo limpia con Html::limpiar).
 * @var string $campo
 * @var ?string $valor  HTML guardado
 * @var string $etiqueta
 * @var string $placeholder
 * @var ?string $id  id del área (si hay más de un texto con el mismo campo en la pantalla)
 */
$id ??= 'tx-' . $campo;
?>
<div class="campo" data-campo="<?= e($campo) ?>">
  <span class="lb" id="<?= e($id) ?>-lb"><?= e($etiqueta) ?></span>
  <div class="pn-texto" data-texto="<?= e($campo) ?>">
    <div class="pn-texto__barra" role="toolbar" aria-label="Formato" aria-controls="<?= e($id) ?>">
      <button type="button" data-cmd="bold" aria-label="Negrita"><b>B</b></button>
      <button type="button" data-cmd="italic" aria-label="Cursiva"><i>I</i></button>
      <button type="button" data-cmd="h3" aria-label="Subtítulo">H</button>
      <button type="button" data-cmd="insertUnorderedList" aria-label="Lista">•</button>
      <button type="button" data-cmd="createLink" aria-label="Enlace">↗</button>
    </div>
    <div class="pn-texto__area" id="<?= e($id) ?>" contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="<?= e($id) ?>-lb" data-placeholder="<?= e($placeholder) ?>"><?= $valor ?? '' /* HTML ya limpiado al guardar */ ?></div>
  </div>
</div>
