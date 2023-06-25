<?php

include('../../template/header.php');
require_once('/Apache24/htdocs/eest3savio/page/admin/section/require.php');

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$usuarioDAL = new UsuarioDAL();

switch ($accion) {
    case 'borrar':
        $id = (isset($_POST['id'])) ? $_POST['id'] : "";
        $usuarioDAL->eliminarUsuario($id);
        break;
    case 'Aplicar cambios':
        break;
}
if ($accion == 'borrar') {
}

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
            <td><?= $usuario->getLegajo() == NULL ? "No corresponde" : $usuario->getLegajo(); ?></td>
            <td>
                <?php

                echo $usuario->getCurso()->getAnio() != 0
                    ? $usuario->getCurso()->getAnio() . "°" . $usuario->getCurso()->getDivision() . " ( " . $usuario->getCurso()->getId() . ")"
                    : "No corresponde";

                ?>
            </td>
            <td><?= $usuario->getTipoCuenta()->getTipoCuenta() . " (" . $usuario->getTipoCuenta()->getId() . ")" ?></td>
            <td><?= date_format($usuario->getFechaAlta(), "d/m/Y") ?></td>
            <td>
                <form method="post" action="editarUsuario.php">
                    <input type="hidden" name="id" value="<?php echo $usuario->getId() ?>">
                    <a href="editarUsuario.php?id=<?= $usuario->getId() ?>">Editar usuario</a>
                </form>

                <form method="post">
                    <input type="hidden" name="id" value="<?php echo $usuario->getId() ?>">
                    <input type="submit" name="accion" value="borrar">
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<style>
    table {
        border: 1px solid #000;
        border-collapse: collapse;
    }

    table tr td:last-child {
        display: flex;
    }

    td,
    th {
        padding: 5px 10px;
        border: 1px solid #000;
    }

    td form {
        margin: 5px;
    }
</style>

<?php
// include('templates/footer.php');
?>