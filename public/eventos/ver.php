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
    header('Location: /error/');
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

$fechaFormateada = fechaEspanol(date_format($evento->getFecha(), 'd/m/Y'));
$fechaFormatoCalendario = date_format($evento->getFecha(), 'Ymd') . "T000000Z";
$tituloFormatoCalendario = rawurlencode($evento->getTitulo());
$tituloArchivo = str_replace(" ", "-", $evento->getTitulo());
?>

<main id="main-content" class="max-width" id="evento">
    <article aria-labelledby="evento-titulo">
        <header class="img">
            <img src="<?= $url ?>/assets/images/eventos/<?= htmlspecialchars($evento->getPortada()) ?>" 
                 alt="Imagen de portada del evento" />
            <div class="max-width">
                <h1 id="evento-titulo"><?= htmlspecialchars($evento->getTitulo()) ?></h1>
                <time class="fecha" datetime="<?= $evento->getFecha()->format('Y-m-d') ?>">
                    <?= $fechaFormateada ?>
                </time>
            </div>
        </header>
        <section class="contenido" style="margin-top: 300px" aria-label="Detalles del evento">
            <?= $evento->getContenido() ?>

            <div class="acciones">
                <a download="<?= $tituloArchivo ?>-<?= $fechaFormatoCalendario ?>.ics" 
                   href="data:text/calendar;charset=utf-8,BEGIN:VCALENDAR%0D%0AVERSION:2.0%0D%0APRODID:-//EEST3-<?= $fechaFormatoCalendario ?>%0D%0A%0D%0ABEGIN:VEVENT%0D%0AUID:10%0D%0ADTSTART:<?= $fechaFormatoCalendario ?>%0D%0ADTSTAMP:<?= $fechaFormatoCalendario ?>%0D%0ASUMMARY:<?= $tituloFormatoCalendario ?>%0ADESCRIPTION:Evento%20de%20EEST%20N%C2%B03%20Eva%20Per%C3%B3n%0D%0ALOCATION:EEST%20N%C2%B03%20Eva%20Per%C3%B3n%0D%0AEND:VEVENT%0D%0A%0D%0AEND:VCALENDAR"
                   class="btn-calendar"
                   aria-label="Descargar evento <?= htmlspecialchars($evento->getTitulo()) ?> para agregar al calendario">
                    <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    Agregar al calendario
                </a>
            </div>
        </section>
    </article>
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
