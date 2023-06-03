<?php

include("./admin/config/db.php");
// include('./template/header.php');

?>

<h1>el chose</h1>

<?php
$post_id = $_GET['id'];
$sentencia = $conexion->prepare("SELECT * FROM noticias WHERE id = $post_id");
$sentencia->execute();

$noticia = $sentencia->fetch(PDO::FETCH_ASSOC);
?>

<div>
    <img src="./img/noticias/<?php echo $noticia['portada'] ?>" alt="">
    <h1><?php echo $noticia['titulo'] ?></h1>
    <div><?php echo $noticia['contenido'] ?></div>
</div>