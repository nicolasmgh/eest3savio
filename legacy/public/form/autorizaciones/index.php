<?php
/**
 * Formulario de Solicitud de Autorización
 * 
 * Con validación server-side, CSRF protection y rate limiting
 */

// Iniciar sesión para CSRF
session_name('estandar');
session_start();

require_once(__DIR__ . "/../../../app/config/require.php");

$mensaje = null;
$tipoMensaje = null;
$datosFormulario = [];

// Verificar si hay mensaje de sesión (patrón PRG)
if (isset($_SESSION['form_message'])) {
    $mensaje = $_SESSION['form_message'];
    $tipoMensaje = $_SESSION['form_type'];
    unset($_SESSION['form_message'], $_SESSION['form_type']);
}

// Cursos válidos para validación
$cursosValidos = [
    '1-1', '1-2', '1-3', '1-4', '1-5', '1-6', '1-7',
    '2-1', '2-2', '2-3', '2-4', '2-5', '2-6', '2-7',
    '3-1', '3-2', '3-3', '3-4', '3-5', '3-6', '3-7',
    '4-1', '4-2', '4-3', '4-4', '4-5', '4-6', '4-7',
    '5-1', '5-2', '5-3', '5-4', '5-5', '5-6', '5-7',
    '6-1', '6-2', '6-3', '6-4', '6-5', '6-6', '6-7',
    '7-1', '7-2', '7-3', '7-4', '7-5', '7-6', '7-7'
];

$tiposAutorizacion = ['salida', 'viaje', 'campamento', 'competencia', 'otro'];

// Procesar formulario si es POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Verificar CSRF
    if (!AuthService::validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $mensaje = 'Token de seguridad inválido. Por favor, recargá la página e intentá de nuevo.';
        $tipoMensaje = 'error';
    } 
    // Verificar rate limiting (5 envíos cada 15 minutos)
    elseif (!RateLimiter::attempt('form_autorizacion', 5, 900)) {
        $mensaje = RateLimiter::getErrorMessage('form_autorizacion', 5, 900);
        $tipoMensaje = 'error';
    }
    else {
        // Validar datos
        $validator = new FormValidator($_POST);
        $validator
            ->text('nombreEstudiante', 'Nombre del estudiante')
            ->text('apellidoEstudiante', 'Apellido del estudiante')
            ->dni('dniEstudiante', 'DNI del estudiante')
            ->select('curso', 'Curso', $cursosValidos)
            ->select('tipoAutorizacion', 'Tipo de autorización', $tiposAutorizacion)
            ->date('fechaActividad', 'Fecha de la actividad', true, true, false) // Solo futuro
            ->text('destino', 'Destino/Lugar')
            ->text('nombreTutor', 'Nombre del tutor')
            ->dni('dniTutor', 'DNI del tutor')
            ->email('email', 'Correo electrónico')
            ->phone('telefono', 'Teléfono')
            ->checkbox('declaracion', 'la declaración jurada')
            ->textarea('comentarios', 'Observaciones', false);
        
        if ($validator->fails()) {
            $mensaje = $validator->getFirstError();
            $tipoMensaje = 'error';
            $datosFormulario = $_POST; // Mantener datos para repoblar
        } else {
            // Procesar y enviar
            try {
                $formService = new FormService();
                $resultado = $formService->processAutorizacion($validator->getValidated());
                
                // Patrón PRG: guardar mensaje y redirigir
                $_SESSION['form_message'] = $resultado['message'];
                $_SESSION['form_type'] = $resultado['success'] ? 'success' : 'error';
                header('Location: ' . $_SERVER['REQUEST_URI']);
                exit;
            } catch (Exception $e) {
                $mensaje = 'Hubo un error al procesar tu solicitud. Por favor, intentá más tarde.';
                $tipoMensaje = 'error';
                error_log("Error en form autorizaciones: " . $e->getMessage());
            }
        }
    }
}

include(__DIR__ . "/../../../app/views/header.php");
include(__DIR__ . "/../../../app/views/forms/form-fields.php");
?>

<?php include(__DIR__ . "/../../../app/views/forms/form-styles.php"); ?>

<main id="main-content">
    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipoMensaje ?>" role="alert" style="max-width: 800px; margin: 20px auto; padding: 15px 20px; border-radius: 8px; <?= $tipoMensaje === 'success' ? 'background: #d4edda; color: #155724; border: 1px solid #c3e6cb;' : 'background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;' ?>">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <form id="survey-form" class="max-width" method="POST" action="" aria-labelledby="form-title" aria-describedby="form-description" novalidate>
        <?= AuthService::csrfField() ?>
        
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
