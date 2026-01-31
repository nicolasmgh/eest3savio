<?php 
include(__DIR__ . "/../../../../app/views/header.php");
include(__DIR__ . "/../../../../app/views/forms/form-fields.php");
?>

<?php include(__DIR__ . "/../../../../app/views/forms/form-styles.php"); ?>

<main id="main-content">
    <form id="survey-form" class="max-width" method="POST" action="" aria-labelledby="form-title" aria-describedby="form-description" novalidate>
        <?= headerFormulario(
            "Inscripción a la Escuela",
            "Formulario de pre-inscripción para nuevos estudiantes. Complete todos los campos obligatorios."
        ) ?>

        <fieldset>
            <legend class="sr-only">Datos del estudiante</legend>
            
            <?= campoTexto('nombre', 'Nombre del estudiante', true) ?>
            <?= campoTexto('apellido', 'Apellido del estudiante', true) ?>
            <?= campoNumero('dni', 'DNI del estudiante', true, 'Sin puntos ni espacios') ?>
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
        </fieldset>

        <fieldset>
            <legend><h2>Datos del tutor/responsable</h2></legend>

            <?= campoTexto('nombreTutor', 'Nombre y apellido del tutor', true) ?>
            <?= campoNumero('dniTutor', 'DNI del tutor', true, 'Sin puntos ni espacios') ?>
            <?= campoEmail('email', 'Correo electrónico', true) ?>
            <?= campoTelefono('telefono', 'Teléfono de contacto', true) ?>
        </fieldset>

        <?= campoTextarea('comentarios', 'Comentarios adicionales', false, 'Información adicional que quiera agregar') ?>

        <?= botonesFormulario() ?>
    </form>
</main>

<script src="<?= $url ?>/assets/js/form.js"></script>
<script>document.addEventListener('DOMContentLoaded', () => removerAnimacion());</script>

<?php include(__DIR__ . "/../../../../app/views/footer.php"); ?>
