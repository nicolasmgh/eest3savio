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
$eventoDAL = new EventoDAL();
$eventos = $eventoDAL->getEventosArray();
?>

<section class="padding" style="background: #ffffff">
    <div id="eventos" class="max-width" style="padding-top: 80px">
        <div class="texto">
            <h2>Eventos</h2>
        </div>

        <div id="cardsEventos">
            <?php foreach ($eventos as $key => $evento) { ?>
                <a href="evento.php?id=<?= $evento->getId() ?>">
                    <div class="cardEvento <?= $key == 0 ? 'grande' : 'chica'; ?>">
                        <div class="evento">
                            <img src="img/eventos/<?= $evento->getPortada() ?>" alt="" />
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

<?php
include("template/footer.php");
