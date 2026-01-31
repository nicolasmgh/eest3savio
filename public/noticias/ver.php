<?php
require_once __DIR__ . '/../../app/config/require.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: /noticias/');
    exit;
}

$noticiaDAL = new NoticiaDAL();
$noticia = $noticiaDAL->getNoticia((int) $id);

if (!$noticia) {
    header('Location: /error.php');
    exit;
}

// Redirect a URL canónica con slug si no lo tiene
$urlActual = $_SERVER['REQUEST_URI'];
$urlCanonica = $noticia->getUrl();

if (rtrim($urlActual, '/') !== rtrim($urlCanonica, '/')) {
    header("Location: $urlCanonica", true, 301);
    exit;
}

include(__DIR__ . '/../../app/views/header.php');

$usuarioDAL = new UsuarioDAL();
$autor = $usuarioDAL->getUsuario($noticia->getIdAutor());
?>

<main class="max-width" id="noticia">
    <section class="img">
        <img src="<?= $url ?>/assets/images/noticias/<?= $noticia->getPortada() ?>" alt="" srcset="">
        <div class="max-width">
            <a href="/noticias/"><?= $noticia->getCategoria()->getCategoria() ?></a>
            <h1><?= $noticia->getTitulo() ?></h1>
            Por <a href="<?= $url ?>/usuario.php?id=<?= $autor->getId() ?>"><?= $autor->getNombre() . " " . $autor->getApellido() ?></a>. <?= fechaEspanol(date_format($noticia->getFecha(), 'd/m/Y')) . " - " . date_format($noticia->getHora(), 'h:i:s') ?>.
        </div>
    </section>
    <section class="contenido" style="margin-top: 300px">
        <?= $noticia->getContenido() ?>
    </section>
</main>

<style>
    .img a,
    .img {
        color: white !important;
    }

    header.headerTransparente #cuenta svg {
        filter: invert(1);
    }

    #noticia {
        margin-top: 0 !important;
    }

    #noticia .img img {
        max-width: 100% !important;
        width: 100vw !important;
        height: 100%;
        border-radius: 0 !important;
        height: 100% !important;
        object-fit: cover !important;
        filter: brightness(.2);
        /* filter: brightness(.4); */
    }

    .img {
        height: 300px !important;
        width: 100vw !important;
        max-width: 100%;
        border-radius: 0px !important;
        /* filter: brightness(.8) !important; */
        position: absolute !important;
        left: 0 !important;
        right: 0 !important;
        padding: 0 !important;
        color: white;
    }

    .img>div {
        position: absolute;
        bottom: 0;
        right: 0;
        left: 0;
        /* width: 100%; */
        margin-bottom: 20px;
        border-radius: 0 !important;
    }

    main.max.width#noticia>a {
        color: white !important;
    }

    .img>div h1 {
        font-size: 50px !important;
        color: white;
    }

    .contenido p {
        margin: 20px 0 50px 0 !important;
    }

    .contenido img {
        max-width: 100%;
    }

    main {
        width: 100%;
        margin-bottom: 40px !important;
    }

    main img {
        width: 100%;
        height: auto;
        max-height: 300px;
        object-fit: cover;
        box-shadow: 0 4px 10px #00000025;
    }

    .contenido p {
        margin: 20px 0 20px 0 !important;
    }

    .contenido h2 {
        margin: 20px 0 40px 0;
    }

    .contenido div {
        margin-top: 80px;
    }

    @media (max-width: 1024px) {
        .img>div h1 {
            font-size: 40px !important;
        }

        .img>div {
            margin: 20px;
        }

        main {
            max-width: calc(100vw - 80px) !important;
        }

        figure {
            width: 100%;
            margin: auto;
        }


    }

    @media (max-width: 768px) {
        .img>div h1 {
            font-size: 30px !important;
        }
    }

    main img {
        margin: 0 !important;
    }

    img+figcaption {
        font-size: 13px
    }

    /*     .contenido>*,
    figure {
        width: 100px !important;
        margin: 0 !important;
    } */
</style>

<?php include(__DIR__ . "/../../app/views/footer.php"); ?>
