<?php
declare(strict_types=1);

namespace App\Support;

/** Errores de validación: el router responde 422 con la lista por campo. */
final class ValidationException extends \RuntimeException
{
    /** @param array<string, string> $errores */
    public function __construct(public readonly array $errores)
    {
        parent::__construct('Datos inválidos');
    }

    public static function campo(string $campo, string $mensaje): self
    {
        return new self([$campo => $mensaje]);
    }
}
