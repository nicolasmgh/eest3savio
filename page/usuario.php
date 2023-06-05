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

$post_id = $_GET['id'];
$sentencia = $conexion->prepare("SELECT * FROM usuarios WHERE id = $post_id");
$sentencia->execute();

$usuario = $sentencia->fetch(PDO::FETCH_ASSOC);

$sentencia = $conexion->prepare("SELECT * FROM noticias WHERE autor=:id ORDER BY id DESC");
$sentencia->bindParam(':id', $post_id);
$sentencia->execute();
$listaNoticias = $sentencia->fetchAll(PDO::FETCH_ASSOC);

$sentencia2 = $conexion->prepare("SELECT * FROM eventos WHERE autor=:id ORDER BY id DESC");
$sentencia2->bindParam(':id', $post_id);
$sentencia2->execute();

$listaEventos = $sentencia2->fetchAll(PDO::FETCH_ASSOC);

if (isset($_SESSION['usuarioAdmin']) || $usuario['tipoCuenta'] == "Administrador" || $usuario['tipoCuenta'] == "Admin Supremo" || $usuario['id'] == $post_id) {
?>
    <main class="max-width" id="noticia">
        <h1 style="margin-top: 80px"><?php echo $usuario['nombre'] . " " . $usuario['apellido'] ?></h1>

    <?php
} else {
    ?>
        <main class="max-width" id="noticia">
            <h1 style="margin-top: 80px">No tenés permisos para ver este perfil.</h1>

        <?php
    }


    if ($usuario['tipoCuenta'] == "Administrador" || $usuario['tipoCuenta'] == "Admin Supremo") {
        ?>

            <div>
                <section class="padding" style="background: #ffffff">
                    <div id="noticias" class="max-width" style="align-items: flex-start">
                        <div class="texto" style="text-align: left">
                            <h3>Noticias publicadas</h3>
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

                <section class="padding" style="background: #ffffff">
                    <div id="eventos" class="max-width" style="align-items: flex-start; padding-top: 80px">
                        <div class="texto" style="text-align: left">
                            <h3>Eventos publicados</h3>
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
            <?php
        }
            ?>

            </div>
        </main>

        <?php include("template/footer.php"); ?>