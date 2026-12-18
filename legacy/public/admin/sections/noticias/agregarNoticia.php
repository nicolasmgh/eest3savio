<?php
require_once(__DIR__ . '/../../config.php');


$titulo = (isset($_POST['titulo'])) ? $_POST['titulo'] : "";
$categoria = (isset($_POST['categoria'])) ? $_POST['categoria'] : "";

$fecha = new DateTime();
$nuevaFecha = $fecha->format('Y-m-d');
$hora = $fecha->format('H:i:s');

$portada = (isset($_FILES['portada']['name'])) ? $_FILES['portada']['name'] : "";
$contenido = (isset($_POST['contenido'])) ? $_POST['contenido'] : "";

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$categoriaDAL = new CategoriaDAL();

switch ($accion) {
    case 'Agregar':
        // Validar token CSRF
        if (!AuthService::validateCsrfToken($_POST['csrf_token'] ?? null)) {
            die('Token de seguridad inválido. Recarga la página e intenta de nuevo.');
        }
        
        // Validar y subir imagen
        if (empty($_FILES['portada']['name'])) {
            $_SESSION['error'] = 'Debe seleccionar una imagen de portada.';
            header('Location: agregarNoticia.php');
            exit;
        }
        
        $uploadResult = UploadService::uploadOptimized(
            $_FILES['portada'],
            PUBLIC_PATH . "/assets/images/noticias",
            20 * 1024 * 1024 // 20MB máximo (se comprimirá a WebP)
        );
        
        if (!$uploadResult['success']) {
            $_SESSION['error'] = $uploadResult['error'];
            header('Location: agregarNoticia.php');
            exit;
        }
        
        $nombreArchivo = $uploadResult['filename'];
        $fechaObj = new DateTime();

        $categoriaObj = $categoriaDAL->getCategoria(intval($categoria));

        $noticia = new Noticia(0, $titulo, '', $categoriaObj, $nombreArchivo, $contenido, new DateTime($nuevaFecha), new DateTime($hora), $idUsuario);

        $noticiaDAL = new NoticiaDAL();
        $noticiaDAL->insertNoticia($noticia);

        // Obtener el slug generado para la noticia
        $slug = generarSlug($titulo);
        $noticia->setSlug($slug);

        // Enviar newsletter a los suscriptores
        $enviarNewsletter = isset($_POST['enviar_newsletter']) && $_POST['enviar_newsletter'] === '1';
        
        if ($enviarNewsletter) {
            require_once __DIR__ . '/../../../../app/modules/NewsletterService.php';
            $newsletterService = new NewsletterService();
            $resultado = $newsletterService->notificarNuevaNoticia($noticia);
            
            // Guardar resultado en sesión para mostrar mensaje
            $_SESSION['newsletter_resultado'] = $resultado;
        }

        header('Location: agregarNoticia.php?exito=1' . ($enviarNewsletter ? '&newsletter=1' : ''));
        exit;
}

include('../../templates/header.php');

$categoriasArray = $categoriaDAL->getCategoriasArray();
?>

<style>
    #loader-2 span {
        display: inline-block;
        width: 20px;
        height: 20px;
        border-radius: 100%;
        background-color: black;
        margin: 35px 5px;
    }

    #loader-2 span:nth-child(1) {
        animation: bounce 1s ease-in-out infinite;
    }

    #loader-2 span:nth-child(2) {
        animation: bounce 1s ease-in-out 0.33s infinite;
    }

    #loader-2 span:nth-child(3) {
        animation: bounce 1s ease-in-out 0.66s infinite;
    }

    @keyframes bounce {

        0%,
        75%,
        100% {
            -webkit-transform: translateY(0);
            -ms-transform: translateY(0);
            -o-transform: translateY(0);
            transform: translateY(0);
        }

        25% {
            -webkit-transform: translateY(-20px);
            -ms-transform: translateY(-20px);
            -o-transform: translateY(-20px);
            transform: translateY(-20px);
        }
    }
</style>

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
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; width: 950px; box-sizing: border-box;">
            <strong>Error:</strong> <?= htmlspecialchars($_SESSION['error']) ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_GET['exito']) && $_GET['exito'] === '1'): ?>
        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; width: 950px; box-sizing: border-box;">
            <strong>¡Noticia agregada con éxito!</strong>
            <?php if (isset($_GET['newsletter']) && isset($_SESSION['newsletter_resultado'])): 
                $resultado = $_SESSION['newsletter_resultado'];
                unset($_SESSION['newsletter_resultado']);
            ?>
                <br>Newsletter enviado a <?= $resultado['enviados'] ?> suscriptores.
                <?php if ($resultado['errores'] > 0): ?>
                    (<?= $resultado['errores'] ?> errores)
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <?= AuthService::csrfField() ?>
        <h1>Agregar noticia</h1>

        <div>Título <input placeholder="Título de la noticia" type="text" name="titulo" id="" value="<?php echo $titulo ?>" required></div>

        <div>Categoría
            <select name="categoria" id="categoria">

                <option value="" disabled selected>Seleccione una opción</option>
                <?php foreach ($categoriasArray as $categoria) : ?>
                    <option value="<?= $categoria->getId() ?>"><?= $categoria->getCategoria() ?></option>
                <?php endforeach ?>
            </select>
        </div>

        <div>Portada (archivo de imagen para la noticia)<input type="file" name="portada" id="" value="<?php echo $portada ?>"></div>
        <div>Contenido <textarea readonly name="contenido" id="summernote" cols="30" rows="10"><?php echo $contenido ?></textarea></div>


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

        <div class="newsletter-option">
            <label>
                <input type="checkbox" name="enviar_newsletter" value="1" checked>
                Enviar notificación a suscriptores del newsletter
            </label>
        </div>

        <div class="submit">
            <input type="submit" value="Agregar" name="accion" id="agregar">
            <input type="reset" value="Reiniciar" name="accion" id="Reiniciar">
        </div>
    </form>
</main>

<style>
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

    input[type="reset"] {
        border: none;
        background-color: #FD3519;
        color: white;
        cursor: pointer;
        transition: .3s all;
        width: 90px;
    }

    input[type="reset"]:hover {
        background-color: red;
        transition: .3s all;
    }

    .newsletter-option {
        width: 100%;
        margin: 15px 0;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        border: 1px solid #e9ecef;
    }

    .newsletter-option label {
        display: flex;
        align-items: center;
        cursor: pointer;
        font-size: 14px;
        color: #333;
    }

    .newsletter-option input[type="checkbox"] {
        width: auto;
        margin: 0 10px 0 0;
        cursor: pointer;
    }

    /*     .submit {
        margin: 20px 0;
    } */
</style>