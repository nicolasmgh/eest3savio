<?php
require_once(__DIR__ . '/../../config.php');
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

<main>
    <h1>Categorias</h1>

    <table id="table" class="cell-border">
        <thead>
            <th>ID</th>
            <th>Categoria</th>
            <th>Acción</th>
        </thead>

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

</main>

<style>
    main {
        margin: 90px 0;
    }

    body {
        width: 100%;
        max-width: 950px;
        margin: auto;
    }

    body,
    main a {
        color: #252525;
    }

    table {
        /* border: 1px solid #000; */
        border-collapse: collapse;
    }

    table tr td:last-child {
        display: flex;
    }

    td,
    th {
        padding: 5px 10px;

    }

    td form {
        margin: 5px;
    }
</style>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">

<script>
    let table = new DataTable('#table');
</script>