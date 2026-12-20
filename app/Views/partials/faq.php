<?php
/**
 * Preguntas frecuentes desplegables. + gira a × al abrir.
 * @var list<array{pregunta:string, respuesta:string}> $preguntas
 * @var bool $amarillo  borde superior amarillo (sobre profundo)
 * @var bool $tarjeta  pregunta en tamaño de tarjeta (24)
 * @var bool $abrirPrimera  la primera arranca abierta
 */
$clases = 'faq' . (!empty($amarillo) ? ' faq--amarillo' : '') . (!empty($tarjeta) ? ' faq--tarjeta' : '');
?>
<div class="<?= $clases ?>">
  <?php foreach ($preguntas as $i => $f): ?>
  <details<?= $i === 0 && !empty($abrirPrimera) ? ' open' : '' ?>>
    <summary><?= e($f['pregunta']) ?><span aria-hidden="true">+</span></summary>
    <p><?= e($f['respuesta']) ?></p>
  </details>
  <?php endforeach ?>
</div>
