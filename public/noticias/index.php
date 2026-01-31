<?php
include(__DIR__ . "/../../app/views/header.php");

$noticiaDAL = new NoticiaDAL();
$noticias = $noticiaDAL->getNoticiasArray();
?>

<main id="main-content" class="padding" style="background: #ffffff">
    <div id="noticias" class="max-width" style="padding-top: 50px">
        <div class="top">
            <h1>Noticias</h1>
        </div>

        <section class="bottom" aria-labelledby="noticias-heading">
            <div class="texto">
                <h2 id="noticias-heading">Acontecimientos más relevantes</h2>
                <p>Enterate de todas las novedades de nuestra escuela</p>
            </div>

            <?php foreach ($noticias as $key => $noticia) { ?>
                <article class="cardNoticia <?= $key == 0 ? 'grande' : 'chica' ?>">
                    <a href="<?= $noticia->getUrl() ?>" aria-label="Leer noticia: <?= htmlspecialchars($noticia->getTitulo()) ?>">
                        <div class="noticia">
                            <img src="<?= $url ?>/assets/images/noticias/<?= $noticia->getPortada() ?>" 
                                 alt="" 
                                 loading="lazy"
                                 aria-hidden="true" />
                            <div class="texto">
                                <div class="top">
                                    <span class="categoria">
                                        <?= htmlspecialchars($noticia->getCategoria()->getCategoria()) ?>
                                    </span>
                                </div>

                                <div class="bottom">
                                    <time class="fecha" datetime="<?= $noticia->getFecha()->format('Y-m-d') ?>">
                                        <?= fechaEspanol(date_format($noticia->getFecha(), 'd/m/Y')) ?>
                                    </time>
                                    <h3 class="titulo">
                                        <?= htmlspecialchars($noticia->getTitulo()) ?>
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </a>
                </article>
            <?php } ?>
        </section>
    </div>
</main>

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

    .texto h2 {
        font-size: 30px;
        line-height: 30px;
        margin-bottom: 10px;
    }
</style>

<style>
    #noticias>.bottom>article:nth-child(4n +2),
    #noticias>.bottom>article:nth-child(4n +3) {
        grid-column-end: span 2;
    }

    #noticias>.bottom {
        margin: 60px auto;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        grid-auto-flow: dense;
    }

    .cardNoticia {
        border-radius: 10px;
        height: 100%;
        overflow: hidden;
    }

    .cardNoticia a {
        display: block;
        height: 100%;
        text-decoration: none;
    }

    .cardNoticia a:focus {
        outline: 3px solid var(--azulOscuro);
        outline-offset: 2px;
    }

    .cardNoticia img {
        width: 100%;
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
<?php include(__DIR__ . "/../../app/views/footer.php"); ?>
