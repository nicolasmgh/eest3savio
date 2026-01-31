<?php 
include(__DIR__ . "/../../../app/views/header.php");
include(__DIR__ . "/../../../app/views/forms/form-fields.php");
?>

<?php include(__DIR__ . "/../../../app/views/forms/form-styles.php"); ?>

<main id="main-content">
    <form id="survey-form" class="max-width" method="POST" action="" aria-labelledby="form-title" aria-describedby="form-description" novalidate>
        <?= headerFormulario(
            "Solicitud de Autorización",
            "Formulario para solicitar autorizaciones de salidas educativas, viajes, etc. Complete todos los campos obligatorios."
        ) ?>

        <fieldset>
            <legend class="sr-only">Datos del estudiante</legend>

            <?= campoTexto('nombreEstudiante', 'Nombre del estudiante', true) ?>
            <?= campoTexto('apellidoEstudiante', 'Apellido del estudiante', true) ?>
            <?= campoNumero('dniEstudiante', 'DNI del estudiante', true, 'Sin puntos ni espacios') ?>
            
            <?= campoSelect('curso', 'Curso', [
                '1-1' => '1°1', '1-2' => '1°2', '1-3' => '1°3', '1-4' => '1°4',
                '1-5' => '1°5', '1-6' => '1°6', '1-7' => '1°7', '1-8' => '1°8',
                '2-1' => '2°1', '2-2' => '2°2', '2-3' => '2°3', '2-4' => '2°4',
                '3-1' => '3°1', '3-2' => '3°2', '3-3' => '3°3', '3-4' => '3°4',
                '4-mmo' => '4° MMO', '4-ali' => '4° Alimentos', '4-ele' => '4° Electromecánica',
                '4-pro' => '4° Programación', '4-inf' => '4° Informática',
                '5-mmo' => '5° MMO', '5-ali' => '5° Alimentos', '5-ele' => '5° Electromecánica',
                '5-pro' => '5° Programación', '5-inf' => '5° Informática',
                '6-mmo' => '6° MMO', '6-ali' => '6° Alimentos', '6-ele' => '6° Electromecánica',
                '6-pro' => '6° Programación', '6-inf' => '6° Informática',
                '7-mmo' => '7° MMO', '7-ali' => '7° Alimentos', '7-ele' => '7° Electromecánica',
                '7-pro' => '7° Programación', '7-inf' => '7° Informática'
            ], true) ?>
        </fieldset>

        <fieldset>
            <legend><h2>Datos de la actividad</h2></legend>

            <?= campoSelect('tipoAutorizacion', 'Tipo de autorización', [
                'salida' => 'Salida educativa',
                'viaje' => 'Viaje de estudios',
                'campamento' => 'Campamento',
                'competencia' => 'Competencia/Olimpíada',
                'otro' => 'Otro'
            ], true) ?>

            <?= campoFecha('fechaActividad', 'Fecha de la actividad', true) ?>
            <?= campoTexto('destino', 'Destino/Lugar', true) ?>
        </fieldset>

        <fieldset>
            <legend><h2>Datos del tutor/responsable</h2></legend>

            <?= campoTexto('nombreTutor', 'Nombre y apellido del tutor', true) ?>
            <?= campoNumero('dniTutor', 'DNI del tutor', true, 'Sin puntos ni espacios') ?>
            <?= campoEmail('email', 'Correo electrónico', true) ?>
            <?= campoTelefono('telefono', 'Teléfono de contacto', true) ?>
        </fieldset>

        <?= campoCheckbox('declaracion', 'Declaración jurada', [
            'acepto' => 'Autorizo a mi hijo/a a participar de la actividad mencionada'
        ], true) ?>

        <?= campoTextarea('comentarios', 'Observaciones', false, 'Indique alergias, medicamentos u otra información relevante') ?>

        <?= botonesFormulario() ?>
    </form>
</main>

<script src="<?= $url ?>/assets/js/form.js"></script>
<script>document.addEventListener('DOMContentLoaded', () => removerAnimacion());</script>

<?php include(__DIR__ . "/../../../app/views/footer.php"); ?>
