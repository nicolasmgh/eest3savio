<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Límite de intentos en una ventana de tiempo, guardado en archivos (storage/cache)
 * para no sumar una tabla al esquema. Se usa en el login (intentos fallidos) y en los
 * formularios públicos (envíos guardados).
 *
 * En la escuela todos salen a internet por el mismo wifi, así que el sitio los ve con
 * la misma IP. Por eso el tope que importa es por PERSONA (alumno, DNI, email o
 * navegador), que no mira la IP. Por conexión queda solo un tope muy alto, pensado para
 * la escuela entera el mismo día, que frena a un bot que cambia de DNI o borra cookies.
 */
final class Throttle
{
    private string $file;

    /** @var list<self> topes que se cuentan junto con este */
    private array $tambien = [];

    /** $porIp: la clave incluye la IP (login y tope de red); si no, vale desde cualquier conexión. */
    public function __construct(
        string $scope,
        string $clave = '',
        private readonly int $max = 5,
        private readonly int $ventanaSegundos = 900,
        bool $porIp = true,
    ) {
        $dir = BASE_PATH . '/storage/cache/throttle';
        if (!is_dir($dir)) {
            mkdir($dir, 0770, true);
        }
        $ip = $porIp ? Request::ip() : '*';
        $this->file = $dir . '/' . hash('sha256', $scope . '|' . $ip . '|' . strtolower($clave));
    }

    private static function limites(): array
    {
        return (require BASE_PATH . '/config/app.php')['limites'];
    }

    /**
     * Login (intentos fallidos): por usuario + conexión, así cada alumno de un curso tiene
     * sus propios intentos aunque entren todos desde la escuela, y nadie de afuera le puede
     * bloquear la cuenta a otro. Más un tope alto por conexión, sumando todos los usuarios,
     * contra el que prueba contraseñas en muchas cuentas.
     */
    public static function login(string $scope, string $usuario): self
    {
        $cfg = (require BASE_PATH . '/config/app.php')['auth'];
        $t = new self('login-' . $scope, $usuario, $cfg['max_intentos'], $cfg['ventana_minutos'] * 60);
        $t->tambien[] = new self('login-' . $scope . '-red', '', self::limites()['red_login'], $cfg['ventana_minutos'] * 60);
        return $t;
    }

    /**
     * Formularios públicos: $max envíos cada $minutos por cada persona de $personas
     * (ej. ['alumno:12'], ['dni:30111222'], ['email:a@b.com']), y además por navegador
     * ($max × 4, porque una compu de la escuela la usan varios). Las claves no miran la IP.
     * Por conexión, el tope alto de config/app.php (limites.red_formularios por hora),
     * salvo con $red = false: el alumno que entró con legajo y contraseña no cuenta para
     * ese tope (un bot no tiene cuenta), así la escuela entera nunca queda frenada.
     *
     * @param list<string> $personas
     */
    public static function formulario(string $nombre, int $max = 5, int $minutos = 15, array $personas = [], bool $red = true): self
    {
        $ventana = $minutos * 60;
        $t = new self('form-' . $nombre, 'navegador:' . session_id(), $max * 4, $ventana, false);
        foreach (array_unique(array_filter($personas, fn ($p) => !str_ends_with($p, ':'))) as $p) {
            $t->tambien[] = new self('form-' . $nombre, $p, $max, $ventana, false);
        }
        if ($red) {
            $l = self::limites();
            $t->tambien[] = new self('form-' . $nombre . '-red', '', $l['red_formularios'], $l['red_ventana_minutos'] * 60);
        }
        return $t;
    }

    /** Clave de persona por DNI (solo dígitos) o email, para pasar a formulario(). */
    public static function dni(mixed $v): string
    {
        return 'dni:' . preg_replace('/\D/', '', (string) $v);
    }

    public static function email(mixed $v): string
    {
        return 'email:' . strtolower(trim((string) $v));
    }

    public function bloqueado(): bool
    {
        if (count($this->intentos()) >= $this->max) {
            return true;
        }
        foreach ($this->tambien as $t) {
            if ($t->bloqueado()) {
                return true;
            }
        }
        return false;
    }

    public function registrar(): void
    {
        // leer y escribir con el archivo bloqueado: con muchos envíos a la vez (toda la
        // escuela) no se tiene que perder ninguno
        $f = fopen($this->file, 'c+');
        if ($f && flock($f, LOCK_EX)) {
            $intentos = $this->vigentes(stream_get_contents($f));
            $intentos[] = time();
            ftruncate($f, 0);
            rewind($f);
            fwrite($f, json_encode($intentos));
            fflush($f);
            flock($f, LOCK_UN);
        }
        $f && fclose($f);
        foreach ($this->tambien as $t) {
            $t->registrar();
        }
    }

    public function limpiar(): void
    {
        @unlink($this->file);
    }

    private function intentos(): array
    {
        $f = @fopen($this->file, 'r');
        if (!$f) {
            return [];
        }
        flock($f, LOCK_SH); // espera si justo se está escribiendo
        $json = stream_get_contents($f);
        flock($f, LOCK_UN);
        fclose($f);
        return $this->vigentes($json);
    }

    private function vigentes(string|false $json): array
    {
        $desde = time() - $this->ventanaSegundos;
        return array_values(array_filter(
            (array) json_decode((string) $json, true),
            fn ($t) => is_int($t) && $t > $desde
        ));
    }
}
