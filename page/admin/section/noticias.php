<!-- <script type="text/javascript" src="main.js"></script> -->

<?php

include('../template/header.php');
include("../config/db.php");
require('../config/fechaEspanol.php');

// fecha
date_default_timezone_set('America/Argentina/Buenos_Aires');
$fecha = new DateTime();
$nuevaFecha = $fecha->format('Y-m-d');
$hora = $fecha->format('H:i:s');

// recuperando datos
$id = (isset($_POST['id'])) ? $_POST['id'] : "";
$titulo = (isset($_POST['titulo'])) ? $_POST['titulo'] : "";
$categoria = (isset($_POST['categoria'])) ? $_POST['categoria'] : "";

$portada = (isset($_FILES['portada']['name'])) ? $_FILES['portada']['name'] : "";
$contenido = (isset($_POST['contenido'])) ? $_POST['contenido'] : "";
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";
$autor = $_SESSION['correo'];

$sentencia = $conexion->prepare("SELECT id FROM usuarios WHERE correo=:correo");
$sentencia->bindParam(':correo', $autor);
$sentencia->execute();

$autor = $sentencia->fetchAll(PDO::FETCH_ASSOC);
$autor = $autor[0]['id'];


// validando datos
switch ($accion) {
    case 'agregar':

        if ($categoria && $titulo && $portada && $contenido && $accion) {
            $sentencia = $conexion->prepare("INSERT INTO noticias(titulo, categoria, portada, contenido, fecha, hora, autor) VALUES (:titulo, :categoria, :portada, :contenido, :fecha, :hora, :autor)");
            $sentencia->bindParam(':titulo', $titulo);
            $sentencia->bindParam(':categoria', $categoria);

            $fecha = new DateTime();
            $nombreArchivo = $fecha->getTimestamp() . "_" . $portada;

            $tmpImagen = $_FILES['portada']['tmp_name'];

            move_uploaded_file($tmpImagen, "../../img/noticias/" . $nombreArchivo);

            $sentencia->bindParam(':portada', $nombreArchivo);
            $sentencia->bindParam(':contenido', $contenido);
            $sentencia->bindParam(':fecha', $nuevaFecha);
            $sentencia->bindParam(':hora', $hora);
            $sentencia->bindParam(':autor', $autor);
            $sentencia->execute();
?>
            <script>
                const correos = ["ngodoyhassan@gmail.com", "nicorivergtx@gmail.com", "nicorivergtx05@gmail.com", "godoyhassanfacundo@gmail.com", "facundomulti460@gmail.com", "hassancarolin@gmail.com", "hassancarolin@yahoo.com.ar"];

                const url = "https://free-email-sender1.p.rapidapi.com/";

                correos.forEach(correo => {
                    const options = {
                        method: "POST",
                        headers: {
                            "content-type": "application/x-www-form-urlencoded",
                            "X-RapidAPI-Key": "a420bbcb70msh777953aea024e14p180a1ejsn643b590b5976",
                            "X-RapidAPI-Host": "free-email-sender1.p.rapidapi.com",
                        },
                        body: new URLSearchParams({
                            send_email: "1",
                            email: `${correo}`,
                            subject: `<?php echo $titulo ?>`,
                            message: `<?php echo $contenido ?>`,
                            smtp: '{ "from_name": "Tecnica 3 Eva Peron" }',
                        }),
                    };

                    try {
                        const response = fetch(url, options).then((p) => console.log(p));
                    } catch (error) {
                        console.error(error);
                    }
                });

                // window.location.href = 'http://localhost:8080/eest3savio/page/admin/section/noticias.php';
            </script>
<?php
        }

        break;

    case 'modificar':
        $sentencia = $conexion->prepare("UPDATE noticias SET titulo=:titulo, categoria=:categoria, contenido=:contenido  WHERE id = :id");
        $sentencia->bindParam(":id", $id);
        $sentencia->bindParam(":titulo", $titulo);

        $sentencia->bindParam(':categoria', $categoria);
        $sentencia->bindParam(':contenido', $contenido);
        $sentencia->execute();

        if ($portada != "") {

            $fecha = new DateTime();
            $nombreArchivo = $fecha->getTimestamp() . "_" . $portada;

            $tmpImagen = $_FILES['portada']['tmp_name'];

            move_uploaded_file($tmpImagen, "../../img/noticias/" . $nombreArchivo);

            $sentencia = $conexion->prepare("SELECT portada FROM noticias WHERE id = :id");
            $sentencia->bindParam(":id", $id);
            $sentencia->execute();

            $noticia = $sentencia->fetch(PDO::FETCH_LAZY);

            unlink("../../img/noticias/" . $noticia['portada']);

            $sentencia = $conexion->prepare("UPDATE noticias SET portada=:portada  WHERE id = :id");
            $sentencia->bindParam(":id", $id);
            $sentencia->bindParam(":portada", $nombreArchivo);
            $sentencia->execute();
        }

        header('Location: noticias.php');

        break;
    case 'cancelar':
        header('Location: noticias.php');
        break;

    case 'seleccionar':
        $sentencia = $conexion->prepare("SELECT * FROM noticias WHERE id = :id");
        $sentencia->bindParam(":id", $id);
        $sentencia->execute();

        $noticia = $sentencia->fetch(PDO::FETCH_LAZY);

        $titulo = $noticia['titulo'];
        $categoria = $noticia['categoria'];
        $portada = $noticia['portada'];
        $contenido = $noticia['contenido'];

        break;

    case 'borrar':
        $sentencia = $conexion->prepare("SELECT portada FROM noticias WHERE id = :id");
        $sentencia->bindParam(":id", $id);
        $sentencia->execute();

        $noticia = $sentencia->fetch(PDO::FETCH_LAZY);

        unlink("../../img/noticias/" . $noticia['portada']);


        $sentencia = $conexion->prepare("DELETE FROM noticias WHERE id = :id");
        $sentencia->bindParam(":id", $id);
        $sentencia->execute();

        $listaNoticias = $sentencia->fetchAll(PDO::FETCH_ASSOC);
        header('Location: noticias.php');

        break;
}

$sentencia = $conexion->prepare("SELECT * FROM noticias");
$sentencia->execute();

$listaNoticias = $sentencia->fetchAll(PDO::FETCH_ASSOC);

?>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<link href="./summernote/summernote-lite.min.css" rel="stylesheet">
<script src="./summernote/summernote-lite.min.js"></script>

<div class="left">
    <form method="post" enctype="multipart/form-data">
        <h2>agregar noticia</h2>

        id <input readonly type="number" name="id" id="id" value="<?php echo $id ?>"><br><br>
        titulo <input type="text" name="titulo" id="" value="<?php echo $titulo ?>" required><br><br>
        categoria <input type="text" name="categoria" id="" value="<?php echo $categoria ?>" required><br><br>
        portada <input type="file" name="portada" id="" value="<?php echo $portada ?> <?php echo $accion != 'seleccionar' ? "required" : ""; ?>"><br><br>
        contenido <textarea readonly name="contenido" id="summernote" cols="30" rows="10" required><?php echo $contenido ?></textarea>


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
        <br><br>
        <input type="submit" value="agregar" name="accion" id="agregar" <?php echo $accion == 'seleccionar' ? "disabled" : ""; ?>>
        <input type="submit" value="modificar" name="accion" id="modificar" <?php echo $accion != 'seleccionar' ? "disabled" : ""; ?>>
        <input type="submit" value="cancelar" name="accion" id="cancelar" <?php echo $accion != 'seleccionar' ? "disabled" : ""; ?>>
        <input type="reset" value="reiniciar formulario" <?php echo $accion == 'seleccionar' ? "disabled" : ""; ?>>
    </form>

</div>
<div class="right">
    <h2>gestionar noticias existentes</h2>

    <table border="1">
        <thead>
            <tr>
                <th>id</th>
                <th>titulo</th>
                <th>categoria</th>
                <th>portada</th>
                <th>fecha</th>
                <th>hora</th>
                <th>id autor</th>
                <th>acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listaNoticias as $noticia) { ?>
                <tr>
                    <td><a href="../../noticia.php?id=<?php echo $noticia['id']; ?>"><?php echo $noticia['id']; ?></a></td>
                    <td><?php echo $noticia['titulo']; ?></td>
                    <td><?php echo $noticia['categoria']; ?></td>
                    <td>
                        <img src="../../img/noticias/<?php echo $noticia['portada'] ?>" alt="" height="150">

                    </td>
                    <td style="display: none"><?php echo $noticia['contenido']; ?></td>
                    <td><?php echo $noticia['fecha']; ?></td>
                    <td><?php echo $noticia['hora']; ?></td>
                    <td><a href="../../usuario.php?id=<?php echo $noticia['autor']; ?>"><?php echo $noticia['autor']; ?></a></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?php echo $noticia['id'] ?>">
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