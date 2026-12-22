<?php
/**
 * Formulario de suscripción por correo (doble opt-in). Lo maneja js/suscripcion.js.
 * @var string $csrf
 * @var string $id  prefijo de ids
 * @var bool $apilado  input arriba y botón abajo (caja angosta)
 * @var string $boton  clases del botón
 * @var string $aviso  aviso de datos (por defecto "Usamos tu correo solo para esto.")
 */
$id ??= 'sus';
?>
<form class="suscribir<?= !empty($apilado) ? ' suscribir--apilado' : '' ?>" method="post" action="/suscripcion" novalidate data-suscripcion>
  <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
  <input type="hidden" name="noticias" value="1"><input type="hidden" name="eventos" value="1">
  <div class="fi-trampa" aria-hidden="true"><label for="<?= $id ?>-web">No completar</label><input id="<?= $id ?>-web" name="sitio_web" tabindex="-1" autocomplete="off"></div>
  <label class="visually-hidden" for="<?= $id ?>-email">Tu correo</label>
  <input id="<?= $id ?>-email" class="suscribir__input" type="email" name="email" placeholder="tu@correo" autocomplete="email" required>
  <button type="submit" class="bt <?= e($boton ?? 'bt--amarillo') ?>">Suscribirme</button>
  <p class="suscribir__msj" role="status" data-suscripcion-msj hidden></p>
  <?= \App\Core\View::partial('aviso-datos', ['texto' => $aviso ?? 'Usamos tu correo solo para esto.', 'clase' => 'suscribir__aviso']) ?>
</form>
