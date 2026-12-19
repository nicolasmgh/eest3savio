<?php
declare(strict_types=1);

use App\Controllers\Admin\AlumnoController as AdminAlumno;
use App\Controllers\AdminAuthController as AdminAuth;
use App\Controllers\AlumnoAuthController as AlumnoAuth;
use App\Controllers\HomeController;
use App\Core\Router;

$r = new Router();

// Sitio público: sin pantallas todavía (se suman cuando su diseño esté cerrado).
$r->get('/', [HomeController::class, 'index']);

// Campus (alumnos)
$r->get('/campus/ingresar', [AlumnoAuth::class, 'loginForm']);
$r->post('/campus/ingresar', [AlumnoAuth::class, 'login']);
$r->get('/campus/cambiar-clave', [AlumnoAuth::class, 'cambiarForm'], ['alumno']);
$r->post('/campus/cambiar-clave', [AlumnoAuth::class, 'cambiar'], ['alumno']);
$r->post('/campus/salir', [AlumnoAuth::class, 'logout']);
$r->get('/campus', [AlumnoAuth::class, 'inicio'], ['alumno']);

// Panel (admins y editores)
$r->get('/admin/ingresar', [AdminAuth::class, 'loginForm']);
$r->post('/admin/ingresar', [AdminAuth::class, 'login']);
$r->post('/admin/salir', [AdminAuth::class, 'logout']);
$r->get('/admin', [AdminAuth::class, 'inicio'], ['admin']);
$r->post('/admin/alumnos/{id}/reset-clave', [AdminAlumno::class, 'resetPassword'], ['rol:admin']);

return $r;
