<?php
declare(strict_types=1);

namespace App\Support;

use App\Core\Database;

/**
 * Validación por reglas, separadas con "|":
 *   required, string:200, text, html, int, min:1, max:7, bool, bool:1, date, datetime, time,
 *   email:150, url, in:a,b,c, dni, exists:tabla
 * Los campos vacíos no obligatorios quedan en null.
 * bool: si no viene, vale 0 (o el valor por defecto de bool:1). En los formularios HTML
 * conviene mandar un hidden con 0 antes del checkbox.
 * Solo se devuelven los campos que tienen regla.
 */
final class Validator
{
    /**
     * @param array<string, string> $reglas
     * @return array<string, mixed>
     * @throws ValidationException
     */
    public static function validar(array $entrada, array $reglas): array
    {
        $datos = [];
        $errores = [];

        foreach ($reglas as $campo => $def) {
            $reglasCampo = explode('|', $def);
            $valor = $entrada[$campo] ?? null;
            if (is_string($valor)) {
                $valor = trim($valor);
            }
            $vacio = $valor === null || $valor === '' || $valor === [];

            $bool = array_find($reglasCampo, fn ($r) => $r === 'bool' || str_starts_with($r, 'bool:'));
            if ($bool !== null) {
                $porDefecto = $bool === 'bool:1';
                $datos[$campo] = filter_var($vacio ? $porDefecto : $valor, FILTER_VALIDATE_BOOL) ? 1 : 0;
                continue;
            }
            if ($vacio) {
                if (in_array('required', $reglasCampo, true)) {
                    $errores[$campo] = 'Este campo es obligatorio.';
                }
                $datos[$campo] = null;
                continue;
            }

            try {
                $datos[$campo] = self::aplicar($valor, $reglasCampo);
            } catch (\InvalidArgumentException $e) {
                $errores[$campo] = $e->getMessage();
            }
        }

        if ($errores) {
            throw new ValidationException($errores);
        }
        return $datos;
    }

    private static function aplicar(mixed $valor, array $reglas): mixed
    {
        foreach ($reglas as $regla) {
            [$nombre, $arg] = array_pad(explode(':', $regla, 2), 2, null);
            $valor = match ($nombre) {
                'required' => $valor,
                'string'   => self::texto($valor, (int) ($arg ?? 255)),
                'text'     => self::texto($valor, 65000),
                'html'     => Html::limpiar(self::texto($valor, 2_000_000)),
                'int'      => self::entero($valor),
                'min'      => $valor >= (int) $arg ? $valor : throw new \InvalidArgumentException("Mínimo $arg."),
                'max'      => $valor <= (int) $arg ? $valor : throw new \InvalidArgumentException("Máximo $arg."),
                'date'     => self::fecha($valor, 'Y-m-d', ['Y-m-d']),
                'datetime' => self::fecha($valor, 'Y-m-d H:i:s', ['Y-m-d\TH:i', 'Y-m-d H:i', 'Y-m-d H:i:s', 'Y-m-d\TH:i:s']),
                'time'     => self::fecha($valor, 'H:i:s', ['H:i', 'H:i:s']),
                'email'    => self::email($valor, (int) ($arg ?? 150)),
                'url'      => self::url($valor),
                'in'       => in_array($valor, explode(',', (string) $arg), true)
                                ? $valor : throw new \InvalidArgumentException('Valor no permitido.'),
                'dni'      => preg_match('/^\d{7,8}$/', str_replace('.', '', (string) $valor))
                                ? str_replace('.', '', (string) $valor)
                                : throw new \InvalidArgumentException('DNI inválido (7 u 8 números, sin puntos).'),
                'exists'   => self::existe($valor, (string) $arg),
                default    => throw new \LogicException("Regla desconocida: $nombre"),
            };
        }
        return $valor;
    }

    private static function texto(mixed $v, int $max): string
    {
        if (!is_string($v)) {
            throw new \InvalidArgumentException('Tiene que ser texto.');
        }
        if (preg_match_all('/./su', $v) > $max) {
            throw new \InvalidArgumentException("Máximo $max caracteres.");
        }
        return $v;
    }

    private static function entero(mixed $v): int
    {
        $i = filter_var($v, FILTER_VALIDATE_INT);
        return $i === false ? throw new \InvalidArgumentException('Tiene que ser un número entero.') : $i;
    }

    private static function fecha(mixed $v, string $salida, array $formatos): string
    {
        foreach ($formatos as $f) {
            $d = \DateTimeImmutable::createFromFormat('!' . $f, (string) $v);
            if ($d && $d->format($f) === $v) {
                return $d->format($salida);
            }
        }
        throw new \InvalidArgumentException('Fecha inválida.');
    }

    private static function email(mixed $v, int $max): string
    {
        $v = strtolower(self::texto($v, $max));
        return filter_var($v, FILTER_VALIDATE_EMAIL) ? $v : throw new \InvalidArgumentException('Email inválido.');
    }

    /** Acepta https/http o rutas internas (/uploads/...). */
    private static function url(mixed $v): string
    {
        $v = self::texto($v, 255);
        if (str_starts_with($v, '/') && !str_starts_with($v, '//')) {
            return $v;
        }
        $esquema = strtolower((string) parse_url($v, PHP_URL_SCHEME));
        return filter_var($v, FILTER_VALIDATE_URL) && in_array($esquema, ['http', 'https'], true)
            ? $v : throw new \InvalidArgumentException('URL inválida.');
    }

    private static function existe(mixed $v, string $tabla): int
    {
        if (!preg_match('/^\w+$/', $tabla)) {
            throw new \LogicException('Tabla inválida');
        }
        $st = Database::pdo()->prepare("SELECT 1 FROM `$tabla` WHERE id = ?");
        $st->execute([$v]);
        return $st->fetchColumn() ? (int) $v : throw new \InvalidArgumentException('No existe.');
    }
}
