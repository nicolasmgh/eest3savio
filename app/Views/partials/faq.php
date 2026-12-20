<?php
/**
 * Preguntas frecuentes desplegables. + gira a × al abrir.
 * @var list<array{pregunta:string, respuesta:string}> $preguntas
 * @var bool $amarillo  borde superior amarillo (sobre profundo)
 */
?>
<div class="faq<?= !empty($amarillo) ? ' faq--amarillo' : '' ?>">
  <?php foreach ($preguntas as $f): ?>
  <details>
    <summary><?= e($f['pregunta']) ?><span aria-hidden="true">+</span></summary>
    <p><?= e($f['respuesta']) ?></p>
  </details>
  <?php endforeach ?>
</div>
