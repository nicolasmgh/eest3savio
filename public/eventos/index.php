<?php
include(__DIR__ . "/../../app/views/header.php");

$eventoDAL = new EventoDAL();
$eventos = $eventoDAL->getEventosArray();
?>

<main id="main-content" class="padding" style="background: #ffffff">
    <div id="eventos" class="max-width" style="padding-top: 50px">
        <div class="top">
            <h1>Eventos</h1>
        </div>

        <section class="bottom" aria-labelledby="eventos-heading">
            <div class="texto intro">
                <h2 id="eventos-heading">Eventos más relevantes</h2>
                <p>Actividades y encuentros de nuestra comunidad educativa</p>
            </div>

            <?php foreach ($eventos as $key => $evento) { ?>
                <article class="cardEvento <?= $key == 0 ? 'grande' : 'chica'; ?>">
                    <a href="<?= $evento->getUrl() ?>" aria-label="Ver evento: <?= htmlspecialchars($evento->getTitulo()) ?>">
                        <div class="evento">
                            <img src="<?= $url ?>/assets/images/eventos/<?= $evento->getPortada() ?>" 
                                 alt="" 
                                 loading="lazy"
                                 aria-hidden="true" />
                            <div class="container">
                                <div class="texto">
                                    <time class="fecha" datetime="<?= $evento->getFecha()->format('Y-m-d') ?>">
                                        <?= fechaEspanol(date_format($evento->getFecha(), 'd/m/Y')) ?>
                                    </time>

                                    <h3 class="titulo">
                                        <?= htmlspecialchars($evento->getTitulo()) ?>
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

    .texto.intro {
        margin: 0 20px 20px 20px;
        height: 100;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
    }

    .texto.intro h2 {
        font-size: 30px;
        line-height: 30px;
        margin-bottom: 10px;
    }
</style>

<style>
    #eventos>.bottom>article:nth-child(4n +2),
    #eventos>.bottom>article:nth-child(4n +3) {
        grid-column-end: span 2;
    }

    #eventos>.bottom {
        margin: 60px auto;
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        grid-auto-flow: dense;
    }

    .cardEvento {
        border-radius: 10px;
        overflow: hidden;
        height: 100%;
    }

    .cardEvento a {
        display: block;
        height: 100%;
        text-decoration: none;
    }

    .cardEvento a:focus {
        outline: 3px solid var(--azulOscuro);
        outline-offset: 2px;
    }

    .cardEvento .evento img {
        width: 100%;
        height: 300px;
        object-fit: cover;
        filter: brightness(.4);
    }

    .cardEvento .evento {
        height: 100%;
        overflow: hidden;
        position: relative;
        height: 300px;
    }

    .cardEvento .container {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
    }

    .cardEvento .texto {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items: flex-start;
        margin: 20px;
        background: var(--azulOscuro);
        color: var(--blanco);
        border-radius: 8px;
        padding: 15px 20px;
    }

    .cardEvento .texto .fecha {
        font-weight: 300;
        font-size: 12px;
        margin-bottom: 2px;
        width: 100%;
    }

    .cardEvento .texto .titulo {
        font-weight: 800;
        font-size: 18px;
        width: 100%;
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', () => removerAnimacion());
</script>

<?php include(__DIR__ . "/../../app/views/footer.php"); ?>
<?php include(__DIR__ . "/../../app/views/footer.php"); ?>
