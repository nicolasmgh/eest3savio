<!-- <script type="text/javascript" src="main.js"></script> -->

<?php

include('../template/header.php');
require('../config/fechaEspanol.php');

date_default_timezone_set('America/Argentina/Buenos_Aires');

// fecha
date_default_timezone_set('America/Argentina/Buenos_Aires');
$fecha = new DateTime();
$nuevaFecha = $fecha->format('Y-m-d');

// recuperando datos
$id = (isset($_POST['id'])) ? $_POST['id'] : "";
$fechaForm = (isset($_POST['fecha'])) ? $_POST['fecha'] : "";
$titulo = (isset($_POST['titulo'])) ? $_POST['titulo'] : "";
$portada = (isset($_FILES['portada']['name'])) ? $_FILES['portada']['name'] : "";
$contenido = (isset($_POST['contenido'])) ? $_POST['contenido'] : "";
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

include("../config/db.php");

// validando datos
switch ($accion) {
    case 'agregar':

        if ($fechaForm && $titulo && $portada && $contenido && $accion) {
            $sentencia = $conexion->prepare("INSERT INTO eventos(titulo, fecha, portada, contenido) VALUES (:titulo, :fecha, :portada, :contenido)");
            $sentencia->bindParam(':titulo', $titulo);
            $sentencia->bindParam(':fecha', $fechaForm);

            $fechaObj = new DateTime();
            $nombreArchivo = $fechaObj->getTimestamp() . "_" . $portada;

            $tmpImagen = $_FILES['portada']['tmp_name'];

            move_uploaded_file($tmpImagen, "../../img/eventos/" . $nombreArchivo);

            $sentencia->bindParam(':portada', $nombreArchivo);
            $sentencia->bindParam(':contenido', $contenido);
            $sentencia->execute();

            header('Location: eventos.php');
        }

        break;

    case 'modificar':
        $sentencia = $conexion->prepare("UPDATE eventos SET titulo=:titulo, fecha=:fecha, contenido=:contenido  WHERE id = :id");
        $sentencia->bindParam(":id", $id);
        $sentencia->bindParam(":titulo", $titulo);
        $sentencia->bindParam(':fecha', $fechaForm);
        $sentencia->bindParam(':contenido', $contenido);
        $sentencia->execute();

        if ($portada != "") {

            $fecha = new DateTime();
            $nombreArchivo = $fecha->getTimestamp() . "_" . $portada;

            $tmpImagen = $_FILES['portada']['tmp_name'];

            move_uploaded_file($tmpImagen, "../../img/eventos/" . $nombreArchivo);

            $sentencia = $conexion->prepare("SELECT portada FROM eventos WHERE id = :id");
            $sentencia->bindParam(":id", $id);
            $sentencia->execute();

            $evento = $sentencia->fetch(PDO::FETCH_LAZY);

            unlink("../../img/eventos/" . $evento['portada']);

            $sentencia = $conexion->prepare("UPDATE eventos SET portada=:portada  WHERE id = :id");
            $sentencia->bindParam(":id", $id);
            $sentencia->bindParam(":portada", $nombreArchivo);
            $sentencia->execute();
        }

        header('Location: eventos.php');

        break;
    case 'cancelar':
        header('Location: eventos.php');
        break;

    case 'seleccionar':
        $sentencia = $conexion->prepare("SELECT * FROM eventos WHERE id = :id");
        $sentencia->bindParam(":id", $id);
        $sentencia->execute();

        $evento = $sentencia->fetch(PDO::FETCH_LAZY);

        $titulo = $evento['titulo'];
        $fechaForm = $evento['fecha'];
        $portada = $evento['portada'];
        $contenido = $evento['contenido'];

        break;

    case 'borrar':
        $sentencia = $conexion->prepare("SELECT portada FROM eventos WHERE id = :id");
        $sentencia->bindParam(":id", $id);
        $sentencia->execute();

        $evento = $sentencia->fetch(PDO::FETCH_LAZY);

        unlink("../../img/eventos/" . $evento['portada']);


        $sentencia = $conexion->prepare("DELETE FROM eventos WHERE id = :id");
        $sentencia->bindParam(":id", $id);
        $sentencia->execute();

        $listaEventos = $sentencia->fetchAll(PDO::FETCH_ASSOC);
        header('Location: eventos.php');

        break;
}

$sentencia = $conexion->prepare("SELECT * FROM eventos");
$sentencia->execute();

$listaEventos = $sentencia->fetchAll(PDO::FETCH_ASSOC);

?>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<link href="./summernote/summernote-lite.min.css" rel="stylesheet">
<script src="./summernote/summernote-lite.min.js"></script>

<div class="left">
    <form method="post" enctype="multipart/form-data">
        <h2>agregar evento</h2>

        id <input readonly type="number" name="id" id="id" value="<?php echo $id ?>"><br><br>
        titulo <input type="text" name="titulo" id="" value="<?php echo $titulo ?>" required><br><br>
        fecha <input type="date" name="fecha" id="" value="<?php echo $fechaForm ?>" <?php echo $accion != 'seleccionar' ? "required" : ""; ?> min="<?php echo $nuevaFecha ?>"><br><br>
        portada <input type="file" name="portada" id="" value="<?php echo $portada ?>" <?php echo $accion != 'seleccionar' ? "required" : ""; ?>><br><br>
        contenido <textarea readonly name="contenido" id="summernote" cols="30" rows="10" required><?php echo $contenido ?></textarea>


        <script>
            $('#summernote').summernote({
                placeholder: 'Hello stand alone ui',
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
        <br><br>
        <div id="inputs"></div>
        <input type="button" value="agregar subtitulo" id="agregarSubtitulo">
        <input type="button" value="agregar párrafo" id="agregarParrafo">
        <br><br>

        <input type="text" name="" id="pepe">

        <input type="submit" value="agregar" name="accion" id="agregar" <?php echo $accion == 'seleccionar' ? "disabled" : ""; ?>>
        <input type="submit" value="modificar" name="accion" id="modificar" <?php echo $accion != 'seleccionar' ? "disabled" : ""; ?>>
        <input type="submit" value="cancelar" name="accion" id="cancelar">
    </form>
</div>
<div class="right">
    <h2>gestionar eventos existentes</h2>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>titulo</th>
                <th>fecha</th>
                <th>portada</th>
                <th>contenido</th>
                <th>acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listaEventos as $evento) { ?>
                <tr>
                    <td><?php echo $evento['id']; ?></td>
                    <td><?php echo $evento['titulo']; ?></td>
                    <td><?php echo $evento['fecha']; ?></td>
                    <td>
                        <img src="../../img/eventos/<?php echo $evento['portada'] ?>" alt="" height="150">

                    </td>
                    <td><?php echo $evento['contenido']; ?></td>

                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?php echo $evento['id'] ?>">
                            <input type="submit" name="accion" value="seleccionar"> <input type="submit" name="accion" value="borrar">
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<!-- <script>
    emailjs.init('WuGhMPQL0EHIkXqlC')
    const btn = document.querySelector("#agregarNoticia");


    document.querySelector("form").addEventListener("submit", function(event) {
        debugger;
        event.preventDefault();
        btn.value = "Sending...";

        const serviceID = "default_service";
        const templateID = "template_dan6j9o";

        emailjs.sendForm(serviceID, templateID, this).then(
            () => {

                console.log(this)
                // alert("miguel" + this);
                // btn.value = "Send Email";
                // alert("Sent!");

                // window.location.href = "noticias.php";

            },
            (err) => {
                btn.value = "Send Email";
                alert(JSON.stringify(err));
            }
        );
    });

    function pepe(img) {
        const src = document.querySelector('#src');
        return "../../img/noticias/" + img;
    }
</script> -->