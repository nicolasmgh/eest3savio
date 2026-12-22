<?php
declare(strict_types=1);

namespace App\Admin;

/** Estados que muestra el panel: valor => [texto, clase del punto]. */
final class Estados
{
    public const array INSCRIPCION = [
        'nueva'       => ['Nueva', 'pn-estado--nuevo'],
        'en_revision' => ['En revisión', 'pn-estado--revision'],
        'falta_papel' => ['Falta un papel', 'pn-estado--rechazo'],
        'aceptada'    => ['Aceptada', 'pn-estado--ok'],
        'rechazada'   => ['Rechazada', 'pn-estado--rechazo'],
    ];

    /** 'falta' = el alumno todavía no la hizo (no hay fila). */
    public const array REINSCRIPCION = [
        'falta'       => ['Le falta hacerla', 'pn-estado--falta'],
        'enviada'     => ['Para confirmar', 'pn-estado--nuevo'],
        'falta_papel' => ['Falta un papel', 'pn-estado--rechazo'],
        'confirmada'  => ['Confirmada', 'pn-estado--ok'],
        'no_sigue'    => ['No sigue', 'pn-estado--apagado'],
    ];

    public const array SUGERENCIA = [
        'nueva'    => ['Nueva', 'pn-estado--nuevo'],
        'leida'    => ['Leída', 'pn-estado--revision'],
        'resuelta' => ['Resuelta', 'pn-estado--ok'],
    ];
}
