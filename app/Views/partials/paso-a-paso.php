<?php
/**
 * Paso a paso desplegable (estilo GOV.UK). Arranca con todos los pasos abiertos.
 * @var string $id         prefijo para los ids
 * @var string $intro      línea arriba de los pasos
 * @var list<array{0:string, 1:string}> $pasos  [título, cuerpo en HTML ya escapado]
 * @var string $resultado  el ✓ final ("Empezás 4º")
 */
?>
<div class="pasos<?= !empty($grande) ? ' pasos--fin-grande' : '' ?>" data-pasos>
  <div class="pasos__cabecera">
    <p><?= e($intro) ?></p>
    <button type="button" class="link" data-pasos-todos>Ocultar todos los pasos</button>
  </div>
  <ol class="pasos__lista" role="list" style="list-style: none; margin: 0; padding: 0;">
    <?php foreach ($pasos as $i => [$titulo, $cuerpo]): ?>
    <li class="paso">
      <span class="paso__marca" aria-hidden="true"><?= $i + 1 ?></span>
      <h3 class="paso__h"><button type="button" class="paso__boton" aria-expanded="true" aria-controls="<?= e("$id-$i") ?>">
        <span class="paso__titulo"><span class="visually-hidden">Paso <?= $i + 1 ?>: </span><?= e($titulo) ?></span><i>Ocultar</i>
      </button></h3>
      <div class="paso__cuerpo" id="<?= e("$id-$i") ?>"><?= $cuerpo ?></div>
    </li>
    <?php endforeach ?>
    <li class="paso paso--fin">
      <span class="paso__marca" aria-hidden="true">✓</span>
      <div class="paso__fin-caja"><p class="paso__fin"><?= e($resultado) ?></p></div>
    </li>
  </ol>
</div>
