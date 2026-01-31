<?php
require_once(__DIR__ . '/../../config.php');

$post_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($post_id <= 0) {
    header('Location: ' . $url . '/admin/panel.php');
    exit;
}

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$dal = new EventoDAL();

switch ($accion) {
    case 'Aplicar cambios':
        // Validar token CSRF
        if (!AuthService::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            die('Token de seguridad inválido. Recarga la página e intenta de nuevo.');
        }

        $id = (isset($_POST['id'])) ? $_POST['id'] : "";
        $titulo = (isset($_POST['titulo'])) ? $_POST['titulo'] : "";
        $fecha = (isset($_POST['fecha'])) ? $_POST['fecha'] : "";
        $portada = (isset($_FILES['portada']['name'])) ? $_FILES['portada']['name'] : "";
        $contenido = (isset($_POST['contenido'])) ? $_POST['contenido'] : "";

        // Obtener evento actual para mantener portada y slug si no se sube nueva
        $eventoActual = $dal->getEvento(intval($post_id));
        $nombreArchivo = $eventoActual->getPortada();
        $slug = $eventoActual->getSlug();
        $idAutor = $eventoActual->getIdAutor();

        // Si se subió una nueva imagen, validarla
        if (!empty($portada)) {
            $uploadResult = UploadService::uploadOptimized(
                $_FILES['portada'],
                PUBLIC_PATH . "/assets/images/eventos",
                20 * 1024 * 1024 // 20MB máximo (se comprimirá a WebP)
            );
            
            if (!$uploadResult['success']) {
                $_SESSION['error'] = $uploadResult['error'];
                header("Location: editarEvento.php?id={$post_id}");
                exit;
            }
            
            // Eliminar imagen anterior
            $oldImage = PUBLIC_PATH . "/assets/images/eventos/" . $eventoActual->getPortada();
            if (file_exists($oldImage)) {
                unlink($oldImage);
            }
            
            $nombreArchivo = $uploadResult['filename'];
        }

        $eventoObj = new Evento($post_id, $titulo, new DateTime($fecha), $nombreArchivo, $contenido, $idAutor, $slug);
        $dal->updateEvento($eventoObj);
        header('Location: listaEventos.php');
        break;

    case 'Cancelar':
        header('Location: listaEventos.php');
        break;
}

include('../../templates/header.php');

$evento = $dal->getEvento(intval($post_id));

if (!is_object($evento)) {
    echo "El evento no se encontró.";
?>

    <br> <a href="<?= $url . '/admin/panel.php' ?>">Volver</a>

<?php
    exit;
};

?>


<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<link href="<?= $url ?>/app/lib/summernote/summernote-lite.min.css" rel="stylesheet">
<script src="<?= $url ?>/app/lib/summernote/summernote-lite.min.js"></script>

<link href="https://netdna.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.css" rel="stylesheet">
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.js"></script> -->
<script src="https://netdna.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.js"></script>
<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote.css" rel="stylesheet"> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.12/summernote.js"></script>
<script src="../../../app/lib/summernote-img-alt/lang/en-us.js"></script>
<script src="../../../app/lib/summernote-img-alt/summernote-image-attributes.js"></script>

<main>
    <form method="post" enctype="multipart/form-data">
        <?= AuthService::csrfField() ?>
        <h1>Editar evento</h1>
        <div>Id <input readonly name="id" value="<?= $evento->getId() ?>"></div>
        <div>Titulo <input type="text" name="titulo" id="titulo" placeholder="Titulo" value="<?= $evento->getTitulo() ?>"></div>
        <div>Fecha <input type="date" name="fecha" id="fecha" value="<?= date_format($evento->getFecha(), 'Y-m-d'); ?>"></div>
        <div>Portada <input type="file" name="portada" id="portada" value="<?= $evento->getPortada() ?>"></div>

        <div>Contenido <textarea readonly name="contenido" id="summernote" cols="30" rows="10" required><?= $evento->getContenido() ?></textarea></div>


        <script>
            $('#summernote').summernote({
                placeholder: '',
                tabsize: 2,
                height: 500,
                fontNames: ['Poppins'],
                addDefaultFonts: false,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'underline', 'clear']],
                    ['fontnames', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['codeview']],
                ],
                imageAttributes: {
                    icon: '<i class="note-icon-pencil"/>',
                    figureClass: 'figureClass',
                    figcaptionClass: 'captionClass',
                    captionText: 'Caption Goes Here.',
                },
                lang: 'en-US',
                popover: {
                    image: [
                        ['imagesize', ['imageSize100', 'imageSize50', 'imageSize25']],
                        ['remove', ['removeMedia']],
                        ['custom', ['imageAttributes']],
                    ],
                },
            });
        </script>

        <div class="submit">
            <input type="submit" value="Aplicar cambios" name="accion" id="agregar">
            <input type="submit" value="Cancelar" name="accion" id="cancelar">
        </div>
    </form>
</main>

<style>
    header .right a {
        color: #fff;
    }

    .megamenu .container {
        width: auto !important;
    }

    h1 {
        /* font-family: 'Red Hat Display', sans-serif !important; */
        font-size: 30px !important;
    }

    header ul {
        margin: 0;
    }

    header nav>ul>li>a {
        color: white !important;
    }

    body {
        font-family: 'Poppins', sans-serif !important;
    }

    main {
        margin-top: 100px;
        color: #252525;
        min-height: calc(100vh - 90px);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    select,
    option {
        width: 100%;
        padding: 10px 10px;
        border-radius: 8px;
        cursor: pointer;
        margin: 10px 0;
        font-family: 'Poppins', sans-serif !important;
    }

    textarea {
        border-radius: 8px;
    }

    div.note-editor {
        /* border-radius: 8px; */
        margin: 10px 0;

    }

    form {
        width: 950px;
        padding: 20px 40px;
        border-radius: 10px;
        box-shadow: 0 4px 10px #00000080;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    form>div {
        display: flex;
        flex-direction: column;
        font-size: 15px;
        width: 100%;
        margin: 10px 0;
    }

    form>div.submit {
        width: 100%;
        display: flex;
        flex-direction: row;
        justify-content: space-between;
    }

    input {
        margin: 10px 0;
        width: calc(100% - 24px);
        padding: 10px 10px;
        border: 2px solid #f2f2f2;
        border-radius: 8px;
        /* height: ; */
        font-family: 'Poppins', sans-serif !important;
        transition: .3s all;
        outline: none;
    }

    input:focus-visible {
        border: 2px solid black;
    }

    ::placeholder {
        color: #a1a1a1;
    }

    input[type="submit"] {
        width: 190px;
    }

    input[type="submit"] {
        border: none;
        background-color: #252525;
        color: white;
        cursor: pointer;
        transition: .3s all;
    }

    input[type="submit"]:hover {
        background-color: #000;
        transition: .3s all;
    }

    #cancelar {
        border: none;
        background-color: #FD3519;
        color: white;
        cursor: pointer;
        transition: .3s all;
        width: 90px;
    }

    #cancelar:hover {
        background-color: red;
        transition: .3s all;
    }

    /*     .submit {
        margin: 20px 0;
    } */
</style>