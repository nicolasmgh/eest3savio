<?php
/**
 * Aviso corto de datos personales antes de enviar un formulario (art. 6, Ley 25.326),
 * siempre con el mismo enlace a /privacidad.
 * @var string $texto
 * @var string $clase  aviso-datos--oscuro (sobre fondo azul), aviso-datos--linea (con filete arriba)
 * @var bool $enlace  false = sin "Qué hacemos con tus datos"
 * @var string $atributos  atributos extra (ej. data-sus-antes)
 */
?>
<p class="aviso-datos<?= !empty($clase) ? ' ' . e($clase) : '' ?>"<?= !empty($atributos) ? ' ' . $atributos : '' ?>><?= e($texto) ?><?php if ($enlace ?? true): ?> <a class="aviso-datos__enlace" href="/privacidad">Qué hacemos con tus datos</a><?php endif ?></p>
