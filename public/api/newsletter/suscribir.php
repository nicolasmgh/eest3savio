<?php
/**
 * API para suscribirse al newsletter
 * POST: email, csrf_token
 */

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../../app/config/require.php';

// Iniciar sesión con el mismo nombre que el sitio principal
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.name', 'estandar');
    session_start();
}

// Solo aceptar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit;
}

// Validar token CSRF
$csrfToken = $_POST['csrf_token'] ?? '';
if (empty($csrfToken) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrfToken)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Token de seguridad inválido. Recargá la página e intentá de nuevo.']);
    exit;
}

// Rate limiting: máximo 3 intentos cada 5 minutos por IP
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateLimitKey = 'newsletter_rate_' . md5($ip);
$rateLimitTime = 300; // 5 minutos
$maxAttempts = 3;

if (!isset($_SESSION[$rateLimitKey])) {
    $_SESSION[$rateLimitKey] = ['count' => 0, 'first_attempt' => time()];
}

$rateData = $_SESSION[$rateLimitKey];

// Resetear si pasaron los 5 minutos
if (time() - $rateData['first_attempt'] > $rateLimitTime) {
    $_SESSION[$rateLimitKey] = ['count' => 0, 'first_attempt' => time()];
    $rateData = $_SESSION[$rateLimitKey];
}

if ($rateData['count'] >= $maxAttempts) {
    $waitTime = ceil(($rateLimitTime - (time() - $rateData['first_attempt'])) / 60);
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => "Demasiados intentos. Esperá {$waitTime} minutos."]);
    exit;
}

$_SESSION[$rateLimitKey]['count']++;

// Obtener datos
$email = trim($_POST['email'] ?? '');

// Validar email
if (empty($email)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'El email es requerido']);
    exit;
}

// Validar longitud máxima (255 es el límite de la BD)
if (strlen($email) > 255) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'El email es demasiado largo']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'El email no es válido']);
    exit;
}

try {
    $suscriptorDAL = new SuscriptorDAL();
    
    // Verificar si ya existe
    $existente = $suscriptorDAL->getSuscriptorByEmail($email);
    
    if ($existente) {
        if ($existente->isActivo()) {
            echo json_encode(['success' => false, 'message' => 'Este email ya está suscrito al newsletter']);
            exit;
        } else {
            // Reactivar suscripción
            $suscriptorDAL->reactivar($email);
            
            // Enviar email de bienvenida (reactivación)
            try {
                require_once __DIR__ . '/../../../app/modules/NewsletterService.php';
                $newsletterService = new NewsletterService();
                $newsletterService->enviarEmailBienvenida($existente);
            } catch (Exception $e) {
                error_log("Error enviando email de bienvenida: " . $e->getMessage());
            }
            
            echo json_encode(['success' => true, 'message' => '¡Bienvenido de nuevo! Tu suscripción ha sido reactivada. Te enviamos un email de confirmación.']);
            exit;
        }
    }
    
    // Crear nuevo suscriptor
    $suscriptor = new Suscriptor($email);
    $suscriptor->generarTokenBaja();
    
    if ($suscriptorDAL->insertSuscriptor($suscriptor)) {
        // Enviar email de bienvenida
        try {
            require_once __DIR__ . '/../../../app/modules/NewsletterService.php';
            $newsletterService = new NewsletterService();
            $newsletterService->enviarEmailBienvenida($suscriptor);
        } catch (Exception $e) {
            error_log("Error enviando email de bienvenida: " . $e->getMessage());
        }
        
        echo json_encode(['success' => true, 'message' => '¡Gracias por suscribirte! Te enviamos un email de confirmación.']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Error al procesar la suscripción']);
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error de base de datos']);
}
