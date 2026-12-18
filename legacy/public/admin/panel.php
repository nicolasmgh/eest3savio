<?php
require_once(__DIR__ . '/config.php');
include('templates/header.php');

$usuarioDAL = new UsuarioDAL();
$usuario = $usuarioDAL->getUsuario($idUsuario);
?>

<main id="main-content" class="admin-main" role="main">
    <div id="admin-panel">
        <article id="cardBienvenida" aria-labelledby="bienvenida-titulo">
            <div class="top">
                <h1 id="bienvenida-titulo">¡Hola, <?= htmlspecialchars($usuario->getNombre()) ?>!</h1>
                <p>Estás en la página de administración del sitio.</p>
            </div>

            <div class="bottom">
                <p>Utiliza el menú de navegación para gestionar el contenido.</p>
                <p>Si necesitas ayuda, contacta al administrador principal.</p>
            </div>
        </article>
    </div>
</main>

<!-- Estilos movidos a /public/assets/styles/admin/admin-panel.css -->

<?php include('templates/footer.php');
