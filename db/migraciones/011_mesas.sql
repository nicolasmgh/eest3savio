-- Inscripción online a mesas de examen (22/12/2026).
-- Un turno de mesas (ej. "Abril 2027") tiene fechas de inscripción y de examen. Cada materia que alguien
-- elige tiene su mesa en ese turno (se crea al primer anotado); el panel le pone día, hora y aula.
-- Se anotan alumnos (con legajo, alumno_id) y quienes ya terminaron de cursar (nombre, DNI, especialidad).

CREATE TABLE IF NOT EXISTS mesa_turno (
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

CREATE TABLE IF NOT EXISTS mesa (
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

CREATE TABLE IF NOT EXISTS mesa_inscripcion (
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
  creada_en        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_mesa_inscripcion_codigo (codigo),
  UNIQUE KEY uk_mesa_inscripcion_dni (turno_id, dni),
  CONSTRAINT fk_mesa_insc_turno FOREIGN KEY (turno_id) REFERENCES mesa_turno (id) ON DELETE CASCADE,
  CONSTRAINT fk_mesa_insc_alumno FOREIGN KEY (alumno_id) REFERENCES alumno (id) ON DELETE SET NULL,
  CONSTRAINT fk_mesa_insc_especialidad FOREIGN KEY (especialidad_id) REFERENCES especialidad (id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS mesa_inscripcion_materia (
  inscripcion_id  INT UNSIGNED NOT NULL,
  mesa_id         INT UNSIGNED NOT NULL,
  PRIMARY KEY (inscripcion_id, mesa_id),
  KEY idx_mesa_insc_mesa (mesa_id),
  CONSTRAINT fk_mim_inscripcion FOREIGN KEY (inscripcion_id) REFERENCES mesa_inscripcion (id) ON DELETE CASCADE,
  CONSTRAINT fk_mim_mesa FOREIGN KEY (mesa_id) REFERENCES mesa (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- El trámite "Anotarse a mesas" pasa a anotarse online (textos del diseño).
UPDATE tramite SET
  quien = 'Quien debe materias',
  como = 'Online o en preceptoría',
  donde_ir = 'Preceptoría',
  enlace = '/mesas/anotarse',
  requisitos = NULL,
  pasos = '<ol><li><strong>Fijate qué materias debés</strong> Si no te acordás, preguntá en preceptoría.</li><li><strong>Anotate</strong> Online o en preceptoría, antes de que cierre la fecha.</li><li><strong>Mirá el día y la hora</strong> Están en tu comprobante. Si algo cambia, te avisamos por correo.</li><li><strong>Vení con tu DNI</strong> [Libreta y permiso de examen: a definir con la escuela.]</li></ol>'
WHERE slug = 'anotarse-mesas';
