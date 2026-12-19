<?php
declare(strict_types=1);

namespace App\Core;

/** Roles del panel: admin puede todo; editor solo contenidos. */
enum Rol: string
{
    case Admin = 'admin';
    case Editor = 'editor';

    public function puede(self $requerido): bool
    {
        return $this === self::Admin || $this === $requerido;
    }
}
