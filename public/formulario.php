<?php include("templates/header.php") ?>

<style>
    :root {
        --violeta: #673ab7;
        --violeta-oscuro: #5d30a3;
        --obligatorio: #d93025;
    }

    body {
        /* margin: 0 auto; */
        /* max-width: 800px; */
        background-color: rgb(240, 235, 248);
        /* font-family: 'Poppins', sans-serif; */
        /* font-weight: 400; */
    }

    main {
        margin: 100px auto 20px auto;
        width: 100%;
        padding: 0 10px;
    }

    h1 {
        /* letter-spacing: .7px; */
        font-family: 'Red Hat Display', 'Poppins', sans-serif;
        font-weight: 900;
        font-size: 30px;
        margin: 0;
    }

    p {
        margin: 0;
    }

    .pregunta {
        border: 1px solid #dadce0;
        background-color: #fff;
        border-radius: 10px;
        margin: 15px 0;
        padding: 22px 24px;
        display: flex;
        flex-direction: column;
    }

    .pregunta>label {
        display: flex;
        flex-direction: column;
    }

    .tituloPregunta {
        margin-bottom: 25px;
        font-size: 17px;
    }

    .description {
        font-size: 12px !important;
        font-weight: 400 !important;
        color: #555;
    }

    input[type="text"],
    input[type="email"],
    input[type="number"],
    input[type="date"] {
        border: none;
        border-bottom: 1px solid #dadce0;
        padding-bottom: 5px;
        outline: none;
        font-size: 14px;
        width: 50%;
        font-family: 'Poppins', sans-serif;
    }

    input,
    textarea,
    select {
        transition: .25s all;
    }

    textarea {
        border: none;
        border-bottom: 1px solid #dadce0;
        padding-bottom: 5px;
        outline: none;
        font-size: 14px;
        height: fit-content;
        resize: none;
        font-family: 'Poppins', sans-serif;
        overflow-y: hidden;
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="number"]:focus,
    input[type="date"]:focus,
    select:focus,
    textarea:focus {
        border-bottom: 1px solid var(--violeta);
    }

    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    input:hover,
    select:hover,
    textarea:hover,
    ::-webkit-calendar-picker-indicator:hover {
        cursor: pointer
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    input[type="email"]:focus,
    input[type=""]:focus,
    textarea:focus {
        cursor: text;
    }

    .margin {
        margin-bottom: 15px;
    }

    .margin:last-child {
        margin-bottom: 0;
    }

    select {
        border: none;
        border-bottom: 1px solid #dadce0;
        padding-bottom: 5px;
        outline: none;
        font-size: 14px;
        width: 50%;
    }

    .infoPlan {
        color: #555 555;
        font-size: 12px;
        font-weight: 400 !important;
    }

    .pregunta .margin label {
        cursor: pointer;
    }

    .botones {
        display: flex;
        justify-content: space-between;
    }

    button {
        font-size: 14px;
        font-family: 'Poppins', sans-serif;
        cursor: pointer;
    }

    button[type="submit"] {
        padding: 10px 24px;
        background-color: var(--violeta);
        border: none;
        outline: none;
        color: #fff;
        border-radius: 4px;
        transition: .25s all;
    }

    button[type="submit"]:hover {
        background-color: var(--violeta-oscuro);
        transition: .25s all;
    }

    button[type="reset"] {
        background-color: transparent;
        border: none;
        outline: none;
        text-decoration: underline;
        color: var(--violeta);
        transition: .25s all;
    }

    button[type="reset"]:hover {
        color: var(--violeta-oscuro);
        transition: .25s all;
    }

    #obligatorio {
        margin-top: 10px;
    }

    #obligatorio,
    .obligatorio {
        color: var(--obligatorio)
    }

    @media (max-width: 800px) {

        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="date"] {
            width: 100%;
        }
    }

    form {
        max-width: 950px !important;
        width: 100%;
    }
</style>
</head>

<body>
    <main>
        <form id="survey-form" class="max-width">
            <section class="pregunta">
                <h1 id="title">Inscripción a la escuela (por ejemplo).</h1>
                <p id="description">
                    Completá este formulario.
                </p>
                <p id="obligatorio">*Obligatorio</p>
            </section>
            <section class="pregunta">
                <label id="name-label" for="name">
                    <div class="tituloPregunta">
                        Nombre<span class="obligatorio"> *</span>
                    </div>
                    <input type="text" required id="name" placeholder="Tu respuesta" />
                </label>
            </section>
            <section class="pregunta">
                <label id="apellido-label" for="apellido">
                    <div class="tituloPregunta">
                        Apellido<span class="obligatorio"> *</span>
                    </div>
                    <input type="text" required id="apellido" placeholder="Tu respuesta" />
                </label>
            </section>

            <section class="pregunta">
                <label id="correo-label" for="correo">
                    <div class="tituloPregunta">
                        Dirección de correo electrónico<span class="obligatorio"> *</span>
                    </div>
                    <input type="email" required id="correo" placeholder="Tu respuesta" />
                </label>
            </section>

            <section class="pregunta">
                <label id="number-label" for="number">
                    <div class="tituloPregunta">
                        Número de teléfono<span class="obligatorio">
                            *</span>
                    </div>
                    <input type="number" id="numero" placeholder="Tu respuesta" />
                </label>
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">
                    Sexo (tal como lo indica el DNI)<span class="obligatorio"> *</span>
                </div>
                <div class="margin">
                    <label for="fem">
                        <input id="fem" type="radio" value="fem" name="sexo" />
                        Femenino</label>
                </div>
                <div class="margin">
                    <label for="masc">
                        <input id="masc" type="radio" value="masc" name="sexo" />
                        Masculino</label>
                </div>
                <div class="margin">
                    <label for="otro">
                        <input id="otro" type="radio" value="otro" name="sexo" />
                        Otro</label>
                </div>
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">
                    Fecha de nacimiento<span class="obligatorio"> *</span>
                </div>
                <input type="date" name="birthDate" id="birthDate" />
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">
                    Curso al que se anotará<span class="obligatorio"> *</span>
                </div>
                <select name="aniosSobrepeso" id="aniosSobrepeso">
                    <option value="" disabled selected>
                        Seleccione una opción
                    </option>
                    <option value="a">1°1</option>
                    <option value="b">1°2</option>
                    <option value="c">1°3</option>
                    <option value="d">1°4</option>
                    <option value="e">1°5</option>
                    <option value="f">1°6</option>
                    <option value="g">1°7</option>
                    <option value="h">1°8</option>
                </select>
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">
                    ¿Tiene alguna de estas patologías?
                </div>
                <div class="margin">
                    <label for="colesterol">
                        <input id="colesterol" type="checkbox" value="colesterol" name="patologias" />
                        Colesterol elevado
                    </label>
                </div>
                <div class="margin">
                    <label for="trigliceridos">
                        <input id="trigliceridos" type="checkbox" value="trigliceridos" name="patologias" />
                        Triglicéridos altos
                    </label>
                </div>
                <div class="margin">
                    <label for="hipertension">
                        <input id="hipertension" type="checkbox" value="hipertension" name="patologias" />
                        Hipertensión
                    </label>
                </div>
                <div class="margin">
                    <label for="diabetes">
                        <input id="diabetes" type="checkbox" value="diabetes" name="patologias" />
                        Diabetes no insulino dependiente
                    </label>
                </div>
                <div class="margin">
                    <label for="osteoporosis">
                        <input id="osteoporosis" type="checkbox" value="osteoporosis" name="patologias" />
                        Osteoporosis
                    </label>
                </div>
                <div class="margin">
                    <label for="hipotiroidismo">
                        <input id="hipotiroidismo" type="checkbox" value="hipotiroidismo" name="patologias" />
                        Hipotiroidismo
                    </label>
                </div>
                <div class="margin">
                    <label for="constipacion">
                        <input id="constipacion" type="checkbox" value="constipacion" name="patologias" />
                        Constipación
                    </label>
                </div>
                <div class="margin">
                    <label for="no">
                        <input id="no" type="checkbox" value="no" name="patologias" />
                        Ninguna de las anteriores.
                    </label>
                </div>
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">Comentarios adicionales</div>
                <textarea name="comentarios" id="comentarios" rows="1" placeholder="Tu respuesta"></textarea>
            </section>

            <section class="botones">
                <button id="submit" type="submit">Enviar</button>
                <button id="reset" type="reset">
                    Reiniciar formulario
                </button>
            </section>
        </form>
    </main>

    <style>
        main {
            margin-bottom: 60px;
        }
    </style>

    <script src="<?= $url ?>/public/features/form.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => removerAnimacion());
    </script>
    <?php include("{$root}/public/templates/footer.php"); ?>