-- Reinscripción anual (de 2º a 7º) y arreglos de la inscripción online.
-- Las reglas que todavía tiene que confirmar la escuela van en config (se cambian sin tocar código).

-- Datos de contacto del alumno que se repasan cada año
ALTER TABLE alumno
  ADD COLUMN domicilio  VARCHAR(150) NULL AFTER email,
  ADD COLUMN localidad  VARCHAR(80)  NULL AFTER domicilio,
  ADD COLUMN telefono   VARCHAR(30)  NULL AFTER localidad;

-- Adulto responsable del alumno (uno por ahora)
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

ALTER TABLE periodo_inscripcion
  MODIFY tipo ENUM('primero','pase','cuarto','reinscripcion') NOT NULL;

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

-- Inscripción: turno preferido, "falta un papel" y qué correo de estado ya se mandó
ALTER TABLE inscripcion
  ADD COLUMN turno_preferido ENUM('manana','tarde','indistinto') NULL AFTER escuela_procedencia,
  MODIFY estado ENUM('nueva','en_revision','falta_papel','aceptada','rechazada') NOT NULL DEFAULT 'nueva',
  ADD COLUMN falta_detalle   VARCHAR(500) NULL AFTER estado,
  ADD COLUMN falta_hasta     DATE NULL AFTER falta_detalle,
  ADD COLUMN avisado_estado  VARCHAR(20) NULL AFTER falta_hasta;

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

-- Reglas a confirmar con la escuela (se editan desde el panel; ver App\Services\ReglasInscripcion)
INSERT IGNORE INTO config (clave, valor) VALUES
 ('reinscripcion_hasta_anio', '6'),
 ('reinscripcion_segunda_opcion', '1'),
 ('reinscripcion_firma_adulto', '0'),
 ('reinscripcion_papeles', NULL),
 ('inscripcion_papeles', NULL),
 ('pase_hasta_anio', '7');
