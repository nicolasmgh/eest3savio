<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Response;
use App\Repositories\AlumnoRepository;

/** Gestión de alumnos desde el panel (solo rol admin). */
final class AlumnoController
{
    /** La contraseña vuelve a ser el DNI y el alumno tiene que cambiarla al entrar. */
    public function resetPassword(string $id): void
    {
        if (!ctype_digit($id) || !(new AlumnoRepository())->resetPassword((int) $id)) {
            Response::json(['ok' => false, 'error' => 'Alumno inexistente'], 404);
        }
        Response::json(['ok' => true]);
    }
}
