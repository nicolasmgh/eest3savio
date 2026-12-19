<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Límite de intentos fallidos de login, por IP + usuario.
 * Se guarda en archivos (storage/cache) para no sumar una tabla al esquema.
 */
final class Throttle
{
    private string $file;
    private int $max;
    private int $ventana;

    public function __construct(string $scope, string $usuario)
    {
        $cfg = (require BASE_PATH . '/config/app.php')['auth'];
        $this->max = $cfg['max_intentos'];
        $this->ventana = $cfg['ventana_minutos'] * 60;
        $dir = BASE_PATH . '/storage/cache/throttle';
        if (!is_dir($dir)) {
            mkdir($dir, 0770, true);
        }
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'cli';
        $this->file = $dir . '/' . hash('sha256', $scope . '|' . $ip . '|' . mb_strtolower($usuario));
    }

    public function bloqueado(): bool
    {
        return count($this->intentos()) >= $this->max;
    }

    public function fallo(): void
    {
        $intentos = $this->intentos();
        $intentos[] = time();
        file_put_contents($this->file, json_encode($intentos), LOCK_EX);
    }

    public function limpiar(): void
    {
        @unlink($this->file);
    }

    private function intentos(): array
    {
        if (!is_file($this->file)) {
            return [];
        }
        $desde = time() - $this->ventana;
        return array_values(array_filter(
            (array) json_decode((string) file_get_contents($this->file), true),
            fn ($t) => is_int($t) && $t > $desde
        ));
    }
}
