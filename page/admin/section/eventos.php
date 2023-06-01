<!-- <script type="text/javascript" src="main.js"></script> -->

<?php

require('../config/fechaEspanol.php');

// fecha
date_default_timezone_set('America/Argentina/Buenos_Aires');
$fecha = new DateTime();
$nuevaFecha = $fecha->format('d-m-Y');
$hora = $fecha->format('H:i:s');
$fechaEspanol = fechaEspanol($nuevaFecha);

// recuperando datos
$titulo = (isset($_POST['titulo'])) ? $_POST['titulo'] : "";
$categoria = (isset($_POST['categoria'])) ? $_POST['categoria'] : "";
$portada = (isset($_FILES['portada']['name'])) ? $_FILES['portada']['name'] : "";
$contenido = (isset($_POST['contenido'])) ? $_POST['contenido'] : "";
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

include("../config/db.php");

// validando datos
if ($categoria && $titulo && $portada && $contenido && $accion) {
    switch ($accion) {
        case 'agregar noticia':

            $sentencia = $conexion->prepare("INSERT INTO noticias(titulo, categoria, portada, contenido, fecha, hora) VALUES (:titulo, :categoria, :portada, :contenido, :fecha, :hora)");
            $sentencia->bindParam(':titulo', $titulo);
            $sentencia->bindParam(':categoria', $categoria);

            $fecha = new DateTime();
            $nombreArchivo = $fecha->getTimestamp() . "_" . $portada;

            $tmpImagen = $_FILES['portada']['tmp_name'];

            move_uploaded_file($tmpImagen, "../../img/noticias/" . $nombreArchivo);

            $sentencia->bindParam(':portada', $nombreArchivo);
            $sentencia->bindParam(':contenido', $contenido);
            $sentencia->bindParam(':fecha', $fechaEspanol);
            $sentencia->bindParam(':hora', $hora);
            $sentencia->execute();

            header('Location: noticias.php');

            break;
    }
}

$sentencia = $conexion->prepare("SELECT * FROM noticias");
$sentencia->execute();

$listaNoticias = $sentencia->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="left">
    <form method="post" enctype="multipart/form-data">
        <h2>agregar noticia</h2>

        titulo <input type="text" name="titulo" id="" required><br><br>
        categoria <input type="text" name="categoria" id="" required><br><br>
        portada <input type="file" name="portada" id="" required><br><br>
        contenido <input type="text" name="contenido" id="" required><br><br>

        <input type="submit" value="agregar noticia" name="accion" id="agregarNoticia">
    </form>

</div>
<div class="right">
    <h2>gestionar noticias existentes</h2>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titulo</th>
                <th>categoria</th>
                <th>portada</th>
                <th>contenido</th>
                <th>fecha</th>
                <th>hora</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listaNoticias as $noticia) { ?>
                <tr>
                    <td><?php echo $noticia['id']; ?></td>
                    <td><?php echo $noticia['titulo']; ?></td>
                    <td><?php echo $noticia['categoria']; ?></td>
                    <td>
                        <img src="../../img/noticias/<?php echo $noticia['portada'] ?>" alt="" height="150">

                    </td>
                    <td><?php echo $noticia['contenido']; ?></td>
                    <td><?php echo $noticia['fecha']; ?></td>
                    <td><?php echo $noticia['hora']; ?></td>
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