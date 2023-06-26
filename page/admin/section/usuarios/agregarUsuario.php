<?php

include('../../template/header.php');

require_once('/Apache24/htdocs/eest3savio/page/admin/section/require.php');

$nombre = (isset($_POST['nombre'])) ? $_POST['nombre'] : "";
$apellido = (isset($_POST['apellido'])) ? $_POST['apellido'] : "";
$correo = (isset($_POST['correo'])) ? $_POST['correo'] : "";
$password = (isset($_POST['password'])) ? $_POST['password'] : "";
$legajo = (isset($_POST['legajo'])) ? $_POST['legajo'] : "";
$year = (isset($_POST['year'])) ? $_POST['year'] : 0;
$division = (isset($_POST['division'])) ? $_POST['division'] : 0;
$tipoCuenta = (isset($_POST['tipoCuenta'])) ? $_POST['tipoCuenta'] : "";
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

?>

<?php

if ($accion == 'Agregar usuario') {

    $tipoCuenta = new TipoCuenta($tipoCuenta);
    $usuario = new Usuario($nombre, $apellido, $correo, $tipoCuenta);

    $usuario->setPassword($password);

    if ($tipoCuenta->getTipoCuenta() == 'Estandar') {
        $usuario->setLegajo($legajo);
    }

    $curso = new Curso($year, $division);
    $curso->setAnio($year);
    $curso->setDivision($division);

    $usuario->setCurso($curso);

    $dal = new UsuarioDAL();
    $dal->insertUsuario($usuario);

    header('Location: agregarUsuario.php');
}

$cursoDAL = new CursoDAL();
$anios = $cursoDAL->getAniosArray();
$divisiones = $cursoDAL->getDivisionesArray();

?>

<h1>Agregar Usuario</h1>

<form method="post" id="cliente">
    <div>Nombre <input required type="text" name="nombre" id="nombre" placeholder="Nombre"></div>
    <div>Apellido <input required type="text" name="apellido" id="apellido" placeholder="Apellido"></div>
    <div>Correo <input required type="text" name="correo" id="correo" placeholder="Correo"></div>
    <div>Contraseña <input required type="text" name="password" id="password" placeholder="Contraseña"></div>

    <div>Tipo de cuenta <select required name="tipoCuenta" id="tipoCuenta">
            <option value="Estandar">Estándar (alumno)</option>
            <option value="Administrador">Administrador</option>
            <option value="Mago">Mago</option>
        </select></div>

    <div>Legajo <input required type="text" name="legajo" id="legajo" placeholder="Legajo"></div>

    <div>Año <select required name="year" id="year">
            <option value="" disabled selected>Seleccione una opción</option>

            <?php foreach ($anios as $anio) : ?>
                <option value="<?= $anio ?>"><?= $anio ?></option>
            <?php endforeach; ?>
        </select></div>

    <div>División <select required name="division" id="division">
            <option value="" disabled selected>Seleccione una opción</option>

            <?php foreach ($divisiones as $division) : ?>
                <option value="<?= $division ?>"><?= $division ?></option>
            <?php

            endforeach;
            ?>
        </select></div>

    <div><input type="submit" value="Agregar usuario" name="accion"></div>
</form>

<style>
    form {
        display: flex;
        flex-direction: column;
        align-items: center;
    }
</style>

<script>
    const tipoCuenta = document.querySelector('#tipoCuenta');
    const form = document.querySelector('form');

    const opciones = [];

    document.addEventListener('DOMContentLoaded', () => {
        for (let i = 5; i < 9; i++) {
            opciones.push(form.children[i]);
        }
    })

    tipoCuenta.addEventListener('change', e => {
        if (e.target.value != 'Estandar') {

            if (form.children[7] != '') {
                opciones.forEach(opcion => {
                    form.appendChild(opcion)
                })
            }

            for (let i = 0; i < 4; i++) {
                form.children[5].remove();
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
