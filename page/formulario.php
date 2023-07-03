<?php

require_once('template/header.php');
?>

<script>
    document.removeEventListener("scroll", animacionHeader);

    document.addEventListener("DOMContentLoaded", () => {
        header.classList.remove("headerTransparente");
        header.classList.add("headerClaro");
        logo.src = "img/dibujo2Negro.png"

    });
</script>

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
</style>
</head>

<body>
    <main>
        <form id="survey-form" class="max-width">
            <section class="pregunta">
                <h1 id="title">Inscripción a alguna cosa no sé !!</h1>
                <p id="description">
                    Completá este formulario...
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
                <label id="email-label" for="email">
                    <div class="tituloPregunta">
                        E-mail<span class="obligatorio"> *</span>
                    </div>
                    <input type="email" required id="email" placeholder="Tu respuesta" />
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
                    Sexo<span class="obligatorio"> *</span>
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
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">
                    Fecha de nacimiento<span class="obligatorio"> *</span>
                </div>
                <input type="date" name="birthDate" id="birthDate" />
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">
                    Provincia<span class="obligatorio"> *</span>
                </div>
                <select name="provincia" id="dropdown">
                    <option value="" disabled selected>
                        Seleccione una opción
                    </option>
                    <option value="Provincia1">Provincia 1</option>
                    <option value="Provincia2">Provincia 2</option>
                    <option value="Provincia3">Provincia 3</option>
                    <option value="Provincia4">Provincia 4</option>
                    <option value="Provincia5">Provincia 5</option>
                </select>
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">
                    Peso (en kg.)<span class="obligatorio"> *</span>
                </div>
                <input type="number" id="number" min="10" max="1000" placeholder="Tu respuesta" />
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">
                    Altura (en cm.)<span class="obligatorio"> *</span>
                </div>
                <input type="number" id="altura" min="10" max="400" placeholder="Tu respuesta" />
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">
                    Años con sobrepeso<span class="obligatorio"> *</span>
                </div>
                <select name="aniosSobrepeso" id="aniosSobrepeso">
                    <option value="" disabled selected>
                        Seleccione una opción
                    </option>
                    <option value="a">Menos de un año</option>
                    <option value="b">De 1 a 5 años</option>
                    <option value="c">De 5 a 10 años</option>
                    <option value="d">De 10 a 15 años</option>
                    <option value="e">De 15 a 20 años</option>
                    <option value="f">20 o más años</option>
                </select>
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">
                    ¿Cómo es la circunferencia de su muñeca?<span class="obligatorio">
                        *</span><br />
                    <span class="description">
                        Para saber como es la circunferencia de su muñeca,
                        rodee con el dedo pulgar y el medio la muñeca de la
                        mano que más utiliza.
                    </span>
                </div>
                <div class="margin">
                    <label for="chica">
                        <input id="chica" type="radio" value="chica" name="circunferenciaMunieca" />
                        Chica (un dedo sobrepasa al otro)
                    </label>
                </div>
                <div class="margin">
                    <label for="mediana">
                        <input id="mediana" type="radio" value="mediana" name="circunferenciaMunieca" />
                        Mediana (los dedos se tocan)
                    </label>
                </div>
                <div class="margin">
                    <label for="grande">
                        <input id="grande" type="radio" value="grande" name="circunferenciaMunieca" />
                        Grande (los dedos no se tocan)
                    </label>
                </div>
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">
                    Tipo de plan<span class="obligatorio"> *</span>
                </div>
                <div class="margin">
                    <label for="tradicional">
                        <input id="tradicional" type="radio" value="tradicional" name="tipoPlan" />
                        Descenso tradicional
                        <span class="infoPlan">(para personas que desean bajar de peso en
                            forma gradual con un plan de alimentación que
                            sea flexible y fácil de mantener en el
                            tiempo.)</span></label>
                </div>
                <div class="margin">
                    <label for="rapido">
                        <input id="rapido" type="radio" value="rapido" name="tipoPlan" />
                        Descenso rápido
                        <span class="infoPlan">(para aquellas personas que buscan resultados a
                            corto plazo y que estan dispuestas a realizar un
                            plan de alimentación estricto.)</span></label>
                </div>
                <div class="margin">
                    <label for="mantenimiento">
                        <input id="mantenimiento" type="radio" value="mantenimiento" name="tipoPlan" />
                        Plan de mantenimiento
                        <span class="infoPlan">(para personas que quieren mantener su peso
                            actual conociendo la tendencia que tienen a
                            aumentarlo o para saber como seguir una vez
                            alcanzado el objetivo de peso.)</span></label>
                </div>
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">
                    ¿Te encontrás en alguna de estas etapas de la vida?
                </div>
                <div class="margin">
                    <label for="embarazo">
                        <input id="embarazo" type="checkbox" value="embarazo" name="etapasVida" />
                        Embarazo
                    </label>
                </div>
                <div class="margin">
                    <label for="lactancia">
                        <input id="lactancia" type="checkbox" value="lactancia" name="etapasVida" />
                        Lactancia
                    </label>
                </div>
                <div class="margin">
                    <label for="menopausia">
                        <input id="menopausia" type="checkbox" value="menopausia" name="etapasVida" />
                        Menopausia o perimenopausia
                    </label>
                </div>
            </section>

            <section class="pregunta">
                <div class="tituloPregunta">
                    ¿Padecés alguna de estas patologías?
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

    <script>
        let textarea = document.querySelector("textarea");

        textarea.addEventListener("input", (e) => {
            textarea.style.cssText = "height:auto;";

            let newHeight = textarea.scrollHeight;
            textarea.style.cssText = "height:" + newHeight + "px";
        });
    </script>

    <style>
        main {
            margin-bottom: 60px;
        }
    </style>

    <?php include('template/footer.php') ?>