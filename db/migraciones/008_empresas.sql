-- Empresas e instituciones (22/12/2026): página y zonas editables. Las cartas se guardan en mensaje_contacto (asunto "Empresas: …").
-- Lo que va entre [corchetes] lo completa la escuela.

INSERT IGNORE INTO pagina (slug, titulo, estado, publicado_en) VALUES ('empresas', 'Empresas e instituciones', 'publicada', NOW());

INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'ideas', 'lista', '[{"especialidad": "Maestro Mayor de Obras", "texto": "Una obra en marcha, un corralón, un estudio de arquitectura."}, {"especialidad": "Electromecánica", "texto": "Una línea de producción, un taller de tornería, el área de mantenimiento."}, {"especialidad": "Programación", "texto": "Un equipo que desarrolla software, del pedido del cliente a la entrega."}, {"especialidad": "Informática", "texto": "Un centro de datos, el área de sistemas, un servicio técnico."}, {"especialidad": "Industria de los Alimentos", "texto": "Una planta elaboradora, un laboratorio, un control de calidad."}]', '[{"especialidad": "Maestro Mayor de Obras", "texto": "Una obra en marcha, un corralón, un estudio de arquitectura."}, {"especialidad": "Electromecánica", "texto": "Una línea de producción, un taller de tornería, el área de mantenimiento."}, {"especialidad": "Programación", "texto": "Un equipo que desarrolla software, del pedido del cliente a la entrega."}, {"especialidad": "Informática", "texto": "Un centro de datos, el área de sistemas, un servicio técnico."}, {"especialidad": "Industria de los Alimentos", "texto": "Una planta elaboradora, un laboratorio, un control de calidad."}]', 1 FROM pagina WHERE slug = 'empresas';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'plazos_nota', 'texto', '"Plazos mínimos de la Resolución 3871/2024 de la Provincia. [Tiempo que necesita la escuela para juntar las autorizaciones.]"', '"Plazos mínimos de la Resolución 3871/2024 de la Provincia. [Tiempo que necesita la escuela para juntar las autorizaciones.]"', 2 FROM pagina WHERE slug = 'empresas';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'seguro', 'texto', '"Presenta la salida y el seguro. [Confirmar cobertura y quién paga el traslado.]"', '"Presenta la salida y el seguro. [Confirmar cobertura y quién paga el traslado.]"', 3 FROM pagina WHERE slug = 'empresas';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'recibe', 'texto', '"[quién la recibe en la escuela]"', '"[quién la recibe en la escuela]"', 4 FROM pagina WHERE slug = 'empresas';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'plazo', 'texto', '"[plazo]"', '"[plazo]"', 5 FROM pagina WHERE slug = 'empresas';
