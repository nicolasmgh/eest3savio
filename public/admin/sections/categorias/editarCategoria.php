<?php
require_once(__DIR__ . '/../../config.php');

$post_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($post_id <= 0) {
    header('Location: ' . $url . '/public/admin/panel.php');
    exit;
}

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$dal = new CategoriaDAL();

switch ($accion) {
    case 'Aplicar cambios':
        // Validar token CSRF
        if (!AuthService::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            die('Token de seguridad inválido. Recarga la página e intenta de nuevo.');
        }

        $id = (isset($_POST['id'])) ? $_POST['id'] : "";
        $categoria = (isset($_POST['categoria'])) ? $_POST['categoria'] : "";

        $categoria = new Categoria($id, $categoria);
        $dal->updateCategoria($categoria);
        header('Location: listaCategorias.php');
        break;

    case 'Cancelar':
        header('Location: listaCategorias.php');
        break;
}

include('../../templates/header.php');

$categoria = $dal->getCategoria(intval($post_id));

if (!is_object($categoria)) {
    echo "La categoría no se encontró.";
?>

    <br> <a href="<?= $url . '/public/admin/panel.php' ?>">Volver</a>

<?php
    exit;
};
?>

<main>
    <form method="post" enctype="multipart/form-data">
        <?= AuthService::csrfField() ?>
        <h1>Editar categoría</h1>
        <div>Id <input readonly name="id" value="<?= $categoria->getId() ?>"></div>
        <div>Categoria <input type="text" name="categoria" id="categoria" placeholder="Categoria" value="<?= $categoria->getCategoria() ?>"></div>

        <div class="submit">
            <input type="submit" value="Aplicar cambios" name="accion">
            <input type="submit" value="Cancelar" name="accion" id="cancelar">
        </div>
    </form>
</main>


<style>
    h1 {
        font-size: 30px;
        font-weight: 500;
        margin: 20px 0 40px 0;
    }

    header nav>ul>li>a {
        color: white !important;
    }

    main {
        margin-top: 90px;
        color: #252525;
        /* min-height: calc(100vh - 90px); */
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    form {
        padding: 20px 40px;
        border-radius: 10px;
        box-shadow: 0 4px 10px #00000080;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    form>div {
        display: flex;
        flex-direction: column;
        font-size: 15px
    }

    form>div.submit {
        width: 100%;
        display: flex;
        flex-direction: row;
        justify-content: space-between;
    }

    input {
        margin: 10px 0;
        width: 450px;
        padding: 10px 10px;
        border: 2px solid #f2f2f2;
        border-radius: 8px;
        /* height: ; */
        font-family: 'Poppins', sans-serif !important;
        transition: .3s all;
        outline: none;
    }

    input:focus-visible {
        border: 2px solid black;
    }

    ::placeholder {
        color: #a1a1a1;
    }

    input[type="submit"] {
        width: 190px;
    }

    input[type="submit"] {
        border: none;
        background-color: #252525;
        color: white;
        cursor: pointer;
        transition: .3s all;
    }

    input[type="submit"]:hover {
        background-color: #000;
        transition: .3s all;
    }

    #cancelar {
        border: none;
        background-color: #FD3519;
        color: white;
        cursor: pointer;
        transition: .3s all;
        width: 90px;
    }

    #cancelar:hover {
        background-color: red;
        transition: .3s all;
    }

    .submit {
        margin: 20px 0;
    }
</style>