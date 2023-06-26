<?php

include('../../template/header.php');
require_once('/Apache24/htdocs/eest3savio/page/admin/section/require.php');

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$noticiaDAL = new NoticiaDAL();
$usuarioDAL = new UsuarioDAL();

if ($accion == 'borrar') {
    $id = (isset($_POST['id'])) ? $_POST['id'] : "";

    $noticia = $noticiaDAL->getNoticia($id);
    unlink("../../../img/noticias/" . $noticia->getPortada());

    $noticiaDAL->eliminarNoticia($id);
    header('Location: listaNoticias.php');
}

$noticias = $noticiaDAL->getNoticiasArray();
?>

<h1>Noticias</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Titulo</th>
        <th>Categoría</th>
        <th>Portada</th>
        <th>Contenido</th>
        <th>Fecha y hora</th>
        <th>Autor (id)</th>
        <th>Acción</th>
    </tr>
    <?php foreach ($noticias as $noticia) : ?>
        <tr>
            <td><?= $noticia->getId(); ?></td>
            <td><?= $noticia->getTitulo(); ?></td>
            <td><?= $noticia->getCategoria()->getCategoria(); ?></td>
            <td><img src="../../../img/noticias/<?= $noticia->getPortada(); ?>" alt="" srcset=""></td>
            <td><?= $noticia->getContenido(); ?></td>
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
                    <input type="submit" name="accion" value="borrar">
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<style>
    table {
        border: 1px solid #000;
        border-collapse: collapse;
    }

    table tr td:last-child {
        display: flex;
    }

    td,
    th {
        padding: 5px 10px;
        border: 1px solid #000;
    }

    td form {
        margin: 5px;
    }

    img {
        max-height: 40px;
        object-fit: cover;
    }
</style>

<?php
// include('templates/footer.php');
?>