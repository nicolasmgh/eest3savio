<?php

include('../../template/header.php');
require_once('/Apache24/htdocs/eest3savio/page/admin/section/require.php');

$post_id = $_GET['id'];
isset($post_id) ?: header('Location: ' . $url . '/admin/panel.php');

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$dal = new EventoDAL();

switch ($accion) {
    case 'Aplicar cambios':

        $id = (isset($_POST['id'])) ? $_POST['id'] : "";
        $titulo = (isset($_POST['titulo'])) ? $_POST['titulo'] : "";
        $fecha = (isset($_POST['fecha'])) ? $_POST['fecha'] : "";
        $portada = (isset($_FILES['portada']['name'])) ? $_FILES['portada']['name'] : "";
        $contenido = (isset($_POST['contenido'])) ? $_POST['contenido'] : "";

        $nombreArchivo = $portada;

        if ($portada != "") {
            $fechaObj = new DateTime();
            $nombreArchivo = $fechaObj->getTimestamp() . "_" . $portada;

            $tmpImagen = $_FILES['portada']['tmp_name'];

            move_uploaded_file($tmpImagen, "../../../img/eventos/" . $nombreArchivo);

            $evento = $dal->getEvento(intval($post_id));
            unlink("../../../img/eventos/" . $evento->getPortada());
        }

        $eventoObj = new Evento($post_id, $titulo, new DateTime($fecha), $nombreArchivo, $contenido);
        $dal->updateEvento($eventoObj);
        header('Location: listaEventos.php');
        break;

    case 'Cancelar':
        header('Location: listaEventos.php');
        break;
}

$evento = $dal->getEvento(intval($post_id));

if (!is_object($evento)) {
    echo "El evento no se encontró.";
?>

    <br> <a href="<?= $url . '/admin/panel.php' ?>">Volver</a>

<?php
    exit;
};

?>

<h1>Editar evento</h1>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<link href="../summernote/summernote-lite.min.css" rel="stylesheet">
<script src="../summernote/summernote-lite.min.js"></script>

<form method="post" enctype="multipart/form-data">
    <div>Id <input readonly name="id" value="<?= $evento->getId() ?>"></div>
    <div>Titulo <input type="text" name="titulo" id="titulo" placeholder="Titulo" value="<?= $evento->getTitulo() ?>"></div>
    <div>Fecha <input type="date" name="fecha" id="fecha" value="<?= date_format($evento->getFecha(), 'Y-m-d'); ?>"></div>
    <div>Portada <input type="file" name="portada" id="portada" value="<?= $evento->getPortada() ?>"></div>

    <div> Contenido <textarea readonly name="contenido" id="summernote" cols="30" rows="10" required><?= $evento->getContenido() ?></textarea></div>


    <script>
        $('#summernote').summernote({
            placeholder: '',
            tabsize: 2,
            height: 120,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    </script>

    <div><input type="submit" value="Aplicar cambios" name="accion"><input type="submit" value="Cancelar" name="accion"></div>
</form>