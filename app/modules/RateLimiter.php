<?php
/**
 * Servicio de Rate Limiting
 * 
 * Previene abuso de formularios limitando la cantidad de solicitudes
 * por IP en un período de tiempo determinado.
 * 
 * @package EEST3Savio
 * @subpackage Modules
 */
class RateLimiter
{
    /** @var string Directorio donde se guardan los archivos de rate limit */
    private static string $storageDir = __DIR__ . '/../../storage/rate_limits';
    
    /** @var int Límite por defecto de solicitudes */
    private static int $defaultLimit = 5;
    
    /** @var int Ventana de tiempo por defecto en segundos (15 minutos) */
    private static int $defaultWindow = 900;
    
    /**
     * Verifica si la IP ha excedido el límite de solicitudes
     * 
     * @param string $action Identificador de la acción (ej: 'form_inscripcion')
     * @param int $limit Número máximo de solicitudes permitidas
     * @param int $windowSeconds Ventana de tiempo en segundos
     * @return array ['allowed' => bool, 'remaining' => int, 'reset_at' => int]
     */
    public static function check(
        string $action, 
        int $limit = 0, 
        int $windowSeconds = 0
    ): array {
        $limit = $limit ?: self::$defaultLimit;
        $windowSeconds = $windowSeconds ?: self::$defaultWindow;
        
        self::ensureStorageExists();
        
        $ip = self::getClientIp();
        $key = self::generateKey($ip, $action);
        $file = self::$storageDir . '/' . $key . '.json';
        
        $data = self::loadData($file);
        $now = time();
        
        // Limpiar intentos antiguos
        $data['attempts'] = array_filter(
            $data['attempts'] ?? [],
            fn($timestamp) => $timestamp > ($now - $windowSeconds)
        );
        
        $attemptCount = count($data['attempts']);
        $allowed = $attemptCount < $limit;
        
        if ($allowed) {
            $data['attempts'][] = $now;
            self::saveData($file, $data);
        }
        
        // Calcular cuándo se resetea
        $oldestAttempt = !empty($data['attempts']) ? min($data['attempts']) : $now;
        $resetAt = $oldestAttempt + $windowSeconds;
        
        return [
            'allowed' => $allowed,
            'remaining' => max(0, $limit - $attemptCount - ($allowed ? 1 : 0)),
            'reset_at' => $resetAt,
            'retry_after' => $allowed ? 0 : ($resetAt - $now)
        ];
    }
    
    /**
     * Verifica y bloquea si excede el límite
     * 
     * @param string $action Identificador de la acción
     * @param int $limit Número máximo de solicitudes
     * @param int $windowSeconds Ventana de tiempo
     * @return bool True si está permitido, false si bloqueado
     */
    public static function attempt(
        string $action, 
        int $limit = 0, 
        int $windowSeconds = 0
    ): bool {
        $result = self::check($action, $limit, $windowSeconds);
        return $result['allowed'];
    }
    
    /**
     * Obtiene mensaje de error formateado para el usuario
     * 
     * @param string $action Identificador de la acción
     * @param int $limit Número máximo de solicitudes
     * @param int $windowSeconds Ventana de tiempo
     * @return string|null Mensaje de error o null si permitido
     */
    public static function getErrorMessage(
        string $action, 
        int $limit = 0, 
        int $windowSeconds = 0
    ): ?string {
        $result = self::check($action, $limit, $windowSeconds);
        
        if ($result['allowed']) {
            return null;
        }
        
        $minutes = ceil($result['retry_after'] / 60);
        return "Has enviado demasiadas solicitudes. Por favor, esperá {$minutes} minuto(s) antes de intentar nuevamente.";
    }
    
    /**
     * Limpia todos los registros expirados
     * 
     * @param int $maxAge Edad máxima en segundos (por defecto 1 hora)
     */
    public static function cleanup(int $maxAge = 3600): void
    {
        self::ensureStorageExists();
        
        $files = glob(self::$storageDir . '/*.json');
        $now = time();
        
        foreach ($files as $file) {
            if (filemtime($file) < ($now - $maxAge)) {
                unlink($file);
            }
        }
    }
    
    /**
     * Obtiene la IP del cliente
     */
    private static function getClientIp(): string
    {
        $headers = [
            'HTTP_CF_CONNECTING_IP',     // Cloudflare
            'HTTP_X_FORWARDED_FOR',      // Proxy
            'HTTP_X_REAL_IP',            // Nginx
            'REMOTE_ADDR'                // Default
        ];
        
        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                $ip = $_SERVER[$header];
                // Si hay múltiples IPs, tomar la primera
                if (strpos($ip, ',') !== false) {
                    $ip = trim(explode(',', $ip)[0]);
                }
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }
        
        return '0.0.0.0';
    }
    
    /**
     * Genera una clave única para IP + acción
     */
    private static function generateKey(string $ip, string $action): string
    {
        return hash('sha256', $ip . ':' . $action);
    }
    
    /**
     * Asegura que el directorio de almacenamiento exista
     */
    private static function ensureStorageExists(): void
    {
        if (!is_dir(self::$storageDir)) {
            mkdir(self::$storageDir, 0755, true);
            
            // Crear .htaccess para proteger el directorio
            file_put_contents(
                self::$storageDir . '/.htaccess',
                "Deny from all\n"
            );
            
            // Crear .gitignore
            file_put_contents(
                self::$storageDir . '/.gitignore',
                "*\n!.gitignore\n!.htaccess\n"
            );
        }
    }
    
    /**
     * Carga datos del archivo
     */
    private static function loadData(string $file): array
    {
        if (!file_exists($file)) {
            return ['attempts' => []];
        }
        
        $content = file_get_contents($file);
        return json_decode($content, true) ?: ['attempts' => []];
    }
    
    /**
     * Guarda datos al archivo
     */
    private static function saveData(string $file, array $data): void
    {
        file_put_contents($file, json_encode($data), LOCK_EX);
    }
}
