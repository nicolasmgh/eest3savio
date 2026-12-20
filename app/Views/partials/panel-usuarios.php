<?php
/**
 * Pestañas de Usuarios: Alumnos / Administradores.
 * @var string $actual  alumnos | usuarios
 */
?>
<nav class="pn-pildoras us-pestanas" aria-label="Tipo de usuario">
  <a href="/admin/alumnos" class="bt bt--chico bt--borde"<?= $actual === 'alumnos' ? ' aria-current="page"' : '' ?>>Alumnos</a>
  <a href="/admin/usuarios" class="bt bt--chico bt--borde"<?= $actual === 'usuarios' ? ' aria-current="page"' : '' ?>>Administradores</a>
</nav>
