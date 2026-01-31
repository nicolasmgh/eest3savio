<style>
    :root {
        --violeta: #673ab7;
        --violeta-oscuro: #5d30a3;
        --obligatorio: #d93025;
    }

    body {
        background-color: rgb(240, 235, 248);
    }

    main {
        margin: 100px auto 20px auto;
        width: 100%;
        padding: 0;
    }

    h1 {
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

    /* Estilos para fieldset y legend */
    fieldset.pregunta {
        border: 1px solid #dadce0;
        padding: 22px 24px;
        margin: 15px 0;
    }

    fieldset.pregunta legend {
        float: none;
        width: auto;
        padding: 0;
        margin-bottom: 15px;
        font-size: 17px;
    }

    .pregunta>label {
        display: flex;
        flex-direction: column;
    }

    .tituloPregunta {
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
        color: #555;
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

    main {
        margin-bottom: 60px;
    }
</style>
