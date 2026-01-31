<?php 
include(__DIR__ . "/../../../../app/views/header.php");
include(__DIR__ . "/../../../../app/views/forms/form-fields.php");
?>

<?php include(__DIR__ . "/../../../../app/views/forms/form-styles.php"); ?>

<main>
    <form id="survey-form" class="max-width" method="POST" action="">
        <?= headerFormulario(
            "Inscripción para Rendir Equivalencias",
            "Formulario para estudiantes que vienen de otra institución y necesitan rendir equivalencias."
        ) ?>

        <?= campoTexto('nombre', 'Nombre del estudiante', true) ?>
        <?= campoTexto('apellido', 'Apellido del estudiante', true) ?>
        <?= campoNumero('dni', 'DNI del estudiante', true) ?>
        <?= campoFecha('fechaNacimiento', 'Fecha de nacimiento', true) ?>

        <?= campoTexto('escuelaOrigen', 'Escuela de origen', true) ?>
        <?= campoTexto('ultimoCurso', 'Último curso aprobado', true) ?>

        <?= campoSelect('especialidad', 'Especialidad a la que ingresa', [
            'mmo' => 'Maestro Mayor de Obras',
            'alimentos' => 'Técnico en Alimentos',
            'electromecanica' => 'Técnico en Electromecánica',
            'programacion' => 'Técnico en Programación',
            'informatica' => 'Técnico en Informática'
        ], true) ?>

        <?= campoSelect('cursoIngreso', 'Curso al que ingresaría', [
            '2' => '2° año',
            '3' => '3° año',
            '4' => '4° año',
            '5' => '5° año',
            '6' => '6° año'
        ], true) ?>

        <h2 style="margin: 30px 0 0 0; font-size: 20px;">Datos del tutor/responsable</h2>

        <?= campoTexto('nombreTutor', 'Nombre y apellido del tutor', true) ?>
        <?= campoEmail('email', 'Correo electrónico', true) ?>
        <?= campoNumero('telefono', 'Teléfono de contacto', true) ?>

        <?= campoTextarea('comentarios', 'Comentarios adicionales') ?>

        <?= botonesFormulario() ?>
    </form>
</main>

<script src="<?= $url ?>/assets/js/form.js"></script>
<script>document.addEventListener('DOMContentLoaded', () => removerAnimacion());</script>

<?php include(__DIR__ . "/../../../../app/views/footer.php"); ?>
