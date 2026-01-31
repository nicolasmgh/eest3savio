<?php

include(__DIR__ . '/../../app/views/header.php');

$post_id = $_GET['id'] ?? null;

if (!$post_id) {
    header('Location: /');
    exit;
}

$usuarioDAL = new UsuarioDAL();
$usuario = $usuarioDAL->getUsuario(intval($post_id));

$noticiaDAL = new NoticiaDAL();
$noticias = $noticiaDAL->getNoticiasArray(1000, intval($post_id));

$eventoDAL = new EventoDAL();
$eventos = $eventoDAL->getEventosArray(1000, intval($post_id));

if (!is_object($usuario)) {
?>
    <main id="main-content" class="max-width" role="main">
        <h1 style="margin-top: 80px">Este usuario no existe.</h1>
        <p><a href="/">Volver al inicio</a></p>
    </main>
<?php
} else {
    $nombreCompleto = htmlspecialchars($usuario->getNombre() . " " . $usuario->getApellido());
    $tienePermisoVer = $usuario->getTipoCuenta()->getTipoCuenta() == "Administrador" 
                    || $usuario->getTipoCuenta()->getTipoCuenta() == "Mago" 
                    || ($usuario->getId() == $post_id && isset($idUsuario) && $idUsuario == $post_id);
    
    if ($tienePermisoVer) {
?>
        <main id="main-content" class="max-width" role="main">
            <h1 style="margin-top: 80px"><?= $nombreCompleto ?></h1>
<?php
    } else {
?>
            <main id="main-content" class="max-width" role="main">
                <h1 style="margin-top: 80px">No tenés permisos para ver este perfil.</h1>
                <p><a href="/">Volver al inicio</a></p>
<?php
    }

    $esAutor = $usuario->getTipoCuenta()->getTipoCuenta() == "Administrador" 
            || $usuario->getTipoCuenta()->getTipoCuenta() == "Mago";
    
    if ($esAutor) {
?>
                <div>
                    <section class="padding" style="background: #ffffff" aria-labelledby="noticias-publicadas">
                        <div id="noticias" class="max-width" style="align-items: flex-start">
                            <div class="texto" style="text-align: left">
                                <h2 id="noticias-publicadas">Noticias publicadas</h2>
                            </div>

                            <div id="cardsNoticias" role="list">
                                <?php foreach ($noticias as $key => $noticia) { ?>
                                    <article class="cardNoticia <?= $key == 0 ? 'grande' : 'chica' ?>" role="listitem">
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
                            </div>
                        </div>
                    </section>

                    <section class="padding" style="background: #ffffff" aria-labelledby="eventos-publicados">
                        <div id="eventos" class="max-width" style="align-items: flex-start; padding-top: 80px">
                            <div class="texto" style="text-align: left">
                                <h2 id="eventos-publicados">Eventos publicados</h2>
                            </div>

                            <div id="cardsEventos" role="list">
                                <?php foreach ($eventos as $key => $evento) { ?>
                                    <article class="cardEvento <?= $key == 0 ? 'grande' : 'chica'; ?>" role="listitem">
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
                            </div>
                        </div>
                    </section>
                </div>
<?php
    }
}
?>

<?php if (is_object($usuario) && $tienePermisoVer) : ?>
    <?php
    $anio = $usuario->getCurso()->getAnio();
    $division = $usuario->getCurso()->getDivision();
    $ruta = 'horario' . $anio . '_' . $division . '.pdf';
    ?>

    <section aria-labelledby="horario-escolar">
        <h2 id="horario-escolar">Mi horario escolar</h2>
        <embed src="<?= $url ?>/assets/pdf/horarios/<?= $ruta ?>" 
               type="application/pdf" 
               width="100%" 
               height="550px"
               title="Horario escolar de <?= $nombreCompleto ?>" />
    </section>
<?php endif; ?>

        </main>

<style>
    h1 { margin-bottom: 40px; }
    h2 { margin-bottom: 20px; }
    main { max-width: 950px; width: 100%; margin: auto; }
    footer { margin-top: 80px; }
    
    .cardNoticia a:focus,
    .cardEvento a:focus {
        outline: 3px solid var(--azulOscuro);
        outline-offset: 2px;
    }
</style>

<script>document.addEventListener('DOMContentLoaded', () => removerAnimacion());</script>

<?php include(__DIR__ . "/../../app/views/footer.php"); ?>
