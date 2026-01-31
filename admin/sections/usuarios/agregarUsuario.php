<?php
require_once(__DIR__ . '/../../config.php');

$nombre = (isset($_POST['nombre'])) ? $_POST['nombre'] : "";
$apellido = (isset($_POST['apellido'])) ? $_POST['apellido'] : "";
$correo = (isset($_POST['correo'])) ? $_POST['correo'] : "";
$password = (isset($_POST['password'])) ? $_POST['password'] : "";
$legajo = (isset($_POST['legajo'])) ? $_POST['legajo'] : "";
$year = (isset($_POST['year'])) ? $_POST['year'] : 0;
$division = (isset($_POST['division'])) ? $_POST['division'] : 0;
$tipoCuenta = (isset($_POST['tipoCuenta'])) ? $_POST['tipoCuenta'] : "";
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

if ($accion == 'Agregar usuario') {
    // Validar token CSRF
    if (!AuthService::validateCsrfToken($_POST['csrf_token'] ?? null)) {
        die('Token de seguridad inválido. Recarga la página e intenta de nuevo.');
    }

    $tipoCuenta = new TipoCuenta($tipoCuenta);
    $usuario = new Usuario($nombre, $apellido, $correo, $tipoCuenta);

    $usuario->setPassword($password);

    if ($tipoCuenta->getTipoCuenta() == 'Estandar') {
        $usuario->setLegajo($legajo);
    } else {
        $year = 0;
        $division = 0;
    }

    $curso = new Curso($year, $division);

    $usuario->setCurso($curso);
    print_r($usuario);

    $dal = new UsuarioDAL();
    $dal->insertUsuario($usuario);

    header('Location: agregarUsuario.php');
}

include('../../templates/header.php');
$cursoDAL = new CursoDAL();
$anios = $cursoDAL->getAniosArray();
$divisiones = $cursoDAL->getDivisionesArray();

?>

<main>

    <form method="post" id="cliente">
        <?= AuthService::csrfField() ?>
        <h1>Agregar Usuario</h1>
        <div>Nombre <input required type="text" name="nombre" id="nombre" placeholder="Nombre"></div>
        <div>Apellido <input required type="text" name="apellido" id="apellido" placeholder="Apellido"></div>
        <div>Correo <input required type="email" name="correo" id="correo" placeholder="Correo"></div>
        <div>Contraseña <input required type="password" name="password" id="password" placeholder="Contraseña"></div>

        <div>Tipo de cuenta <select required name="tipoCuenta" id="tipoCuenta">
                <option value="Estandar">Estándar (alumno)</option>
                <option value="Administrador">Administrador</option>
                <option value="Mago">Mago</option>
            </select></div>

        <div>Legajo <input required type="text" name="legajo" id="legajo" placeholder="Legajo"></div>

        <div>Año <select required name="year" id="year">
                <option value="" disabled selected>Seleccione una opción</option>

                <?php foreach ($anios as $anio) : ?>
                    <?php if ($anio != 0) { ?>
                        <option value="<?= $anio ?>"><?= $anio ?></option>
                    <?php } ?>
                <?php endforeach; ?>
            </select></div>

        <div>División <select required name="division" id="division">
                <option value="" disabled selected>Seleccione una opción</option>

                <?php foreach ($divisiones as $division) : ?>
                    <?php if ($division != 0) { ?>

                        <option value="<?= $division ?>"><?= $division ?></option>
                    <?php } ?>
                <?php

                endforeach;
                ?>
            </select></div>

        <div class="submit">
            <input type="submit" value="Agregar usuario" name="accion">
            <input type="reset" value="Reiniciar" name="accion">
        </div>
    </form>
</main>

<style>
    h1 {
        /* font-family: 'Red Hat Display', sans-serif !important; */
        font-size: 30px !important;
        font-weight: 500;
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

    /*     .submit {
        margin: 20px 0;
    } */
</style>

<script>
    const tipoCuenta = document.querySelector('#tipoCuenta');
    const form = document.querySelector('form');

    const opciones = [];

    document.addEventListener('DOMContentLoaded', () => {
        for (let i = 6; i < 10; i++) {
            opciones.push(form.children[i]);
        }
    })

    tipoCuenta.addEventListener('change', e => {
        if (e.target.value != 'Estandar') {

            opciones.forEach(opcion => {
                form.appendChild(opcion)
            })


            for (let i = 0; i < 4; i++) {
                form.children[6].remove();
            }

            form.appendChild(opciones[3]);

        } else {
            opciones.forEach(opcion => {
                form.appendChild(opcion)
            })
        }
    })
</script>

<?php 
// include('templates/footer.php');
