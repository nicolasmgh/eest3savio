<?php

include('../../template/header.php');
require_once('/Apache24/htdocs/eest3savio/page/admin/section/require.php');

$post_id = $_GET['id'];
isset($post_id) ?: header('Location: ' . $url . '/admin/panel.php');

$accion = (isset($_POST['accion'])) ? $_POST['accion'] : "";

$categoriaDAL = new CategoriaDAL();
$noticiaDAL = new NoticiaDAL();

switch ($accion) {
    case 'Aplicar cambios':

        $id = (isset($_POST['id'])) ? $_POST['id'] : "";
        $titulo = (isset($_POST['titulo'])) ? $_POST['titulo'] : "";
        $categoria = (isset($_POST['categoria'])) ? $_POST['categoria'] : "";

        $fecha = new DateTime();
        $nuevaFecha = $fecha->format('Y-m-d');
        $hora = $fecha->format('H:i:s');

        $portada = (isset($_FILES['portada']['name'])) ? $_FILES['portada']['name'] : "";
        $contenido = (isset($_POST['contenido'])) ? $_POST['contenido'] : "";

        $nombreArchivo = $portada;

        if ($portada != "") {
            $fechaObj = new DateTime();
            $nombreArchivo = $fechaObj->getTimestamp() . "_" . $portada;

            $tmpImagen = $_FILES['portada']['tmp_name'];

            move_uploaded_file($tmpImagen, "../../../img/noticias/" . $nombreArchivo);

            $noticia = $noticiaDAL->getNoticia(intval($post_id));
            // unlink("../../../img/noticias/" . $noticia->getPortada());
        }

        $categoriaObj = $categoriaDAL->getCategoria(intval($categoria));

        $noticiaObj = new Noticia($post_id, $titulo, $categoriaObj, $nombreArchivo, $contenido, new DateTime($nuevaFecha), new DateTime($hora), $idUsuario);

        $noticiaDAL->updateNoticia($noticiaObj);
        header('Location: listaNoticias.php');
        break;

    case 'Cancelar':
        header('Location: listaNoticias.php');
        break;
}

$noticia = $noticiaDAL->getNoticia(intval($post_id));

if (!is_object($noticia)) {
    echo "La noticia no se encontró.";
?>

    <br> <a href="<?= $url . '/admin/panel.php' ?>">Volver</a>

<?php
    exit;
};

$categoriasArray = $categoriaDAL->getCategoriasArray();
?>

<h1>Editar noticia</h1>

<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<link href="../summernote/summernote-lite.min.css" rel="stylesheet">
<script src="../summernote/summernote-lite.min.js"></script>

<form method="post" enctype="multipart/form-data">
    <div>id <input readonly type="number" name="id" id="id" value="<?= $noticia->getId() ?>"></div>
    <div>titulo <input type="text" name="titulo" id="" value="<?= $noticia->getTitulo() ?>" required></div>

    <div>categoria
        <select name="categoria" id="categoria">

            <option value="<?= $noticia->getCategoria()->getCategoria() ?>" selected><?= $noticia->getCategoria()->getCategoria() ?></option>

            <?php foreach ($categoriasArray as $categoria) :
                if ($categoria->getCategoria() != $noticia->getCategoria()->getCategoria()) {
            ?><option value="<?= $categoria->getId() ?>"><?= $categoria->getCategoria() ?></option>
            <?php
                }
            endforeach;
            ?>
        </select>
    </div>

    <div>portada <input type="file" name="portada" id="" value="<?= $noticia->getPortada() ?>"></div>
    <div>contenido <textarea readonly name="contenido" id="summernote" cols="30" rows="10" required><?= $noticia->getContenido() ?></textarea></div>

    <script>
        $('#summernote').summernote({
            placeholder: '',
            tabsize: 2,
            height: 120,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    </script>

    <div><input type="submit" value="Aplicar cambios" name="accion"><input type="submit" value="Cancelar" name="accion"></div>
</form>