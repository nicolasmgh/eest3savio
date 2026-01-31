<?php 
include(__DIR__ . "/../../../../app/views/header.php");
include(__DIR__ . "/../../../../app/views/forms/form-fields.php");
?>

<?php include(__DIR__ . "/../../../../app/views/forms/form-styles.php"); ?>

<main>
    <form id="survey-form" class="max-width" method="POST" action="">
        <?= headerFormulario(
            "Inscripción a la Escuela",
            "Formulario de pre-inscripción para nuevos estudiantes."
        ) ?>

        <?= campoTexto('nombre', 'Nombre del estudiante', true) ?>
        <?= campoTexto('apellido', 'Apellido del estudiante', true) ?>
        <?= campoNumero('dni', 'DNI del estudiante', true) ?>
        <?= campoFecha('fechaNacimiento', 'Fecha de nacimiento', true) ?>
        
        <?= campoRadio('sexo', 'Sexo (según DNI)', [
            'fem' => 'Femenino',
            'masc' => 'Masculino',
            'otro' => 'Otro'
        ], true) ?>

        <?= campoSelect('curso', 'Curso al que se inscribe', [
            '1-1' => '1°1',
            '1-2' => '1°2',
            '1-3' => '1°3',
            '1-4' => '1°4',
            '1-5' => '1°5',
            '1-6' => '1°6',
            '1-7' => '1°7',
            '1-8' => '1°8'
        ], true) ?>

        <h2 style="margin: 30px 0 0 0; font-size: 20px;">Datos del tutor/responsable</h2>

        <?= campoTexto('nombreTutor', 'Nombre y apellido del tutor', true) ?>
        <?= campoNumero('dniTutor', 'DNI del tutor', true) ?>
        <?= campoEmail('email', 'Correo electrónico', true) ?>
        <?= campoNumero('telefono', 'Teléfono de contacto', true) ?>

        <?= campoTextarea('comentarios', 'Comentarios adicionales') ?>

        <?= botonesFormulario() ?>
    </form>
</main>

<script src="<?= $url ?>/assets/js/form.js"></script>
<script>document.addEventListener('DOMContentLoaded', () => removerAnimacion());</script>

<?php include(__DIR__ . "/../../../../app/views/footer.php"); ?>
