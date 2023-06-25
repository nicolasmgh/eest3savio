<?php

include('../../template/header.php');
require_once('/Apache24/htdocs/eest3savio/page/admin/section/require.php');

$post_id = $_GET['id'];
isset($post_id) ?: header('Location: ' . $url . '/admin/panel.php');

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$dal = new UsuarioDAL;

switch ($accion) {
    case 'Aplicar cambios':

        $id = (isset($_POST['id'])) ? $_POST['id'] : "";
        $nombre = (isset($_POST['nombre'])) ? $_POST['nombre'] : "";
        $apellido = (isset($_POST['apellido'])) ? $_POST['apellido'] : "";
        $correo = (isset($_POST['correo'])) ? $_POST['correo'] : "";
        $legajo = (isset($_POST['legajo'])) ? $_POST['legajo'] : "";
        $year = (isset($_POST['year'])) ? $_POST['year'] : 0;
        $division = (isset($_POST['division'])) ? $_POST['division'] : 0;
        $tipoCuenta = (isset($_POST['tipoCuenta'])) ? $_POST['tipoCuenta'] : 0;

        $usuario = new Usuario($nombre, $apellido, $correo, new TipoCuenta($tipoCuenta), $legajo, new Curso($year, $division), $id);

        echo $dal->updateUsuario($usuario);
        header('Location: listaUsuarios.php');
        break;

    case 'Cancelar':
        header('Location: listaUsuarios.php');
        break;
}

$usuario = $dal->getUsuario(intval($post_id));

if (!is_object($usuario)) {
    echo "El usuario no se encontró.";
?>

    <br> <a href="<?= $url . '/admin/panel.php' ?>">Volver</a>

<?php
    exit;
};

?>

<h1>Editar Usuario</h1>

<form method="post">
    <div>Id <input readonly name="id" value="<?= $usuario->getId() ?>"></div>
    <div>Nombre <input required type="text" name="nombre" id="nombre" placeholder="Nombre" value="<?= $usuario->getNombre() ?>"></div>
    <div>Apellido <input required type="text" name="apellido" id="apellido" placeholder="Apellido" value="<?= $usuario->getApellido() ?>"></div>
    <div>Correo <input required type="text" name="correo" id="correo" placeholder="Correo" value="<?= $usuario->getCorreo() ?>"></div>
    <div>Contraseña <a href="#">Blanquear</a></div>
    <div>Tipo de cuenta: <input readonly name="tipoCuenta" value="<?= $usuario->getTipoCuenta()->getTipoCuenta() ?>"></div>



    <?php if ($usuario->getTipoCuenta()->getTipoCuenta() == "Estandar") {
    ?>
        <div>Legajo <input required type="text" name="legajo" id="legajo" placeholder="Legajo" value="<?= $usuario->getLegajo() ?>"></div>
        <div>Año <input required type="text" name="year" id="year" placeholder="Año" value="<?= $usuario->getCurso()->getAnio() ?>"></div>
        <div>División <input required type="text" name="division" id="division" placeholder="División" value="<?= $usuario->getCurso()->getDivision() ?>"></div>
    <?php
    } ?>

    <br>
    <div><input type="submit" value="Aplicar cambios" name="accion"></div>
    <div><input type="submit" value="Cancelar" name="accion"></div>
</form>