<?php 
include(__DIR__ . "/../../../app/views/header.php");
include(__DIR__ . "/../../../app/views/forms/form-fields.php");
?>

<?php include(__DIR__ . "/../../../app/views/forms/form-styles.php"); ?>

<main>
    <form id="survey-form" class="max-width" method="POST" action="">
        <?= headerFormulario(
            "Solicitud de Autorización",
            "Formulario para solicitar autorizaciones de salidas educativas, viajes, etc."
        ) ?>

        <?= campoTexto('nombreEstudiante', 'Nombre del estudiante', true) ?>
        <?= campoTexto('apellidoEstudiante', 'Apellido del estudiante', true) ?>
        <?= campoNumero('dniEstudiante', 'DNI del estudiante', true) ?>
        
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

        <?= campoSelect('tipoAutorizacion', 'Tipo de autorización', [
            'salida' => 'Salida educativa',
            'viaje' => 'Viaje de estudios',
            'campamento' => 'Campamento',
            'competencia' => 'Competencia/Olimpíada',
            'otro' => 'Otro'
        ], true) ?>

        <?= campoFecha('fechaActividad', 'Fecha de la actividad', true) ?>
        <?= campoTexto('destino', 'Destino/Lugar', true) ?>

        <h2 style="margin: 30px 0 0 0; font-size: 20px;">Datos del tutor/responsable</h2>

        <?= campoTexto('nombreTutor', 'Nombre y apellido del tutor', true) ?>
        <?= campoNumero('dniTutor', 'DNI del tutor', true) ?>
        <?= campoEmail('email', 'Correo electrónico', true) ?>
        <?= campoNumero('telefono', 'Teléfono de contacto', true) ?>

        <?= campoCheckbox('declaracion', 'Declaración jurada', [
            'acepto' => 'Autorizo a mi hijo/a a participar de la actividad mencionada'
        ]) ?>

        <?= campoTextarea('comentarios', 'Observaciones (alergias, medicamentos, etc.)') ?>

        <?= botonesFormulario() ?>
    </form>
</main>

<script src="<?= $url ?>/assets/js/form.js"></script>
<script>document.addEventListener('DOMContentLoaded', () => removerAnimacion());</script>

<?php include(__DIR__ . "/../../../app/views/footer.php"); ?>
