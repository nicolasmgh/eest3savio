-- Bandeja de Mensajes del panel (22/12/2026): a quién le toca cada mensaje, cuándo se respondió
-- y, en las cartas de /empresas, el nombre de la empresa aparte.
-- Destino: dirección, secretaría, preceptoría o cooperadora (las áreas del formulario de Contacto).

ALTER TABLE mensaje_contacto
  ADD COLUMN empresa VARCHAR(120) NULL AFTER nombre,
  ADD COLUMN destino VARCHAR(20) NOT NULL DEFAULT 'secretaria' AFTER mensaje,
  ADD COLUMN respondido_en DATETIME NULL AFTER leido,
  ADD KEY idx_contacto_destino (destino, creado_en);

-- Los que ya estaban: el destino sale del motivo elegido en Contacto (es el asunto);
-- las cartas de empresas van a Dirección. Lo demás queda en Secretaría, que deriva.
UPDATE mensaje_contacto SET destino = CASE
    WHEN asunto LIKE 'Empresas:%' THEN 'direccion'
    WHEN asunto = 'Prensa e instituciones' THEN 'direccion'
    WHEN asunto = 'Alumnos y cursada' THEN 'preceptoria'
    WHEN asunto = 'Cooperadora' THEN 'cooperadora'
    ELSE 'secretaria'
  END;

-- Cartas de empresas guardadas como "Nombre (Empresa)": separa la empresa.
UPDATE mensaje_contacto
  SET empresa = SUBSTRING(nombre, LOCATE(' (', nombre) + 2, CHAR_LENGTH(nombre) - LOCATE(' (', nombre) - 2),
      nombre = SUBSTRING(nombre, 1, LOCATE(' (', nombre) - 1)
  WHERE asunto LIKE 'Empresas:%' AND nombre LIKE '% (%)' AND empresa IS NULL;
