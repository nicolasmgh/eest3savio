<?php
include("template/header.php");
include("admin/config/fechaEspanol.php");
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
$noticiaDAL = new NoticiaDAL();
$noticias = $noticiaDAL->getNoticiasArray();

?>

<section class="padding" style="background: #ffffff">
    <div id="noticias" class="max-width" style="padding-top: 80px">
        <div class="texto">
            <h2>Noticias</h2>
        </div>

        <div id="cardsNoticias">

            <?php foreach ($noticias as $key => $noticia) { ?>
                <a href="noticia.php?id=<?= $noticia->getId() ?>">
                    <div class="cardNoticia <?= $key == 0 ? 'grande' : 'chica' ?>">
                        <div class="noticia">
                            <img src="img/noticias/<?= $noticia->getPortada() ?>" alt="" />
                            <div class="texto">
                                <div class="top">
                                    <div class="categoria">
                                        <?= $noticia->getCategoria()->getCategoria() ?>
                                    </div>
                                </div>

                                <div class="bottom">
                                    <div class="fecha">
                                        <?= fechaEspanol(date_format($noticia->getFecha(), 'd/m/Y')) ?>
                                    </div>
                                    <div class="titulo">
                                        <?= $noticia->getTitulo() ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

            <?php } ?>
        </div>
    </div>
</section>

<?php
include("template/footer.php");
?>