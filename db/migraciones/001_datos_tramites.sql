-- Datos para la sección Trámites (commit a591e74, 20/12/2026).
-- Solo estructura: no toca los datos que ya tenga la base.

CREATE TABLE IF NOT EXISTS archivo_grupo (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nombre       VARCHAR(100) NOT NULL,
  descripcion  VARCHAR(300) NULL,
  orden        SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

ALTER TABLE archivo
  ADD COLUMN descripcion VARCHAR(300) NULL AFTER titulo,
  ADD COLUMN grupo_id INT UNSIGNED NULL AFTER tipo,
  ADD COLUMN requiere_aprobacion BOOLEAN NOT NULL DEFAULT FALSE AFTER grupo_id,
  ADD KEY idx_archivo_grupo (grupo_id),
  ADD CONSTRAINT fk_archivo_grupo FOREIGN KEY (grupo_id) REFERENCES archivo_grupo (id) ON DELETE SET NULL;

ALTER TABLE curso
  ADD COLUMN entrada TIME NULL AFTER turno,
  ADD COLUMN salida TIME NULL AFTER entrada,
  ADD COLUMN contraturno VARCHAR(150) NULL AFTER salida,
  ADD COLUMN taller VARCHAR(150) NULL AFTER contraturno,
  ADD COLUMN preceptor VARCHAR(120) NULL AFTER taller;

ALTER TABLE evento
  ADD COLUMN publico ENUM('alumnos','familias','todos') NOT NULL DEFAULT 'todos' AFTER lugar,
  ADD COLUMN etiqueta VARCHAR(40) NULL AFTER publico,
  ADD KEY idx_evento_etiqueta (etiqueta, inicio);

ALTER TABLE tramite
  ADD COLUMN bajada VARCHAR(300) NULL AFTER slug,
  ADD COLUMN etiqueta VARCHAR(40) NULL AFTER bajada,
  ADD COLUMN quien VARCHAR(150) NULL AFTER publico,
  ADD COLUMN plazo VARCHAR(150) NULL AFTER quien,
  ADD COLUMN como VARCHAR(200) NULL AFTER plazo,
  ADD COLUMN enlace VARCHAR(255) NULL AFTER como,
  ADD COLUMN orden SMALLINT UNSIGNED NOT NULL DEFAULT 0 AFTER destacado;

ALTER TABLE sugerencia
  ADD COLUMN email VARCHAR(150) NULL AFTER texto;
