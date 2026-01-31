<?php
require_once __DIR__ . '/../../app/config/require.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: /eventos/');
    exit;
}

$eventoDAL = new EventoDAL();
$evento = $eventoDAL->getEvento((int) $id);

if (!$evento) {
    header('Location: /error.php');
    exit;
}

// Redirect a URL canónica con slug si no lo tiene
$urlActual = $_SERVER['REQUEST_URI'];
$urlCanonica = $evento->getUrl();

if (rtrim($urlActual, '/') !== rtrim($urlCanonica, '/')) {
    header("Location: $urlCanonica", true, 301);
    exit;
}

include(__DIR__ . '/../../app/views/header.php');

$usuarioDAL = new UsuarioDAL();
$autor = $usuarioDAL->getUsuario($evento->getIdAutor());
?>

<main class="max-width" id="evento">
    <section class="img">
        <img src="<?= $url ?>/assets/images/eventos/<?= $evento->getPortada() ?>" alt="" srcset="">
        <div class="max-width">
            <h1><?= $evento->getTitulo() ?></h1>
            <div class="fecha"><?= fechaEspanol(date_format($evento->getFecha(), 'd/m/Y')) ?>.</div>
        </div>
    </section>
    <section class="contenido" style="margin-top: 300px">
        <?= $evento->getContenido() ?>

        <div>
            <?php
            $fechaFormatoCalendario = date_format($evento->getFecha(), 'Ymd') . "T000000Z";
            $tituloFormatoCalendario = str_replace(" ", "%20", $evento->getTitulo());
            ?>

            <a download="<?= str_replace(" ", "-", $evento->getTitulo()) . "-" . $fechaFormatoCalendario ?>.ics" href="data:text/calendar;charset=utf-8,BEGIN:VCALENDAR%0D%0AVERSION:2.0%0D%0APRODID:-//EEST3-<?= $fechaFormatoCalendario ?>%0D%0A%0D%0ABEGIN:VEVENT%0D%0AUID:10%0D%0ADTSTART:<?= $fechaFormatoCalendario ?>%0D%0ADTSTAMP:<?= $fechaFormatoCalendario ?>%0D%0ASUMMARY:<?= $tituloFormatoCalendario ?>%0ADESCRIPTION:<?= "Un evento sapeeee" ?>%0D%0ALOCATION:Maquinista%20Savio%0D%0AEND:VEVENT%0D%0A%0D%0AEND:VCALENDAR">Agregar evento al calendario</a>

        </div>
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

    #evento {
        margin-top: 0 !important;
    }

    #evento .img img {
        max-width: 100% !important;
        width: 100vw !important;
        height: 100%;
        border-radius: 0 !important;
        height: 100% !important;
        object-fit: cover !important;
        filter: brightness(.2);
    }

    main {
        width: 100%;
        margin-bottom: 40px !important;
    }

    .img {
        height: 300px !important;
        width: 100vw !important;
        max-width: 100%;
        border-radius: 0 !important;
        position: absolute !important;
        left: 0 !important;
        right: 0 !important;
        padding: 0 !important;
    }

    .img>div {
        position: absolute;
        bottom: 0;
        right: 0;
        left: 0;
        margin-bottom: 20px;
    }

    main img {
        width: 100%;
        height: auto;
        max-height: 300px;
        object-fit: cover;
        box-shadow: 0 4px 10px #00000025;
    }

    .img>div h1 {
        font-size: 50px !important;
        color: white;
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
</style>

<?php include(__DIR__ . "/../../app/views/footer.php"); ?>
