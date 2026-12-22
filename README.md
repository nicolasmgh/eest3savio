# EEST Nº 3 "Eva Perón" — sitio web

El sitio se está rediseñando desde cero (nuevo diseño, UML y base de datos).

El código anterior quedó sin cambios en [`legacy/`](legacy/) como referencia. Para correrlo, ver [`legacy/readme.md`](legacy/readme.md).

## Backend (rediseño)

PHP 8.6+ sin framework, MySQL/MariaDB vía PDO. Pantallas hechas: **Home** (desktop). El resto de las rutas responde con placeholders sin estilo, solo para probar. Cada vista se implementa cuando su diseño esté cerrado.

```
public/            docroot (index.php = único punto de entrada, .htaccess)
app/Core/          Router, Database (PDO), Session, Auth, Csrf, Throttle, Env, Response
app/Controllers/   login alumnos, login panel, Admin/ (gestión)
app/Repositories/  acceso a datos (SQL a mano)
app/Views/         vistas PHP: layouts/, partials/ (nav, footer), sitio/
public/css/        tokens.css, base.css, components.css + uno por pantalla
public/js/         sitio.js (común) + uno por pantalla
config/            app.php (lee .env) y routes.php
db/                schema.sql, seed.sql y migraciones/ (ver db/README.md)
bin/               migrar.php
storage/           logs y caché (no se versionan)
```

### Correr en local

```bash
composer install                     # solo genera el autoload
cp .env.example .env                 # completar datos de la BD
mysql -u root -p -e "CREATE DATABASE eest3savio_nuevo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -p eest3savio_nuevo < db/schema.sql && mysql -u root -p eest3savio_nuevo < db/seed.sql
php bin/migrar.php                   # después de cada git pull: aplica cambios de la base sin borrar datos
php -S localhost:8000 -t public public/index.php
```

### Cómo está armado

- Vistas: el controlador llama `Response::vista('sitio/home', $datos)`. La vista define `$css`, `$js` y `$titulo`; el layout `sitio` arma head, nav y footer. Todo texto dinámico pasa por `e()`.
- Las rutas sin diseño todavía: cada una devuelve en **JSON los datos que va a usar su pantalla** (`Response::datos`). Cuando se cierre el diseño de una pantalla, su controlador pasa a renderizar la vista con esos mismos datos. Los únicos HTML son formularios de login sin estilo para probar.
- Todo POST lleva `_csrf` (las respuestas de formularios incluyen `csrf`). Errores de validación: `422 {"errores": {campo: mensaje}}`.
- Lógica en `app/Services` y `app/Repositories`; validación en `app/Support/Validator`.
- El HTML del editor (noticias, trámites, zonas) se limpia con lista blanca (`app/Support/Html`).
- Subidas: se valida el tipo real del archivo, nombre aleatorio, en `public/uploads/` (no se versiona, sin ejecución de PHP).
- Mails: `MAIL_DRIVER=log` los escribe en `storage/logs/mail.log`; `MAIL_DRIVER=smtp` los manda de verdad con `MAIL_HOST/PORT/ENCRYPTION/USERNAME/PASSWORD` (ver `.env.example`). Los enlaces de los mails salen de `APP_URL`, que tiene que ser la dirección con la que se abre el sitio. Si un envío falla, queda anotado en `storage/logs/php-error.log` y el formulario sigue andando.

### Sitio público

| Ruta | Pantalla |
|---|---|
| `GET /` | Home: períodos de inscripción, trámites destacados, especialidades, 3 noticias, 4 eventos |
| `GET /institucional`, `/ciclo-basico`, `/pases`, `/inscripciones` | Páginas con zonas editables (publicadas). Pases/Inscripciones suman períodos y vacantes |
| `GET /especialidades`, `/especialidades/{slug}` | Termino3 y detalle (materias por año, diseño curricular) |
| `GET /noticias?categoria=&pagina=`, `/noticias/{slug}` | Listado y nota |
| `GET /agenda?pasados=1`, `/agenda/{slug}`, `/agenda/{slug}.ics`, `/agenda.ics` | Agenda, evento, "agregar al calendario" y feed para suscribirse |
| `GET /galeria`, `/galeria/{slug}` | Álbumes publicados |
| `GET /alumnos`, `/familias`, `/tramites`, `/tramites/{slug}`, `/formularios?tipo=`, `/faq` | Trámites y descargas |
| `GET /buscar?q=` | Noticias, trámites, especialidades, FAQ y eventos |
| `GET/POST /contacto`, `GET/POST /sugerencias` | Formularios (sugerencias: anónimas, sin IP) |
| `POST /suscripcion`, `GET /suscripcion/confirmar/{token}`, `GET/POST /suscripcion/baja/{token}` | Suscripción con doble opt-in |
| `GET/POST /inscripcion`, `POST /inscripcion/consultar` | Inscripción online (devuelve código) y consulta de estado con código + DNI (también reinscripciones R…) |
| `GET /inscripcion/estado` | ¿Cómo va mi inscripción? (formulario de la consulta) |
| `GET /reinscripcion`, `POST /reinscripcion` | Reinscripción anual con legajo. Sin sesión, el GET muestra el ingreso (form a `/campus/ingresar` con `volver=/reinscripcion`) |

Avisos: al publicar una noticia por primera vez o cargar un evento futuro, se manda un mail a los suscriptores confirmados de ese tipo (con link de baja).

Formularios públicos: campo trampa `sitio_web` contra bots y límite de envíos **por persona**, no por IP (en la escuela todos salen por el mismo wifi): por alumno (si entró con legajo), por DNI o email, y por navegador. Por conexión queda solo un tope alto (`config/app.php`, `limites`: 1500 envíos guardados por hora y por formulario) que frena un ataque; los alumnos con sesión no cuentan para ese tope. En mesas, los que se anotan sin cuenta desde una misma red, pasadas 50 por hora (se cambia en el panel), entran marcados "Para revisar".

Sesión: se cierra a los 30 minutos sin actividad en el sitio y el Campus, y a las 2 horas en el panel (`config/app.php`, `session`). Si un formulario se manda con la sesión vencida, con `Accept: application/json` responde 419 `{error, codigo: "sesion_vencida", csrf}` con un token nuevo: el JS lo reemplaza y el usuario vuelve a tocar el botón sin perder lo escrito. Sin sesión de admin/alumno, los pedidos JSON reciben 401 `{codigo: "sin_sesion"}`. Al cambiar la contraseña (o si el panel la resetea) se cierran las otras sesiones de esa cuenta.

Inscripción: `primero` → 1º, `cuarto` → 4º con especialidad, `pase` → 1º a `pase_hasta_anio` (especialidad desde 4º). Solo con el período abierto; si la escuela cargó 0 vacantes para ese año, se rechaza. Uno o dos responsables. Guarda el turno preferido. No crea alumno. Al pasar a `falta_papel`, `aceptada` o `rechazada` desde el panel se avisa por correo a los responsables (una vez por estado).

Reinscripción (período `reinscripcion`): cada alumno de 1º a `reinscripcion_hasta_anio` confirma que sigue (o que se cambia de escuela), repasa sus datos y los del adulto responsable y, si pasa a 4º, elige especialidad (y segunda opción). Lo que manda queda en la reinscripción; pasa al alumno recién cuando secretaría confirma. Estados: `enviada` (para confirmar), `falta_papel`, `confirmada`, `no_sigue`. Las reglas sin confirmar con la escuela están en `config` (ver `App\Services\ReglasInscripcion`) y se cambian desde el panel.

Datos de prueba: `php bin/demo.php cargar | sacar | estado`. Carga alumnos DEMO-0001…, reinscripciones en todos los estados e inscripciones a 1º y pase; anota cada fila en `dato_demo` y `sacar` borra solo esas. Sus correos (@demo.invalid) nunca salen: van a `storage/logs/mail.log`.

### Campus

| Ruta | Qué hace |
|---|---|
| `GET/POST /campus/ingresar` | Login con legajo. Contraseña inicial = DNI. |
| `GET/POST /campus/cambiar-clave` | Obligatorio mientras `debe_cambiar_pass = 1` (hasta entonces todo el campus redirige acá). No puede ser el DNI, mínimo 8. |
| `GET /campus`, `POST /campus/salir` | Perfil (datos, curso, horario PDF) y logout. |

### Panel

Login en `/admin/ingresar` (email). Rol `editor` = contenidos; `admin` = todo.

ABMs genéricos (definidos en `config/recursos.php`): `GET /admin/{recurso}` (con `?q=`, `?pagina=` y filtros), `GET /admin/{recurso}/{id}`, `POST /admin/{recurso}`, `POST /admin/{recurso}/{id}`, `POST /admin/{recurso}/{id}/borrar`.

- Editor: `noticias`, `eventos`, `albumes`, `categorias`, `tramites` (con `archivos[]`), `archivos` (PDF), `grupos-archivos`, `faq`, `especialidades`, `materias`.
- Admin: `cursos`, `horarios` (bloques del horario semanal), `periodos`, `alumnos` (alta con contraseña = DNI), `usuarios`, `inscripciones` (estado y nota), `sugerencias`, `mensajes`, `suscripciones`.

Además:

| Ruta | Rol | Qué hace |
|---|---|---|
| `GET /admin` | editor | Resumen: pendientes y últimos cambios |
| `GET /admin/paginas`, `/admin/paginas/{slug}`, `/admin/paginas/{slug}/previa` | editor | Zonas editables con borrador y vista previa |
| `POST /admin/paginas/{slug}/zonas/{clave}`, `/publicar`, `/descartar` | editor | Guardar borrador de una zona, publicar o descartar |
| `POST /admin/albumes/{id}/media`, `/admin/media/{id}`, `/admin/media/{id}/borrar` | editor | Fotos (subida) y videos (YouTube/Vimeo) |
| `POST /admin/alumnos/{id}/reset-clave` | admin | Contraseña vuelve a ser el DNI, con cambio obligatorio |
| `POST /admin/periodos/{id}/vacantes` | admin | `vacantes[año]=cantidad` |
| `GET/POST /admin/config` | admin | Datos de contacto, video de la home, etc. |
| `GET /admin/inscripciones/exportar`, `/admin/suscripciones/exportar` | admin | CSV para Excel |
| `GET /admin/reinscripciones` (`?anio=`, `?curso=`, `?ciclo=`), `/cuarto`, `/no-siguen`, `/exportar`, `/{id}` | admin | Reinscripciones: cifras y tabla por curso, pasan a 4º, no siguen, planilla, ficha |
| `POST /admin/reinscripciones/{id}` (`accion=confirmar\|falta_papel\|no_sigue\|reabrir`), `/{id}/borrar` | admin | Decide secretaría (año, especialidad, curso, papeles, nota) |
| `GET/POST /admin/reinscripciones/papel/{alumno}` | admin | Cargar una en papel |
| `POST /admin/reinscripciones/confirmar-sin-cambios`, `/asignaciones`, `/avisar`, `/lugares`, `/reglas` | admin | Confirmar juntas, asignar especialidades, correo a los que faltan, lugares en 4º, reglas |

### Seguridad

CSRF en todo POST, consultas preparadas, contraseñas con Argon2id (los hashes bcrypt del seed se migran solos al iniciar sesión), cookie de sesión `HttpOnly`/`SameSite=Lax` (y `Secure` en producción), id de sesión nuevo al entrar/salir, límite de 5 intentos de login cada 15 minutos por usuario + IP (y 600 fallidos por IP sumando todos los usuarios), la cuenta se relee en cada request (si se desactiva, se corta la sesión), HTML del editor limpiado y CSV protegido contra fórmulas.
