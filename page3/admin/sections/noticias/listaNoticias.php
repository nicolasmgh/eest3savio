<?php

require_once($_SERVER['DOCUMENT_ROOT'] . "/eest3savio/page3/app/config/require.php");

$url = "//" . $_SERVER['HTTP_HOST'] . "/eest3savio/page3";
require_once("../../../admin/components/session.php");

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$noticiaDAL = new NoticiaDAL();
$usuarioDAL = new UsuarioDAL();

if ($accion == 'Borrar') {
    $id = (isset($_POST['id'])) ? $_POST['id'] : "";

    $noticia = $noticiaDAL->getNoticia($id);
    unlink("{$root}/assets/images/noticias/" . $noticia->getPortada());

    $noticiaDAL->eliminarNoticia($id);
    header('Location: listaNoticias.php');
}

include('../../templates/header.php');

$noticias = $noticiaDAL->getNoticiasArray();
?>

<main>
    <h1>Noticias</h1>

    <table id="table" class="cell-border">
        <thead>
            <th>ID</th>
            <th>Titulo</th>
            <th>Categoría</th>
            <th>Portada</th>
            <th>Contenido</th>
            <th>Fecha y hora</th>
            <th>Autor (id)</th>
            <th>Acción</th>
        </thead>
        <?php foreach ($noticias as $noticia) : ?>
            <tr>
                <td><?= $noticia->getId(); ?></td>
                <td><?= $noticia->getTitulo(); ?></td>
                <td><?= $noticia->getCategoria()->getCategoria(); ?></td>
                <td><img src="<?= $url ?>/assets/images/noticias/<?= $noticia->getPortada(); ?>" alt="" srcset=""></td>
                <td class="contenido"><?= $noticia->getContenido(); ?></td>
                <td><?= date_format($noticia->getFecha(), 'd-m-Y') . " " . date_format($noticia->getHora(), 'H:i:s') ?></td>

                <?php
                $usuario = $usuarioDAL->getUsuario(intval($noticia->getIdAutor()));
                $autor = $usuario->getNombre() . " " . $usuario->getApellido();
                ?>

                <td><?= $autor . " ({$noticia->getIdAutor()})"; ?></td>
                <td>
                    <form method="post" action="editarNoticia.php">
                        <a href="editarNoticia.php?id=<?= $noticia->getId() ?>">Editar noticia</a>
                    </form>

                    <form method="post">
                        <input type="hidden" name="id" value="<?php echo $noticia->getId() ?>">
                        <input type="submit" name="accion" value="Borrar">
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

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
</main>

<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">

<script>
    let table = new DataTable('#table');
</script>
<?php
// include('templates/footer.php');
?>