<?php
require_once(__DIR__ . '/config.php');
include('templates/header.php');

$usuarioDAL = new UsuarioDAL();
$usuario = $usuarioDAL->getUsuario($idUsuario);
?>

<main id="main-content" role="main">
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
</main>

<style>
    h1 {
        margin: 10px 0;
        font-size: 35px;
    }

    .alone ul li a {
        color: #252525
    }

    p {
        margin: 5px 0;
    }

    main {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: auto;
        height: calc(100vh - 90px);
        max-height: 100vh;
        width: 950px;
    }

    #cardBienvenida {
        background-color: #252525;
        color: #fff;
        box-shadow: 0 4px 10px #00000030;
        width: 100%;
        padding: 20px 40px;
        margin: 10px;
        margin-top: 90px;
        height: 300px;
        border-radius: 10px;

        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    #cardBienvenida .bottom {
        width: 100%;
        text-align: right;
    }
</style>

<?php include('templates/footer.php');
