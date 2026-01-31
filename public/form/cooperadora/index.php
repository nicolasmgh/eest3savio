<?php
/**
 * Formulario de Cooperadora Escolar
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

$vinculos = ['padre', 'exalumno', 'docente', 'vecino', 'otro'];
$tiposColaboracion = ['cuota', 'donacion', 'voluntariado', 'materiales'];

// Procesar formulario si es POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Verificar CSRF
    if (!AuthService::validateCsrfToken($_POST['csrf_token'] ?? null)) {
        $mensaje = 'Token de seguridad inválido. Por favor, recargá la página e intentá de nuevo.';
        $tipoMensaje = 'error';
    } 
    // Verificar rate limiting
    elseif (!RateLimiter::attempt('form_cooperadora', 5, 900)) {
        $mensaje = RateLimiter::getErrorMessage('form_cooperadora', 5, 900);
        $tipoMensaje = 'error';
    }
    else {
        // Validar datos
        $validator = new FormValidator($_POST);
        $validator
            ->text('nombre', 'Nombre completo')
            ->dni('dni', 'DNI')
            ->email('email', 'Correo electrónico')
            ->phone('telefono', 'Teléfono')
            ->radio('vinculo', 'Vínculo con la escuela', $vinculos)
            ->radio('tipoColaboracion', 'Tipo de colaboración', $tiposColaboracion)
            ->textarea('comentarios', 'Comentarios', false);
        
        if ($validator->fails()) {
            $mensaje = $validator->getFirstError();
            $tipoMensaje = 'error';
            $datosFormulario = $_POST;
        } else {
            try {
                $formService = new FormService();
                $resultado = $formService->processCooperadora($validator->getValidated());
                
                // Patrón PRG: guardar mensaje y redirigir
                $_SESSION['form_message'] = $resultado['message'];
                $_SESSION['form_type'] = $resultado['success'] ? 'success' : 'error';
                header('Location: ' . $_SERVER['REQUEST_URI']);
                exit;
            } catch (Exception $e) {
                $mensaje = 'Hubo un error al procesar tu solicitud. Por favor, intentá más tarde.';
                $tipoMensaje = 'error';
                error_log("Error en form cooperadora: " . $e->getMessage());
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
            "Cooperadora Escolar",
            "Formulario para asociarse o colaborar con la cooperadora de la escuela. Complete todos los campos obligatorios."
        ) ?>

        <fieldset>
            <legend class="sr-only">Datos personales</legend>

            <?= campoTexto('nombre', 'Nombre completo', true) ?>
            <?= campoNumero('dni', 'DNI', true, 'Sin puntos ni espacios') ?>
            <?= campoEmail('email', 'Correo electrónico', true) ?>
            <?= campoTelefono('telefono', 'Teléfono de contacto', true) ?>
        </fieldset>

        <?= campoRadio('vinculo', '¿Qué vínculo tiene con la escuela?', [
            'padre' => 'Padre/Madre/Tutor de estudiante',
            'exalumno' => 'Ex-alumno',
            'docente' => 'Docente/Personal',
            'vecino' => 'Vecino/Comunidad',
            'otro' => 'Otro'
        ], true) ?>

        <?= campoRadio('tipoColaboracion', '¿Cómo desea colaborar?', [
            'cuota' => 'Pago de cuota mensual',
            'donacion' => 'Donación única',
            'voluntariado' => 'Voluntariado',
            'materiales' => 'Donación de materiales'
        ], true) ?>

        <?= campoTextarea('comentarios', '¿Algún comentario o sugerencia?', false, 'Opcional') ?>

        <?= botonesFormulario() ?>
    </form>
</main>

<script src="<?= $url ?>/assets/js/form.js"></script>
<script>document.addEventListener('DOMContentLoaded', () => removerAnimacion());</script>

<?php include(__DIR__ . "/../../../app/views/footer.php"); ?>
