<?php
include("templates/header.php");

$noticiaDAL = new NoticiaDAL();
$noticias = $noticiaDAL->getNoticiasArray();
?>

<section class="padding" style="background: #ffffff">
    <div id="noticias" class="max-width" style="padding-top: 50px">
        <div class="top">
            <h1>Noticias</h1>
        </div>

        <div class="bottom">
            <div class="texto">
                <h1>Acontecimientos más relevantes</h1>
                <p>Enterate acá de todo eso que [insertar frase picante que se yo]</p>
            </div>

            <?php foreach ($noticias as $key => $noticia) { ?>
                <a href="<?= $url ?>/public/noticia.php?id=<?= $noticia->getId() ?>">
                    <div class="cardNoticia <?= $key == 0 ? 'grande' : 'chica' ?>">
                        <div class="noticia">
                            <img src="<?= $url ?>/assets/images/noticias/<?= $noticia->getPortada() ?>" alt="" />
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


    </div>
</section>

<style>
    .top>h1 {
        font-size: 40px;
    }

    .bottom>.texto {
        /* width: 100%; */
        margin: 0 20px 20px 20px;
        height: 100;

        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }

    .texto h1 {
        font-size: 30px;
        line-height: 30px;
        margin-bottom: 10px;
    }
</style>

<style>
    #noticias>.bottom>*:nth-child(4n +2),
    #noticias>.bottom>*:nth-child(4n +3) {

        grid-column-end: span 2;
    }

    #noticias>.bottom {
        margin: 60px auto;
        /*         display: grid;
        grid-template-columns: repeat(3, 300px); */

        display: grid;
        grid-template-columns: repeat(3, 1fr);

        gap: 20px;
        grid-auto-flow: dense;
        /* grid-auto-rows: minmax(100px, auto); */
    }

    /* img {
        width: 100%;
        height: 250px;
        object-fit: cover;
     */

    .cardNoticia {
        border-radius: 10px;
        height: 100%;
        overflow: hidden;
    }

    .cardNoticia img {
        width: 100%;
        /* max-width: 700px; */
        height: 300px;
        object-fit: cover;
        filter: brightness(.4);
    }

    .noticia {
        height: 300px;
        overflow: hidden;
        position: relative;
        font-family: "Red Hat Display", sans-serif;
    }

    .cardNoticia .texto {
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: flex-start;
        width: 100%;
    }

    .cardNoticia .texto>div {
        background: var(--azulOscuro);
        color: var(--blanco);
        border-radius: 8px;
    }

    .cardNoticia .texto .top {
        font-size: 12px;
        padding: 6px 14px;
        margin: 20px;
    }

    /* .cardNoticia.grande .top {
    font-size: 14px;
    padding: 8px 20px;
} */

    .cardNoticia .texto .bottom {
        padding: 15px 25px;
        margin: 20px;
    }

    /* .cardNoticia.grande .bottom {
    width: 50%;
} */

    .cardNoticia .texto .bottom .fecha {
        font-weight: 300;
        font-size: 12px;
        margin-bottom: 2px;
        width: 100%;
    }

    /* .cardNoticia.grande .fecha {
    font-size: 14px;
    margin-bottom: 5px;
} */

    .cardNoticia .texto .bottom .titulo {
        font-weight: 800;
        font-size: 18px;
        width: 100%;
    }

    /* .cardNoticia.grande .titulo {
    font-size: 24px;
    line-height: 28px;
} */
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => removerAnimacion());
</script>
<?php include("{$root}/public/templates/footer.php"); ?>