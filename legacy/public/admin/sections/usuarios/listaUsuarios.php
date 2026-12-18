<?php
require_once(__DIR__ . '/../../config.php');

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$usuarioDAL = new UsuarioDAL();

switch ($accion) {
    case 'Borrar':
        // Validar token CSRF
        if (!AuthService::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            die('Token de seguridad inválido.');
        }
        
        $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
        if ($id > 0) {
            $usuarioDAL->eliminarUsuario($id);
        }
        header('Location: listaUsuarios.php');
        exit;
    case 'Aplicar cambios':
        break;
}

include('../../templates/header.php');
$usuarios = $usuarioDAL->getUsuariosArray();

?>

<main id="main-content" role="main">
    <h1>Usuarios</h1>
    <table id="table" class="cell-border" aria-label="Lista de usuarios del sistema">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Nombre</th>
                <th scope="col">Apellido</th>
                <th scope="col">Correo</th>
                <th scope="col">Legajo</th>
                <th scope="col">Curso (id)</th>
                <th scope="col">Tipo de cuenta (id)</th>
                <th scope="col">Fecha de alta</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($usuarios as $usuario) : ?>
            <tr>
                <td><?= $usuario->getId(); ?></td>
                <td><?= htmlspecialchars($usuario->getNombre()); ?></td>
                <td><?= htmlspecialchars($usuario->getApellido()); ?></td>
                <td class="contenido"><?= htmlspecialchars($usuario->getCorreo()); ?></td>
                <td><?= $usuario->getLegajo() == NULL ? "No corresponde" : htmlspecialchars($usuario->getLegajo()); ?></td>
                <td>
                    <?php
                    echo $usuario->getCurso()->getAnio() != 0
                        ? $usuario->getCurso()->getAnio() . "°" . $usuario->getCurso()->getDivision() . " (" . $usuario->getCurso()->getId() . ")"
                        : "No corresponde";
                    ?>
                </td>
                <td><?= htmlspecialchars($usuario->getTipoCuenta()->getTipoCuenta()) . " (" . $usuario->getTipoCuenta()->getId() . ")" ?></td>
                <td>
                    <time datetime="<?= $usuario->getFechaAlta()->format('Y-m-d') ?>">
                        <?= date_format($usuario->getFechaAlta(), "d/m/Y") ?>
                    </time>
                </td>
                <td class="acciones">
                    <a href="editarUsuario.php?id=<?= $usuario->getId() ?>" 
                       class="btn-editar"
                       aria-label="Editar usuario: <?= htmlspecialchars($usuario->getNombre() . ' ' . $usuario->getApellido()) ?>">
                        Editar
                    </a>

                    <form method="post" onsubmit="return confirm('¿Estás seguro de que deseas borrar este usuario?');">
                        <?= AuthService::csrfField() ?>
                        <input type="hidden" name="id" value="<?= $usuario->getId() ?>">
                        <button type="submit" 
                                name="accion" 
                                value="Borrar" 
                                class="btn-borrar"
                                aria-label="Borrar usuario: <?= htmlspecialchars($usuario->getNombre() . ' ' . $usuario->getApellido()) ?>">
                            Borrar
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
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

    .contenido::-webkit-scrollbar-track {
        border-radius: 4px;
    }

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

    .acciones {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .btn-editar,
    .btn-borrar {
        padding: 5px 10px;
        border-radius: 4px;
        text-decoration: none;
        text-align: center;
        font-size: 12px;
        cursor: pointer;
        border: none;
        font-family: 'Poppins', sans-serif;
    }

    .btn-editar {
        background-color: #3c4073;
        color: white !important;
    }

    .btn-borrar {
        background-color: #dc3545;
        color: white;
    }

    .btn-editar:hover,
    .btn-borrar:hover {
        opacity: 0.9;
    }

    .btn-editar:focus-visible,
    .btn-borrar:focus-visible {
        outline: 2px solid #252525;
        outline-offset: 2px;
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