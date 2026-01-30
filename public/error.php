<?php $url = "//" . $_SERVER['HTTP_HOST'] . "/eest3savio/page3" ?>

<head>
    <link rel="stylesheet" href="<?= $url ?>/assets/styles/style.css" />
    <link rel="stylesheet" href="<?= $url ?>/assets/styles/main.css" />
</head>

<main class="max-width">
    <div class="top">
        <h1 style="font-size: 60px; font-family: 'Poppins'; font-weight: 900; margin-bottom: 0">404</h1>
        <h1 style="margin-top: -10px">¿Hasta acá querías llegar?</h1>
        <p>No hay mucho que ver. Deberías volver.</p>
        <a href="#">Volver</a>

        <script>
            const a = document.querySelector('main .top a');

            a.addEventListener('click', () => history.back());
        </script>
    </div>
</main>

<img id="vaca" src="<?= $url ?>/assets/images/vaca.png" alt="">


<style>
    a {
        color: #fff;
    }

    p {
        margin-bottom: 20px;
    }

    body {
        background: #252525;
        color: #fff;
        overflow: hidden;
    }

    main {
        margin: 150px auto 0 auto !important;
        width: 100%;
    }

    .top {
        width: 100%;
        text-align: left;
    }

    #vaca {
        position: absolute;
        right: 0;
        height: 80vh;
        bottom: -15px;
        margin-right: 20vw;
    }

    img {
        animation: float 4s ease-in-out infinite;
        backface-visibility: visible;
        perspective: 300px;
        transform-style: preserve-3d;
    }

    @keyframes float {
        0% {
            transform: translatey(0px);

        }

        50% {
            transform: translatey(-15px);
        }

        100% {
            transform: translatey(0px);
        }
    }
</style>