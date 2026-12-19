<?php
declare(strict_types=1);

namespace App\Support;

use App\Core\Database;

final class Slug
{
    private const array ACENTOS = [
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ü' => 'u', 'ñ' => 'n',
        'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ü' => 'u', 'Ñ' => 'n',
        'º' => '', 'ª' => '', '°' => '',
    ];

    public static function crear(string $texto, int $max = 160): string
    {
        $s = strtolower(strtr($texto, self::ACENTOS));
        $s = trim((string) preg_replace('/[^a-z0-9]+/', '-', $s), '-');
        return substr($s, 0, $max) ?: 'item';
    }

    /** Slug que no se repite en la tabla (agrega -2, -3...). */
    public static function unico(string $tabla, string $texto, ?int $exceptoId = null): string
    {
        $base = self::crear($texto);
        $slug = $base;
        $st = Database::pdo()->prepare("SELECT 1 FROM `$tabla` WHERE slug = ? AND id <> ?");
        for ($n = 2; ; $n++) {
            $st->execute([$slug, $exceptoId ?? 0]);
            if (!$st->fetchColumn()) {
                return $slug;
            }
            $slug = "$base-$n";
        }
    }
}
