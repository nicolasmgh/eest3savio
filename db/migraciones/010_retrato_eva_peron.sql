-- Retrato de Eva Perón para "¿Quién fue Eva Perón?" (Institucional), con su crédito (22/12/2026).
-- Numa Ayrinhac, 1948. Museo del Bicentenario, vía Wikimedia Commons. Dominio público en Argentina y EE. UU.
-- Solo se pone si la zona sigue sin foto.
UPDATE pagina_zona z JOIN pagina p ON p.id = z.pagina_id
  SET z.valor_borrador = '{"url": "/img/eva-peron.jpg", "alt": "Retrato oficial de Eva Perón, de 1948"}', z.valor_publicado = '{"url": "/img/eva-peron.jpg", "alt": "Retrato oficial de Eva Perón, de 1948"}'
  WHERE p.slug = 'institucional' AND z.clave = 'eva_foto'
    AND JSON_UNQUOTE(JSON_EXTRACT(z.valor_publicado, '$.url')) = '';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'eva_credito', 'texto', '"Retrato de Numa Ayrinhac, 1948. Museo del Bicentenario, vía Wikimedia Commons."', '"Retrato de Numa Ayrinhac, 1948. Museo del Bicentenario, vía Wikimedia Commons."', 11 FROM pagina WHERE slug = 'institucional';
