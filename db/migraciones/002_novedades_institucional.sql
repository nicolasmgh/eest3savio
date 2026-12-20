-- Sección 3 (Novedades e institucional), 20/12/2026.
-- Estructura + las páginas y zonas que necesitan las pantallas (si ya existen, no se tocan).
-- No carga noticias, álbumes ni otros datos de prueba.

ALTER TABLE album
  ADD COLUMN categoria VARCHAR(40) NULL AFTER fecha,
  ADD KEY idx_album_categoria (publicado, categoria);

INSERT IGNORE INTO pagina (slug, titulo, estado, publicado_en) VALUES
 ('alumnos',  'Alumnos',  'publicada', NOW()),
 ('familias', 'Familias', 'publicada', NOW()),
 ('contacto', 'Contacto', 'publicada', NOW());

INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'titular', 'texto', '"Una escuela técnica en Maquinista Savio desde 1960."', '"Una escuela técnica en Maquinista Savio desde 1960."', 0 FROM pagina WHERE slug = 'institucional';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'intro', 'texto_formato', '"<p>Horarios, mesas, trámites y el campus: todo lo que necesitás para tu cursada.</p>"', '"<p>Horarios, mesas, trámites y el campus: todo lo que necesitás para tu cursada.</p>"', 1 FROM pagina WHERE slug = 'alumnos';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'intro', 'texto_formato', '"<p>Lo que las familias necesitan saber: con quién hablar, cómo justificar faltas y qué autorizaciones firmar.</p>"', '"<p>Lo que las familias necesitan saber: con quién hablar, cómo justificar faltas y qué autorizaciones firmar.</p>"', 1 FROM pagina WHERE slug = 'familias';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'imagen', 'imagen', '{"url": "/img/familias.jpg", "alt": "Familias en la entrada de la escuela"}', '{"url": "/img/familias.jpg", "alt": "Familias en la entrada de la escuela"}', 2 FROM pagina WHERE slug = 'familias';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'areas', 'lista', '[{"titulo": "Preceptoría", "texto": "Asistencia, retiros y comunicaciones del día a día.", "telefono": "(0348) 000-0001", "horario": "Lunes a viernes, 7:15 a 18"}, {"titulo": "Secretaría", "texto": "Constancias, pases, inscripciones y documentación.", "telefono": "(0348) 000-0002", "horario": "Lunes a viernes, 8 a 12 y 13 a 17"}, {"titulo": "Dirección", "texto": "Reuniones con el equipo directivo, con turno previo.", "telefono": "(0348) 000-0003", "horario": "Lunes a viernes, 9 a 12"}, {"titulo": "Equipo de Orientación Escolar", "texto": "Acompañamiento a alumnos y familias.", "telefono": "(0348) 000-0004", "horario": "Martes y jueves, 9 a 15"}]', '[{"titulo": "Preceptoría", "texto": "Asistencia, retiros y comunicaciones del día a día.", "telefono": "(0348) 000-0001", "horario": "Lunes a viernes, 7:15 a 18"}, {"titulo": "Secretaría", "texto": "Constancias, pases, inscripciones y documentación.", "telefono": "(0348) 000-0002", "horario": "Lunes a viernes, 8 a 12 y 13 a 17"}, {"titulo": "Dirección", "texto": "Reuniones con el equipo directivo, con turno previo.", "telefono": "(0348) 000-0003", "horario": "Lunes a viernes, 9 a 12"}, {"titulo": "Equipo de Orientación Escolar", "texto": "Acompañamiento a alumnos y familias.", "telefono": "(0348) 000-0004", "horario": "Martes y jueves, 9 a 15"}]', 3 FROM pagina WHERE slug = 'familias';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'cooperadora', 'texto_formato', '"<p>La cooperadora ayuda a mantener talleres y equipamiento. Podés asociarte en secretaría.</p>"', '"<p>La cooperadora ayuda a mantener talleres y equipamiento. Podés asociarte en secretaría.</p>"', 4 FROM pagina WHERE slug = 'familias';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'intro', 'texto_formato', '"<p>Escribinos o acercate a la escuela. Te respondemos en horario de atención.</p>"', '"<p>Escribinos o acercate a la escuela. Te respondemos en horario de atención.</p>"', 1 FROM pagina WHERE slug = 'contacto';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'mapa', 'texto', '"https://www.google.com/maps?q=Maquinista+Savio,+Escobar,+Buenos+Aires&output=embed"', '"https://www.google.com/maps?q=Maquinista+Savio,+Escobar,+Buenos+Aires&output=embed"', 2 FROM pagina WHERE slug = 'contacto';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'llegar', 'lista', '[{"etiqueta": "Colectivo", "titulo": "Líneas 194 y 503", "texto": "Bajás en la parada de la plaza y caminás dos cuadras."}, {"etiqueta": "Tren", "titulo": "Estación Maquinista Savio", "texto": "Línea Belgrano Norte. La escuela queda a 5 cuadras de la estación."}, {"etiqueta": "Atención", "titulo": "Lunes a viernes, 8 a 12 y 13 a 17", "texto": "Secretaría y preceptoría atienden en ese horario."}]', '[{"etiqueta": "Colectivo", "titulo": "Líneas 194 y 503", "texto": "Bajás en la parada de la plaza y caminás dos cuadras."}, {"etiqueta": "Tren", "titulo": "Estación Maquinista Savio", "texto": "Línea Belgrano Norte. La escuela queda a 5 cuadras de la estación."}, {"etiqueta": "Atención", "titulo": "Lunes a viernes, 8 a 12 y 13 a 17", "texto": "Secretaría y preceptoría atienden en ese horario."}]', 3 FROM pagina WHERE slug = 'contacto';
