<?php
declare(strict_types=1);

namespace App\Support;

/**
 * Subida de archivos del panel. Se valida el tipo real (no la extensión que manda
 * el navegador) y se guarda con nombre aleatorio en public/uploads/<carpeta>/<año>/.
 */
final class Upload
{
    private const array TIPOS = [
        'imagen' => ['max' => 5 * 1024 * 1024, 'mime' => [
            'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/avif' => 'avif']],
        'pdf' => ['max' => 15 * 1024 * 1024, 'mime' => ['application/pdf' => 'pdf']],
    ];

    /** @return string URL pública (/uploads/...) */
    public static function guardar(array $file, string $tipo, string $carpeta, string $campo = 'archivo'): string
    {
        $cfg = self::TIPOS[$tipo] ?? throw new \LogicException("Tipo de subida desconocido: $tipo");

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw ValidationException::campo($campo, 'No se pudo subir el archivo.');
        }
        if ($file['size'] > $cfg['max']) {
            throw ValidationException::campo($campo, 'El archivo supera ' . intdiv($cfg['max'], 1024 * 1024) . ' MB.');
        }
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $ext = $cfg['mime'][$mime] ?? throw ValidationException::campo(
            $campo, 'Formato no permitido (' . implode(', ', $cfg['mime']) . ').'
        );

        $relativo = '/uploads/' . $carpeta . '/' . date('Y');
        $dir = BASE_PATH . '/public' . $relativo;
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $nombre = bin2hex(random_bytes(12)) . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], "$dir/$nombre")) {
            throw new \RuntimeException('No se pudo guardar el archivo subido.');
        }
        return "$relativo/$nombre";
    }

    /** Borra un archivo subido (solo si está dentro de public/uploads). */
    public static function borrar(?string $url): void
    {
        if (!$url || !str_starts_with($url, '/uploads/') || str_contains($url, '..')) {
            return;
        }
        @unlink(BASE_PATH . '/public' . $url);
    }
}
