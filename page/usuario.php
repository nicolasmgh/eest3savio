<?php

include("./admin/config/db.php");
// include('./template/header.php');

?>

<h1>el chose</h1>

<?php
$post_id = $_GET['id'];
$sentencia = $conexion->prepare("SELECT * FROM usuarios WHERE id = $post_id");
$sentencia->execute();

$usuario = $sentencia->fetch(PDO::FETCH_ASSOC);
?>

<div>
    <h1><?php echo $usuario['nombre'] ?></h1>
    <div><?php echo $usuario['apellido'] ?></div>
</div>