<?php
/**
 * "Revisá tu correo": lo que queda en el lugar del formulario de suscripción después de enviar
 * (diseño "Suscripcion-Avisos"). Empieza oculto; lo muestra js/suscripcion.js.
 * @var ?string $titulo  título h3 propio (cuando el bloque no tiene un título que cambie)
 * @var ?string $clase   clase extra del contenedor
 */
?>
<div class="sus-revisa<?= !empty($clase) ? ' ' . e($clase) : '' ?>" data-sus-despues hidden tabindex="-1">
  <?php if (!empty($titulo)): ?><h3 class="d sus-revisa__titulo"><?= e($titulo) ?></h3><?php endif ?>
  <p class="sus-revisa__texto">Te mandamos un enlace a <strong data-sus-correo></strong>. Abrilo para confirmar la suscripción.</p>
  <p class="sus-revisa__ayuda">¿No te llegó? Fijate en el correo no deseado o <button type="button" class="link" data-sus-otro>probá con otro correo</button>.</p>
</div>
