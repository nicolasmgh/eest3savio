<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Límite de intentos por IP + clave, en una ventana de tiempo.
 * Se guarda en archivos (storage/cache) para no sumar una tabla al esquema.
 * Se usa para el login (intentos fallidos) y para los formularios públicos (envíos).
 */
final class Throttle
{
    private string $file;

    public function __construct(
        string $scope,
        string $clave = '',
        private readonly int $max = 5,
        private readonly int $ventanaSegundos = 900,
    ) {
        $dir = BASE_PATH . '/storage/cache/throttle';
        if (!is_dir($dir)) {
            mkdir($dir, 0770, true);
        }
        $this->file = $dir . '/' . hash('sha256', $scope . '|' . Request::ip() . '|' . strtolower($clave));
    }

    /** Para el login: usa los valores de config/app.php. */
    public static function login(string $scope, string $usuario): self
    {
        $cfg = (require BASE_PATH . '/config/app.php')['auth'];
        return new self('login-' . $scope, $usuario, $cfg['max_intentos'], $cfg['ventana_minutos'] * 60);
    }

    /** Para formularios públicos: N envíos por IP cada tantos minutos. */
    public static function formulario(string $nombre, int $max = 5, int $minutos = 15): self
    {
        return new self('form-' . $nombre, '', $max, $minutos * 60);
    }

    public function bloqueado(): bool
    {
        return count($this->intentos()) >= $this->max;
    }

    public function registrar(): void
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
        $desde = time() - $this->ventanaSegundos;
        return array_values(array_filter(
            (array) json_decode((string) file_get_contents($this->file), true),
            fn ($t) => is_int($t) && $t > $desde
        ));
    }
}
