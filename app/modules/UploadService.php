<?php
/**
 * Servicio de validación y manejo de archivos subidos
 * 
 * Proporciona funciones para validar y procesar uploads de forma segura.
 */
class UploadService
{
    /**
     * Tipos MIME permitidos por categoría
     */
    private const ALLOWED_TYPES = [
        'image' => [
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp'
        ],
        'document' => [
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ]
    ];

    /**
     * Extensiones permitidas por categoría
     */
    private const ALLOWED_EXTENSIONS = [
        'image' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'document' => ['pdf', 'doc', 'docx']
    ];

    /**
     * Tamaño máximo por defecto (5MB)
     */
    private const DEFAULT_MAX_SIZE = 5 * 1024 * 1024;

    /**
     * Errores de upload de PHP
     */
    private const UPLOAD_ERRORS = [
        UPLOAD_ERR_INI_SIZE => 'El archivo excede el tamaño máximo permitido por el servidor.',
        UPLOAD_ERR_FORM_SIZE => 'El archivo excede el tamaño máximo permitido por el formulario.',
        UPLOAD_ERR_PARTIAL => 'El archivo se subió parcialmente.',
        UPLOAD_ERR_NO_FILE => 'No se seleccionó ningún archivo.',
        UPLOAD_ERR_NO_TMP_DIR => 'Error del servidor: falta carpeta temporal.',
        UPLOAD_ERR_CANT_WRITE => 'Error del servidor: no se pudo escribir el archivo.',
        UPLOAD_ERR_EXTENSION => 'Una extensión de PHP detuvo la subida.',
    ];

    /**
     * Valida un archivo subido
     * 
     * @param array $file El array $_FILES['campo']
     * @param string $category Categoría: 'image' o 'document'
     * @param int|null $maxSize Tamaño máximo en bytes (null = default)
     * @return array ['valid' => bool, 'error' => string|null]
     */
    public static function validate(array $file, string $category = 'image', ?int $maxSize = null): array
    {
        $maxSize = $maxSize ?? self::DEFAULT_MAX_SIZE;

        // Verificar errores de PHP
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [
                'valid' => false,
                'error' => self::UPLOAD_ERRORS[$file['error']] ?? 'Error desconocido al subir el archivo.'
            ];
        }

        // Verificar que el archivo existe
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return [
                'valid' => false,
                'error' => 'No se recibió un archivo válido.'
            ];
        }

        // Verificar tamaño
        if ($file['size'] > $maxSize) {
            $maxMB = round($maxSize / 1024 / 1024, 1);
            return [
                'valid' => false,
                'error' => "El archivo excede el tamaño máximo de {$maxMB}MB."
            ];
        }

        // Verificar extensión
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExtensions = self::ALLOWED_EXTENSIONS[$category] ?? [];
        
        if (!in_array($extension, $allowedExtensions)) {
            $allowed = implode(', ', $allowedExtensions);
            return [
                'valid' => false,
                'error' => "Extensión no permitida. Formatos válidos: {$allowed}."
            ];
        }

        // Verificar tipo MIME real (no confiar en el que envía el navegador)
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);
        $allowedMimes = self::ALLOWED_TYPES[$category] ?? [];

        if (!in_array($mimeType, $allowedMimes)) {
            return [
                'valid' => false,
                'error' => 'El tipo de archivo no es válido.'
            ];
        }

        // Validación extra para imágenes
        if ($category === 'image') {
            $imageInfo = @getimagesize($file['tmp_name']);
            if ($imageInfo === false) {
                return [
                    'valid' => false,
                    'error' => 'El archivo no es una imagen válida.'
                ];
            }
        }

        return [
            'valid' => true,
            'error' => null
        ];
    }

    /**
     * Genera un nombre de archivo seguro y único
     * 
     * @param string $originalName Nombre original del archivo
     * @param string|null $prefix Prefijo opcional
     * @return string Nombre seguro con timestamp
     */
    public static function generateSafeName(string $originalName, ?string $prefix = null): string
    {
        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        $timestamp = (new DateTime())->getTimestamp();
        $random = bin2hex(random_bytes(4));
        
        $name = $prefix ? "{$prefix}_" : "";
        $name .= "{$timestamp}_{$random}.{$extension}";
        
        return $name;
    }

    /**
     * Sube un archivo de forma segura
     * 
     * @param array $file El array $_FILES['campo']
     * @param string $destination Carpeta destino (sin trailing slash)
     * @param string $category Categoría: 'image' o 'document'
     * @param int|null $maxSize Tamaño máximo en bytes
     * @return array ['success' => bool, 'filename' => string|null, 'error' => string|null]
     */
    public static function upload(array $file, string $destination, string $category = 'image', ?int $maxSize = null): array
    {
        // Validar archivo
        $validation = self::validate($file, $category, $maxSize);
        if (!$validation['valid']) {
            return [
                'success' => false,
                'filename' => null,
                'error' => $validation['error']
            ];
        }

        // Verificar que la carpeta destino existe
        if (!is_dir($destination)) {
            if (!mkdir($destination, 0755, true)) {
                return [
                    'success' => false,
                    'filename' => null,
                    'error' => 'No se pudo crear la carpeta destino.'
                ];
            }
        }

        // Generar nombre seguro
        $filename = self::generateSafeName($file['name']);
        $fullPath = rtrim($destination, '/\\') . DIRECTORY_SEPARATOR . $filename;

        // Mover archivo
        if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
            return [
                'success' => false,
                'filename' => null,
                'error' => 'Error al guardar el archivo.'
            ];
        }

        return [
            'success' => true,
            'filename' => $filename,
            'error' => null
        ];
    }

    /**
     * Elimina un archivo de forma segura
     * 
     * @param string $path Ruta completa al archivo
     * @return bool True si se eliminó correctamente
     */
    public static function delete(string $path): bool
    {
        if (file_exists($path) && is_file($path)) {
            return unlink($path);
        }
        return false;
    }

    /**
     * Obtiene el tamaño máximo de upload configurado en PHP
     * 
     * @return int Tamaño en bytes
     */
    public static function getMaxUploadSize(): int
    {
        $maxUpload = self::parseSize(ini_get('upload_max_filesize'));
        $maxPost = self::parseSize(ini_get('post_max_size'));
        return min($maxUpload, $maxPost);
    }

    /**
     * Convierte una cadena de tamaño (ej: "2M") a bytes
     * 
     * @param string $size Tamaño con unidad (K, M, G)
     * @return int Tamaño en bytes
     */
    private static function parseSize(string $size): int
    {
        $unit = strtoupper(substr($size, -1));
        $value = (int) $size;

        switch ($unit) {
            case 'G':
                $value *= 1024;
            case 'M':
                $value *= 1024;
            case 'K':
                $value *= 1024;
        }

        return $value;
    }
}
