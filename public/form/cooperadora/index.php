<?php 
include(__DIR__ . "/../../../app/views/header.php");
include(__DIR__ . "/../../../app/views/forms/form-fields.php");
?>

<?php include(__DIR__ . "/../../../app/views/forms/form-styles.php"); ?>

<main id="main-content">
    <form id="survey-form" class="max-width" method="POST" action="" aria-labelledby="form-title" aria-describedby="form-description" novalidate>
        <?= headerFormulario(
            "Cooperadora Escolar",
            "Formulario para asociarse o colaborar con la cooperadora de la escuela. Complete todos los campos obligatorios."
        ) ?>

        <fieldset>
            <legend class="sr-only">Datos personales</legend>

            <?= campoTexto('nombre', 'Nombre completo', true) ?>
            <?= campoNumero('dni', 'DNI', true, 'Sin puntos ni espacios') ?>
            <?= campoEmail('email', 'Correo electrónico', true) ?>
            <?= campoTelefono('telefono', 'Teléfono de contacto', true) ?>
        </fieldset>

        <?= campoRadio('vinculo', '¿Qué vínculo tiene con la escuela?', [
            'padre' => 'Padre/Madre/Tutor de estudiante',
            'exalumno' => 'Ex-alumno',
            'docente' => 'Docente/Personal',
            'vecino' => 'Vecino/Comunidad',
            'otro' => 'Otro'
        ], true) ?>

        <?= campoRadio('tipoColaboracion', '¿Cómo desea colaborar?', [
            'cuota' => 'Pago de cuota mensual',
            'donacion' => 'Donación única',
            'voluntariado' => 'Voluntariado',
            'materiales' => 'Donación de materiales'
        ], true) ?>

        <?= campoTextarea('comentarios', '¿Algún comentario o sugerencia?', false, 'Opcional') ?>

        <?= botonesFormulario() ?>
    </form>
</main>

<script src="<?= $url ?>/assets/js/form.js"></script>
<script>document.addEventListener('DOMContentLoaded', () => removerAnimacion());</script>

<?php include(__DIR__ . "/../../../app/views/footer.php"); ?>
