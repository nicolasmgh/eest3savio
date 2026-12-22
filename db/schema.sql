-- =====================================================================
-- EEST Nº 3 "Eva Perón" — esquema de base de datos (rediseño)
-- Basado en modelo-datos-v2 (UML + DER acordados el 19/12/2026).
-- MySQL 8.0+ / MariaDB 10.5+.
--
-- INSTALACIÓN DESDE CERO: BORRA y recrea las tablas de la base que elijas
-- en el comando. El archivo no elige base a propósito: nunca lo corras
-- contra la base del sitio viejo.
--   mysql -u root -p eest3savio_nuevo < db/schema.sql
-- Para actualizar una base que ya tiene datos, usá las migraciones:
--   php bin/migrar.php
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS mesa_inscripcion_materia, mesa_inscripcion, mesa, mesa_turno,
  config, mensaje_contacto, suscripcion, sugerencia,
  responsable, inscripcion, vacante, periodo_inscripcion,
  pagina_zona, pagina, faq, tramite_archivo, tramite,
  evento, noticia, media, album, categoria,
  alumno, admin, horario_bloque, materia, curso, especialidad, archivo, archivo_grupo, migracion;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- 1. Archivos (PDFs: horarios, diseños curriculares, formularios...)
-- ---------------------------------------------------------------------
-- Grupos de la pantalla Formularios (Salidas educativas, Asistencia, ...)
CREATE TABLE archivo_grupo (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre       VARCHAR(100) NOT NULL,
  descripcion  VARCHAR(300) NULL,
  orden        SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

CREATE TABLE archivo (
  id                   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  titulo               VARCHAR(150) NOT NULL,
  descripcion          VARCHAR(300) NULL,
  tipo                 ENUM('formulario','anexo','curricular','convivencia','horario') NOT NULL,
  grupo_id             INT UNSIGNED NULL,
  requiere_aprobacion  BOOLEAN NOT NULL DEFAULT FALSE,  -- lleva firma/aprobación de la escuela
  ruta                 VARCHAR(255) NOT NULL,
  subido_en            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_archivo_tipo (tipo),
  KEY idx_archivo_grupo (grupo_id),
  CONSTRAINT fk_archivo_grupo FOREIGN KEY (grupo_id)
    REFERENCES archivo_grupo (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 2. Estructura académica y cuentas
-- ---------------------------------------------------------------------
CREATE TABLE especialidad (
  id                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre             VARCHAR(100) NOT NULL,
  slug               VARCHAR(120) NOT NULL,
  descripcion        TEXT NULL,
  perfil_egresado    TEXT NULL,
  titulo_otorgado    VARCHAR(150) NULL,
  imagen             VARCHAR(255) NULL,
  extra              LONGTEXT NULL,   -- JSON: textos de la página (si es NULL, config/especialidades.php)
  diseno_archivo_id  INT UNSIGNED NULL,
  orden              TINYINT UNSIGNED NOT NULL DEFAULT 0,
  creado_en          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_especialidad_slug (slug),
  CONSTRAINT fk_especialidad_diseno FOREIGN KEY (diseno_archivo_id)
    REFERENCES archivo (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- especialidad_id NULL = Ciclo Básico (1º a 3º)
CREATE TABLE curso (
  id                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  anio                TINYINT UNSIGNED NOT NULL,
  division            TINYINT UNSIGNED NOT NULL,
  turno               ENUM('manana','tarde','vespertino') NOT NULL,
  entrada             TIME NULL,
  salida              TIME NULL,
  contraturno         VARCHAR(150) NULL,   -- p. ej. "Martes y jueves, 14 a 17 h"
  taller              VARCHAR(150) NULL,
  preceptor           VARCHAR(120) NULL,
  especialidad_id     INT UNSIGNED NULL,
  horario_archivo_id  INT UNSIGNED NULL,
  creado_en           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_curso (anio, division),
  CONSTRAINT chk_curso_anio CHECK (anio BETWEEN 1 AND 7),
  CONSTRAINT fk_curso_especialidad FOREIGN KEY (especialidad_id)
    REFERENCES especialidad (id) ON DELETE RESTRICT,
  CONSTRAINT fk_curso_horario FOREIGN KEY (horario_archivo_id)
    REFERENCES archivo (id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE materia (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre           VARCHAR(120) NOT NULL,
  anio             TINYINT UNSIGNED NOT NULL,
  especialidad_id  INT UNSIGNED NULL,
  PRIMARY KEY (id),
  CONSTRAINT chk_materia_anio CHECK (anio BETWEEN 1 AND 7),
  CONSTRAINT fk_materia_especialidad FOREIGN KEY (especialidad_id)
    REFERENCES especialidad (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Horario semanal (grilla del Perfil). Sin bloques, el campus muestra el PDF de horario del curso.
CREATE TABLE horario_bloque (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  curso_id  INT UNSIGNED NOT NULL,
  dia       TINYINT UNSIGNED NOT NULL,          -- 1 = lunes ... 5 = viernes
  inicio    TIME NOT NULL,
  fin       TIME NOT NULL,
  materia   VARCHAR(120) NOT NULL,
  tipo      ENUM('clase','taller') NOT NULL DEFAULT 'clase',   -- taller = taller / contraturno
  PRIMARY KEY (id),
  KEY idx_horario_curso (curso_id, dia, inicio),
  CONSTRAINT chk_horario_dia CHECK (dia BETWEEN 1 AND 5),
  CONSTRAINT chk_horario_horas CHECK (fin > inicio),
  CONSTRAINT fk_horario_curso FOREIGN KEY (curso_id)
    REFERENCES curso (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Login por legajo. Alta y reset: password_hash = hash(dni), debe_cambiar_pass = 1.
CREATE TABLE alumno (
  id                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
  legajo             VARCHAR(20) NOT NULL,
  dni                VARCHAR(10) NOT NULL,
  nombre             VARCHAR(80) NOT NULL,
  apellido           VARCHAR(80) NOT NULL,
  email              VARCHAR(150) NULL,
  domicilio          VARCHAR(150) NULL,
  localidad          VARCHAR(80) NULL,
  telefono           VARCHAR(30) NULL,
  curso_id           INT UNSIGNED NOT NULL,
  password_hash      VARCHAR(255) NOT NULL,
  debe_cambiar_pass  BOOLEAN NOT NULL DEFAULT TRUE,
  activo             BOOLEAN NOT NULL DEFAULT TRUE,
  ultimo_ingreso     DATETIME NULL,
  creado_en          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_alumno_legajo (legajo),
  UNIQUE KEY uk_alumno_dni (dni),
  KEY idx_alumno_apellido (apellido, nombre),
  CONSTRAINT fk_alumno_curso FOREIGN KEY (curso_id)
    REFERENCES curso (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Adulto responsable del alumno (uno por ahora); se repasa en la reinscripción
CREATE TABLE alumno_responsable (
  alumno_id       INT UNSIGNED NOT NULL,
  nombre          VARCHAR(150) NOT NULL,
  vinculo         VARCHAR(40)  NOT NULL,
  dni             VARCHAR(10)  NOT NULL,
  telefono        VARCHAR(30)  NOT NULL,
  email           VARCHAR(150) NULL,
  actualizado_en  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (alumno_id),
  CONSTRAINT fk_alumno_responsable FOREIGN KEY (alumno_id)
    REFERENCES alumno (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- rol admin = todo; editor = solo contenidos
CREATE TABLE admin (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre          VARCHAR(120) NOT NULL,
  email           VARCHAR(150) NOT NULL,
  password_hash   VARCHAR(255) NOT NULL,
  rol             ENUM('admin','editor') NOT NULL DEFAULT 'editor',
  activo          BOOLEAN NOT NULL DEFAULT TRUE,
  ultimo_ingreso  DATETIME NULL,
  creado_en       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_admin_email (email)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 3. Contenidos: noticias, agenda, galería
-- ---------------------------------------------------------------------
CREATE TABLE categoria (
  id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre  VARCHAR(50) NOT NULL,
  slug    VARCHAR(60) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_categoria_slug (slug)
) ENGINE=InnoDB;

CREATE TABLE album (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  titulo          VARCHAR(150) NOT NULL,
  slug            VARCHAR(170) NOT NULL,
  fecha           DATE NOT NULL,
  categoria       VARCHAR(40) NULL,     -- Salidas, Talleres, Laboratorios, Actos...
  publicado       BOOLEAN NOT NULL DEFAULT FALSE,
  creado_en       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_album_slug (slug),
  KEY idx_album_fecha (publicado, fecha),
  KEY idx_album_categoria (publicado, categoria)
) ENGINE=InnoDB;

CREATE TABLE media (
  id        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  album_id  INT UNSIGNED NOT NULL,
  tipo      ENUM('foto','video') NOT NULL DEFAULT 'foto',
  url       VARCHAR(255) NOT NULL,
  alt       VARCHAR(200) NULL,
  orden     SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  KEY idx_media_album (album_id, orden),
  CONSTRAINT fk_media_album FOREIGN KEY (album_id)
    REFERENCES album (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE noticia (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  titulo          VARCHAR(200) NOT NULL,
  slug            VARCHAR(220) NOT NULL,
  bajada          VARCHAR(300) NULL,
  cuerpo          LONGTEXT NOT NULL,
  portada         VARCHAR(255) NULL,
  categoria_id    INT UNSIGNED NOT NULL,
  importante      BOOLEAN NOT NULL DEFAULT FALSE,
  estado          ENUM('borrador','publicada') NOT NULL DEFAULT 'borrador',
  publicada_en    DATETIME NULL,
  autor_id        INT UNSIGNED NULL,
  album_id        INT UNSIGNED NULL,
  creado_en       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_noticia_slug (slug),
  KEY idx_noticia_listado (estado, publicada_en),
  CONSTRAINT fk_noticia_categoria FOREIGN KEY (categoria_id)
    REFERENCES categoria (id) ON DELETE RESTRICT,
  CONSTRAINT fk_noticia_autor FOREIGN KEY (autor_id)
    REFERENCES admin (id) ON DELETE SET NULL,
  CONSTRAINT fk_noticia_album FOREIGN KEY (album_id)
    REFERENCES album (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- El .ics se genera al vuelo desde esta tabla.
CREATE TABLE evento (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  titulo          VARCHAR(200) NOT NULL,
  slug            VARCHAR(220) NOT NULL,
  descripcion     TEXT NULL,
  inicio          DATETIME NOT NULL,
  fin             DATETIME NULL,
  todo_el_dia     BOOLEAN NOT NULL DEFAULT FALSE,
  lugar           VARCHAR(200) NULL,
  publico         ENUM('alumnos','familias','todos') NOT NULL DEFAULT 'todos',
  etiqueta        VARCHAR(40) NULL,     -- Mesas, Trimestre, Feriado...
  portada         VARCHAR(255) NULL,
  album_id        INT UNSIGNED NULL,
  autor_id        INT UNSIGNED NULL,
  creado_en       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_evento_slug (slug),
  KEY idx_evento_inicio (inicio),
  KEY idx_evento_etiqueta (etiqueta, inicio),
  CONSTRAINT chk_evento_fin CHECK (fin IS NULL OR fin >= inicio),
  CONSTRAINT fk_evento_album FOREIGN KEY (album_id)
    REFERENCES album (id) ON DELETE SET NULL,
  CONSTRAINT fk_evento_autor FOREIGN KEY (autor_id)
    REFERENCES admin (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. Trámites, FAQ y contenido editable (zonas)
-- ---------------------------------------------------------------------
CREATE TABLE tramite (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  titulo          VARCHAR(150) NOT NULL,
  slug            VARCHAR(170) NOT NULL,
  bajada          VARCHAR(300) NULL,
  etiqueta        VARCHAR(40) NULL,     -- rótulo corto (pestaña)
  publico         ENUM('alumnos','familias','ambos') NOT NULL DEFAULT 'ambos',
  quien           VARCHAR(150) NULL,    -- quién lo hace
  plazo           VARCHAR(150) NULL,
  como            VARCHAR(200) NULL,    -- por dónde: presencial, online...
  enlace          VARCHAR(255) NULL,
  pasos           TEXT NULL,            -- <ol><li>...</li></ol>
  requisitos      TEXT NULL,
  donde_ir        VARCHAR(200) NULL,
  destacado       BOOLEAN NOT NULL DEFAULT FALSE,
  orden           SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  creado_en       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_tramite_slug (slug)
) ENGINE=InnoDB;

CREATE TABLE tramite_archivo (
  tramite_id  INT UNSIGNED NOT NULL,
  archivo_id  INT UNSIGNED NOT NULL,
  PRIMARY KEY (tramite_id, archivo_id),
  CONSTRAINT fk_ta_tramite FOREIGN KEY (tramite_id)
    REFERENCES tramite (id) ON DELETE CASCADE,
  CONSTRAINT fk_ta_archivo FOREIGN KEY (archivo_id)
    REFERENCES archivo (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE faq (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pregunta        VARCHAR(255) NOT NULL,
  respuesta       TEXT NOT NULL,
  categoria       VARCHAR(60) NULL,
  orden           SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  creado_en       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizado_en  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_faq_orden (categoria, orden)
) ENGINE=InnoDB;

-- Temas de las preguntas frecuentes (faq.categoria = clave; la clave no cambia al renombrar)
CREATE TABLE faq_tema (
  clave   VARCHAR(60) NOT NULL,
  nombre  VARCHAR(80) NOT NULL,
  orden   SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (clave)
) ENGINE=InnoDB;

-- Páginas con diseño fijo; el admin edita solo las zonas.
CREATE TABLE pagina (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug          VARCHAR(60) NOT NULL,
  titulo        VARCHAR(120) NOT NULL,
  estado        ENUM('publicada','cambios_sin_publicar') NOT NULL DEFAULT 'publicada',
  editado_por   INT UNSIGNED NULL,
  editado_en    DATETIME NULL,
  publicado_en  DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_pagina_slug (slug),
  CONSTRAINT fk_pagina_admin FOREIGN KEY (editado_por)
    REFERENCES admin (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- "Publicar" copia valor_borrador -> valor_publicado. El sitio lee valor_publicado.
CREATE TABLE pagina_zona (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pagina_id        INT UNSIGNED NOT NULL,
  clave            VARCHAR(60) NOT NULL,
  tipo             ENUM('texto','texto_formato','imagen','lista','pdf') NOT NULL,
  valor_borrador   JSON NULL,
  valor_publicado  JSON NULL,
  orden            SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uk_zona (pagina_id, clave),
  CONSTRAINT fk_zona_pagina FOREIGN KEY (pagina_id)
    REFERENCES pagina (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 5. Inscripciones (las vacantes viven solo acá; Pases las lee de VACANTE)
-- ---------------------------------------------------------------------
CREATE TABLE periodo_inscripcion (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  tipo           ENUM('primero','pase','cuarto','reinscripcion') NOT NULL,
  ciclo_lectivo  YEAR NOT NULL,
  apertura       DATE NOT NULL,
  cierre         DATE NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_periodo (tipo, ciclo_lectivo),
  CONSTRAINT chk_periodo_fechas CHECK (cierre >= apertura)
) ENGINE=InnoDB;

CREATE TABLE vacante (
  periodo_id  INT UNSIGNED NOT NULL,
  anio        TINYINT UNSIGNED NOT NULL,
  cantidad    SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (periodo_id, anio),
  CONSTRAINT chk_vacante_anio CHECK (anio BETWEEN 1 AND 7),
  CONSTRAINT fk_vacante_periodo FOREIGN KEY (periodo_id)
    REFERENCES periodo_inscripcion (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Lugares en 4º por especialidad (reinscripción). Sin fila = sin tope cargado.
CREATE TABLE vacante_especialidad (
  periodo_id       INT UNSIGNED NOT NULL,
  especialidad_id  INT UNSIGNED NOT NULL,
  cantidad         SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (periodo_id, especialidad_id),
  CONSTRAINT fk_vacesp_periodo FOREIGN KEY (periodo_id)
    REFERENCES periodo_inscripcion (id) ON DELETE CASCADE,
  CONSTRAINT fk_vacesp_especialidad FOREIGN KEY (especialidad_id)
    REFERENCES especialidad (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Pública, sin login. No crea alumno: el legajo lo asigna la escuela.
CREATE TABLE inscripcion (
  id                    INT UNSIGNED NOT NULL AUTO_INCREMENT,
  codigo                VARCHAR(12) NOT NULL,
  periodo_id            INT UNSIGNED NOT NULL,
  anio                  TINYINT UNSIGNED NOT NULL,
  especialidad_id       INT UNSIGNED NULL,
  aspirante_nombre      VARCHAR(80) NOT NULL,
  aspirante_apellido    VARCHAR(80) NOT NULL,
  aspirante_dni         VARCHAR(10) NOT NULL,
  aspirante_nacimiento  DATE NOT NULL,
  escuela_procedencia   VARCHAR(150) NULL,
  turno_preferido       ENUM('manana','tarde','indistinto') NULL,
  estado                ENUM('nueva','en_revision','falta_papel','aceptada','rechazada') NOT NULL DEFAULT 'nueva',
  falta_detalle         VARCHAR(500) NULL,
  falta_hasta           DATE NULL,
  avisado_estado        VARCHAR(20) NULL,
  nota_interna          TEXT NULL,
  revisada_por          INT UNSIGNED NULL,
  creada_en             DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizada_en        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_inscripcion_codigo (codigo),
  UNIQUE KEY uk_inscripcion_dni_periodo (periodo_id, aspirante_dni),
  KEY idx_inscripcion_estado (estado, creada_en),
  CONSTRAINT chk_inscripcion_anio CHECK (anio BETWEEN 1 AND 7),
  CONSTRAINT fk_inscripcion_periodo FOREIGN KEY (periodo_id)
    REFERENCES periodo_inscripcion (id) ON DELETE RESTRICT,
  CONSTRAINT fk_inscripcion_especialidad FOREIGN KEY (especialidad_id)
    REFERENCES especialidad (id) ON DELETE RESTRICT,
  CONSTRAINT fk_inscripcion_admin FOREIGN KEY (revisada_por)
    REFERENCES admin (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- 1 o 2 por inscripción (el tope de 2 se valida en la app)
CREATE TABLE responsable (
  id              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  inscripcion_id  INT UNSIGNED NOT NULL,
  nombre          VARCHAR(150) NOT NULL,
  dni             VARCHAR(10) NOT NULL,
  telefono        VARCHAR(30) NOT NULL,
  email           VARCHAR(150) NULL,
  vinculo         VARCHAR(40) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_responsable_inscripcion (inscripcion_id),
  CONSTRAINT fk_responsable_inscripcion FOREIGN KEY (inscripcion_id)
    REFERENCES inscripcion (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Reinscripción anual (de 2º a 7º): la manda el alumno con su legajo.
-- Una por alumno y período. datos_antes = lo que tenía la escuela al mandarla;
-- datos_nuevos = lo que mandó (se pasan al alumno recién al confirmar).
CREATE TABLE reinscripcion (
  id                        INT UNSIGNED NOT NULL AUTO_INCREMENT,
  codigo                    VARCHAR(12) NOT NULL,
  periodo_id                INT UNSIGNED NOT NULL,
  alumno_id                 INT UNSIGNED NOT NULL,
  sigue                     BOOLEAN NOT NULL DEFAULT TRUE,
  curso_actual_id           INT UNSIGNED NULL,
  anio_actual               TINYINT UNSIGNED NOT NULL,
  anio_siguiente            TINYINT UNSIGNED NULL,
  especialidad_id           INT UNSIGNED NULL,
  especialidad2_id          INT UNSIGNED NULL,
  especialidad_asignada_id  INT UNSIGNED NULL,
  curso_asignado_id         INT UNSIGNED NULL,
  datos_antes               JSON NULL,
  datos_nuevos              JSON NULL,
  con_cambios               BOOLEAN NOT NULL DEFAULT FALSE,
  conformidad_adulto        BOOLEAN NOT NULL DEFAULT FALSE,
  papeles                   JSON NULL,
  estado                    ENUM('enviada','falta_papel','confirmada','no_sigue') NOT NULL DEFAULT 'enviada',
  falta_detalle             VARCHAR(500) NULL,
  falta_hasta               DATE NULL,
  nota_interna              TEXT NULL,
  origen                    ENUM('web','papel') NOT NULL DEFAULT 'web',
  avisado_estado            VARCHAR(20) NULL,
  revisada_por              INT UNSIGNED NULL,
  creada_en                 DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  actualizada_en            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  confirmada_en             DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_reinscripcion_codigo (codigo),
  UNIQUE KEY uk_reinscripcion_alumno (periodo_id, alumno_id),
  KEY idx_reinscripcion_estado (periodo_id, estado),
  CONSTRAINT chk_reinscripcion_anio CHECK (anio_actual BETWEEN 1 AND 7),
  CONSTRAINT fk_reinsc_periodo FOREIGN KEY (periodo_id)
    REFERENCES periodo_inscripcion (id) ON DELETE RESTRICT,
  CONSTRAINT fk_reinsc_alumno FOREIGN KEY (alumno_id)
    REFERENCES alumno (id) ON DELETE CASCADE,
  CONSTRAINT fk_reinsc_curso_actual FOREIGN KEY (curso_actual_id)
    REFERENCES curso (id) ON DELETE SET NULL,
  CONSTRAINT fk_reinsc_curso_asignado FOREIGN KEY (curso_asignado_id)
    REFERENCES curso (id) ON DELETE SET NULL,
  CONSTRAINT fk_reinsc_esp FOREIGN KEY (especialidad_id)
    REFERENCES especialidad (id) ON DELETE SET NULL,
  CONSTRAINT fk_reinsc_esp2 FOREIGN KEY (especialidad2_id)
    REFERENCES especialidad (id) ON DELETE SET NULL,
  CONSTRAINT fk_reinsc_esp_asignada FOREIGN KEY (especialidad_asignada_id)
    REFERENCES especialidad (id) ON DELETE SET NULL,
  CONSTRAINT fk_reinsc_admin FOREIGN KEY (revisada_por)
    REFERENCES admin (id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- DOCUMENTO_REQUERIDO e INSCRIPCION_DOCUMENTO: en pausa hasta relevar en dirección.

-- ---------------------------------------------------------------------
-- 6. Formularios públicos y configuración
-- ---------------------------------------------------------------------
-- Anónima por defecto: sin FK ni IP. El email solo se guarda si la persona
-- destilda "Enviar de forma anónima" (para poder responderle).
CREATE TABLE sugerencia (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  tipo        ENUM('sugerencia','error') NOT NULL,
  texto       TEXT NOT NULL,
  email       VARCHAR(150) NULL,
  url_origen  VARCHAR(255) NULL,
  estado      ENUM('nueva','leida','resuelta') NOT NULL DEFAULT 'nueva',
  creada_en   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sugerencia_estado (estado, creada_en)
) ENGINE=InnoDB;

-- Doble opt-in; el mismo token sirve para la baja.
CREATE TABLE suscripcion (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  email       VARCHAR(150) NOT NULL,
  noticias    BOOLEAN NOT NULL DEFAULT TRUE,
  eventos     BOOLEAN NOT NULL DEFAULT TRUE,
  confirmada  BOOLEAN NOT NULL DEFAULT FALSE,
  token       CHAR(64) NOT NULL,
  creada_en   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_suscripcion_email (email),
  UNIQUE KEY uk_suscripcion_token (token)
) ENGINE=InnoDB;

-- Contacto y cartas de /empresas. destino: direccion | secretaria | preceptoria | cooperadora.
CREATE TABLE mensaje_contacto (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre         VARCHAR(120) NOT NULL,
  empresa        VARCHAR(120) NULL,
  email          VARCHAR(150) NOT NULL,
  asunto         VARCHAR(150) NOT NULL,
  mensaje        TEXT NOT NULL,
  destino        VARCHAR(20) NOT NULL DEFAULT 'secretaria',
  leido          BOOLEAN NOT NULL DEFAULT FALSE,
  respondido_en  DATETIME NULL,
  creado_en      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_contacto_leido (leido, creado_en),
  KEY idx_contacto_destino (destino, creado_en)
) ENGINE=InnoDB;

CREATE TABLE config (
  clave  VARCHAR(60) NOT NULL,
  valor  TEXT NULL,
  PRIMARY KEY (clave)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 6b. Mesas de examen: turno, mesa por materia, inscripciones online.
-- ---------------------------------------------------------------------
CREATE TABLE mesa_turno (
  id                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre             VARCHAR(80) NOT NULL,
  inscripcion_desde  DATE NOT NULL,
  inscripcion_hasta  DATE NOT NULL,
  rinde_desde        DATE NULL,
  rinde_hasta        DATE NULL,
  creado_en          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_mesa_turno_fechas (inscripcion_hasta, inscripcion_desde)
) ENGINE=InnoDB;

CREATE TABLE mesa (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  turno_id    INT UNSIGNED NOT NULL,
  materia_id  INT UNSIGNED NOT NULL,
  fecha       DATETIME NULL,
  aula        VARCHAR(40) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_mesa_turno_materia (turno_id, materia_id),
  CONSTRAINT fk_mesa_turno FOREIGN KEY (turno_id) REFERENCES mesa_turno (id) ON DELETE CASCADE,
  CONSTRAINT fk_mesa_materia FOREIGN KEY (materia_id) REFERENCES materia (id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE mesa_inscripcion (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  codigo           VARCHAR(16) NULL,
  turno_id         INT UNSIGNED NOT NULL,
  alumno_id        INT UNSIGNED NULL,
  nombre           VARCHAR(80) NOT NULL,
  apellido         VARCHAR(80) NOT NULL,
  dni              VARCHAR(10) NOT NULL,
  especialidad_id  INT UNSIGNED NULL,
  ultimo_anio      SMALLINT UNSIGNED NULL,
  telefono         VARCHAR(30) NOT NULL,
  email            VARCHAR(150) NOT NULL,
  otra_materia     VARCHAR(200) NULL,
  otra_materia_estado  ENUM('pendiente','asociada','descartada') NULL,
  otra_materia_mesa_id INT UNSIGNED NULL,
  revisar TINYINT(1) NOT NULL DEFAULT 0,
  creada_en        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_mesa_inscripcion_codigo (codigo),
  UNIQUE KEY uk_mesa_inscripcion_dni (turno_id, dni),
  CONSTRAINT fk_mesa_insc_turno FOREIGN KEY (turno_id) REFERENCES mesa_turno (id) ON DELETE CASCADE,
  CONSTRAINT fk_mesa_insc_alumno FOREIGN KEY (alumno_id) REFERENCES alumno (id) ON DELETE SET NULL,
  CONSTRAINT fk_mesa_insc_especialidad FOREIGN KEY (especialidad_id) REFERENCES especialidad (id) ON DELETE SET NULL,
  CONSTRAINT fk_mesa_insc_otra_mesa FOREIGN KEY (otra_materia_mesa_id) REFERENCES mesa (id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE mesa_inscripcion_materia (
  inscripcion_id  INT UNSIGNED NOT NULL,
  mesa_id         INT UNSIGNED NOT NULL,
  PRIMARY KEY (inscripcion_id, mesa_id),
  KEY idx_mesa_insc_mesa (mesa_id),
  CONSTRAINT fk_mim_inscripcion FOREIGN KEY (inscripcion_id) REFERENCES mesa_inscripcion (id) ON DELETE CASCADE,
  CONSTRAINT fk_mim_mesa FOREIGN KEY (mesa_id) REFERENCES mesa (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 7. Migraciones aplicadas (bin/migrar.php). Este esquema ya incluye
--    todas las de db/migraciones/, así que se marcan como aplicadas.
-- ---------------------------------------------------------------------
CREATE TABLE migracion (
  nombre       VARCHAR(150) NOT NULL,
  aplicada_en  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (nombre)
) ENGINE=InnoDB;

INSERT INTO migracion (nombre) VALUES
 ('001_datos_tramites'),
 ('002_novedades_institucional'),
 ('003_horario_bloque'),
 ('004_categorias_noticias'),
 ('005_perfil_egresado'),
 ('006_practicas'),
 ('007_infraestructura_eva_peron'),
 ('008_empresas'),
 ('009_expotecnica'),
 ('010_retrato_eva_peron'),
 ('011_mesas'),
 ('012_tramite_mesas'),
 ('013_mensajes'),
 ('014_configuracion'),
 ('015_panel_temas_especialidades'),
 ('016_reinscripcion'),
 ('017_mesas_otra_materia');
