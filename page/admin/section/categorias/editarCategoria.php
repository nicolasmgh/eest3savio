<?php

include('../../template/header.php');
require_once('/Apache24/htdocs/eest3savio/page/admin/section/require.php');

$post_id = $_GET['id'];
isset($post_id) ?: header('Location: ' . $url . '/admin/panel.php');

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$dal = new CategoriaDAL();

switch ($accion) {
    case 'Aplicar cambios':

        $id = (isset($_POST['id'])) ? $_POST['id'] : "";
        $categoria = (isset($_POST['categoria'])) ? $_POST['categoria'] : "";

        $categoria = new Categoria($id, $categoria);
        $dal->updateCategoria($categoria);
        header('Location: agregarCategoria.php');
        break;

    case 'Cancelar':
        header('Location: agregarCategoria.php');
        break;
}

$categoria = $dal->getCategoria(intval($post_id));

if (!is_object($categoria)) {
    echo "La categoría no se encontró.";
?>

    <br> <a href="<?= $url . '/admin/panel.php' ?>">Volver</a>

<?php
    exit;
};
?>

<h1>Editar categoría</h1>

<form method="post" enctype="multipart/form-data">
    <div>Id <input readonly name="id" value="<?= $categoria->getId() ?>"></div>
    <div>Categoria <input type="text" name="categoria" id="categoria" placeholder="Categoria" value="<?= $categoria->getCategoria() ?>"></div>

    <div>
        <input type="submit" value="Aplicar cambios" name="accion">
        <input type="submit" value="Cancelar" name="accion">
    </div>
</form>