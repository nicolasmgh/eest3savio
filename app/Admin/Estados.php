<?php
declare(strict_types=1);

namespace App\Admin;

/** Estados que muestra el panel: valor => [texto, clase del punto]. */
final class Estados
{
    public const array INSCRIPCION = [
        'nueva'       => ['Nueva', 'pn-estado--nuevo'],
        'en_revision' => ['En revisión', 'pn-estado--revision'],
        'aceptada'    => ['Aceptada', 'pn-estado--ok'],
        'rechazada'   => ['Rechazada', 'pn-estado--rechazo'],
    ];

    public const array SUGERENCIA = [
        'nueva'    => ['Nueva', 'pn-estado--nuevo'],
        'leida'    => ['Leída', 'pn-estado--revision'],
        'resuelta' => ['Resuelta', 'pn-estado--ok'],
    ];
}
