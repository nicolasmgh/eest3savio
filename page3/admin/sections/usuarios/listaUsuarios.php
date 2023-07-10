<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/eest3savio/page3/app/config/require.php");

$url = "//" . $_SERVER['HTTP_HOST'] . "/eest3savio/page3";
require_once("../../../admin/components/session.php");

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$usuarioDAL = new UsuarioDAL();

switch ($accion) {
    case 'Borrar':
        $id = (isset($_POST['id'])) ? $_POST['id'] : "";
        $usuarioDAL->eliminarUsuario($id);
        break;
    case 'Aplicar cambios':
        break;
}
if ($accion == 'borrar') {
}

include('../../templates/header.php');
$usuarios = $usuarioDAL->getUsuariosArray();

?>

<main>
    <h1>Usuarios</h1>
    <table id="table" class="cell-border">
        <thead>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Correo</th>
            <th>Legajo</th>
            <th>Curso (id)</th>
            <th>Tipo de cuenta (id)</th>
            <th>Fecha de alta</th>
            <th>Acción</th>
        </thead>
        <?php foreach ($usuarios as $usuario) : ?>
            <tr>
                <td><?= $usuario->getId(); ?></td>
                <td><?= $usuario->getNombre(); ?></td>
                <td><?= $usuario->getApellido(); ?></td>
                <td class="contenido"><?= $usuario->getCorreo(); ?></td>
                <td><?= $usuario->getLegajo() == NULL ? "No corresponde" : $usuario->getLegajo(); ?></td>
                <td>
                    <?php

                    echo $usuario->getCurso()->getAnio() != 0
                        ? $usuario->getCurso()->getAnio() . "°" . $usuario->getCurso()->getDivision() . " (" . $usuario->getCurso()->getId() . ")"
                        : "No corresponde";

                    ?>
                </td>
                <td><?= $usuario->getTipoCuenta()->getTipoCuenta() . " (" . $usuario->getTipoCuenta()->getId() . ")" ?></td>
                <td><?= date_format($usuario->getFechaAlta(), "d/m/Y") ?></td>
                <td>
                    <form method="post" action="editarUsuario.php">
                        <input type="hidden" name="id" value="<?= $usuario->getId() ?>">
                        <a href="editarUsuario.php?id=<?= $usuario->getId() ?>">Editar usuario</a>
                    </form>

                    <form method="post">
                        <input type="hidden" name="id" value="<?= $usuario->getId() ?>">
                        <input type="submit" name="accion" value="Borrar">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</main>



<style>
    th:nth-child(6) {
        min-width: 90px;
    }

    th:nth-child(7) {
        min-width: 70px;
    }

    table {
        font-size: 13px
    }

    .contenido::-webkit-scrollbar {
        width: 7px;
        height: 7px;
    }

    /* Track */
    .contenido::-webkit-scrollbar-track {
        border-radius: 4px;
    }

    /* Handle */
    .contenido::-webkit-scrollbar-thumb {
        background: #25252566;
        border-radius: 4px;
    }

    td {
        max-height: 400px;
        max-width: 200px;
    }

    td.contenido {
        overflow: scroll;
    }

    .td form {
        margin: 0px;
    }

    figure {
        margin: 0 !important;
    }

    table img {
        height: 100px !important;
        width: 100px !important;
        object-fit: cover;
        object-position: center;
    }

    main {
        margin-top: 90px;
    }

    body {
        width: 100%;
        max-width: 950px;
        margin: auto !important;
    }

    body,
    main a {
        color: #252525;
    }
</style>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">

<script>
    let table = new DataTable('#table');
</script>

<?php
// include('templates/footer.php');
?>