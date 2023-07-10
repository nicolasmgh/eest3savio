<?php include("templates/header.php");

$post_id = $_GET['id'];
$eventoDAL = new EventoDAL();
$evento = $eventoDAL->getEvento(intval($post_id));

$usuarioDAL = new UsuarioDAL();
$autor = $usuarioDAL->getUsuario($evento->getIdAutor());
?>

<main class="max-width" id="evento">
    <section class="top" style="padding-top: 40px">
        <div>
            <h1><?= $evento->getTitulo() ?></h1>
        </div>
        <div class="fecha">Por <a href="<?= $url ?>/public/usuario.php?id=<?= $autor->getId() ?>"><?= $autor->getNombre() . " " . $autor->getApellido() ?></a>. <?= fechaEspanol(date_format($evento->getFecha(), 'd/m/Y')) ?></div>
    </section>
    <section class="img">
        <img src="<?= $url ?>/assets/images/eventos/<?= $evento->getPortada() ?>" alt="" srcset="">
    </section>
    <section class="contenido">
        <?= $evento->getContenido() ?>
    </section>

    <section>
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



    </section>
</main>

<style>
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
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => removerAnimacion());
</script>
<?php include("{$root}/public/templates/footer.php"); ?>