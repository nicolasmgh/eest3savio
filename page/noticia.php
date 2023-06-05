<?php

include("./admin/config/db.php");
include('./template/header.php');
include("./admin/config/fechaEspanol.php")

?>

<script>
    document.removeEventListener("scroll", animacionHeader);

    document.addEventListener("DOMContentLoaded", () => {
        header.classList.remove("headerTransparente");
        header.classList.add("headerClaro");
        logo.src = "img/dibujo2Negro.png"

    });
</script>

<?php
$post_id = $_GET['id'];
$sentencia = $conexion->prepare("SELECT * FROM noticias WHERE id = $post_id");
$sentencia->execute();

$noticia = $sentencia->fetch(PDO::FETCH_ASSOC);
?>

<?php


$autorId = $noticia['autor'];


$sentencia = $conexion->prepare("SELECT id, nombre, apellido FROM usuarios WHERE id=:id");
$sentencia->bindParam(':id', $autorId);
$sentencia->execute();

$autor = $sentencia->fetch(PDO::FETCH_ASSOC);

?>

<main class="max-width" id="noticia">
    <section class="top" style="padding-top: 40px">
        <div class="categoria"><button><?php echo $noticia['categoria'] ?></button></div>
        <div>
            <h1><?php echo $noticia['titulo'] ?></h1>
        </div>
        <div class="fecha">Por <a href="./usuario.php?id=<?php echo $autor['id'] ?>"><?php echo $autor['nombre'] . " " . $autor['apellido'] ?></a>. <?php echo fechaEspanol($noticia['fecha']) . " - " . $noticia['hora'] ?></div>
    </section>
    <section class="img">
        <img src="./img/noticias/<?php echo $noticia['portada'] ?>" alt="" srcset="">
    </section>
    <section class="contenido">
        <?php echo $noticia['contenido'] ?>
    </section>
</main>

<?php
include('./template/footer.php');
?>