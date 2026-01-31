<?php 
include(__DIR__ . "/../../../../app/views/header.php");
include(__DIR__ . "/../../../../app/views/forms/form-fields.php");
?>

<?php include(__DIR__ . "/../../../../app/views/forms/form-styles.php"); ?>

<main id="main-content">
    <form id="survey-form" class="max-width" method="POST" action="" aria-labelledby="form-title" aria-describedby="form-description" novalidate>
        <?= headerFormulario(
            "Inscripción a Previas",
            "Formulario de inscripción para rendir materias previas. Complete todos los campos obligatorios."
        ) ?>

        <fieldset>
            <legend class="sr-only">Datos del estudiante</legend>

            <?= campoTexto('nombre', 'Nombre del estudiante', true) ?>
            <?= campoTexto('apellido', 'Apellido del estudiante', true) ?>
            <?= campoNumero('dni', 'DNI del estudiante', true, 'Sin puntos ni espacios') ?>
            
            <?= campoSelect('curso', 'Curso actual', [
                '2' => '2° año',
                '3' => '3° año',
                '4' => '4° año',
                '5' => '5° año',
                '6' => '6° año',
                '7' => '7° año'
            ], true) ?>

            <?= campoSelect('especialidad', 'Especialidad', [
                'mmo' => 'Maestro Mayor de Obras',
                'alimentos' => 'Técnico en Alimentos',
                'electromecanica' => 'Técnico en Electromecánica',
                'programacion' => 'Técnico en Programación',
                'informatica' => 'Técnico en Informática'
            ], true) ?>

            <?= campoTextarea('materias', 'Materias a rendir', true, 'Separe cada materia con una coma') ?>
        </fieldset>

        <fieldset>
            <legend><h2>Datos de contacto</h2></legend>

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
