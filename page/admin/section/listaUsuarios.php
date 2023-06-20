<?php

// include('../template/header.php');

require_once('../../classes/DAL/UsuarioDAL.php');

$usuarioDAL = new UsuarioDAL();
$usuarios = $usuarioDAL->getUsuariosArray();
?>

<h1>Usuarios</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Correo</th>
        <th>Legajo</th>
        <th>Curso (id)</th>
        <th>Tipo de cuenta (id)</th>
        <th>Fecha de alta</th>
        <th>Acción</th>
    </tr>
    <?php foreach ($usuarios as $usuario) : ?>
        <tr>
            <td><?= $usuario->getId(); ?></td>
            <td><?= $usuario->getNombre(); ?></td>
            <td><?= $usuario->getApellido(); ?></td>
            <td><?= $usuario->getCorreo(); ?></td>
            <td><?= $usuario->getLegajo(); ?></td>
            <td><?= $usuario->getCurso()->getAnio() . "°" . $usuario->getCurso()->getDivision() . " ( " . $usuario->getCurso()->getId() . ")" ?></td>
            <td><?= $usuario->getTipoCuenta()->getTipoCuenta() . " (" . $usuario->getTipoCuenta()->getId() . ")" ?></td>
            <td><?= date_format($usuario->getFechaAlta(), "d/m/Y") ?></td>
            <td>btn</td>
        </tr>
    <?php endforeach; ?>
</table>
<?php
// include('templates/footer.php');
?>