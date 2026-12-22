-- Categorías de noticias definidas por Nicolas (22/12/2026):
-- Escuela, Anuncios, Proyectos, Egresados, y Salidas y torneos.
-- Se van Interés general y Técnica; sus noticias no se pierden:
-- la olimpíada de programación pasa a Salidas y torneos y el resto a Escuela.

INSERT IGNORE INTO categoria (nombre, slug) VALUES
 ('Escuela', 'escuela'),
 ('Anuncios', 'anuncios'),
 ('Proyectos', 'proyectos'),
 ('Egresados', 'egresados'),
 ('Salidas y torneos', 'salidas-y-torneos');

UPDATE noticia
   SET categoria_id = (SELECT id FROM categoria WHERE slug = 'salidas-y-torneos')
 WHERE slug = 'olimpiada-programacion-2026'
   AND categoria_id IN (SELECT id FROM categoria WHERE slug IN ('tecnica', 'interes-general'));

UPDATE noticia
   SET categoria_id = (SELECT id FROM categoria WHERE slug = 'escuela')
 WHERE categoria_id IN (SELECT id FROM categoria WHERE slug IN ('tecnica', 'interes-general'));

DELETE FROM categoria WHERE slug IN ('tecnica', 'interes-general');
