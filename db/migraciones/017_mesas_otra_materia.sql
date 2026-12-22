-- Mesas: la materia que alguien escribió a mano (porque no estaba en la lista) se puede
-- asociar desde el panel a una materia cargada, o descartar si no corresponde.
-- revisar = 1: se anotó sin cuenta (con DNI) cuando ya habían llegado muchas desde la
-- misma red en la última hora; entra igual y secretaría la confirma o la borra.
ALTER TABLE mesa_inscripcion
  ADD COLUMN otra_materia_estado ENUM('pendiente','asociada','descartada') NULL AFTER otra_materia,
  ADD COLUMN otra_materia_mesa_id INT UNSIGNED NULL AFTER otra_materia_estado,
  ADD COLUMN revisar TINYINT(1) NOT NULL DEFAULT 0 AFTER otra_materia_mesa_id,
  ADD CONSTRAINT fk_mesa_insc_otra_mesa FOREIGN KEY (otra_materia_mesa_id) REFERENCES mesa (id) ON DELETE SET NULL;

-- Cuántas sin cuenta por hora desde una misma red antes de marcar "Para revisar"
-- (se cambia desde el panel, en Mesas).
INSERT IGNORE INTO config (clave, valor) VALUES ('mesas_revisar_por_hora', '50');

UPDATE mesa_inscripcion SET otra_materia_estado = 'pendiente'
 WHERE otra_materia IS NOT NULL AND otra_materia <> '' AND otra_materia_estado IS NULL;
