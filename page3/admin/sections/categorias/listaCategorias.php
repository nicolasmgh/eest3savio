<?php
include('../../templates/header.php');

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$dal = new CategoriaDAL();
$categorias = $dal->getCategoriasArray();

/* if ($accion == 'borrar') {
    $id = (isset($_POST['id'])) ? $_POST['id'] : "";

    $dal->eliminarCategoria($id);
    header('Location: agregarCategoria.php');
} */
?>

<h1>Categorias</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Categoria</th>
        <th>Acción</th>
    </tr>
    <?php foreach ($categorias as $categoria) : ?>
        <tr>
            <td><?= $categoria->getId(); ?></td>
            <td><?= $categoria->getCategoria(); ?></td>
            <td>
                <form method="post" action="editarCategoria.php">
                    <a href="editarCategoria.php?id=<?= $categoria->getId() ?>">Editar categoria</a>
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