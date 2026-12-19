# EEST Nº 3 "Eva Perón" — sitio web

El sitio se está rediseñando desde cero (nuevo diseño, UML y base de datos).

El código anterior quedó sin cambios en [`legacy/`](legacy/) como referencia. Para correrlo, ver [`legacy/readme.md`](legacy/readme.md).

## Backend (rediseño)

PHP 8.6+ sin framework, MySQL/MariaDB vía PDO. Todavía **no hay pantallas**: las rutas responden con placeholders sin estilo, solo para probar. Cada vista se implementa cuando su diseño esté cerrado.

```
public/            docroot (index.php = único punto de entrada, .htaccess)
app/Core/          Router, Database (PDO), Session, Auth, Csrf, Throttle, Env, Response
app/Controllers/   login alumnos, login panel, Admin/ (gestión)
app/Repositories/  acceso a datos (SQL a mano)
config/            app.php (lee .env) y routes.php
db/                schema.sql y seed.sql
storage/           logs y caché (no se versionan)
```

### Correr en local

```bash
composer install                     # solo genera el autoload
cp .env.example .env                 # completar datos de la BD
mysql -u root -p < db/schema.sql && mysql -u root -p eest3savio < db/seed.sql
php -S localhost:8000 -t public public/index.php
```

### Rutas actuales

| Ruta | Qué hace |
|---|---|
| `GET/POST /campus/ingresar` | Login de alumno con legajo. Contraseña inicial = DNI. |
| `GET/POST /campus/cambiar-clave` | Cambio de contraseña. Obligatorio mientras `debe_cambiar_pass = 1`: hasta entonces cualquier ruta del campus redirige acá. La nueva no puede ser el DNI (mín. 8 caracteres). |
| `GET /campus`, `POST /campus/salir` | Inicio del campus (placeholder) y logout. |
| `GET/POST /admin/ingresar`, `GET /admin`, `POST /admin/salir` | Login del panel por email (roles `admin` y `editor`). |
| `POST /admin/alumnos/{id}/reset-clave` | Solo rol `admin`. La contraseña vuelve a ser el DNI y se exige cambiarla. |

Seguridad incluida: CSRF en todo POST, contraseñas con Argon2id (los hashes bcrypt del seed se migran solos al iniciar sesión), sesión con cookie `HttpOnly`/`SameSite=Lax` (y `Secure` en producción), regeneración del id de sesión al entrar/salir, límite de 5 intentos fallidos cada 15 minutos por IP + usuario, y la cuenta se relee en cada request (si se desactiva, se corta la sesión).
