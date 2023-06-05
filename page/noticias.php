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
$sentencia = $conexion->prepare("SELECT * FROM noticias ORDER BY id DESC");
$sentencia->execute();
$listaNoticias = $sentencia->fetchAll(PDO::FETCH_ASSOC);

?>

<section class="padding" style="background: #ffffff">
    <div id="noticias" class="max-width" style="padding-top: 80px">
        <div class="texto">
            <h2>Noticias</h2>
        </div>

        <div id="cardsNoticias">

            <?php foreach ($listaNoticias as $key => $noticia) { ?>
                <a href="noticia.php?id=<?php echo $noticia['id'] ?>">
                    <div class="cardNoticia <?php echo  $key == 0 ? 'grande' : 'chica' ?>">
                        <div class="noticia">
                            <img src="img/noticias/<?php echo $noticia['portada'] ?>" alt="" />
                            <div class="texto">
                                <div class="top">
                                    <div class="categoria">
                                        <?php echo $noticia['categoria'] ?>
                                    </div>
                                </div>

                                <div class="bottom">
                                    <div class="fecha">
                                        <?php echo fechaEspanol($noticia['fecha']) ?>
                                    </div>
                                    <div class="titulo">
                                        <?php echo $noticia['titulo'] ?>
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