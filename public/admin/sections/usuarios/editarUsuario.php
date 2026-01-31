<?php
require_once(__DIR__ . '/../../config.php');

$post_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($post_id <= 0) {
    header('Location: ' . $url . '/public/admin/panel.php');
    exit;
}

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$dal = new UsuarioDAL;

switch ($accion) {
    case 'Aplicar cambios':
        // Validar token CSRF
        if (!AuthService::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            die('Token de seguridad inválido. Recarga la página e intenta de nuevo.');
        }

        $id = (isset($_POST['id'])) ? $_POST['id'] : "";
        $nombre = (isset($_POST['nombre'])) ? $_POST['nombre'] : "";
        $apellido = (isset($_POST['apellido'])) ? $_POST['apellido'] : "";
        $correo = (isset($_POST['correo'])) ? $_POST['correo'] : "";
        $legajo = (isset($_POST['legajo'])) ? $_POST['legajo'] : "";
        $year = (isset($_POST['year'])) ? $_POST['year'] : 0;
        $division = (isset($_POST['division'])) ? $_POST['division'] : 0;
        $tipoCuenta = (isset($_POST['tipoCuenta'])) ? $_POST['tipoCuenta'] : 0;

        $usuario = new Usuario($nombre, $apellido, $correo, new TipoCuenta($tipoCuenta), $legajo, new Curso($year, $division), $id);

        $dal->updateUsuario($usuario);
        header('Location: listaUsuarios.php');
        break;
    case 'Cancelar':
        header('Location: listaUsuarios.php');
        break;
}

include('../../templates/header.php');
$usuario = $dal->getUsuario(intval($post_id));

if (!is_object($usuario)) {
    echo "El usuario no se encontró.";
?>

    <br> <a href="<?= $url . '/public/admin/panel.php' ?>">Volver</a>

<?php
    exit;
};

$cursoDAL = new CursoDAL();
$anios = $cursoDAL->getAniosArray();
$divisiones = $cursoDAL->getDivisionesArray();

?>

<main>
    <form method="post">
        <?= AuthService::csrfField() ?>
        <h1>Editar Usuario</h1>
        <div>Id <input readonly name="id" value="<?= $usuario->getId() ?>"></div>
        <div>Nombre <input required type="text" name="nombre" id="nombre" placeholder="Nombre" value="<?= $usuario->getNombre() ?>"></div>
        <div>Apellido <input required type="text" name="apellido" id="apellido" placeholder="Apellido" value="<?= $usuario->getApellido() ?>"></div>
        <div>Correo <input required type="text" name="correo" id="correo" placeholder="Correo" value="<?= $usuario->getCorreo() ?>"></div>
        <div>Contraseña <a href="#" style="color:#252525">Blanquear (aún no funciona)</a></div>
        <div>Tipo de cuenta: <input readonly name="tipoCuenta" value="<?= $usuario->getTipoCuenta()->getTipoCuenta() ?>"></div>



        <?php if ($usuario->getTipoCuenta()->getTipoCuenta() == "Estandar") {
        ?>
            <div>Legajo <input required type="text" name="legajo" id="legajo" placeholder="Legajo" value="<?= $usuario->getLegajo() ?>"></div>

            <div>Año <select name="year" id="year">
                    <option value="<?= $usuario->getCurso()->getAnio() ?>" selected><?= $usuario->getCurso()->getAnio() ?></option>

                    <?php foreach ($anios as $anio) :

                        if ($anio != $usuario->getCurso()->getAnio() && $anio != 0) {

                    ?>
                            <option value="<?= $anio ?>"><?= $anio ?></option>
                    <?php
                        }

                    endforeach;
                    ?>
                </select></div>

            <div>División <select name="division" id="division">
                    <option value="<?= $usuario->getCurso()->getDivision() ?>" selected><?= $usuario->getCurso()->getDivision() ?></option>

                    <?php foreach ($divisiones as $division) :

                        if ($division != $usuario->getCurso()->getDivision()) {

                    ?>
                            <option value="<?= $division ?>"><?= $division ?></option>
                    <?php
                        }

                    endforeach;
                    ?>
                </select></div>
        <?php
        } ?>

        <br>
        <div class="submit">
            <input type="submit" value="Aplicar cambios" name="accion">
            <input type="submit" value="Cancelar" name="accion" id="cancelar">
        </div>
    </form>
</main>

<style>
    header .right a {
        color: #fff;
    }

    .megamenu .container {
        width: auto !important;
    }

    h1 {
        /* font-family: 'Red Hat Display', sans-serif !important; */
        font-size: 30px !important;
    }

    header ul {
        margin: 0;
    }

    header nav>ul>li>a {
        color: white !important;
    }

    body {
        font-family: 'Poppins', sans-serif !important;
    }

    main {
        margin-top: 100px;
        color: #252525;
        min-height: calc(100vh - 90px);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    select,
    option {
        width: 100%;
        padding: 10px 10px;
        border-radius: 8px;
        cursor: pointer;
        margin: 10px 0;
        font-family: 'Poppins', sans-serif !important;
    }

    textarea {
        border-radius: 8px;
    }

    div.note-editor {
        /* border-radius: 8px; */
        margin: 10px 0;

    }

    form {
        width: 950px;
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
        font-size: 15px;
        width: 100%;
        margin: 10px 0;
    }

    form>div.submit {
        width: 100%;
        display: flex;
        flex-direction: row;
        justify-content: space-between;
    }

    input {
        margin: 10px 0;
        width: calc(100% - 24px);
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

    /*     .submit {
        margin: 20px 0;
    } */
</style>