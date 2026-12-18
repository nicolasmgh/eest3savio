<?php
/**
 * Formulario de Inscripción a la Escuela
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

$cursosValidos = ['1-1', '1-2', '1-3', '1-4', '1-5', '1-6', '1-7', '1-8'];
$sexos = ['fem', 'masc', 'otro'];

// Procesar formulario si es POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Verificar CSRF
    if (!AuthService::validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $mensaje = 'Token de seguridad inválido. Por favor, recargá la página e intentá de nuevo.';
        $tipoMensaje = 'error';
    } 
    // Verificar rate limiting
    elseif (!RateLimiter::attempt('form_inscripcion_escuela', 5, 900)) {
        $mensaje = RateLimiter::getErrorMessage('form_inscripcion_escuela', 5, 900);
        $tipoMensaje = 'error';
    }
    else {
        // Validar datos
        $validator = new FormValidator($_POST);
        $validator
            ->text('nombre', 'Nombre del estudiante')
            ->text('apellido', 'Apellido del estudiante')
            ->dni('dni', 'DNI del estudiante')
            ->date('fechaNacimiento', 'Fecha de nacimiento', true, false, true) // Solo pasado
            ->radio('sexo', 'Sexo', $sexos)
            ->select('curso', 'Curso', $cursosValidos)
            ->text('nombreTutor', 'Nombre del tutor')
            ->dni('dniTutor', 'DNI del tutor')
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
                $resultado = $formService->processInscripcionEscuela($validator->getValidated());
                
                // Patrón PRG: guardar mensaje y redirigir
                $_SESSION['form_message'] = $resultado['message'];
                $_SESSION['form_type'] = $resultado['success'] ? 'success' : 'error';
                header('Location: ' . $_SERVER['REQUEST_URI']);
                exit;
            } catch (Exception $e) {
                $mensaje = 'Hubo un error al procesar tu solicitud. Por favor, intentá más tarde.';
                $tipoMensaje = 'error';
                error_log("Error en form inscripcion escuela: " . $e->getMessage());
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
