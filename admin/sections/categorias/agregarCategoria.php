<?php
require_once(__DIR__ . '/../../config.php');

$nombre = (isset($_POST['nombre'])) ? $_POST['nombre'] : "";
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

switch ($accion) {
    case 'Agregar':
        // Validar token CSRF
        if (!AuthService::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            die('Token de seguridad inválido. Recarga la página e intenta de nuevo.');
        }
        
        $categoria = new Categoria(0, $nombre);

        $dal = new CategoriaDAL();
        $dal->insertCategoria($categoria);

        header('Location: agregarCategoria.php');
        break;

    case 'Reiniciar':
        header('Location: agregarCategoria.php');
        break;
}

include('../../templates/header.php');

?>

<main>
    <form method="post" enctype="multipart/form-data">
        <?= AuthService::csrfField() ?>
        <h1>Agregar categoría</h1>

        <div>Nombre<input type="text" name="nombre" id="nombre" placeholder="Nombre" required></div>

        <div class="submit">
            <input type="submit" value="Agregar" name="accion" id="agregar">
            <input type="reset" value="Reiniciar" name="accion" id="reiniciar">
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

    input[type="reset"] {
        border: none;
        background-color: #FD3519;
        color: white;
        cursor: pointer;
        transition: .3s all;
        width: 90px;
    }

    input[type="reset"]:hover {
        background-color: red;
        transition: .3s all;
    }

    .submit {
        margin: 20px 0;
    }
</style>

<?php
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";
