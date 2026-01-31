-- Agregar campo slug a noticias y eventos
-- Ejecutar en la base de datos eest3savio

ALTER TABLE noticias ADD COLUMN slug VARCHAR(255) NULL AFTER titulo;
ALTER TABLE eventos ADD COLUMN slug VARCHAR(255) NULL AFTER titulo;

-- Índice para búsquedas rápidas por slug
CREATE INDEX idx_noticias_slug ON noticias(slug);
CREATE INDEX idx_eventos_slug ON eventos(slug);
