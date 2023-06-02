<?php

include("./admin/config/db.php");
// include('./template/header.php');

?>

<h1>el chose</h1>

<?php
$post_id = $_GET['id'];
$sentencia = $conexion->prepare("SELECT * FROM eventos WHERE id = $post_id");
$sentencia->execute();

$evento = $sentencia->fetch(PDO::FETCH_ASSOC);
?>

<div>
    <h1><?php echo $evento['titulo'] ?></h1>
    <div><?php echo $evento['contenido'] ?></div>
</div>