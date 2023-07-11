<?php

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
$eventoDAL = new EventoDAL();
$evento = $eventoDAL->getEvento(intval($post_id));

$usuarioDAL = new UsuarioDAL();
$autor = $usuarioDAL->getUsuario($evento->getIdAutor());
?>

<main class="max-width" id="evento">
    <section class="top" style="padding-top: 40px">
        <div>
            <h1><?= $evento->getTitulo() ?></h1>
        </div>
        <div class="fecha">Por <a href="./usuario.php?id=<?= $autor->getId() ?>"><?= $autor->getNombre() . " " . $autor->getApellido() ?></a>. <?= fechaEspanol(date_format($evento->getFecha(), 'd/m/Y')) ?></div>
    </section>
    <section class="img">
        <img src="./img/eventos/<?= $evento->getPortada() ?>" alt="" srcset="">
    </section>
    <section class="contenido">
        <?= $evento->getContenido() ?>
    </section>
</main>

<style>
    main {
        width: 100%;
        margin-bottom: 40px !important;
    }

    main img {
        width: 100%;
        /* height: auto;
        max-height: 300px; */
        height: 500px !important;

        object-fit: cover;
        box-shadow: 0 4px 10px #00000025;
    }
    
    main .img {
        height: 500px !important;
    }
    
</style>

<?php
include('./template/footer.php');
?>