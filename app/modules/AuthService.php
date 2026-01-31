<?php
/**
 * Servicio de autenticación
 * 
 * Centraliza toda la lógica de login, logout y verificación de sesión
 * tanto para el sitio público como para el panel de administración.
 */
class AuthService
{
    private const SESSION_NAME_PUBLIC = 'estandar';
    private const SESSION_NAME_ADMIN = 'admin';
    
    /**
     * Inicia sesión de usuario público
     * 
     * @param string $correo Email del usuario
     * @param string $password Contraseña en texto plano
     * @return array ['success' => bool, 'error' => string|null, 'usuario' => Usuario|null]
     */
    public static function loginPublic(string $correo, string $password): array
    {
        $dal = new UsuarioDAL();
        $usuario = $dal->getUsuarioByCredentials($correo, $password, false);
        
        if ($usuario === null) {
            return [
                'success' => false,
                'error' => 'El usuario y/o contraseña es/son incorrecto/s',
                'usuario' => null
            ];
        }
        
        self::startSession(self::SESSION_NAME_PUBLIC);
        $_SESSION['usuario'] = 'estandar';
        $_SESSION['id'] = $usuario->getId();
        
        return [
            'success' => true,
            'error' => null,
            'usuario' => $usuario
        ];
    }
    
    /**
     * Inicia sesión de administrador
     * 
     * @param string $correo Email del administrador
     * @param string $password Contraseña en texto plano
     * @return array ['success' => bool, 'error' => string|null, 'usuario' => Usuario|null]
     */
    public static function loginAdmin(string $correo, string $password): array
    {
        $dal = new UsuarioDAL();
        $usuario = $dal->getUsuarioByCredentials($correo, $password, true);
        
        if ($usuario === null) {
            return [
                'success' => false,
                'error' => 'El usuario y/o contraseña es/son incorrecto/s',
                'usuario' => null
            ];
        }
        
        self::startSession(self::SESSION_NAME_ADMIN);
        $_SESSION['admin'] = 'admin';
        $_SESSION['idAdmin'] = $usuario->getId();
        
        return [
            'success' => true,
            'error' => null,
            'usuario' => $usuario
        ];
    }
    
    /**
     * Cierra la sesión actual
     * 
     * @param string $sessionName Nombre de la sesión ('estandar' o 'admin')
     */
    public static function logout(string $sessionName = self::SESSION_NAME_PUBLIC): void
    {
        self::startSession($sessionName);
        session_unset();
        session_destroy();
    }
    
    /**
     * Verifica si hay un usuario público autenticado
     * 
     * @return bool
     */
    public static function isLoggedInPublic(): bool
    {
        self::startSession(self::SESSION_NAME_PUBLIC);
        return isset($_SESSION['usuario']) && isset($_SESSION['id']);
    }
    
    /**
     * Verifica si hay un administrador autenticado
     * 
     * @return bool
     */
    public static function isLoggedInAdmin(): bool
    {
        self::startSession(self::SESSION_NAME_ADMIN);
        return isset($_SESSION['admin']) && isset($_SESSION['idAdmin']);
    }
    
    /**
     * Obtiene el ID del usuario público actual
     * 
     * @return int|null
     */
    public static function getCurrentUserId(): ?int
    {
        self::startSession(self::SESSION_NAME_PUBLIC);
        return $_SESSION['id'] ?? null;
    }
    
    /**
     * Obtiene el ID del administrador actual
     * 
     * @return int|null
     */
    public static function getCurrentAdminId(): ?int
    {
        self::startSession(self::SESSION_NAME_ADMIN);
        return $_SESSION['idAdmin'] ?? null;
    }
    
    /**
     * Obtiene el objeto Usuario del usuario público actual
     * 
     * @return Usuario|null
     */
    public static function getCurrentUser(): ?Usuario
    {
        $id = self::getCurrentUserId();
        if ($id === null) {
            return null;
        }
        
        $dal = new UsuarioDAL();
        return $dal->getUsuarioByID($id);
    }
    
    /**
     * Obtiene el objeto Usuario del administrador actual
     * 
     * @return Usuario|null
     */
    public static function getCurrentAdmin(): ?Usuario
    {
        $id = self::getCurrentAdminId();
        if ($id === null) {
            return null;
        }
        
        $dal = new UsuarioDAL();
        return $dal->getUsuarioByID($id);
    }
    
    /**
     * Genera un token CSRF y lo guarda en sesión
     * 
     * @return string Token CSRF
     */
    public static function generateCsrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Valida un token CSRF
     * 
     * @param string|null $token Token a validar
     * @return bool True si es válido
     */
    public static function validateCsrfToken(?string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (empty($token) || empty($_SESSION['csrf_token'])) {
            return false;
        }
        
        return hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * Regenera el token CSRF (usar después de acciones sensibles)
     * 
     * @return string Nuevo token CSRF
     */
    public static function regenerateCsrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf_token'];
    }
    
    /**
     * Renderiza el campo hidden del token CSRF para formularios
     * 
     * @return string HTML del input hidden
     */
    public static function csrfField(): string
    {
        $token = self::generateCsrfToken();
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
    }
    
    /**
     * Inicia la sesión con el nombre especificado
     * 
     * @param string $name Nombre de la sesión
     */
    private static function startSession(string $name): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.name', $name);
            session_start();
        }
    }
}
