<?php
declare(strict_types=1);

use App\Admin\Recurso;
use App\Admin\RecursoController;
use App\Controllers\Admin\AlumnoController as AdminAlumno;
use App\Controllers\Admin\GestionController as Gestion;
use App\Controllers\Admin\PaginaController as AdminPagina;
use App\Controllers\AdminAuthController as AdminAuth;
use App\Controllers\AlumnoAuthController as AlumnoAuth;
use App\Controllers\FormularioController as Form;
use App\Controllers\MesasController as Mesas;
use App\Controllers\Admin\ConfigController as AdminConfig;
use App\Controllers\Admin\EscuelaController as AdminEscuela;
use App\Controllers\Admin\ListasController as AdminListas;
use App\Controllers\Admin\MensajesController as AdminMensajes;
use App\Controllers\Admin\MesasController as AdminMesas;
use App\Controllers\Admin\ReinscripcionesController as AdminRein;
use App\Controllers\ReinscripcionController as Rein;
use App\Controllers\SitioController as Sitio;
use App\Core\Router;

$r = new Router();

// ======================================================== sitio público
// Todas devuelven datos (JSON) hasta que cada pantalla tenga su diseño cerrado.
$r->get('/', [Sitio::class, 'home']);
$r->get('/buscar', [Sitio::class, 'buscar']);

$r->get('/institucional', [Sitio::class, 'institucional']);
$r->get('/perfil-egresado', [Sitio::class, 'perfilEgresado']);
$r->get('/practicas', [Sitio::class, 'practicas']);
$r->get('/empresas', [Sitio::class, 'empresas']);
$r->get('/expotecnica', [Sitio::class, 'expotecnica']);
$r->post('/empresas', [Form::class, 'empresas']);
$r->get('/ciclo-basico', [Sitio::class, 'cicloBasico']);
$r->get('/pases', [Sitio::class, 'pases']);
$r->get('/privacidad', [Sitio::class, 'privacidad']);
$r->get('/inscripciones', [Sitio::class, 'inscripciones']);
$r->get('/especialidades', [Sitio::class, 'especialidades']);
$r->get('/especialidades/{slug}', [Sitio::class, 'especialidad']);

$r->get('/noticias', [Sitio::class, 'noticias']);
$r->get('/noticias/{slug}', [Sitio::class, 'noticia']);
$r->get('/agenda', [Sitio::class, 'agenda']);
$r->get('/agenda.ics', [Sitio::class, 'agendaIcs']);
$r->get('/agenda/{slug}.ics', [Sitio::class, 'eventoIcs']);
$r->get('/agenda/{slug}', [Sitio::class, 'evento']);
$r->get('/galeria', [Sitio::class, 'galeria']);
$r->get('/galeria/{slug}', [Sitio::class, 'album']);

$r->get('/alumnos', [Sitio::class, 'alumnos']);
$r->get('/familias', [Sitio::class, 'familias']);
$r->get('/tramites', [Sitio::class, 'tramites']);
$r->get('/tramites/{slug}', [Sitio::class, 'tramite']);
$r->get('/formularios', [Sitio::class, 'formularios']);
$r->get('/faq', [Sitio::class, 'faq']);

// Formularios públicos
$r->get('/contacto', [Sitio::class, 'contacto']);
$r->post('/contacto', [Form::class, 'contacto']);
$r->get('/sugerencias', [Form::class, 'sugerenciaForm']);
$r->post('/sugerencias', [Form::class, 'sugerencia']);
$r->post('/suscripcion', [Form::class, 'suscribir']);
$r->get('/suscripcion/confirmar/{token}', [Form::class, 'confirmar']);
$r->get('/suscripcion/baja/{token}', [Form::class, 'bajaForm']);
$r->post('/suscripcion/baja/{token}', [Form::class, 'baja']);
$r->get('/inscripcion', [Form::class, 'inscripcionForm']);
$r->post('/inscripcion', [Form::class, 'inscribir']);
$r->post('/inscripcion/consultar', [Form::class, 'consultarInscripcion']);
$r->get('/inscripcion/estado', [Form::class, 'estadoForm']);   // ¿Cómo va mi inscripción? (inscripción y reinscripción)
$r->get('/reinscripcion', [Rein::class, 'form']);                // sin sesión: el ingreso con legajo
$r->post('/reinscripcion', [Rein::class, 'enviar'], ['alumno']);

// Mesas de examen (el trámite es /tramites/anotarse-mesas)
$r->get('/mesas/anotarse', [Mesas::class, 'form']);
$r->post('/mesas/anotarse', [Mesas::class, 'inscribir']);
$r->post('/mesas/legajo', [Mesas::class, 'legajo']);
$r->get('/mesas/comprobante/{codigo}.ics', [Mesas::class, 'calendario']);
$r->get('/mesas/comprobante/{codigo}', [Mesas::class, 'comprobante']);

// ======================================================== campus (alumnos)
$r->get('/campus/ingresar', [AlumnoAuth::class, 'loginForm']);
$r->post('/campus/ingresar', [AlumnoAuth::class, 'login']);
$r->get('/campus/cambiar-clave', [AlumnoAuth::class, 'cambiarForm'], ['alumno']);
$r->post('/campus/cambiar-clave', [AlumnoAuth::class, 'cambiar'], ['alumno']);
$r->post('/campus/salir', [AlumnoAuth::class, 'logout']);
$r->get('/campus', [AlumnoAuth::class, 'inicio'], ['alumno']);

// ======================================================== panel
$r->get('/admin/ingresar', [AdminAuth::class, 'loginForm']);
$r->post('/admin/ingresar', [AdminAuth::class, 'login']);
$r->post('/admin/salir', [AdminAuth::class, 'logout']);
$r->get('/admin', [Gestion::class, 'inicio'], ['admin']);

// Contenidos (editor y admin)
$editor = ['rol:editor'];
$r->get('/admin/paginas', [AdminPagina::class, 'listar'], $editor);
$r->get('/admin/paginas/{slug}', [AdminPagina::class, 'ver'], $editor);
$r->get('/admin/paginas/{slug}/previa', [AdminPagina::class, 'previa'], $editor);
$r->post('/admin/paginas/{slug}/zonas/{clave}', [AdminPagina::class, 'guardarZona'], $editor);
$r->post('/admin/paginas/{slug}/publicar', [AdminPagina::class, 'publicar'], $editor);
$r->post('/admin/paginas/{slug}/descartar', [AdminPagina::class, 'descartar'], $editor);
$r->post('/admin/orden/{lista}/{id}/{dir}', [AdminListas::class, 'mover'], $editor);
$r->post('/admin/faq/temas', [AdminListas::class, 'crearTema'], $editor);
$r->post('/admin/faq/temas/{clave}', [AdminListas::class, 'renombrarTema'], $editor);
$r->post('/admin/faq/temas/{clave}/borrar', [AdminListas::class, 'borrarTema'], $editor);
$r->post('/admin/grupos-archivos/lote', [AdminListas::class, 'guardarGrupos'], $editor);
$r->post('/admin/categorias/lote', [AdminConfig::class, 'guardarCategorias'], $editor);
$r->post('/admin/especialidades/guardar', [AdminEscuela::class, 'guardarEspecialidad'], $editor);
$r->post('/admin/especialidades/{id}/guardar', [AdminEscuela::class, 'guardarEspecialidad'], $editor);
$r->post('/admin/materias/lote', [AdminEscuela::class, 'guardarMaterias'], $editor);
$r->post('/admin/albumes/{id}/media', [Gestion::class, 'agregarMedia'], $editor);
$r->post('/admin/media/{id}', [Gestion::class, 'editarMedia'], $editor);
$r->post('/admin/media/{id}/borrar', [Gestion::class, 'borrarMedia'], $editor);

// Gestión (solo admin)
$admin = ['rol:admin'];
$r->post('/admin/alumnos/{id}/reset-clave', [AdminAlumno::class, 'resetPassword'], $admin);
$r->post('/admin/periodos/{id}/vacantes', [Gestion::class, 'guardarVacantes'], $admin);
$r->get('/admin/inscripciones/exportar', [Gestion::class, 'exportarInscripciones'], $admin);
$r->get('/admin/suscripciones/exportar', [Gestion::class, 'exportarSuscripciones'], $admin);
$r->get('/admin/mensajes', [AdminMensajes::class, 'listar'], $admin);
$r->post('/admin/mensajes/{id}', [AdminMensajes::class, 'accion'], $admin);
$r->post('/admin/mensajes/{id}/borrar', [AdminMensajes::class, 'borrar'], $admin);
$r->get('/admin/mesas', [AdminMesas::class, 'listar'], $admin);
$r->get('/admin/mesas/exportar', [AdminMesas::class, 'exportar'], $admin);
$r->post('/admin/mesas/turnos', [AdminMesas::class, 'guardarTurno'], $admin);
$r->post('/admin/mesas/turnos/{id}', [AdminMesas::class, 'guardarTurno'], $admin);
$r->post('/admin/mesas/{id}/fecha', [AdminMesas::class, 'fecha'], $admin);
$r->post('/admin/mesas/{mesa}/baja/{inscripcion}', [AdminMesas::class, 'baja'], $admin);
$r->post('/admin/mesas/inscripciones/{id}/otra-materia', [AdminMesas::class, 'otraMateria'], $admin);
$r->post('/admin/mesas/ajustes', [AdminMesas::class, 'ajustes'], $admin);
$r->post('/admin/mesas/revisar', [AdminMesas::class, 'revisar'], $admin);
$r->post('/admin/mesas/inscripciones/{id}/borrar', [AdminMesas::class, 'borrarInscripcion'], $admin);
$r->get('/admin/mesas/{id}/lista', [AdminMesas::class, 'lista'], $admin);
$r->get('/admin/configuracion', [AdminConfig::class, 'configuracion'], $admin);
$r->post('/admin/configuracion', [AdminConfig::class, 'guardarConfiguracion'], $admin);
$r->get('/admin/fechas', [AdminConfig::class, 'fechas'], $admin);
$r->post('/admin/fechas', [AdminConfig::class, 'guardarFechas'], $admin);
$r->post('/admin/cursos/{id}/copiar-horario', [AdminEscuela::class, 'copiarHorario'], $admin);
$r->get('/admin/config', [Gestion::class, 'config'], $admin);
$r->get('/admin/reinscripciones', [AdminRein::class, 'listar'], $admin);
$r->get('/admin/reinscripciones/cuarto', [AdminRein::class, 'cuarto'], $admin);
$r->get('/admin/reinscripciones/no-siguen', [AdminRein::class, 'noSiguen'], $admin);
$r->get('/admin/reinscripciones/exportar', [AdminRein::class, 'exportar'], $admin);
$r->get('/admin/reinscripciones/papel/{alumno}', [AdminRein::class, 'papelForm'], $admin);
$r->post('/admin/reinscripciones/papel/{alumno}', [AdminRein::class, 'papel'], $admin);
$r->post('/admin/reinscripciones/confirmar-sin-cambios', [AdminRein::class, 'confirmarSinCambios'], $admin);
$r->post('/admin/reinscripciones/asignaciones', [AdminRein::class, 'asignar'], $admin);
$r->post('/admin/reinscripciones/avisar', [AdminRein::class, 'avisar'], $admin);
$r->post('/admin/reinscripciones/lugares', [AdminRein::class, 'lugares'], $admin);
$r->post('/admin/reinscripciones/reglas', [AdminRein::class, 'reglas'], $admin);
$r->get('/admin/reinscripciones/{id}', [AdminRein::class, 'ver'], $admin);
$r->post('/admin/reinscripciones/{id}', [AdminRein::class, 'guardar'], $admin);
$r->post('/admin/reinscripciones/{id}/borrar', [AdminRein::class, 'borrar'], $admin);
$r->post('/admin/config', [Gestion::class, 'guardarConfig'], $admin);

// ABMs genéricos (config/recursos.php)
/** @var array<string, Recurso> $recursos */
$recursos = require __DIR__ . '/recursos.php';
foreach ($recursos as $nombre => $recurso) {
    $mw = ['rol:' . $recurso->rol->value];
    $c = fn () => new RecursoController($recurso, $nombre);
    $base = "/admin/$nombre";
    if ($recurso->puede('listar')) $r->get($base, fn () => $c()->listar(), $mw);
    if ($recurso->puede('crear'))  $r->post($base, fn () => $c()->crear(), $mw);
    if ($recurso->puede('ver'))    $r->get("$base/{id}", fn (string $id) => $c()->ver($id), $mw);
    if ($recurso->puede('editar')) $r->post("$base/{id}", fn (string $id) => $c()->editar($id), $mw);
    if ($recurso->puede('borrar')) $r->post("$base/{id}/borrar", fn (string $id) => $c()->borrar($id), $mw);
}

return $r;
