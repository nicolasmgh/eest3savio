<?php 
include(__DIR__ . "/../../../app/views/header.php");
include(__DIR__ . "/../../../app/views/forms/form-fields.php");
?>

<?php include(__DIR__ . "/../../../app/views/forms/form-styles.php"); ?>

<main>
    <form id="survey-form" class="max-width" method="POST" action="">
        <?= headerFormulario(
            "Cooperadora Escolar",
            "Formulario para asociarse o colaborar con la cooperadora de la escuela."
        ) ?>

        <?= campoTexto('nombre', 'Nombre completo', true) ?>
        <?= campoNumero('dni', 'DNI', true) ?>
        <?= campoEmail('email', 'Correo electrónico', true) ?>
        <?= campoNumero('telefono', 'Teléfono de contacto', true) ?>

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

        <?= campoTextarea('comentarios', '¿Algún comentario o sugerencia?') ?>

        <?= botonesFormulario() ?>
    </form>
</main>

<script src="<?= $url ?>/assets/js/form.js"></script>
<script>document.addEventListener('DOMContentLoaded', () => removerAnimacion());</script>

<?php include(__DIR__ . "/../../../app/views/footer.php"); ?>
