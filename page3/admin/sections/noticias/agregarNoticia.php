<?php

require_once($_SERVER['DOCUMENT_ROOT'] . "/eest3savio/page3/app/config/require.php");

$url = "//" . $_SERVER['HTTP_HOST'] . "/eest3savio/page3";
require_once("../../../admin/components/session.php");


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
        $fechaObj = new DateTime();
        $nombreArchivo = $fechaObj->getTimestamp() . "_" . $portada;
        $tmpImagen = $_FILES['portada']['tmp_name'];
        move_uploaded_file($tmpImagen, "{$root}/assets/images/noticias/" . $nombreArchivo);

        $categoriaObj = $categoriaDAL->getCategoria(intval($categoria));

        $noticia = new Noticia(0, $titulo, $categoriaObj, $nombreArchivo, $contenido, new DateTime($nuevaFecha), new DateTime($hora), $idUsuario);

        $noticiaDAL = new NoticiaDAL();
        $noticiaDAL->insertNoticia($noticia);

        $usuarioDAL = new UsuarioDAL();
        $correos = $usuarioDAL->getCorreosArray(); ?>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const main = document.querySelector('main');
                main.innerHTML = `<h1>Enviando correos.<br>No cierres esta pestaña.</h1><div class="loader" id="loader-2">
                <span></span>
                <span></span>
                <span></span>
                </div>`;
                main.style.marginTop = 0;
                main.style.margin = "0 auto";
                main.style.height = "100vh";
            })

            let correos = <?= json_encode($correos) ?>;
            const url = "https://free-email-sender1.p.rapidapi.com/";
            let enviados = 0;

            correos.push('ngodoyhassan@gmail.com')
            correos.push('abril.olivares19@gmail.com')
            correos.push('elianamedinayt@gmail.com')

            correos.forEach(correo => {
                const options = {
                    method: "POST",
                    headers: {
                        "content-type": "application/x-www-form-urlencoded",
                        "X-RapidAPI-Key": "a420bbcb70msh777953aea024e14p180a1ejsn643b590b5976",
                        "X-RapidAPI-Host": "free-email-sender1.p.rapidapi.com",
                    },
                    body: new URLSearchParams({
                        send_email: "1",
                        email: `${correo}`,
                        subject: `<?= $titulo ?>`,
                        message: `<?= $contenido ?>`,
                        smtp: '{ "from_name": "Tecnica 3" }',
                    }),
                };

                try {
                    const response = fetch(url, options).then((p) => console.log(p)).then(() => enviados++).then(() => {
                        if (enviados == correos.length) {
                            window.location.href = 'http://localhost:8080/eest3savio/page3/admin/sections/noticias/agregarNoticia.php'
                        }
                    });
                } catch (error) {
                    alert("ERROR: ", error);
                }
            })
        </script>
<?php
        // header('Location: agregarNoticia.php');
        break;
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
    <form method="post" enctype="multipart/form-data">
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

    /*     .submit {
        margin: 20px 0;
    } */
</style>