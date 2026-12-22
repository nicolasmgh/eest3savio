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
ALTER TABLE especialidad ADD COLUMN IF NOT EXISTS extra LONGTEXT NULL AFTER imagen;
