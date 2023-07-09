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