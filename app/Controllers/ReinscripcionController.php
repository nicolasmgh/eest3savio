<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\View;
use App\Services\ReinscripcionService;

/**
 * Reinscripción del alumno (/reinscripcion). Se entra con el legajo y la contraseña del
 * Campus: sin sesión, la pantalla muestra el ingreso (el form va a /campus/ingresar con
 * volver=/reinscripcion). Las pantallas las arma el front; mientras no exista la vista,
 * devuelve los datos en JSON.
 */
final class ReinscripcionController
{
    public function form(): void
    {
        $s = new ReinscripcionService();
        $a = Auth::alumno();
        if (!$a) {
            self::mostrar('sitio/reinscripcion-ingresar', [
                'periodo' => $s->periodoVigente(),
                'error'   => Session::flash('error'),
                'legajo'  => Session::flash('legajo') ?? '',
                'volver'  => '/reinscripcion',
                'csrf'    => Csrf::token(),
            ]);
        }
        if ($a['debe_cambiar_pass']) {
            Session::set('volver', '/reinscripcion');
            Response::redirect('/campus/cambiar-clave');
        }
        self::mostrar('sitio/reinscripcion', $s->paraAlumno($a) + ['csrf' => Csrf::token()]);
    }

    /** POST: sigue, domicilio, localidad, telefono, email, responsable[...], especialidad_id, especialidad2_id, conformidad. */
    public function enviar(): void
    {
        $r = (new ReinscripcionService())->enviar(Auth::alumno(), $_POST);
        Response::json(['ok' => true, 'codigo' => $r['codigo']], 201);
    }

    /** Vista si el front ya la hizo; si no, los datos en JSON. */
    public static function mostrar(string $vista, array $datos): never
    {
        if (!Request::pideJson() && is_file(BASE_PATH . '/app/Views/' . $vista . '.php')) {
            Response::vista($vista, $datos);
        }
        Response::datos($datos);
    }
}
