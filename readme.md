# EEST N°3 - Eva Perón

Sitio web institucional de la Escuela de Educación Secundaria Técnica N°3 de Maquinista F. Savio, Buenos Aires.

### Requisitos
  - PHP 8.x
  - MySQL
  - Composer

### Instalación
  1. Clonar el repositorio
  2. Ejecutar `composer install`
  3. Configurar `app/config/db.ini` y `app/config/mail.ini` (ver ejemplos en `*.ini.example`)
  4. Importar `db/master_setup.sql` en MySQL
  5. Apuntar el servidor web a `/public`

## Stack
| Capa | Tecnología |
|---|---|
| Backend | PHP 8.x, PDO |
| Base de datos | MySQL |
| Email | PHPMailer (SMTP) |
| Frontend | HTML5, CSS3, JavaScript |
| Librerías JS | Slick Carousel, Summernote, Masonry, DataTables |

## Arquitectura

Patrón DAL (Data Access Layer):

```
Controlador → DAL → Base de datos
                ↓
            Modelo
```

Las sesiones están separadas por contexto: `estandar` para el sitio público y `admin` para el panel de administración.

## Funcionalidades principales
- Publicación y gestión de noticias y eventos
- Newsletter con suscripción, bienvenida automática y notificaciones por email
- Panel de administración con CRUD completo
- Autenticación de usuarios con roles (alumno / administrador)

## Seguridad
Contraseñas con bcrypt, consultas preparadas (PDO), protección CSRF, escape de HTML y rate limiting en la API de newsletter. Las credenciales se almacenan en archivos `.ini` excluidos del repositorio.

## Licencia
Uso interno — EEST N°3.
