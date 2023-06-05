<?php

include("./admin/config/db.php");
include('./template/header.php');
include("./admin/config/fechaEspanol.php");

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
$sentencia = $conexion->prepare("SELECT * FROM eventos WHERE id = $post_id");
$sentencia->execute();

$evento = $sentencia->fetch(PDO::FETCH_ASSOC);

$autorId = $evento['autor'];


$sentencia = $conexion->prepare("SELECT id, nombre, apellido FROM usuarios WHERE id=:id");
$sentencia->bindParam(':id', $autorId);
$sentencia->execute();

$autor = $sentencia->fetch(PDO::FETCH_ASSOC);

?>

<main class="max-width" id="evento">
    <section class="top" style="padding-top: 40px">
        <div>
            <h1><?php echo $evento['titulo'] ?></h1>
        </div>
        <div class="fecha">Por <a href="./usuario.php?id=<?php echo $autor['id'] ?>"><?php echo $autor['nombre'] . " " . $autor['apellido'] ?></a>. <?php echo fechaEspanol($evento['fecha']) ?></div>
    </section>
    <section class="img">
        <img src="./img/eventos/<?php echo $evento['portada'] ?>" alt="" srcset="">
    </section>
    <section class="contenido">
        <?php echo $evento['contenido'] ?>
    </section>
</main>

<?php
include('./template/footer.php');
?>