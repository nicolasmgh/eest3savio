# EEST N°3 "Domingo Faustino Sarmiento" - Eva Perón

Sitio web institucional de la Escuela de Educación Secundaria Técnica N°3 de Merlo, Buenos Aires.

## 📋 Descripción

Portal web que permite:
- Publicar **noticias** y **eventos** institucionales
- Sistema de **newsletter** para notificar a suscriptores
- Panel de **administración** para gestionar contenidos
- Autenticación de **usuarios** (alumnos y administradores)

## 🛠️ Tecnologías

- **Backend:** PHP 8.x
- **Base de datos:** MySQL/MariaDB
- **Email:** PHPMailer (SMTP)
- **Frontend:** HTML5, CSS3, JavaScript
- **Librerías:** 
  - Slick Carousel
  - Summernote (editor WYSIWYG)
  - Masonry (grid layout)
  - DataTables

## 📁 Estructura del Proyecto

```
eest3savio/
├── admin/                  # Panel de administración
│   ├── config.php          # Configuración del admin
│   ├── sections/           # Secciones CRUD
│   │   ├── categorias/
│   │   ├── eventos/
│   │   ├── newsletter/
│   │   ├── noticias/
│   │   └── usuarios/
│   └── templates/          # Header/footer del admin
│
├── app/                    # Lógica de la aplicación
│   ├── config/
│   │   ├── db.ini          # Credenciales DB (no commitear)
│   │   ├── mail.ini        # Credenciales SMTP (no commitear)
│   │   ├── paths.php       # Rutas centralizadas
│   │   └── require.php     # Autoloader y dependencias
│   ├── models/             # Modelos de datos
│   │   ├── DAL/            # Data Access Layer (acceso a BD)
│   │   └── *.php           # Entidades (Usuario, Noticia, etc.)
│   ├── modules/            # Servicios y helpers
│   │   ├── AuthService.php # Autenticación y CSRF
│   │   ├── NewsletterService.php
│   │   └── slug.php
│   └── views/              # Vistas compartidas
│
├── db/                     # Scripts SQL
│   └── master_setup.sql    # Setup completo de la BD
│
├── public/                 # Archivos públicos
│   ├── index.php           # Página principal
│   ├── api/                # Endpoints API
│   │   └── newsletter/
│   ├── assets/             # Recursos estáticos
│   │   ├── images/
│   │   ├── styles/
│   │   └── js/
│   ├── auth/               # Login público
│   ├── eventos/            # Listado y detalle de eventos
│   └── noticias/           # Listado y detalle de noticias
│
└── vendor/                 # Dependencias (Composer)
```

## ⚙️ Instalación

### Requisitos
- PHP 8.0 o superior
- MySQL 5.7+ o MariaDB 10.3+
- Composer
- Servidor web (Apache/Nginx) o PHP built-in server

### Pasos

1. **Clonar el repositorio**
   ```bash
   git clone https://github.com/tu-usuario/eest3savio.git
   cd eest3savio
   ```

2. **Instalar dependencias**
   ```bash
   composer install
   ```

3. **Configurar base de datos**
   
   Crear el archivo `app/config/db.ini`:
   ```ini
   [database]
   host = localhost
   name = eest3savio
   user = tu_usuario
   password = tu_contraseña
   ```

4. **Importar la base de datos**
   ```bash
   mysql -u root -p < db/master_setup.sql
   ```

5. **Configurar email (opcional)**
   
   Crear el archivo `app/config/mail.ini`:
   ```ini
   [smtp]
   host = smtp.gmail.com
   port = 465
   username = tu_correo@gmail.com
   password = "tu_app_password"
   from_name = "EEST N°3 Eva Perón"
   
   [site]
   base_url = https://tu-dominio.com
   ```

6. **Configurar servidor web**
   
   Apuntar el document root a la carpeta del proyecto, o usar:
   ```bash
   php -S localhost:8000
   ```

## 🔐 Seguridad

- ✅ Contraseñas hasheadas con `password_hash()` (bcrypt)
- ✅ Protección CSRF en todos los formularios
- ✅ Escape de HTML con `htmlspecialchars()`
- ✅ Consultas preparadas (PDO) contra SQL Injection
- ✅ Validación de tipos en IDs
- ✅ Rate limiting en API de newsletter
- ✅ Credenciales en archivos `.ini` excluidos del repo

## 📧 Newsletter

El sistema de newsletter permite:
- Suscribirse desde el footer del sitio
- Recibir email de bienvenida automático
- Notificación automática al publicar noticias/eventos
- Darse de baja con un click
- Panel de administración de suscriptores

## 🧑‍💻 Desarrollo

### Arquitectura

El proyecto usa el patrón **DAL (Data Access Layer)**:

```
Controlador (*.php) → DAL (NoticiaDAL.php) → BD
                    ↓
              Modelo (Noticia.php)
```

### Servicios principales

- **AuthService**: Login, logout, verificación de sesión, tokens CSRF
- **NewsletterService**: Envío de emails masivos y de bienvenida

### Sesiones

El proyecto usa dos sesiones separadas:
- `estandar`: Para usuarios del sitio público
- `admin`: Para el panel de administración

## 📝 Licencia

Este proyecto es de uso interno de la EEST N°3.

---

Desarrollado con ❤️ para la comunidad educativa de la EEST N°3 Eva Perón.