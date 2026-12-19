-- =====================================================================
-- EEST Nº 3 — datos de PRUEBA (no usar en producción)
-- Correr después de schema.sql:  mysql -u root -p eest3savio < db/seed.sql
--
-- Accesos de prueba
--   Admin:   admin@eest3.test  / admin123   (rol admin)
--   Editor:  editor@eest3.test / editor123  (rol editor)
--   Alumnos: legajo + DNI como contraseña inicial (ver tabla alumno).
--            A-0005 ya cambió su contraseña: es "45999000" igual, pero
--            con debe_cambiar_pass = 0 para probar el login normal.
-- =====================================================================
USE eest3savio;
SET NAMES utf8mb4;

-- ---------- Archivos ----------
INSERT INTO archivo (id, titulo, tipo, ruta) VALUES
 (1, 'Diseño curricular — Programación',          'curricular',  '/uploads/pdf/curricular-programacion.pdf'),
 (2, 'Diseño curricular — Informática',           'curricular',  '/uploads/pdf/curricular-informatica.pdf'),
 (3, 'Diseño curricular — Alimentos',             'curricular',  '/uploads/pdf/curricular-alimentos.pdf'),
 (4, 'Diseño curricular — Electromecánica',       'curricular',  '/uploads/pdf/curricular-electromecanica.pdf'),
 (5, 'Diseño curricular — Maestro Mayor de Obras','curricular',  '/uploads/pdf/curricular-mmo.pdf'),
 (6, 'Horario 1º 1ª',                             'horario',     '/uploads/pdf/horario-1-1.pdf'),
 (7, 'Horario 4º 1ª',                             'horario',     '/uploads/pdf/horario-4-1.pdf'),
 (8, 'Código de convivencia',                     'convivencia', '/uploads/pdf/codigo-convivencia.pdf'),
 (9, 'Formulario de pase',                        'formulario',  '/uploads/pdf/formulario-pase.pdf'),
 (10,'Constancia de alumno regular',              'formulario',  '/uploads/pdf/constancia-alumno-regular.pdf'),
 (11,'Anexo — Autorización de salida',            'anexo',       '/uploads/pdf/anexo-autorizacion-salida.pdf');

-- ---------- Especialidades ----------
INSERT INTO especialidad (id, nombre, slug, descripcion, perfil_egresado, titulo_otorgado, imagen, diseno_archivo_id, orden) VALUES
 (1, 'Programación', 'programacion',
     'Desarrollo de software, bases de datos y aplicaciones web y móviles.',
     'Diseña, programa y mantiene sistemas informáticos.',
     'Técnico en Programación', '/img/especialidades/programacion.jpg', 1, 1),
 (2, 'Informática', 'informatica',
     'Redes, hardware, sistemas operativos y soporte técnico.',
     'Instala, configura y mantiene equipos y redes.',
     'Técnico en Informática Personal y Profesional', '/img/especialidades/informatica.jpg', 2, 2),
 (3, 'Alimentos', 'alimentos',
     'Procesos de elaboración, control de calidad e higiene de alimentos.',
     'Participa en la producción y el control de calidad en la industria alimentaria.',
     'Técnico en Industria de los Alimentos', '/img/especialidades/alimentos.jpg', 3, 3),
 (4, 'Electromecánica', 'electromecanica',
     'Máquinas eléctricas, mecánica, automatización e instalaciones.',
     'Monta, opera y mantiene instalaciones y equipos electromecánicos.',
     'Técnico en Electromecánica', '/img/especialidades/electromecanica.jpg', 4, 4),
 (5, 'Maestro Mayor de Obras', 'maestro-mayor-de-obras',
     'Proyecto, dirección y cálculo de obras civiles.',
     'Proyecta y dirige obras dentro de los alcances del título.',
     'Maestro Mayor de Obras', '/img/especialidades/mmo.jpg', 5, 5);

-- ---------- Cursos (Ciclo Básico sin especialidad) ----------
INSERT INTO curso (id, anio, division, turno, especialidad_id, horario_archivo_id) VALUES
 (1, 1, 1, 'manana', NULL, 6),
 (2, 1, 2, 'tarde',  NULL, NULL),
 (3, 2, 1, 'manana', NULL, NULL),
 (4, 3, 1, 'tarde',  NULL, NULL),
 (5, 4, 1, 'manana', 1, 7),
 (6, 4, 2, 'tarde',  4, NULL),
 (7, 5, 1, 'manana', 2, NULL),
 (8, 6, 1, 'tarde',  3, NULL),
 (9, 7, 1, 'vespertino', 5, NULL);

-- ---------- Materias (muestra) ----------
INSERT INTO materia (nombre, anio, especialidad_id) VALUES
 ('Matemática', 1, NULL), ('Prácticas del Lenguaje', 1, NULL), ('Educación Artística', 1, NULL),
 ('Ciencias Naturales', 2, NULL), ('Dibujo Técnico', 2, NULL),
 ('Físico-Química', 3, NULL), ('Taller', 3, NULL),
 ('Laboratorio de Programación', 4, 1), ('Bases de Datos', 5, 1), ('Proyecto Informático', 7, 1),
 ('Sistemas Operativos', 4, 2), ('Redes', 5, 2),
 ('Química de los Alimentos', 4, 3), ('Microbiología', 5, 3),
 ('Máquinas Eléctricas', 4, 4), ('Automatización', 6, 4),
 ('Estructuras', 5, 5), ('Proyecto de Obra', 7, 5);

-- ---------- Admins ----------
INSERT INTO admin (id, nombre, email, password_hash, rol) VALUES
 (1, 'Admin de prueba',  'admin@eest3.test',  '$2y$10$KSDeBT4xiPQYyKT6IlitoOq8glbryIndT19j6v96FzgNlOygVYS9G', 'admin'),
 (2, 'Editor de prueba', 'editor@eest3.test', '$2y$10$k/we.iksNHNVAqbGTopCjO3l8pE7TzPHGo4LUP2ou021vV33vk/KC', 'editor');

-- ---------- Alumnos (contraseña = DNI) ----------
INSERT INTO alumno (legajo, dni, nombre, apellido, email, curso_id, password_hash, debe_cambiar_pass, activo, ultimo_ingreso) VALUES
 ('A-0001', '47111222', 'Martina', 'Gómez',    NULL,                 1, '$2y$10$fIicsY.FIElJg/fjmMGuZuyQHnUDsWOVhJs5PteF/nZsBCbYKr.x2', 1, 1, NULL),
 ('A-0002', '47333444', 'Thiago',  'Fernández','thiago@mail.test',   3, '$2y$10$M24mfItiiVF64fRSja7hhOSBZzDfgNjMQmTm68Jrr9kUzMx5zFHri', 1, 1, NULL),
 ('A-0003', '46555666', 'Valentina','López',   NULL,                 5, '$2y$10$KTJ5ejXp/JS7EOAYO.Ph5OMLe3DigpZJ7teXpS9tR2c3DcTLwqsl.', 1, 1, NULL),
 ('A-0004', '46777888', 'Bautista','Rodríguez',NULL,                 6, '$2y$10$PsjSoI7.QHcJbenKmLjQjuHMGAihaz8Mdb9A4oYMu8rsShG9RSSvu', 1, 0, NULL),
 ('A-0005', '45999000', 'Lucía',   'Martínez', 'lucia@mail.test',    9, '$2y$10$BMBbpyIYxmwwuIp1i5LftuKhMV8QCh8UZBh2e7GBbDb8xJM3fRfVu', 0, 1, '2026-12-10 18:30:00');

-- ---------- Categorías ----------
INSERT INTO categoria (id, nombre, slug) VALUES
 (1, 'Interés general', 'interes-general'),
 (2, 'Escuela',         'escuela'),
 (3, 'Técnica',         'tecnica'),
 (4, 'Anuncios',        'anuncios');

-- ---------- Galería ----------
INSERT INTO album (id, titulo, slug, fecha, publicado) VALUES
 (1, 'Muestra anual 2026',        'muestra-anual-2026',   '2026-11-14', 1),
 (2, 'Acto de egresados 2026',    'egresados-2026',       '2026-12-12', 1),
 (3, 'Visita a planta (borrador)','visita-planta-2026',   '2026-10-03', 0);

INSERT INTO media (album_id, tipo, url, alt, orden) VALUES
 (1, 'foto',  '/uploads/galeria/muestra-01.jpg', 'Stand de Programación en la muestra', 1),
 (1, 'foto',  '/uploads/galeria/muestra-02.jpg', 'Maqueta de Maestro Mayor de Obras', 2),
 (1, 'video', 'https://www.youtube.com/watch?v=XXXXXXXXXXX', 'Recorrido por la muestra', 3),
 (2, 'foto',  '/uploads/galeria/egresados-01.jpg', 'Egresados con sus diplomas', 1),
 (2, 'foto',  '/uploads/galeria/egresados-02.jpg', 'Bandera de ceremonias', 2),
 (3, 'foto',  '/uploads/galeria/planta-01.jpg', 'Alumnos de Alimentos en la planta', 1);

-- ---------- Noticias ----------
INSERT INTO noticia (titulo, slug, bajada, cuerpo, portada, categoria_id, importante, estado, publicada_en, autor_id, album_id) VALUES
 ('Abren las inscripciones a 1º año 2027', 'inscripciones-primer-anio-2027',
  'Del 1 al 28 de febrero, online y en la escuela.',
  '<p>Las familias pueden completar la preinscripción desde la web.</p>', '/uploads/noticias/inscripciones.jpg',
  4, 1, 'publicada', '2026-12-15 09:00:00', 1, NULL),
 ('Así fue la muestra anual', 'asi-fue-la-muestra-anual',
  'Más de 40 proyectos de las cinco especialidades.',
  '<p>Recorrimos los stands de cada taller.</p>', '/uploads/noticias/muestra.jpg',
  2, 0, 'publicada', '2026-11-16 12:00:00', 2, 1),
 ('Egresó la promoción 2026', 'egreso-promocion-2026',
  'Acto de colación en el SUM.',
  '<p>Felicitaciones a todos los egresados.</p>', '/uploads/noticias/egresados.jpg',
  2, 0, 'publicada', '2026-12-13 10:00:00', 2, 2),
 ('Olimpíada de programación: quedamos terceros', 'olimpiada-programacion-2026',
  'El equipo de 6º viajó a La Plata.',
  '<p>Resultados y fotos del certamen.</p>', NULL,
  3, 0, 'publicada', '2026-10-20 15:00:00', 1, NULL),
 ('Cronograma de mesas de diciembre (borrador)', 'mesas-diciembre-2026',
  NULL, '<p>Pendiente de confirmar con secretaría.</p>', NULL,
  4, 0, 'borrador', NULL, 2, NULL);

-- ---------- Eventos ----------
INSERT INTO evento (titulo, slug, descripcion, inicio, fin, todo_el_dia, lugar, album_id, autor_id) VALUES
 ('Muestra anual 2026', 'muestra-anual-2026', 'Exposición de proyectos de todas las especialidades.',
  '2026-11-14 09:00:00', '2026-11-14 17:00:00', 0, 'Edificio principal', 1, 1),
 ('Acto de egresados', 'acto-egresados-2026', NULL,
  '2026-12-12 19:00:00', '2026-12-12 21:30:00', 0, 'SUM', 2, 1),
 ('Receso de verano', 'receso-verano-2027', 'Sin actividad escolar.',
  '2027-01-05 00:00:00', '2027-01-30 23:59:00', 1, NULL, NULL, 2),
 ('Apertura de inscripciones a 1º año', 'apertura-inscripciones-2027', NULL,
  '2027-02-01 00:00:00', NULL, 1, 'Online y secretaría', NULL, 1),
 ('Charla: ¿qué especialidad elijo?', 'charla-especialidades-2027', 'Para alumnos de 3º y sus familias.',
  '2027-02-18 18:00:00', '2027-02-18 19:30:00', 0, 'SUM', NULL, 2),
 ('Inicio de clases', 'inicio-clases-2027', NULL,
  '2027-03-02 00:00:00', NULL, 1, NULL, NULL, 1);

-- ---------- Trámites ----------
INSERT INTO tramite (id, titulo, slug, publico, pasos, requisitos, donde_ir, destacado) VALUES
 (1, 'Constancia de alumno regular', 'constancia-alumno-regular', 'ambos',
  '<ol><li>Descargá el formulario.</li><li>Presentalo en secretaría.</li></ol>',
  '<ul><li>DNI del alumno</li></ul>', 'Secretaría, lunes a viernes de 8 a 12', 1),
 (2, 'Pase a otra escuela', 'pase-a-otra-escuela', 'familias',
  '<ol><li>Completá el formulario de pase.</li><li>Firmá en dirección.</li></ol>',
  '<ul><li>DNI del responsable</li><li>Constancia de vacante de la escuela destino</li></ul>', 'Dirección', 1),
 (3, 'Autorización de salida', 'autorizacion-salida', 'familias',
  '<ol><li>Imprimí el anexo.</li><li>Firmalo y entregalo al preceptor.</li></ol>', NULL, 'Preceptoría', 0),
 (4, 'Reset de contraseña del campus', 'reset-contrasena', 'alumnos',
  '<ol><li>Acercate a secretaría con tu DNI.</li></ol>', '<ul><li>DNI</li></ul>', 'Secretaría', 1);

INSERT INTO tramite_archivo (tramite_id, archivo_id) VALUES (1, 10), (2, 9), (3, 11);

-- ---------- FAQ ----------
INSERT INTO faq (pregunta, respuesta, categoria, orden) VALUES
 ('¿Cuándo son las inscripciones a 1º año?', 'En febrero. Las fechas exactas están en la página de Inscripciones.', 'inscripciones', 1),
 ('¿Hay vacantes para pases?', 'Depende del año. Las vacantes vigentes se muestran en la página de Pases.', 'inscripciones', 2),
 ('¿Cómo entro al campus?', 'Con tu legajo. La primera vez, la contraseña es tu DNI y te pide cambiarla.', 'alumnos', 1),
 ('Me olvidé la contraseña', 'Pedí el reset en secretaría: vuelve a ser tu DNI.', 'alumnos', 2),
 ('¿En qué año se elige la especialidad?', 'Al terminar 3º, para cursar 4º.', 'especialidades', 1);

-- ---------- Páginas y zonas editables (claves tentativas) ----------
INSERT INTO pagina (id, slug, titulo, estado, editado_por, editado_en, publicado_en) VALUES
 (1, 'institucional',  'Institucional',  'cambios_sin_publicar', 2, '2026-12-18 11:00:00', '2026-12-01 10:00:00'),
 (2, 'ciclo-basico',   'Ciclo Básico',   'publicada', 1, '2026-12-01 10:00:00', '2026-12-01 10:00:00'),
 (3, 'pases',          'Pases',          'publicada', 1, '2026-12-01 10:00:00', '2026-12-01 10:00:00'),
 (4, 'inscripciones',  'Inscripciones',  'publicada', 1, '2026-12-01 10:00:00', '2026-12-01 10:00:00');

INSERT INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden) VALUES
 -- Institucional (6). "historia" tiene un cambio sin publicar.
 (1, 'portada',   'imagen', '{"url":"/img/institucional/fachada.jpg","alt":"Fachada de la escuela"}',
                            '{"url":"/img/institucional/fachada.jpg","alt":"Fachada de la escuela"}', 1),
 (1, 'historia',  'lista',  '[{"anio":1960,"texto":"Se funda la escuela."},{"anio":1995,"texto":"Pasa a ser EEST Nº 3."},{"anio":2026,"texto":"Estrenamos web."}]',
                            '[{"anio":1960,"texto":"Se funda la escuela."},{"anio":1995,"texto":"Pasa a ser EEST Nº 3."}]', 2),
 (1, 'proyecto',  'texto_formato', '"<p>Formamos técnicos con compromiso comunitario.</p>"',
                                   '"<p>Formamos técnicos con compromiso comunitario.</p>"', 3),
 (1, 'talleres',  'lista',  '[{"foto":"/img/talleres/electro.jpg","nombre":"Taller de Electromecánica"},{"foto":"/img/talleres/lab.jpg","nombre":"Laboratorio de Alimentos"}]',
                            '[{"foto":"/img/talleres/electro.jpg","nombre":"Taller de Electromecánica"},{"foto":"/img/talleres/lab.jpg","nombre":"Laboratorio de Alimentos"}]', 4),
 (1, 'equipo',    'lista',  '[{"cargo":"Directora","nombre":"Nombre de prueba","perfil":"Docente desde 1998."},{"cargo":"Vicedirector","nombre":"Nombre de prueba","perfil":""}]',
                            '[{"cargo":"Directora","nombre":"Nombre de prueba","perfil":"Docente desde 1998."},{"cargo":"Vicedirector","nombre":"Nombre de prueba","perfil":""}]', 5),
 (1, 'convivencia','pdf',   '{"archivo_id":8}', '{"archivo_id":8}', 6),
 -- Ciclo Básico (3)
 (2, 'intro',     'texto_formato', '"<p>De 1º a 3º año, la base común antes de elegir especialidad.</p>"',
                                   '"<p>De 1º a 3º año, la base común antes de elegir especialidad.</p>"', 1),
 (2, 'imagen',    'imagen', '{"url":"/img/ciclo-basico.jpg","alt":"Alumnos de 1º en el taller"}',
                            '{"url":"/img/ciclo-basico.jpg","alt":"Alumnos de 1º en el taller"}', 2),
 (2, 'que_se_aprende','lista','[{"texto":"Talleres rotativos"},{"texto":"Dibujo técnico"},{"texto":"Materias comunes"}]',
                              '[{"texto":"Talleres rotativos"},{"texto":"Dibujo técnico"},{"texto":"Materias comunes"}]', 3),
 -- Pases (las vacantes NO son zona: salen de la tabla vacante)
 (3, 'intro',        'texto_formato', '"<p>Si venís de otra secundaria, así es el pase.</p>"', '"<p>Si venís de otra secundaria, así es el pase.</p>"', 1),
 (3, 'requisitos',   'lista', '[{"texto":"Boletín del último año"},{"texto":"Pase de la escuela de origen"}]',
                              '[{"texto":"Boletín del último año"},{"texto":"Pase de la escuela de origen"}]', 2),
 (3, 'equivalencias','texto_formato', '"<p>Las materias técnicas se evalúan por equivalencia.</p>"', '"<p>Las materias técnicas se evalúan por equivalencia.</p>"', 3),
 (3, 'formulario',   'pdf', '{"archivo_id":9}', '{"archivo_id":9}', 4),
 -- Inscripciones (4)
 (4, 'intro',     'texto_formato', '"<p>Todo lo que necesitás para inscribirte.</p>"', '"<p>Todo lo que necesitás para inscribirte.</p>"', 1),
 (4, 'pasos',     'lista', '[{"texto":"Completá el formulario online"},{"texto":"Guardá tu código"},{"texto":"Esperá la confirmación"}]',
                           '[{"texto":"Completá el formulario online"},{"texto":"Guardá tu código"},{"texto":"Esperá la confirmación"}]', 2),
 (4, 'imagen',    'imagen', '{"url":"/img/inscripciones.jpg","alt":"Familias en secretaría"}', '{"url":"/img/inscripciones.jpg","alt":"Familias en secretaría"}', 3),
 (4, 'aclaracion','texto', '"La inscripción no garantiza la vacante hasta que la escuela la confirme."',
                           '"La inscripción no garantiza la vacante hasta que la escuela la confirme."', 4);

-- ---------- Períodos de inscripción y vacantes ----------
INSERT INTO periodo_inscripcion (id, tipo, ciclo_lectivo, apertura, cierre) VALUES
 (1, 'primero', 2027, '2027-02-01', '2027-02-28'),
 (2, 'pase',    2027, '2026-12-01', '2027-03-15'),   -- abierto hoy (para probar)
 (3, 'cuarto',  2027, '2026-12-10', '2027-02-20'),   -- abierto hoy
 (4, 'primero', 2026, '2025-02-01', '2025-02-28');   -- cerrado (histórico)

INSERT INTO vacante (periodo_id, anio, cantidad) VALUES
 (1, 1, 120),
 (2, 1, 0), (2, 2, 3), (2, 3, 5), (2, 4, 2), (2, 5, 4), (2, 6, 1), (2, 7, 0),
 (3, 4, 150),
 (4, 1, 110);

-- ---------- Inscripciones ----------
INSERT INTO inscripcion (id, codigo, periodo_id, anio, especialidad_id, aspirante_nombre, aspirante_apellido, aspirante_dni,
                         aspirante_nacimiento, escuela_procedencia, estado, nota_interna, revisada_por, creada_en) VALUES
 (1, 'P27-7K3Q9A', 2, 3, NULL, 'Joaquín', 'Pérez',   '48123456', '2012-05-03', 'EES Nº 12 Escobar', 'nueva', NULL, NULL, '2026-12-16 20:15:00'),
 (2, 'P27-M2X8LD', 2, 5, 1,    'Camila',  'Sosa',    '46222333', '2010-09-21', 'Instituto San José', 'en_revision', 'Pedir boletín de 4º.', 1, '2026-12-05 10:02:00'),
 (3, 'C27-Q8W1ZT', 3, 4, 4,    'Mateo',   'Díaz',    '47555111', '2011-02-14', 'EEST Nº 3 (3º 1ª)', 'aceptada', NULL, 1, '2026-12-11 08:40:00'),
 (4, 'C27-H5N6RB', 3, 4, 2,    'Sofía',   'Romero',  '47555222', '2011-07-30', 'EES Nº 5', 'rechazada', 'Fuera de término según documentación.', 2, '2026-12-12 17:55:00');

INSERT INTO responsable (inscripcion_id, nombre, dni, telefono, email, vinculo) VALUES
 (1, 'Laura Pérez',   '30111222', '11 5555-0001', 'laura@mail.test', 'madre'),
 (2, 'Jorge Sosa',    '28333444', '11 5555-0002', 'jorge@mail.test', 'padre'),
 (2, 'Ana Ruiz',      '29444555', '11 5555-0003', NULL,             'madre'),
 (3, 'Carlos Díaz',   '27666777', '11 5555-0004', 'carlos@mail.test','padre'),
 (4, 'Mónica Romero', '31888999', '11 5555-0005', 'monica@mail.test','tutora');

-- ---------- Formularios públicos ----------
INSERT INTO sugerencia (tipo, texto, url_origen, estado, creada_en) VALUES
 ('sugerencia', 'Estaría bueno ver el menú del comedor en la web.', '/', 'nueva', '2026-12-17 13:20:00'),
 ('error', 'El PDF de horarios de 4º 1ª no abre en el celular.', '/alumnos/horarios', 'leida', '2026-12-14 21:05:00'),
 ('sugerencia', 'Agregar fotos de los talleres.', '/institucional', 'resuelta', '2026-11-30 09:10:00');

INSERT INTO suscripcion (email, noticias, eventos, confirmada, token) VALUES
 ('familia1@mail.test', 1, 1, 1, SHA2('seed-token-1', 256)),
 ('familia2@mail.test', 1, 0, 1, SHA2('seed-token-2', 256)),
 ('pendiente@mail.test', 0, 1, 0, SHA2('seed-token-3', 256));

INSERT INTO mensaje_contacto (nombre, email, asunto, mensaje, leido, creado_en) VALUES
 ('Roberto Gil', 'roberto@mail.test', 'Consulta por vacantes', '¿Hay lugar en 2º año para marzo?', 0, '2026-12-18 19:40:00'),
 ('Paula Vera',  'paula@mail.test',   'Horario de secretaría', '¿Atienden en enero?', 1, '2026-12-10 11:00:00');

-- ---------- Configuración ----------
INSERT INTO config (clave, valor) VALUES
 ('sitio_nombre',     'EEST Nº 3 "Eva Perón"'),
 ('contacto_email',   'contacto@eest3.test'),
 ('contacto_telefono','(0348) 000-0000'),
 ('direccion',        'Maquinista Savio, Escobar, Buenos Aires'),
 ('horario_atencion', 'Lunes a viernes de 8 a 12 y de 13 a 17'),
 ('home_video_url',   '/video/home.mp4');
