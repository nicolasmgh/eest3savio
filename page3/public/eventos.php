<?php include("templates/header.php");

$eventoDAL = new EventoDAL();
$eventos = $eventoDAL->getEventosArray();
?>

<section class="padding" style="background: #ffffff">
    <div id="eventos" class="max-width" style="padding-top: 80px">
        <div class="top">
            <h2>Eventos</h2>
        </div>

        <div class="bottom">
            <div class="texto">
                <h3>Eventos más relevantes</h3>
                <p>Papu como es posible</p>
                <button>papuuuu</button>
            </div>

            <?php foreach ($eventos as $key => $evento) { ?>
                <a href="<?= $url ?>/public/evento.php?id=<?= $evento->getId() ?>">
                    <div class="cardEvento <?= $key == 0 ? 'grande' : 'chica'; ?>">
                        <div class="evento">
                            <img src="<?= $url ?>/assets/images/eventos/<?= $evento->getPortada() ?>" alt="" />
                            <div class="container">
                                <div class="texto">
                                    <div class="fecha">
                                        <?= fechaEspanol(date_format($evento->getFecha(), 'd/m/Y')) ?>
                                    </div>

                                    <div class="titulo">
                                        <?= $evento->getTitulo() ?>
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
</main>

<style>
    #eventos>.bottom>*:nth-child(4n +2),
    #eventos>.bottom>*:nth-child(4n +3) {

        grid-column-end: span 2;
    }

    #eventos>.bottom {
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

    .cardEvento {
        border-radius: 10px;
        overflow: hidden;
        height: 100%;
    }

    .cardEvento .evento img {
        width: 100%;
        /* height: 100%; */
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
        /* background: var(--violeta); */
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
</script><?php include("{$root}/public/templates/footer.php"); ?>