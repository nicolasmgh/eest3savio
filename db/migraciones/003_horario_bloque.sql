-- Horario semanal de cada curso para el Perfil del campus (20/12/2026).
-- Si un curso no tiene bloques, el campus muestra el PDF de horario.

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
