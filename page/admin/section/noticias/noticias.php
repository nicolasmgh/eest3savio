<?php

$titulo = (isset($_POST['titulo'])) ? $_POST['titulo'] : "";
$categoria = (isset($_POST['categoria'])) ? $_POST['categoria'] : "";
$portada = (isset($_FILES['portada']['name'])) ? $_FILES['portada']['name'] : "";
$contenido = (isset($_POST['contenido'])) ? $_POST['contenido'] : "";
$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

include("../../config/db.php");

switch ($accion) {
    case 'agregar noticia':

        $sentencia = $conexion->prepare("INSERT INTO noticias(titulo, categoria, portada, contenido) VALUES (:titulo, :categoria, :portada, :contenido)");
        $sentencia->bindParam(':titulo', $titulo);
        $sentencia->bindParam(':categoria', $categoria);

        $fecha = new DateTime();
        $nombreArchivo = $fecha->getTimestamp() . "_" . $portada;

        $tmpImagen = $_FILES['portada']['tmp_name'];

        move_uploaded_file($tmpImagen, "./img/" . $nombreArchivo);

        $sentencia->bindParam(':portada', $nombreArchivo);
        $sentencia->bindParam(':contenido', $contenido);
        $sentencia->execute();

        header('Location: noticias.php');

        break;
}

$sentencia = $conexion->prepare("SELECT * FROM noticias");
$sentencia->execute();

$listaNoticias = $sentencia->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="left">
    <form method="post" enctype="multipart/form-data">
        <h2>agregar noticia</h2>

        titulo <input type="text" name="titulo" id=""><br><br>
        categoria <input type="text" name="categoria" id=""><br><br>
        portada <input type="file" name="portada" id=""><br><br>
        contenido <input type="text" name="contenido" id=""><br><br>

        <input type="submit" value="agregar noticia" name="accion">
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
            </tr>
        </thead>
        <tbody <?php foreach ($listaNoticias as $noticia) { ?>>
            <tr>
                <td><?php echo $noticia['id']; ?></td>
                <td><?php echo $noticia['titulo']; ?></td>
                <td><?php echo $noticia['categoria']; ?></td>
                <td>
                    <img src="./img/<?php echo $noticia['portada'] ?>" alt="" width="500">

                </td>
                <td><?php echo $noticia['contenido']; ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>