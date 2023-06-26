<?php

include('../../template/header.php');
require_once('/Apache24/htdocs/eest3savio/page/admin/section/require.php');

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$eventoDAL = new EventoDAL();
$usuarioDAL = new UsuarioDAL();

if ($accion == 'borrar') {
    $id = (isset($_POST['id'])) ? $_POST['id'] : "";

    $evento = $eventoDAL->getEvento($id);
    unlink("../../../img/eventos/" . $evento->getPortada());

    $eventoDAL->eliminarEvento($id);
    header('Location: listaEventos.php');
}

$eventos = $eventoDAL->getEventosArray();
?>

<h1>Eventos</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Titulo</th>
        <th>Fecha</th>
        <th>Portada</th>
        <th>Contenido</th>
        <th>Autor (id)</th>
        <th>Acción</th>
    </tr>
    <?php foreach ($eventos as $evento) : ?>
        <tr>
            <td><?= $evento->getId(); ?></td>
            <td><?= $evento->getTitulo(); ?></td>
            <td><?= date_format($evento->getFecha(), 'd/m/Y'); ?></td>
            <td>
                <img src="../../../img/eventos/<?= $evento->getPortada(); ?>" alt="">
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
        height: 100px;
        object-fit: cover;
    }
</style>
<?php
// include('templates/footer.php');
?>