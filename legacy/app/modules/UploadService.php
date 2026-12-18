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

    // ============================================
    // OPTIMIZACIÓN DE IMÁGENES
    // ============================================

    /**
     * Configuración por defecto para optimización
     */
    private const IMAGE_QUALITY = 85;          // Calidad WebP/JPEG (0-100)
    private const MAX_WIDTH = 1920;            // Ancho máximo
    private const MAX_HEIGHT = 1080;           // Alto máximo
    private const THUMBNAIL_WIDTH = 400;       // Ancho thumbnail
    private const THUMBNAIL_HEIGHT = 300;      // Alto thumbnail

    /**
     * Sube una imagen y la optimiza automáticamente
     * Convierte a WebP, redimensiona y comprime
     * 
     * @param array $file El array $_FILES['campo']
     * @param string $destination Carpeta destino
     * @param bool $createThumbnail Crear versión thumbnail
     * @param int|null $maxWidth Ancho máximo (null = default 1920)
     * @param int|null $maxHeight Alto máximo (null = default 1080)
     * @return array ['success' => bool, 'filename' => string|null, 'thumbnail' => string|null, 'error' => string|null]
     */
    public static function uploadOptimized(
        array $file, 
        string $destination, 
        bool $createThumbnail = true,
        ?int $maxWidth = null,
        ?int $maxHeight = null
    ): array {
        // Validar archivo
        $validation = self::validate($file, 'image');
        if (!$validation['valid']) {
            return [
                'success' => false,
                'filename' => null,
                'thumbnail' => null,
                'error' => $validation['error']
            ];
        }

        // Verificar que GD esté disponible
        if (!extension_loaded('gd')) {
            // Fallback: subir sin optimizar
            $result = self::upload($file, $destination, 'image');
            return [
                'success' => $result['success'],
                'filename' => $result['filename'],
                'thumbnail' => null,
                'error' => $result['error']
            ];
        }

        // Verificar/crear carpeta destino
        if (!is_dir($destination)) {
            if (!mkdir($destination, 0755, true)) {
                return [
                    'success' => false,
                    'filename' => null,
                    'thumbnail' => null,
                    'error' => 'No se pudo crear la carpeta destino.'
                ];
            }
        }

        // Cargar imagen
        $sourceImage = self::loadImage($file['tmp_name']);
        if ($sourceImage === null) {
            return [
                'success' => false,
                'filename' => null,
                'thumbnail' => null,
                'error' => 'No se pudo procesar la imagen.'
            ];
        }

        // Obtener dimensiones originales
        $origWidth = imagesx($sourceImage);
        $origHeight = imagesy($sourceImage);

        // Configurar dimensiones máximas
        $maxW = $maxWidth ?? self::MAX_WIDTH;
        $maxH = $maxHeight ?? self::MAX_HEIGHT;

        // Redimensionar si es necesario
        $resizedImage = self::resizeImage($sourceImage, $origWidth, $origHeight, $maxW, $maxH);

        // Generar nombre (siempre .webp)
        $timestamp = time();
        $random = bin2hex(random_bytes(4));
        $filename = "{$timestamp}_{$random}.webp";
        $fullPath = rtrim($destination, '/\\') . DIRECTORY_SEPARATOR . $filename;

        // Guardar como WebP
        $saved = self::saveAsWebP($resizedImage, $fullPath);
        
        if (!$saved) {
            imagedestroy($sourceImage);
            if ($resizedImage !== $sourceImage) {
                imagedestroy($resizedImage);
            }
            return [
                'success' => false,
                'filename' => null,
                'thumbnail' => null,
                'error' => 'Error al guardar la imagen optimizada.'
            ];
        }

        $thumbnailName = null;

        // Crear thumbnail si se solicita
        if ($createThumbnail) {
            $thumbImage = self::resizeImage(
                $sourceImage, 
                $origWidth, 
                $origHeight, 
                self::THUMBNAIL_WIDTH, 
                self::THUMBNAIL_HEIGHT
            );
            
            $thumbnailName = "{$timestamp}_{$random}_thumb.webp";
            $thumbPath = rtrim($destination, '/\\') . DIRECTORY_SEPARATOR . $thumbnailName;
            
            if (!self::saveAsWebP($thumbImage, $thumbPath)) {
                $thumbnailName = null; // Falló pero no es crítico
            }
            
            if ($thumbImage !== $sourceImage) {
                imagedestroy($thumbImage);
            }
        }

        // Limpiar memoria
        imagedestroy($sourceImage);
        if ($resizedImage !== $sourceImage) {
            imagedestroy($resizedImage);
        }

        return [
            'success' => true,
            'filename' => $filename,
            'thumbnail' => $thumbnailName,
            'error' => null
        ];
    }

    /**
     * Carga una imagen desde archivo (soporta JPEG, PNG, GIF, WebP)
     * 
     * @param string $path Ruta al archivo
     * @return GdImage|null Recurso de imagen o null si falla
     */
    private static function loadImage(string $path): ?GdImage
    {
        $imageInfo = @getimagesize($path);
        if ($imageInfo === false) {
            return null;
        }

        $image = match ($imageInfo[2]) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_GIF => @imagecreatefromgif($path),
            IMAGETYPE_WEBP => @imagecreatefromwebp($path),
            default => null
        };

        return $image ?: null;
    }

    /**
     * Redimensiona una imagen manteniendo proporción
     * 
     * @param GdImage $source Imagen fuente
     * @param int $origWidth Ancho original
     * @param int $origHeight Alto original
     * @param int $maxWidth Ancho máximo
     * @param int $maxHeight Alto máximo
     * @return GdImage Imagen redimensionada (o la misma si no necesita)
     */
    private static function resizeImage(
        GdImage $source, 
        int $origWidth, 
        int $origHeight, 
        int $maxWidth, 
        int $maxHeight
    ): GdImage {
        // Si ya es suficientemente pequeña, devolver la misma
        if ($origWidth <= $maxWidth && $origHeight <= $maxHeight) {
            return $source;
        }

        // Calcular nuevas dimensiones manteniendo proporción
        $ratio = min($maxWidth / $origWidth, $maxHeight / $origHeight);
        $newWidth = (int) round($origWidth * $ratio);
        $newHeight = (int) round($origHeight * $ratio);

        // Crear nueva imagen
        $resized = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preservar transparencia para PNG
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
        imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);

        // Redimensionar con buena calidad
        imagecopyresampled(
            $resized, $source,
            0, 0, 0, 0,
            $newWidth, $newHeight,
            $origWidth, $origHeight
        );

        return $resized;
    }

    /**
     * Guarda una imagen como WebP
     * 
     * @param GdImage $image Imagen a guardar
     * @param string $path Ruta destino
     * @param int $quality Calidad (0-100)
     * @return bool True si se guardó correctamente
     */
    private static function saveAsWebP(GdImage $image, string $path, int $quality = self::IMAGE_QUALITY): bool
    {
        // Verificar soporte WebP
        if (!function_exists('imagewebp')) {
            // Fallback a JPEG si no hay soporte WebP
            $jpegPath = preg_replace('/\.webp$/', '.jpg', $path);
            return imagejpeg($image, $jpegPath, $quality);
        }

        return imagewebp($image, $path, $quality);
    }

    /**
     * Optimiza una imagen existente (sin reubicarla)
     * Útil para optimizar imágenes ya subidas
     * 
     * @param string $sourcePath Ruta a la imagen original
     * @param string|null $destPath Ruta destino (null = sobrescribir)
     * @param int|null $maxWidth Ancho máximo
     * @param int|null $maxHeight Alto máximo
     * @return array ['success' => bool, 'path' => string|null, 'error' => string|null]
     */
    public static function optimizeExisting(
        string $sourcePath, 
        ?string $destPath = null,
        ?int $maxWidth = null,
        ?int $maxHeight = null
    ): array {
        if (!file_exists($sourcePath)) {
            return [
                'success' => false,
                'path' => null,
                'error' => 'El archivo no existe.'
            ];
        }

        if (!extension_loaded('gd')) {
            return [
                'success' => false,
                'path' => null,
                'error' => 'La extensión GD no está disponible.'
            ];
        }

        $source = self::loadImage($sourcePath);
        if ($source === null) {
            return [
                'success' => false,
                'path' => null,
                'error' => 'No se pudo cargar la imagen.'
            ];
        }

        $origWidth = imagesx($source);
        $origHeight = imagesy($source);
        $maxW = $maxWidth ?? self::MAX_WIDTH;
        $maxH = $maxHeight ?? self::MAX_HEIGHT;

        $resized = self::resizeImage($source, $origWidth, $origHeight, $maxW, $maxH);

        // Determinar ruta destino
        if ($destPath === null) {
            $destPath = preg_replace('/\.(jpg|jpeg|png|gif)$/i', '.webp', $sourcePath);
        }

        $saved = self::saveAsWebP($resized, $destPath);

        imagedestroy($source);
        if ($resized !== $source) {
            imagedestroy($resized);
        }

        if (!$saved) {
            return [
                'success' => false,
                'path' => null,
                'error' => 'Error al guardar la imagen.'
            ];
        }

        return [
            'success' => true,
            'path' => $destPath,
            'error' => null
        ];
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
