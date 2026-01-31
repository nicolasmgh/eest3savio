<?php
require_once(__DIR__ . '/../../config.php');

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$noticiaDAL = new NoticiaDAL();
$usuarioDAL = new UsuarioDAL();

if ($accion == 'Borrar') {
    // Validar token CSRF
    if (!AuthService::validateCsrfToken($_POST['csrf_token'] ?? null)) {
        die('Token de seguridad inválido.');
    }
    
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    if ($id > 0) {
        $noticia = $noticiaDAL->getNoticia($id);
        if ($noticia && $noticia->getPortada()) {
            $imagePath = "{$root}/assets/images/noticias/" . $noticia->getPortada();
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }
        $noticiaDAL->eliminarNoticia($id);
    }
    header('Location: listaNoticias.php');
    exit;
}

include('../../templates/header.php');

$noticias = $noticiaDAL->getNoticiasArray();
?>

<main id="main-content" role="main">
    <h1>Noticias</h1>

    <table id="table" class="cell-border" aria-label="Lista de noticias del sitio">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Titulo</th>
                <th scope="col">Categoría</th>
                <th scope="col">Portada</th>
                <th scope="col">Contenido</th>
                <th scope="col">Fecha y hora</th>
                <th scope="col">Autor (id)</th>
                <th scope="col">Acción</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($noticias as $noticia) : ?>
            <tr>
                <td><?= $noticia->getId(); ?></td>
                <td><?= htmlspecialchars($noticia->getTitulo()); ?></td>
                <td><?= htmlspecialchars($noticia->getCategoria()->getCategoria()); ?></td>
                <td>
                    <img src="<?= $url ?>/assets/images/noticias/<?= $noticia->getPortada(); ?>" 
                         alt="Portada de: <?= htmlspecialchars($noticia->getTitulo()); ?>">
                </td>
                <td class="contenido"><?= $noticia->getContenido(); ?></td>
                <td>
                    <time datetime="<?= $noticia->getFecha()->format('Y-m-d') . 'T' . $noticia->getHora()->format('H:i:s') ?>">
                        <?= date_format($noticia->getFecha(), 'd-m-Y') . " " . date_format($noticia->getHora(), 'H:i:s') ?>
                    </time>
                </td>

                <?php
                $usuario = $usuarioDAL->getUsuario(intval($noticia->getIdAutor()));
                $autor = $usuario->getNombre() . " " . $usuario->getApellido();
                ?>

                <td><?= htmlspecialchars($autor) . " ({$noticia->getIdAutor()})"; ?></td>
                <td class="acciones">
                    <a href="editarNoticia.php?id=<?= $noticia->getId() ?>" 
                       class="btn-editar"
                       aria-label="Editar noticia: <?= htmlspecialchars($noticia->getTitulo()) ?>">
                        Editar
                    </a>

                    <form method="post" onsubmit="return confirm('¿Estás seguro de que deseas borrar esta noticia?');">
                        <?= AuthService::csrfField() ?>
                        <input type="hidden" name="id" value="<?= $noticia->getId() ?>">
                        <button type="submit" 
                                name="accion" 
                                value="Borrar" 
                                class="btn-borrar"
                                aria-label="Borrar noticia: <?= htmlspecialchars($noticia->getTitulo()) ?>">
                            Borrar
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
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

        /* Estilos para acciones */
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