<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Response;

final class HomeController
{
    public function index(): void
    {
        // PLACEHOLDER: la home se implementa cuando Nicolas cierre su diseño.
        Response::text('EEST Nº 3 — sitio en construcción.');
    }
}
