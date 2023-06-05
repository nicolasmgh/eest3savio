<?php

include("template/header.php");
include("admin/config/db.php");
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
$sentencia = $conexion->prepare("SELECT * FROM eventos ORDER BY id DESC");
$sentencia->execute();

$listaEventos = $sentencia->fetchAll(PDO::FETCH_ASSOC);

?>

<section class="padding" style="background: #ffffff">
    <div id="eventos" class="max-width" style="padding-top: 80px">
        <div class="texto">
            <h2>Eventos</h2>
        </div>

        <div id="cardsEventos">
            <?php foreach ($listaEventos as $key => $evento) { ?>
                <a href="evento.php?id=<?php echo $evento['id'] ?>">
                    <div class="cardEvento <?php echo $key == 0 ? 'grande' : 'chica'; ?>">
                        <div class="evento">
                            <img src="img/eventos/<?php echo $evento['portada'] ?>" alt="" />
                            <div class="container">
                                <div class="texto">
                                    <div class="fecha">
                                        <?php echo fechaEspanol($evento['fecha']) ?>
                                    </div>

                                    <div class="titulo">
                                        <?php echo $evento['titulo'] ?>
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
