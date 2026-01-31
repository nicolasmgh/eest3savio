<?php
/**
 * Formulario de Inscripción a Previas
 * 
 * Con validación server-side, CSRF protection y rate limiting
 */

// Iniciar sesión para CSRF
session_name('estandar');
session_start();

require_once(__DIR__ . "/../../../../app/config/require.php");

$mensaje = null;
$tipoMensaje = null;
$datosFormulario = [];

// Verificar si hay mensaje de sesión (patrón PRG)
if (isset($_SESSION['form_message'])) {
    $mensaje = $_SESSION['form_message'];
    $tipoMensaje = $_SESSION['form_type'];
    unset($_SESSION['form_message'], $_SESSION['form_type']);
}

$cursosValidos = ['2', '3', '4', '5', '6', '7'];
$especialidades = ['mmo', 'alimentos', 'electromecanica', 'programacion', 'informatica'];

// Procesar formulario si es POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Verificar CSRF
    if (!AuthService::validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $mensaje = 'Token de seguridad inválido. Por favor, recargá la página e intentá de nuevo.';
        $tipoMensaje = 'error';
    } 
    // Verificar rate limiting
    elseif (!RateLimiter::attempt('form_inscripcion_previas', 5, 900)) {
        $mensaje = RateLimiter::getErrorMessage('form_inscripcion_previas', 5, 900);
        $tipoMensaje = 'error';
    }
    else {
        // Validar datos
        $validator = new FormValidator($_POST);
        $validator
            ->text('nombre', 'Nombre del estudiante')
            ->text('apellido', 'Apellido del estudiante')
            ->dni('dni', 'DNI del estudiante')
            ->select('curso', 'Curso', $cursosValidos)
            ->select('especialidad', 'Especialidad', $especialidades)
            ->textarea('materias', 'Materias a rendir', true, 1000)
            ->email('email', 'Correo electrónico')
            ->phone('telefono', 'Teléfono')
            ->textarea('comentarios', 'Comentarios', false);
        
        if ($validator->fails()) {
            $mensaje = $validator->getFirstError();
            $tipoMensaje = 'error';
            $datosFormulario = $_POST;
        } else {
            try {
                $formService = new FormService();
                $resultado = $formService->processInscripcionPrevias($validator->getValidated());
                
                // Patrón PRG: guardar mensaje y redirigir
                $_SESSION['form_message'] = $resultado['message'];
                $_SESSION['form_type'] = $resultado['success'] ? 'success' : 'error';
                header('Location: ' . $_SERVER['REQUEST_URI']);
                exit;
            } catch (Exception $e) {
                $mensaje = 'Hubo un error al procesar tu solicitud. Por favor, intentá más tarde.';
                $tipoMensaje = 'error';
                error_log("Error en form inscripcion previas: " . $e->getMessage());
            }
        }
    }
}

include(__DIR__ . "/../../../../app/views/header.php");
include(__DIR__ . "/../../../../app/views/forms/form-fields.php");
?>

<?php include(__DIR__ . "/../../../../app/views/forms/form-styles.php"); ?>

<main id="main-content">
    <?php if ($mensaje): ?>
        <div class="alert alert-<?= $tipoMensaje ?>" role="alert" style="max-width: 800px; margin: 20px auto; padding: 15px 20px; border-radius: 8px; <?= $tipoMensaje === 'success' ? 'background: #d4edda; color: #155724; border: 1px solid #c3e6cb;' : 'background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb;' ?>">
            <?= htmlspecialchars($mensaje) ?>
        </div>
    <?php endif; ?>

    <form id="survey-form" class="max-width" method="POST" action="" aria-labelledby="form-title" aria-describedby="form-description" novalidate>
        <?= AuthService::csrfField() ?>
        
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
