<?php
/** Etiqueta de una noticia: "Importante" en rojo, o su categoría. @var array $n */
$estilos = ['especialidades' => ' tag--amarillo', 'institucional' => ' tag--navy'];
?>
<?php if (!empty($n['importante'])): ?><span class="tag tag--importante">Importante</span><?php else: ?><span class="tag<?= $estilos[$n['categoria_slug']] ?? '' ?>"><?= e($n['categoria']) ?></span><?php endif;
