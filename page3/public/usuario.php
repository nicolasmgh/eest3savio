<?php

include('templates/header.php');

$post_id = $_GET['id'];

$usuarioDAL = new UsuarioDAL();
$usuario = $usuarioDAL->getUsuario(intval($post_id));

$noticiaDAL = new NoticiaDAL();
$noticias = $noticiaDAL->getNoticiasArray(1000, intval($post_id));

$eventoDAL = new EventoDAL();
$eventos = $eventoDAL->getEventosArray(1000, intval($post_id));

if (!is_object($usuario)) {
?>
    <main class="max-width" id="noticia">
        <h1 style="margin-top: 80px">Este usuario no existe.</h1>
    </main>
    <?php
} else {
    if ($usuario->getTipoCuenta()->getTipoCuenta() == "Administrador" || $usuario->getTipoCuenta()->getTipoCuenta() == "Mago" || $usuario->getId() == $post_id && $idUsuario == $post_id) {
    ?>
        <main class="max-width" id="noticia">
            <h1 style="margin-top: 80px"><?php echo $usuario->getNombre() . " " . $usuario->getApellido() ?></h1>
        <?php
    } else {
        ?>
            <main class="max-width" id="noticia">
                <h1 style="margin-top: 80px">No tenés permisos para ver este perfil.</h1>
            <?php
        }


        if ($usuario->getTipoCuenta()->getTipoCuenta() == "Administrador" || $usuario->getTipoCuenta()->getTipoCuenta() == "Mago") {
            ?>
                <div>
                    <section class="padding" style="background: #ffffff">
                        <div id="noticias" class="max-width" style="align-items: flex-start">
                            <div class="texto" style="text-align: left">
                                <h3>Noticias publicadas</h3>
                            </div>

                            <div id="cardsNoticias">

                                <?php foreach ($noticias as $key => $noticia) { ?>
                                    <a href="<?= $url ?>/public/noticia.php?id=<?= $noticia->getId() ?>">
                                        <div class="cardNoticia <?= $key == 0 ? 'grande' : 'chica' ?>">
                                            <div class="noticia">
                                                <img src="<?= $url ?>/assets/images/noticias/<?= $noticia->getPortada() ?>" alt="" />
                                                <div class="texto">
                                                    <div class="top">
                                                        <div class="categoria">
                                                            <?php echo $noticia->getCategoria()->getCategoria() ?>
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

                    <section class="padding" style="background: #ffffff">
                        <div id="eventos" class="max-width" style="align-items: flex-start; padding-top: 80px">
                            <div class="texto" style="text-align: left">
                                <h3>Eventos publicados</h3>
                            </div>

                            <div id="cardsEventos">
                                <?php foreach ($eventos as $key => $evento) { ?>
                                    <a href="<? $url ?>/public/evento.php?id=<?= $evento->getId() ?>">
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
                </div>
        <?php
        }
    }
        ?>
        <?php

        $anio = $usuario->getCurso()->getAnio();
        $division = $usuario->getCurso()->getDivision();

        $ruta = 'horario' . $anio . '_' . $division . '.pdf'; ?>

        <h2>Mi horario escolar</h2>

        <style>
            h2 {
                margin-bottom: 20px;
            }
        </style>

        <embed src="<?= $url ?>/assets/pdf/horarios/<?= $ruta ?>" type="application/pdf" width="100%" height="550px" />

            </main>

            <style>
                h1 {
                    margin-bottom: 40px;
                }

                main {
                    max-width: 950px;
                    width: 100%;
                    margin: auto;
                }

                footer {
                    margin-top: 80px;
                }
            </style>

            <script>
                document.addEventListener('DOMContentLoaded', () => removerAnimacion());
            </script>

            <?php include("{$root}/public/templates/footer.php"); ?>