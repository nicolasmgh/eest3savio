<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Support\ValidationException;

/**
 * Reglas de inscripción y reinscripción que todavía tiene que confirmar la escuela.
 * Viven en la tabla config (se cambian desde el panel), con estos valores por defecto.
 */
final class ReglasInscripcion
{
    /** clave => [valor por defecto, qué es] */
    public const array REGLAS = [
        'reinscripcion_hasta_anio'     => ['6', 'Hasta qué año (el que cursan hoy) se reinscriben. 6 = de 1º a 6º pasan a 2º a 7º.'],
        'reinscripcion_segunda_opcion' => ['1', 'Si al pasar a 4º se pide una segunda especialidad (1 = sí, 0 = no).'],
        'reinscripcion_firma_adulto'   => ['0', 'Si el adulto responsable tiene que dar su conformidad (1 = sí, 0 = no).'],
        'reinscripcion_papeles'        => ['', 'Papeles que se tildan en la reinscripción, uno por línea.'],
        'inscripcion_papeles'          => ['', 'Papeles que se piden en la inscripción a 1º y en los pases, uno por línea.'],
        'pase_hasta_anio'              => ['7', 'Hasta qué año se puede pedir un pase desde otra escuela.'],
    ];

    private static ?array $cache = null;

    /** @return array<string, string> */
    public static function todas(): array
    {
        if (self::$cache === null) {
            $st = Database::pdo()->prepare('SELECT clave, valor FROM config WHERE clave IN (' . rtrim(str_repeat('?, ', count(self::REGLAS)), ', ') . ')');
            $st->execute(array_keys(self::REGLAS));
            $guardadas = $st->fetchAll(\PDO::FETCH_KEY_PAIR);
            self::$cache = [];
            foreach (self::REGLAS as $clave => [$defecto]) {
                $v = $guardadas[$clave] ?? null;
                self::$cache[$clave] = $v === null || $v === '' ? $defecto : (string) $v;
            }
        }
        return self::$cache;
    }

    public static function int(string $clave): int
    {
        return (int) self::todas()[$clave];
    }

    public static function bool(string $clave): bool
    {
        return self::todas()[$clave] === '1';
    }

    /** @return list<string> */
    public static function lista(string $clave): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', self::todas()[$clave]))));
    }

    /** Para el panel: valor, valor por defecto y qué es. */
    public static function paraPanel(): array
    {
        $v = self::todas();
        $salida = [];
        foreach (self::REGLAS as $clave => [$defecto, $ayuda]) {
            $salida[$clave] = ['valor' => $v[$clave], 'defecto' => $defecto, 'ayuda' => $ayuda];
        }
        return $salida;
    }

    /** reglas[clave]=valor. Valida y guarda solo las claves conocidas. */
    public static function guardar(array $entrada): void
    {
        $errores = [];
        $limpias = [];
        foreach ($entrada as $clave => $valor) {
            if (!isset(self::REGLAS[$clave]) || !is_string($valor)) {
                $errores["reglas[$clave]"] = 'Regla desconocida.';
                continue;
            }
            $valor = trim($valor);
            $ok = match ($clave) {
                'reinscripcion_hasta_anio' => in_array($valor, ['1', '2', '3', '4', '5', '6'], true),
                'pase_hasta_anio' => in_array($valor, ['1', '2', '3', '4', '5', '6', '7'], true),
                'reinscripcion_segunda_opcion', 'reinscripcion_firma_adulto' => in_array($valor, ['0', '1'], true),
                default => strlen($valor) <= 3000,
            };
            if (!$ok) {
                $errores["reglas[$clave]"] = 'Valor inválido.';
                continue;
            }
            $limpias[$clave] = $valor;
        }
        if ($errores) {
            throw new ValidationException($errores);
        }
        $st = Database::pdo()->prepare('INSERT INTO config (clave, valor) VALUES (?, ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)');
        foreach ($limpias as $clave => $valor) {
            $st->execute([$clave, $valor]);
        }
        self::$cache = null;
    }
}
