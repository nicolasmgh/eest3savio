    <?php
include('../../template/header.php');
require_once('/Apache24/htdocs/eest3savio/page/admin/section/require.php');

$titulo = (isset($_POST['titulo'])) ? $_POST['titulo'] : "";
$fecha = (isset($_POST['fecha'])) ? $_POST['fecha'] : "";
$portada = (isset($_FILES['portada']['name'])) ? $_FILES['portada']['name'] : "";
$contenido = (isset($_POST['contenido'])) ? $_POST['contenido'] : "";

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

switch ($accion) {
    case 'agregar':
        $fechaObj = new DateTime();
        $nombreArchivo = $fechaObj->getTimestamp() . "_" . $portada;
        $tmpImagen = $_FILES['portada']['tmp_name'];
        move_uploaded_file($tmpImagen, "../../../img/eventos/" . $nombreArchivo);

        $evento = new Evento(0, $titulo, new DateTime($fecha), $nombreArchivo, $contenido, $idUsuario);

        $dal = new EventoDAL();
        $dal->insertEvento($evento);

        header('Location: agregarEvento.php');
        break;

    case 'reiniciar':
        header('Location: agregarEvento.php');
        break;
}

?>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<link href="../summernote/summernote-lite.min.css" rel="stylesheet">
<script src="../summernote/summernote-lite.min.js"></script>

<div class="left">
    <form method="post" enctype="multipart/form-data">
        <h2>agregar evento</h2>

        <div>id <input readonly type="number" name="id" id="id" value="<?php echo $id ?>"></div>
        <div>titulo <input type="text" name="titulo" id="" value="<?php echo $titulo ?>" required></div>
        <div>fecha <input type="date" name="fecha" id="" value="<?php echo $fechaForm ?>" <?php echo $accion != 'seleccionar' ? "required" : ""; ?> min="<?php echo $nuevaFecha ?>"></div>
        <div>portada <input type="file" name="portada" id="" value="<?php echo $portada ?>" <?php echo $accion != 'seleccionar' ? "required" : ""; ?>></div>
        <div>contenido <textarea readonly name="contenido" id="summernote" cols="30" rows="10" required><?php echo $contenido ?></textarea></div>


        <script>
            $('#summernote').summernote({
                placeholder: '',
                tabsize: 2,
                height: 500,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']],
                ],
            });
        </script>
        <br><br>

        <style>
            textarea {
                font-family: 'Courier New', Courier, monospace
            }
        </style>

        <div><input type="submit" value="agregar" name="accion" id="agregar">
            <a href="agregarEvento.php"><input type="button" value="reiniciar" name="accion" id="reiniciar"></a>
        </div>
    </form>
</div>