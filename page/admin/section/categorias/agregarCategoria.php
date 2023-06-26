<?php

include('../../template/header.php');
require_once('/Apache24/htdocs/eest3savio/page/admin/section/require.php');

$nombre = (isset($_POST['nombre'])) ? $_POST['nombre'] : "";
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

switch ($accion) {
    case 'agregar':
        $categoria = new Categoria(0, $nombre);

        $dal = new CategoriaDAL();
        $dal->insertCategoria($categoria);

        header('Location: agregarCategoria.php');
        break;

    case 'reiniciar':
        header('Location: agregarCategoria.php');
        break;
}
?>

<form method="post" enctype="multipart/form-data">
    <h2>agregar categoria</h2>

    <div>nombre <input type="text" name="nombre" id="nombre" placeholder="Nombre" required></div>

    <div>
        <input type="submit" value="agregar" name="accion" id="agregar">
        <a href="agregarCategoria.php">
            <input type="button" value="reiniciar" name="accion" id="reiniciar">
        </a>
    </div>
</form>

<?php
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$dal = new CategoriaDAL();

if ($accion == 'borrar') {
    $id = (isset($_POST['id'])) ? $_POST['id'] : "";

    $dal->eliminarCategoria($id);
    header('Location: agregarCategoria.php');
}

$categorias = $dal->getCategoriasArray();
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

                <form method="post">
                    <input type="hidden" name="id" value="<?php echo $categoria->getId() ?>">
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
