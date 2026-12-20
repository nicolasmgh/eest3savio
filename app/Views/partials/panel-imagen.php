<?php
/**
 * Campo de imagen del panel: zona punteada para arrastrar o elegir una foto, con vista previa.
 * @var string $campo  nombre del input file
 * @var ?string $actual  URL de la imagen guardada
 * @var string $etiqueta
 * @var bool $quitable  ofrece "Quitar la imagen" (manda quitar_{campo}=1)
 * @var ?string $uid  para los id (si hay más de una imagen con el mismo campo en la pantalla)
 * @var ?string $ayuda
 */
$quitable ??= true;
$uid ??= $campo;
$img = imagen($actual ?? null);
?>
<div class="campo" data-campo="<?= e($campo) ?>">
  <span class="lb" id="lb-<?= e($uid) ?>"><?= e($etiqueta) ?></span>
  <label class="pn-soltar" data-soltar>
    <input type="file" name="<?= e($campo) ?>" accept="image/jpeg,image/png,image/webp" aria-labelledby="lb-<?= e($uid) ?>">
    <img src="<?= e($img ?? '') ?>" alt="Vista previa de la imagen" data-soltar-previa<?= $img ? '' : ' hidden' ?>>
    <span>Arrastrá una foto o <u>elegila de tu compu</u>.<br><?= e($ayuda ?? 'JPG o PNG, horizontal, hasta 5 MB.') ?></span>
  </label>
  <?php if ($img && $quitable): ?>
  <label class="pn-check pn-quitar"><input type="checkbox" name="quitar_<?= e($campo) ?>" value="1"> Quitar la imagen</label>
  <?php endif ?>
</div>
