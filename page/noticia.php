<?php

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

$noticiaDAL = new NoticiaDAL();
$noticia = $noticiaDAL->getNoticia(intval($post_id));

$usuarioDAL = new UsuarioDAL();
$autor = $usuarioDAL->getUsuario($noticia->getIdAutor());
?>

<main class="max-width" id="noticia">
    <section class="top" style="padding-top: 40px">
        <div class="categoria"><button><?= $noticia->getCategoria()->getCategoria() ?></button></div>
        <div>
            <h1><?= $noticia->getTitulo() ?></h1>
        </div>
        <div class="fecha">Por <a href="./usuario.php?id=<?= $autor->getId() ?>"><?= $autor->getNombre() . " " . $autor->getApellido() ?></a>. <?= fechaEspanol(date_format($noticia->getFecha(), 'd/m/Y')) . " - " . date_format($noticia->getHora(), 'h:i:s') ?></div>
    </section>
    <section class="img">
        <img src="./img/noticias/<?= $noticia->getPortada() ?>" alt="" srcset="">
    </section>
    <section class="contenido">
        <?= $noticia->getContenido() ?>
    </section>
</main>

<style>
    main {
        width: 100%;
        margin-bottom: 40px !important;
    }

    main img {
        width: 100%;
        height: 500px;
        /* max-height: 300px; */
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