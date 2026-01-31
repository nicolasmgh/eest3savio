<?php
require_once(__DIR__ . '/../../config.php');
include('../../templates/header.php');

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$dal = new CategoriaDAL();
$categorias = $dal->getCategoriasArray();
?>

<main id="main-content" role="main">
    <h1>Categorías</h1>

    <table id="table" class="cell-border" aria-label="Lista de categorías de noticias">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Categoría</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($categorias as $categoria) : ?>
            <tr>
                <td><?= $categoria->getId(); ?></td>
                <td><?= htmlspecialchars($categoria->getCategoria()); ?></td>
                <td class="acciones">
                    <a href="editarCategoria.php?id=<?= $categoria->getId() ?>" 
                       class="btn-editar"
                       aria-label="Editar categoría: <?= htmlspecialchars($categoria->getCategoria()) ?>">
                        Editar
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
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

    .acciones {
        display: flex;
        gap: 5px;
    }

    .btn-editar {
        padding: 5px 10px;
        border-radius: 4px;
        text-decoration: none;
        text-align: center;
        font-size: 12px;
        cursor: pointer;
        border: none;
        font-family: 'Poppins', sans-serif;
        background-color: #3c4073;
        color: white !important;
    }

    .btn-editar:hover {
        opacity: 0.9;
    }

    .btn-editar:focus-visible {
        outline: 2px solid #252525;
        outline-offset: 2px;
    }
</style>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">

<script>
    let table = new DataTable('#table');
</script>