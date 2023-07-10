<?php
require_once($_SERVER['DOCUMENT_ROOT'] . "/eest3savio/page3/app/config/require.php");

$url = "//" . $_SERVER['HTTP_HOST'] . "/eest3savio/page3";
require_once("../../../admin/components/session.php");

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$eventoDAL = new EventoDAL();
$usuarioDAL = new UsuarioDAL();

if ($accion == 'borrar') {
    $id = (isset($_POST['id'])) ? $_POST['id'] : "";

    $evento = $eventoDAL->getEvento($id);
    unlink("{$root}/assets/images/eventos/" . $evento->getPortada());

    $eventoDAL->eliminarEvento($id);
    header('Location: listaEventos.php');
}

include('../../templates/header.php');
$eventos = $eventoDAL->getEventosArray();
?>

<main>
    <h1>Eventos</h1>

    <table id="table" class="cell-border">
        <thead>
            <th>ID</th>
            <th>Titulo</th>
            <th>Fecha</th>
            <th>Portada</th>
            <th>Contenido</th>
            <th>Autor (id)</th>
            <th>Acción</th>
        </thead>
        <?php foreach ($eventos as $evento) : ?>
            <tr>
                <td><?= $evento->getId(); ?></td>
                <td><?= $evento->getTitulo(); ?></td>
                <td><?= date_format($evento->getFecha(), 'd/m/Y'); ?></td>
                <td>
                    <img src="<?= $url ?>/assets/images/eventos/<?= $evento->getPortada(); ?>" alt="">
                </td>
                <td><?= $evento->getContenido(); ?></td>
                <?php
                $usuario = $usuarioDAL->getUsuario(intval($evento->getIdAutor()));
                $autor = $usuario->getNombre() . " " . $usuario->getApellido();
                ?>
                <td><?= $autor . " ({$evento->getIdAutor()})"; ?></td>
                <td>
                    <form method="post" action="editarEvento.php">
                        <a href="editarEvento.php?id=<?= $evento->getId() ?>">Editar evento</a>
                    </form>

                    <form method="post">
                        <input type="hidden" name="id" value="<?php echo $evento->getId() ?>">
                        <input type="submit" name="accion" value="borrar">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</main>

<style>
    th:nth-child(6) {
        min-width: 90px;
    }

    th:nth-child(7) {
        min-width: 70px;
    }

    table {
        font-size: 13px
    }

    .contenido::-webkit-scrollbar {
        width: 7px;
        height: 7px;
    }

    /* Track */
    .contenido::-webkit-scrollbar-track {
        border-radius: 4px;
    }

    /* Handle */
    .contenido::-webkit-scrollbar-thumb {
        background: #25252566;
        border-radius: 4px;
    }

    td {
        max-height: 400px;
        max-width: 200px;
    }

    td.contenido {
        overflow: scroll;
    }

    .td form {
        margin: 0px;
    }

    figure {
        margin: 0 !important;
    }

    table img {
        height: 100px !important;
        width: 100px !important;
        object-fit: cover;
        object-position: center;
    }

    main {
        margin-top: 90px;
    }

    body {
        width: 100%;
        max-width: 950px;
        margin: auto !important;
    }

    body,
    main a {
        color: #252525;
    }
</style>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">

<script>
    let table = new DataTable('#table');
</script>
<?php
// include('templates/footer.php');
?>