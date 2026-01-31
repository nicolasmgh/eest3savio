<?php 
include(__DIR__ . "/../../../../app/views/header.php");
include(__DIR__ . "/../../../../app/views/forms/form-fields.php");
?>

<?php include(__DIR__ . "/../../../../app/views/forms/form-styles.php"); ?>

<main>
    <form id="survey-form" class="max-width" method="POST" action="">
        <?= headerFormulario(
            "Inscripción a Exámenes Regulares",
            "Formulario de inscripción para rendir exámenes en mesas regulares."
        ) ?>

        <?= campoTexto('nombre', 'Nombre del estudiante', true) ?>
        <?= campoTexto('apellido', 'Apellido del estudiante', true) ?>
        <?= campoNumero('dni', 'DNI del estudiante', true) ?>
        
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

        <?= campoSelect('turno', 'Turno de examen', [
            'febrero' => 'Febrero',
            'julio' => 'Julio/Agosto',
            'diciembre' => 'Diciembre'
        ], true) ?>

        <?= campoTextarea('materias', 'Materias a rendir (separadas por coma)', true) ?>

        <?= campoEmail('email', 'Correo electrónico', true) ?>
        <?= campoNumero('telefono', 'Teléfono de contacto', true) ?>

        <?= botonesFormulario() ?>
    </form>
</main>

<script src="<?= $url ?>/assets/js/form.js"></script>
<script>document.addEventListener('DOMContentLoaded', () => removerAnimacion());</script>

<?php include(__DIR__ . "/../../../../app/views/footer.php"); ?>
