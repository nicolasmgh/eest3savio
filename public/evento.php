<?php include("templates/header.php");

$post_id = $_GET['id'];
$eventoDAL = new EventoDAL();
$evento = $eventoDAL->getEvento(intval($post_id));

$usuarioDAL = new UsuarioDAL();
$autor = $usuarioDAL->getUsuario($evento->getIdAutor());
?>

<main class="max-width" id="evento">
    <section class="img">
        <img src="<?= $url ?>/assets/images/eventos/<?= $evento->getPortada() ?>" alt="" srcset="">
        <div class="max-width">
            <h1><?= $evento->getTitulo() ?></h1>
            <div class="fecha"><!-- Por <a href="<?= $url ?>/public/usuario.php?id=<?= $autor->getId() ?>"><?= $autor->getNombre() . " " . $autor->getApellido() ?></a>. --> <?= fechaEspanol(date_format($evento->getFecha(), 'd/m/Y')) ?>.</div>
        </div>
    </section>
    <section class="contenido" style="margin-top: 300px">
        <?= $evento->getContenido() ?>

        <div>
            <?php
            $fechaFormatoCalendario = date_format($evento->getFecha(), 'Ymd') . "T000000Z";
            $tituloFormatoCalendario = str_replace(" ", "%20", $evento->getTitulo());
            ?>
            <!-- <a href="data:text/calendar;charset=utf-8,DATE:<?= $fechaFormatoCalendario ?>000000Z&amp;SUMMARY:<?= $tituloFormatoCalendario ?>">Agregar evento al calendario</a> -->
            <!-- <a href="data:text/calendar;charset=utf-8,VERSION:2.0%0D%0APRODID:-//OpenAI//ChatGPT//EN%0D%0AUID:1234567890%0D%0ADTSTAMP:20230710T120000Z%0D%0ASUMMARY:Fiesta%20de%20la%20milanesa">Agregar evento al calendario</a> -->
            <!-- <a download="<?= str_replace(" ", "-", $evento->getTitulo()) . "-" . $fechaFormatoCalendario ?>.ics" href="data:text/calendar;charset=utf-8,%0ABEGIN:VCALENDAR%0AVERSION:2.0%0ABEGIN:VEVENT%0ADTSTART:<?= $fechaFormatoCalendario ?>T000000Z%0ASUMMARY:<?= $tituloFormatoCalendario ?>%0AEND:VEVENT%0AEND:VCALENDAR">Agregar evento al calendario</a> -->
            <!-- <a download="<?= str_replace(" ", "-", $evento->getTitulo()) . "-" . $fechaFormatoCalendario ?>.ics" href="data:text/calendar;charset=utf-8,%0ABEGIN:VCALENDAR%0AVERSION:2.0%0ABEGIN:VEVENT%0ADTSTART:<?= $fechaFormatoCalendario ?>%0ASUMMARY:<?= $tituloFormatoCalendario ?>%0ALOCATION:<?= "Maquinista%20Savio" ?>%0AEND:VEVENT%0AEND:VCALENDAR">Agregar evento al calendario</a> -->

            <!-- <a download="<?= str_replace(" ", "-", $evento->getTitulo()) . "-" . $fechaFormatoCalendario ?>.ics" href="data:text/calendar;charset=utf-8,BEGIN:VCALENDAR%0AVERSION:2.0%0APRODID:-//EEST3-<?= $fechaFormatoCalendario ?>%0A%0ABEGIN:VEVENT%0AUID:10%0ADTSTART:<?= $fechaFormatoCalendario ?>%0ADTSTAMP:<?= $fechaFormatoCalendario ?>%0ASUMMARY:<?= $tituloFormatoCalendario ?>%0ALOCATION:Maquinista%20Savio%0AEND:VEVENT%0A%0AEND:VCALENDAR">Agregar evento al calendario</a> -->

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
        /* filter: brightness(.8) !important; */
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
        /* width: 100%; */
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
</style>

<style>
    main {
        width: 100%;
        margin-bottom: 40px !important;
    }

    /*     main img {
        width: 100%;
        height: auto;
        max-height: 300px;
        object-fit: cover;
        box-shadow: 0 4px 10px #00000025;
    } */
</style>

<!-- <script>
    document.addEventListener('DOMContentLoaded', () => removerAnimacion());
</script> -->
<?php include("{$root}/public/templates/footer.php"); ?>