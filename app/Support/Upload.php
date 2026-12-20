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
        'video' => ['max' => 100 * 1024 * 1024, 'mime' => [
            'video/mp4' => 'mp4', 'video/webm' => 'webm', 'video/quicktime' => 'mov']],
    ];

    /**
     * Tope real en bytes para un tipo: el menor entre el nuestro y lo que permite
     * PHP en ese servidor (upload_max_filesize y post_max_size). Para mostrarlo en el panel.
     */
    public static function limite(string $tipo): int
    {
        $propio = self::TIPOS[$tipo]['max'] ?? throw new \LogicException("Tipo de subida desconocido: $tipo");
        $ini = array_filter([self::bytesIni('upload_max_filesize'), self::bytesIni('post_max_size')]);
        return min($propio, ...($ini ?: [$propio]));
    }

    /** "100M" → bytes (0 = sin límite). */
    public static function bytesIni(string $directiva): int
    {
        $v = trim((string) ini_get($directiva));
        $n = (int) $v;
        return match (strtoupper(substr($v, -1))) {
            'G' => $n * 1024 ** 3,
            'M' => $n * 1024 ** 2,
            'K' => $n * 1024,
            default => $n,
        };
    }

    private static function mb(int $bytes): string
    {
        return round($bytes / 1024 / 1024) . ' MB';
    }

    /** @return string URL pública (/uploads/...) */
    public static function guardar(array $file, string $tipo, string $carpeta, string $campo = 'archivo'): string
    {
        $cfg = self::TIPOS[$tipo] ?? throw new \LogicException("Tipo de subida desconocido: $tipo");

        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if (in_array($error, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
            throw ValidationException::campo($campo, 'El archivo supera ' . self::mb(self::limite($tipo)) . '.');
        }
        if ($error !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            throw ValidationException::campo($campo, 'No se pudo subir el archivo.');
        }
        if ($file['size'] > $cfg['max']) {
            throw ValidationException::campo($campo, 'El archivo supera ' . self::mb($cfg['max']) . '.');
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
