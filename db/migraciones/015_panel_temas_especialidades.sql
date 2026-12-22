-- Panel (22/12): temas de Preguntas frecuentes editables y contenido de cada especialidad en la base.

-- Temas de las preguntas frecuentes: nombre y orden. faq.categoria guarda la clave, que no cambia
-- al renombrar (las páginas Inscripciones, Familias, Termino 3º y Prácticas piden sus preguntas por clave).
CREATE TABLE IF NOT EXISTS faq_tema (
  clave   VARCHAR(60) NOT NULL,
  nombre  VARCHAR(80) NOT NULL,
  orden   SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (clave)
) ENGINE=InnoDB;

INSERT IGNORE INTO faq_tema (clave, nombre, orden) VALUES
 ('inscripciones', 'Inscripciones', 1),
 ('cursada', 'Cursada', 2),
 ('tramites', 'Trámites', 3),
 ('familias', 'Familias', 4),
 ('alumnos', 'Alumnos', 5),
 ('especialidades', 'Especialidades', 6),
 ('practicas', 'Prácticas', 7);

-- Preguntas que estén en una categoría sin tema (cargadas a mano): se les crea su tema.
INSERT IGNORE INTO faq_tema (clave, nombre, orden)
  SELECT DISTINCT categoria, CONCAT(UPPER(LEFT(categoria, 1)), SUBSTRING(categoria, 2)), 50 FROM faq WHERE categoria IS NOT NULL AND categoria <> '';

-- Contenido de la especialidad que antes estaba fijo en config/especialidades.php (JSON).
-- NULL = todavía se usa el de config/especialidades.php.
-- (Sin "ADD COLUMN IF NOT EXISTS", que es solo de MariaDB: en MySQL 8 falla. Se agrega
-- la columna solo si falta, así también anda en las bases donde se aplicó a mano.)
SET @falta_extra = (SELECT COUNT(*) = 0 FROM information_schema.COLUMNS
                     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'especialidad' AND COLUMN_NAME = 'extra');
SET @sql_extra = IF(@falta_extra, 'ALTER TABLE especialidad ADD COLUMN extra LONGTEXT NULL AFTER imagen', 'DO 0');
PREPARE agregar_extra FROM @sql_extra;
EXECUTE agregar_extra;
DEALLOCATE PREPARE agregar_extra;
