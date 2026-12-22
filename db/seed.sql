-- =====================================================================
-- EEST Nº 3 — datos de PRUEBA (no usar en producción)
-- Correr después de schema.sql, sobre la misma base:
--   mysql -u root -p eest3savio_nuevo < db/seed.sql
--
-- Accesos de prueba
--   Admin:   admin@eest3.test  / admin123   (rol admin)
--   Editor:  editor@eest3.test / editor123  (rol editor)
--   Alumnos: legajo + DNI como contraseña inicial (ver tabla alumno).
--            A-0005 ya cambió su contraseña: es "45999000" igual, pero
--            con debe_cambiar_pass = 0 para probar el login normal.
-- =====================================================================
SET NAMES utf8mb4;

-- ---------- Archivos ----------
INSERT INTO archivo_grupo (id, nombre, descripcion, orden) VALUES
 (1, 'Salidas educativas',      'Autorizaciones para viajes, visitas y salidas fuera de la escuela.', 1),
 (2, 'Asistencia',              'Justificación de inasistencias y retiros anticipados.', 2),
 (3, 'Inscripciones y pases',   'Formularios para inscribirse, pedir un pase o una constancia.', 3);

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
 (11,'Anexo — Autorización de salida',            'anexo',       '/uploads/pdf/anexo-autorizacion-salida.pdf'),
 (12,'Autorización de salida educativa',          'formulario',  '/uploads/pdf/autorizacion-salida-educativa.pdf'),
 (13,'Justificación de inasistencias',            'formulario',  '/uploads/pdf/justificacion-inasistencias.pdf'),
 (14,'Retiro anticipado',                         'formulario',  '/uploads/pdf/retiro-anticipado.pdf');

-- Datos de la pantalla Formularios (descripción, grupo y si lleva aprobación de la escuela)
UPDATE archivo SET grupo_id = 3, descripcion = 'Para pedir el pase a otra escuela. Lo firma la dirección.', requiere_aprobacion = 1 WHERE id = 9;
UPDATE archivo SET grupo_id = 3, descripcion = 'Certifica que el alumno cursa en la escuela.' WHERE id = 10;
UPDATE archivo SET grupo_id = 1, descripcion = 'Anexo con los datos del viaje y de contacto de la familia.' WHERE id = 11;
UPDATE archivo SET grupo_id = 1, descripcion = 'La firma un adulto responsable y la aprueba la dirección antes de la salida.', requiere_aprobacion = 1 WHERE id = 12;
UPDATE archivo SET grupo_id = 2, descripcion = 'Se entrega en preceptoría dentro de las 48 h, con el certificado si corresponde.' WHERE id = 13;
UPDATE archivo SET grupo_id = 2, descripcion = 'Para retirar al alumno antes de hora. Solo adultos autorizados.', requiere_aprobacion = 1 WHERE id = 14;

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
-- 1º1 a 7º7 (TENTATIVO: falta la lista real de la escuela). Cada curso tiene un solo turno.
-- id = (año - 1) * 7 + división. Especialidad desde 4º.
INSERT INTO curso (id, anio, division, turno, entrada, salida, contraturno, taller, preceptor, especialidad_id, horario_archivo_id) VALUES
 (1, 1, 1, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller rotativo de Ciclo Básico', 'Graciela Benítez', NULL, 6),
 (2, 1, 2, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller rotativo de Ciclo Básico', 'Marcelo Ríos', NULL, NULL),
 (3, 1, 3, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller rotativo de Ciclo Básico', 'Silvia Acosta', NULL, NULL),
 (4, 1, 4, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller rotativo de Ciclo Básico', 'Daniel Ferreyra', NULL, NULL),
 (5, 1, 5, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller rotativo de Ciclo Básico', 'Patricia Molina', NULL, NULL),
 (6, 1, 6, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller rotativo de Ciclo Básico', 'Hernán Godoy', NULL, NULL),
 (7, 1, 7, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller rotativo de Ciclo Básico', 'Laura Ibáñez', NULL, NULL),
 (8, 2, 1, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller rotativo de Ciclo Básico', 'Graciela Benítez', NULL, NULL),
 (9, 2, 2, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller rotativo de Ciclo Básico', 'Marcelo Ríos', NULL, NULL),
 (10, 2, 3, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller rotativo de Ciclo Básico', 'Silvia Acosta', NULL, NULL),
 (11, 2, 4, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller rotativo de Ciclo Básico', 'Daniel Ferreyra', NULL, NULL),
 (12, 2, 5, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller rotativo de Ciclo Básico', 'Patricia Molina', NULL, NULL),
 (13, 2, 6, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller rotativo de Ciclo Básico', 'Hernán Godoy', NULL, NULL),
 (14, 2, 7, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller rotativo de Ciclo Básico', 'Laura Ibáñez', NULL, NULL),
 (15, 3, 1, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller rotativo de Ciclo Básico', 'Graciela Benítez', NULL, NULL),
 (16, 3, 2, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller rotativo de Ciclo Básico', 'Marcelo Ríos', NULL, NULL),
 (17, 3, 3, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller rotativo de Ciclo Básico', 'Silvia Acosta', NULL, NULL),
 (18, 3, 4, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller rotativo de Ciclo Básico', 'Daniel Ferreyra', NULL, NULL),
 (19, 3, 5, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller rotativo de Ciclo Básico', 'Patricia Molina', NULL, NULL),
 (20, 3, 6, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller rotativo de Ciclo Básico', 'Hernán Godoy', NULL, NULL),
 (21, 3, 7, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller rotativo de Ciclo Básico', 'Laura Ibáñez', NULL, NULL),
 (22, 4, 1, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Programación', 'Graciela Benítez', 1, 7),
 (23, 4, 2, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller de Electromecánica', 'Marcelo Ríos', 4, NULL),
 (24, 4, 3, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Informática', 'Silvia Acosta', 2, NULL),
 (25, 4, 4, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller de Alimentos', 'Daniel Ferreyra', 3, NULL),
 (26, 4, 5, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Maestro Mayor de Obras', 'Patricia Molina', 5, NULL),
 (27, 4, 6, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller de Programación', 'Hernán Godoy', 1, NULL),
 (28, 4, 7, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Electromecánica', 'Laura Ibáñez', 4, NULL),
 (29, 5, 1, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Programación', 'Graciela Benítez', 1, NULL),
 (30, 5, 2, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller de Electromecánica', 'Marcelo Ríos', 4, NULL),
 (31, 5, 3, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Informática', 'Silvia Acosta', 2, NULL),
 (32, 5, 4, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller de Alimentos', 'Daniel Ferreyra', 3, NULL),
 (33, 5, 5, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Maestro Mayor de Obras', 'Patricia Molina', 5, NULL),
 (34, 5, 6, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller de Programación', 'Hernán Godoy', 1, NULL),
 (35, 5, 7, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Electromecánica', 'Laura Ibáñez', 4, NULL),
 (36, 6, 1, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Programación', 'Graciela Benítez', 1, NULL),
 (37, 6, 2, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller de Electromecánica', 'Marcelo Ríos', 4, NULL),
 (38, 6, 3, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Informática', 'Silvia Acosta', 2, NULL),
 (39, 6, 4, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller de Alimentos', 'Daniel Ferreyra', 3, NULL),
 (40, 6, 5, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Maestro Mayor de Obras', 'Patricia Molina', 5, NULL),
 (41, 6, 6, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller de Programación', 'Hernán Godoy', 1, NULL),
 (42, 6, 7, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Electromecánica', 'Laura Ibáñez', 4, NULL),
 (43, 7, 1, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Programación', 'Graciela Benítez', 1, NULL),
 (44, 7, 2, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller de Electromecánica', 'Marcelo Ríos', 4, NULL),
 (45, 7, 3, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Informática', 'Silvia Acosta', 2, NULL),
 (46, 7, 4, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller de Alimentos', 'Daniel Ferreyra', 3, NULL),
 (47, 7, 5, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Maestro Mayor de Obras', 'Patricia Molina', 5, NULL),
 (48, 7, 6, 'tarde', '13:00:00', '17:40:00', 'Lunes y miércoles, 8:00 a 11:00', 'Taller de Programación', 'Hernán Godoy', 1, NULL),
 (49, 7, 7, 'manana', '07:30:00', '12:10:00', 'Martes y jueves, 13:30 a 16:30', 'Taller de Electromecánica', 'Laura Ibáñez', 4, NULL);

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

-- ---------- Horario semanal (ejemplo: 4º1) ----------
INSERT INTO horario_bloque (curso_id, dia, inicio, fin, materia, tipo) VALUES
 (22, 1, '07:30:00', '09:30:00', 'Programación I', 'clase'),
 (22, 1, '09:40:00', '11:00:00', 'Matemática', 'clase'),
 (22, 1, '11:10:00', '12:10:00', 'Lengua y Literatura', 'clase'),
 (22, 2, '07:30:00', '09:30:00', 'Base de Datos', 'clase'),
 (22, 2, '09:40:00', '11:00:00', 'Física', 'clase'),
 (22, 2, '11:10:00', '12:10:00', 'Inglés', 'clase'),
 (22, 2, '13:30:00', '16:30:00', 'Taller de Programación', 'taller'),
 (22, 3, '07:30:00', '09:30:00', 'Sistemas Digitales', 'clase'),
 (22, 3, '09:40:00', '11:00:00', 'Matemática', 'clase'),
 (22, 3, '11:10:00', '12:10:00', 'Historia', 'clase'),
 (22, 4, '07:30:00', '09:30:00', 'Programación I', 'clase'),
 (22, 4, '09:40:00', '11:00:00', 'Química', 'clase'),
 (22, 4, '11:10:00', '12:10:00', 'Educación Física', 'clase'),
 (22, 4, '13:30:00', '16:30:00', 'Laboratorio de Hardware', 'taller'),
 (22, 5, '07:30:00', '09:30:00', 'Redes', 'clase'),
 (22, 5, '09:40:00', '11:00:00', 'Geografía', 'clase'),
 (22, 5, '11:10:00', '12:10:00', 'Ciudadanía', 'clase');

-- ---------- Alumnos (contraseña = DNI) ----------
INSERT INTO alumno (legajo, dni, nombre, apellido, email, curso_id, password_hash, debe_cambiar_pass, activo, ultimo_ingreso) VALUES
 ('A-0001', '47111222', 'Martina', 'Gómez',    NULL,                 1, '$2y$10$fIicsY.FIElJg/fjmMGuZuyQHnUDsWOVhJs5PteF/nZsBCbYKr.x2', 1, 1, NULL),
 ('A-0002', '47333444', 'Thiago',  'Fernández','thiago@mail.test',   8, '$2y$10$M24mfItiiVF64fRSja7hhOSBZzDfgNjMQmTm68Jrr9kUzMx5zFHri', 1, 1, NULL),
 ('A-0003', '46555666', 'Valentina','López',   NULL,                22, '$2y$10$KTJ5ejXp/JS7EOAYO.Ph5OMLe3DigpZJ7teXpS9tR2c3DcTLwqsl.', 1, 1, NULL),
 ('A-0004', '46777888', 'Bautista','Rodríguez',NULL,                23, '$2y$10$PsjSoI7.QHcJbenKmLjQjuHMGAihaz8Mdb9A4oYMu8rsShG9RSSvu', 1, 0, NULL),
 ('A-0005', '45999000', 'Lucía',   'Martínez', 'lucia@mail.test',   43, '$2y$10$BMBbpyIYxmwwuIp1i5LftuKhMV8QCh8UZBh2e7GBbDb8xJM3fRfVu', 0, 1, '2026-12-10 18:30:00');

-- ---------- Categorías ----------
INSERT INTO categoria (id, nombre, slug) VALUES
 (1, 'Escuela',           'escuela'),
 (2, 'Anuncios',          'anuncios'),
 (3, 'Proyectos',         'proyectos'),
 (4, 'Egresados',         'egresados'),
 (5, 'Salidas y torneos', 'salidas-y-torneos');

-- ---------- Galería ----------
INSERT INTO album (id, titulo, slug, fecha, categoria, publicado) VALUES
 (1, 'Muestra anual 2026', 'muestra-anual-2026', '2026-11-14', 'Talleres', 1),
 (2, 'Acto de egresados 2026', 'egresados-2026', '2026-12-12', 'Actos', 1),
 (3, 'Visita a planta (borrador)', 'visita-planta-2026', '2026-10-03', 'Salidas', 0),
 (4, 'Viaje de estudios a Córdoba', 'viaje-estudios-cordoba-2026', '2026-09-20', 'Salidas', 1),
 (5, 'Laboratorio de Alimentos: elaboración de dulces', 'laboratorio-alimentos-dulces', '2026-08-27', 'Laboratorios', 1),
 (6, 'Taller de Electromecánica: tornería', 'taller-electromecanica-torneria', '2026-07-15', 'Talleres', 1),
 (7, 'Acto del 9 de Julio', 'acto-9-de-julio-2026', '2026-07-09', 'Actos', 1),
 (8, 'Olimpíada de programación en La Plata', 'olimpiada-programacion-la-plata', '2026-10-18', 'Salidas', 1),
 (9, 'Laboratorio de química: primeras prácticas', 'laboratorio-quimica-primeras-practicas', '2026-05-12', 'Laboratorios', 1);

INSERT INTO media (album_id, tipo, url, alt, orden) VALUES
 (1, 'foto', '/uploads/galeria/muestra-01.jpg', 'Stand de Programación en la muestra', 1),
 (1, 'foto', '/uploads/galeria/muestra-02.jpg', 'Maqueta de Maestro Mayor de Obras', 2),
 (1, 'video', 'https://www.youtube.com/watch?v=XXXXXXXXXXX', 'Recorrido por la muestra', 3),
 (2, 'foto', '/uploads/galeria/egresados-01.jpg', 'Egresados con sus diplomas', 1),
 (2, 'foto', '/uploads/galeria/egresados-02.jpg', 'Bandera de ceremonias', 2),
 (3, 'foto', '/uploads/galeria/planta-01.jpg', 'Alumnos de Alimentos en la planta', 1),
 (4, 'foto', '/uploads/galeria/cordoba-01.jpg', 'Grupo de 6º en las sierras', 1),
 (4, 'foto', '/uploads/galeria/cordoba-02.jpg', 'Visita al observatorio', 2),
 (4, 'foto', '/uploads/galeria/cordoba-03.jpg', 'Fogón en el camping', 3),
 (4, 'video', 'https://www.youtube.com/watch?v=YYYYYYYYYYY', 'Resumen del viaje', 4),
 (5, 'foto', '/uploads/galeria/dulces-01.jpg', 'Alumnas preparando dulce de leche', 1),
 (5, 'foto', '/uploads/galeria/dulces-02.jpg', 'Frascos etiquetados', 2),
 (6, 'foto', '/uploads/galeria/torneria-01.jpg', 'Alumno trabajando en el torno', 1),
 (6, 'foto', '/uploads/galeria/torneria-02.jpg', 'Piezas terminadas', 2),
 (6, 'foto', '/uploads/galeria/torneria-03.jpg', 'Profesor explicando medidas', 3),
 (7, 'foto', '/uploads/galeria/9julio-01.jpg', 'Abanderados en el acto', 1),
 (7, 'foto', '/uploads/galeria/9julio-02.jpg', 'Número de folclore de 2º año', 2),
 (8, 'foto', '/uploads/galeria/olimpiada-01.jpg', 'Equipo de 6º en la olimpíada', 1),
 (8, 'foto', '/uploads/galeria/olimpiada-02.jpg', 'Entrega de medallas', 2),
 (9, 'foto', '/uploads/galeria/quimica-01.jpg', 'Prácticas con tubos de ensayo', 1),
 (9, 'foto', '/uploads/galeria/quimica-02.jpg', 'Alumnos con guardapolvo y antiparras', 2);

-- ---------- Noticias ----------
INSERT INTO noticia (titulo, slug, bajada, cuerpo, portada, categoria_id, importante, estado, publicada_en, autor_id, album_id) VALUES
 ('Abren las inscripciones a 1º año 2027', 'inscripciones-primer-anio-2027',
  'Del 1 al 28 de febrero, online y en la escuela.',
  '<p>Las familias pueden completar la preinscripción desde la web.</p>', '/uploads/noticias/inscripciones.jpg',
  2, 1, 'publicada', '2026-12-15 09:00:00', 1, NULL),
 ('Así fue la muestra anual', 'asi-fue-la-muestra-anual',
  'Más de 40 proyectos de las cinco especialidades.',
  '<p>Recorrimos los stands de cada taller.</p>', '/uploads/noticias/muestra.jpg',
  1, 0, 'publicada', '2026-11-16 12:00:00', 2, 1),
 ('Egresó la promoción 2026', 'egreso-promocion-2026',
  'Acto de colación en el SUM.',
  '<p>Felicitaciones a todos los egresados.</p>', '/uploads/noticias/egresados.jpg',
  1, 0, 'publicada', '2026-12-13 10:00:00', 2, 2),
 ('Olimpíada de programación: quedamos terceros', 'olimpiada-programacion-2026',
  'El equipo de 6º viajó a La Plata.',
  '<p>Resultados y fotos del certamen.</p>', NULL,
  5, 0, 'publicada', '2026-10-20 15:00:00', 1, NULL),
 ('Cronograma de mesas de diciembre (borrador)', 'mesas-diciembre-2026',
  NULL, '<p>Pendiente de confirmar con secretaría.</p>', NULL,
  2, 0, 'borrador', NULL, 2, NULL);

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
  '2027-03-02 00:00:00', NULL, 1, NULL, NULL, 1),
 ('Inscripción a mesas de febrero', 'inscripcion-mesas-febrero-2027', 'Anotate a las mesas de examen de previas en preceptoría o por el campus.',
  '2027-02-01 00:00:00', '2027-02-12 23:59:00', 1, 'Preceptoría', NULL, 1),
 ('Mesas de examen de febrero', 'mesas-examen-febrero-2027', 'Mesas de previas y regulares. Traer DNI y libreta.',
  '2027-02-22 00:00:00', '2027-02-26 23:59:00', 1, 'Edificio principal', NULL, 1),
 ('Feriado de Carnaval', 'feriado-carnaval-2027', 'No hay clases.',
  '2027-02-08 00:00:00', '2027-02-09 23:59:00', 1, NULL, NULL, 2),
 ('Reunión de familias de 1º año', 'reunion-familias-primero-2027', 'Presentación del Ciclo Básico, preceptores y normas de convivencia.',
  '2027-03-05 18:00:00', '2027-03-05 19:30:00', 0, 'SUM', NULL, 2),
 ('Cierre del primer trimestre', 'cierre-primer-trimestre-2027', 'Último día para cargar notas del trimestre.',
  '2027-05-28 00:00:00', NULL, 1, NULL, NULL, 1);

-- Público ("Lo que viene" filtra por alumnos / familias) y etiqueta de cada evento
UPDATE evento SET publico = 'familias' WHERE slug IN ('charla-especialidades-2027', 'reunion-familias-primero-2027');
UPDATE evento SET publico = 'alumnos', etiqueta = 'Mesas' WHERE slug IN ('inscripcion-mesas-febrero-2027', 'mesas-examen-febrero-2027');
UPDATE evento SET etiqueta = 'Feriado' WHERE slug IN ('feriado-carnaval-2027', 'receso-verano-2027');
UPDATE evento SET publico = 'alumnos', etiqueta = 'Trimestre' WHERE slug = 'cierre-primer-trimestre-2027';
UPDATE evento SET etiqueta = 'Inscripciones' WHERE slug = 'apertura-inscripciones-2027';
UPDATE evento SET etiqueta = 'Institucional' WHERE slug IN ('muestra-anual-2026', 'acto-egresados-2026', 'inicio-clases-2027');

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

INSERT INTO tramite (id, titulo, slug, publico, pasos, requisitos, donde_ir, destacado) VALUES
 (5, 'Justificar una inasistencia', 'justificar-inasistencia', 'familias',
  '<ol><li>Descargá el formulario de justificación.</li><li>Completalo y adjuntá el certificado si es por salud.</li><li>Entregalo en preceptoría dentro de las 48 h.</li></ol>',
  '<ul><li>Certificado médico (si corresponde)</li></ul>', 'Preceptoría del turno', 1),
 (6, 'Anotarse a mesas de examen', 'anotarse-mesas', 'alumnos',
  '<ol><li>Revisá qué materias tenés previas.</li><li>Anotate en preceptoría o desde el campus.</li><li>Presentate el día de la mesa con DNI.</li></ol>',
  '<ul><li>DNI</li><li>Libreta</li></ul>', 'Preceptoría', 1);

-- Datos de la pantalla Trámite (rótulo, quién, plazo, por dónde, orden)
UPDATE tramite SET etiqueta = 'Constancias', bajada = 'Para presentar en otra institución, en ANSES o en el trabajo.',
  quien = 'El alumno o un adulto responsable', plazo = 'Se entrega en 48 h hábiles', como = 'Presencial en secretaría', orden = 1 WHERE id = 1;
UPDATE tramite SET etiqueta = 'Pases', bajada = 'Si el alumno se cambia a otra escuela.',
  quien = 'Un adulto responsable', plazo = 'Hasta 10 días hábiles', como = 'Presencial en dirección', orden = 2 WHERE id = 2;
UPDATE tramite SET etiqueta = 'Salidas', bajada = 'Autorización para salidas educativas y viajes.',
  quien = 'Un adulto responsable', plazo = 'Hasta 3 días antes de la salida', como = 'En papel, al preceptor', orden = 3 WHERE id = 3;
UPDATE tramite SET etiqueta = 'Campus', bajada = 'Si no podés entrar al campus.',
  quien = 'El alumno', plazo = 'En el momento', como = 'Presencial en secretaría', orden = 4 WHERE id = 4;
UPDATE tramite SET etiqueta = 'Asistencia', bajada = 'Cuando el alumno faltó a clase.',
  quien = 'Un adulto responsable', plazo = 'Dentro de las 48 h', como = 'En papel, en preceptoría', orden = 5 WHERE id = 5;
UPDATE tramite SET etiqueta = 'Mesas', bajada = 'Para rendir materias previas o pendientes.',
  quien = 'El alumno', plazo = 'Hasta la fecha de cierre de inscripción', como = 'Preceptoría o campus',
  enlace = '/campus', orden = 6 WHERE id = 6;

INSERT INTO tramite_archivo (tramite_id, archivo_id) VALUES (1, 10), (2, 9), (3, 11), (3, 12), (5, 13);

-- ---------- FAQ ----------
INSERT INTO faq_tema (clave, nombre, orden) VALUES
 ('inscripciones', 'Inscripciones', 1), ('cursada', 'Cursada', 2), ('tramites', 'Trámites', 3), ('familias', 'Familias', 4),
 ('alumnos', 'Alumnos', 5), ('especialidades', 'Especialidades', 6), ('practicas', 'Prácticas', 7);

INSERT INTO faq (pregunta, respuesta, categoria, orden) VALUES
 ('¿Cuándo son las inscripciones a 1º año?', 'En febrero. Las fechas exactas están en la página de Inscripciones.', 'inscripciones', 1),
 ('¿Hay vacantes para pases?', 'Depende del año. Las vacantes vigentes se muestran en la página de Pases.', 'inscripciones', 2),
 ('¿Cómo entro al campus?', 'Con tu legajo. La primera vez, la contraseña es tu DNI y te pide cambiarla.', 'alumnos', 1),
 ('Me olvidé la contraseña', 'Pedí el reset en secretaría: vuelve a ser tu DNI.', 'alumnos', 2),
 ('¿En qué año se elige la especialidad?', 'Al terminar 3º, para cursar 4º.', 'especialidades', 1),
 ('¿Cómo me comunico con el preceptor?', 'Por el cuaderno de comunicaciones o en preceptoría, en el horario del turno.', 'familias', 1),
 ('¿Quién puede retirar al alumno antes de hora?', 'Solo los adultos autorizados en la ficha, con DNI y el formulario de retiro anticipado.', 'familias', 2),
 ('¿Qué es el contraturno?', 'Son las horas de taller o educación física en el turno opuesto. Cada curso tiene sus días.', 'cursada', 1),
 ('¿Cuántas faltas puedo tener?', 'El régimen de asistencia fija el máximo por año. Consultá tu situación en preceptoría.', 'cursada', 2),
 ('¿Cuánto tarda una constancia?', 'Se entrega en 48 h hábiles desde el pedido en secretaría.', 'tramites', 1),
 ('¿Puedo hacer los trámites online?', 'Algunos sí: los formularios se descargan de la web. La entrega es presencial.', 'tramites', 2);

-- ---------- Páginas y zonas editables (claves tentativas) ----------
INSERT INTO pagina (id, slug, titulo, estado, editado_por, editado_en, publicado_en) VALUES
 (1, 'institucional',  'Institucional',  'cambios_sin_publicar', 2, '2026-12-18 11:00:00', '2026-12-01 10:00:00'),
 (2, 'ciclo-basico',   'Ciclo Básico',   'publicada', 1, '2026-12-01 10:00:00', '2026-12-01 10:00:00'),
 (3, 'pases',          'Pases',          'publicada', 1, '2026-12-01 10:00:00', '2026-12-01 10:00:00'),
 (4, 'inscripciones',  'Inscripciones',  'publicada', 1, '2026-12-01 10:00:00', '2026-12-01 10:00:00'),
 (5, 'alumnos',        'Alumnos',        'publicada', 1, '2026-12-20 10:00:00', '2026-12-20 10:00:00'),
 (6, 'familias',       'Familias',       'publicada', 1, '2026-12-20 10:00:00', '2026-12-20 10:00:00'),
 (7, 'contacto',       'Contacto',       'publicada', 1, '2026-12-20 10:00:00', '2026-12-20 10:00:00');

INSERT INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden) VALUES
 -- Institucional (7). "historia" tiene un cambio sin publicar.
 (1, 'titular',   'texto', '"Una escuela técnica en Maquinista Savio desde 1960."', '"Una escuela técnica en Maquinista Savio desde 1960."', 0),
 (1, 'portada',   'imagen', '{"url":"/img/institucional/fachada.jpg","alt":"Fachada de la escuela"}',
                            '{"url":"/img/institucional/fachada.jpg","alt":"Fachada de la escuela"}', 1),
 (1, 'historia',  'lista',  '[{"anio":1960,"texto":"Se funda la escuela."},{"anio":1995,"texto":"Pasa a ser EEST Nº 3."},{"anio":2026,"texto":"Estrenamos web."}]',
                            '[{"anio":1960,"texto":"Se funda la escuela."},{"anio":1995,"texto":"Pasa a ser EEST Nº 3."}]', 2),
 (1, 'proyecto',  'texto_formato', '"<p>Formamos técnicos con compromiso comunitario.</p>"',
                                   '"<p>Formamos técnicos con compromiso comunitario.</p>"', 3),
 (1, 'talleres',  'lista',  '[{"foto":"/img/talleres/electro.jpg","nombre":"Taller de Electromecánica"},{"foto":"/img/talleres/lab.jpg","nombre":"Laboratorio de Alimentos"}]',
                            '[{"foto":"/img/talleres/electro.jpg","nombre":"Taller de Electromecánica"},{"foto":"/img/talleres/lab.jpg","nombre":"Laboratorio de Alimentos"}]', 4),
 (1, 'equipo',    'lista',  '[{"cargo":"Directora","nombre":"Nombre de prueba","perfil":"Docente desde 1998.","foto":"/img/equipo/directora.jpg"},{"cargo":"Vicedirector","nombre":"Nombre de prueba","perfil":"","foto":""},{"cargo":"Secretaria","nombre":"Nombre de prueba","perfil":"A cargo de trámites e inscripciones.","foto":"/img/equipo/secretaria.jpg"}]',
                            '[{"cargo":"Directora","nombre":"Nombre de prueba","perfil":"Docente desde 1998.","foto":"/img/equipo/directora.jpg"},{"cargo":"Vicedirector","nombre":"Nombre de prueba","perfil":"","foto":""},{"cargo":"Secretaria","nombre":"Nombre de prueba","perfil":"A cargo de trámites e inscripciones.","foto":"/img/equipo/secretaria.jpg"}]', 5),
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
                           '"La inscripción no garantiza la vacante hasta que la escuela la confirme."', 4),
 -- Alumnos y Familias
 (5, 'intro', 'texto_formato', '"<p>Horarios, mesas, trámites y el campus: todo lo que necesitás para tu cursada.</p>"',
                     '"<p>Horarios, mesas, trámites y el campus: todo lo que necesitás para tu cursada.</p>"', 1),
 (6, 'intro', 'texto_formato', '"<p>Lo que las familias necesitan saber: con quién hablar, cómo justificar faltas y qué autorizaciones firmar.</p>"',
                     '"<p>Lo que las familias necesitan saber: con quién hablar, cómo justificar faltas y qué autorizaciones firmar.</p>"', 1),
 (6, 'imagen', 'imagen', '{"url": "/img/familias.jpg", "alt": "Familias en la entrada de la escuela"}',
                     '{"url": "/img/familias.jpg", "alt": "Familias en la entrada de la escuela"}', 2),
 (6, 'areas', 'lista', '[{"titulo": "Preceptoría", "texto": "Asistencia, retiros y comunicaciones del día a día.", "telefono": "(0348) 000-0001", "horario": "Lunes a viernes, 7:15 a 18"}, {"titulo": "Secretaría", "texto": "Constancias, pases, inscripciones y documentación.", "telefono": "(0348) 000-0002", "horario": "Lunes a viernes, 8 a 12 y 13 a 17"}, {"titulo": "Dirección", "texto": "Reuniones con el equipo directivo, con turno previo.", "telefono": "(0348) 000-0003", "horario": "Lunes a viernes, 9 a 12"}, {"titulo": "Equipo de Orientación Escolar", "texto": "Acompañamiento a alumnos y familias.", "telefono": "(0348) 000-0004", "horario": "Martes y jueves, 9 a 15"}]',
                     '[{"titulo": "Preceptoría", "texto": "Asistencia, retiros y comunicaciones del día a día.", "telefono": "(0348) 000-0001", "horario": "Lunes a viernes, 7:15 a 18"}, {"titulo": "Secretaría", "texto": "Constancias, pases, inscripciones y documentación.", "telefono": "(0348) 000-0002", "horario": "Lunes a viernes, 8 a 12 y 13 a 17"}, {"titulo": "Dirección", "texto": "Reuniones con el equipo directivo, con turno previo.", "telefono": "(0348) 000-0003", "horario": "Lunes a viernes, 9 a 12"}, {"titulo": "Equipo de Orientación Escolar", "texto": "Acompañamiento a alumnos y familias.", "telefono": "(0348) 000-0004", "horario": "Martes y jueves, 9 a 15"}]', 3),
 (6, 'cooperadora', 'texto_formato', '"<p>La cooperadora ayuda a mantener talleres y equipamiento. Podés asociarte en secretaría; la cuota es voluntaria.</p>"',
                     '"<p>La cooperadora ayuda a mantener talleres y equipamiento. Podés asociarte en secretaría; la cuota es voluntaria.</p>"', 4),
 -- Contacto
 (7, 'intro', 'texto_formato', '"<p>Escribinos o acercate a la escuela. Te respondemos en horario de atención.</p>"',
                    '"<p>Escribinos o acercate a la escuela. Te respondemos en horario de atención.</p>"', 1),
 (7, 'mapa', 'texto', '"https://www.google.com/maps?q=Maquinista+Savio,+Escobar,+Buenos+Aires&output=embed"',
                    '"https://www.google.com/maps?q=Maquinista+Savio,+Escobar,+Buenos+Aires&output=embed"', 2),
 (7, 'llegar', 'lista', '[{"etiqueta": "Colectivo", "titulo": "Líneas 194 y 503", "texto": "Bajás en la parada de la plaza y caminás dos cuadras."}, {"etiqueta": "Tren", "titulo": "Estación Maquinista Savio", "texto": "Línea Belgrano Norte. La escuela queda a 5 cuadras de la estación."}, {"etiqueta": "Atención", "titulo": "Lunes a viernes, 8 a 12 y 13 a 17", "texto": "Secretaría y preceptoría atienden en ese horario."}]',
                    '[{"etiqueta": "Colectivo", "titulo": "Líneas 194 y 503", "texto": "Bajás en la parada de la plaza y caminás dos cuadras."}, {"etiqueta": "Tren", "titulo": "Estación Maquinista Savio", "texto": "Línea Belgrano Norte. La escuela queda a 5 cuadras de la estación."}, {"etiqueta": "Atención", "titulo": "Lunes a viernes, 8 a 12 y 13 a 17", "texto": "Secretaría y preceptoría atienden en ese horario."}]', 3);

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
INSERT INTO sugerencia (tipo, texto, email, url_origen, estado, creada_en) VALUES
 ('sugerencia', 'Estaría bueno ver el menú del comedor en la web.', NULL, '/', 'nueva', '2026-12-17 13:20:00'),
 ('error', 'El PDF de horarios de 4º 1ª no abre en el celular.', NULL, '/alumnos/horarios', 'leida', '2026-12-14 21:05:00'),
 ('sugerencia', 'Agregar fotos de los talleres.', NULL, '/institucional', 'resuelta', '2026-11-30 09:10:00'),
 ('sugerencia', 'Podrían publicar el cronograma de mesas con más anticipación.', 'familia3@mail.test', '/alumnos', 'nueva', '2026-12-19 08:00:00');

INSERT INTO suscripcion (email, noticias, eventos, confirmada, token) VALUES
 ('familia1@mail.test', 1, 1, 1, SHA2('seed-token-1', 256)),
 ('familia2@mail.test', 1, 0, 1, SHA2('seed-token-2', 256)),
 ('pendiente@mail.test', 0, 1, 0, SHA2('seed-token-3', 256));

INSERT INTO mensaje_contacto (nombre, empresa, email, asunto, mensaje, destino, leido, respondido_en, creado_en) VALUES
 ('Roberto Gil', NULL, 'roberto@mail.test', 'Inscripciones', '¿Hay lugar en 2º año para marzo? Nos mudamos a Savio en febrero.', 'secretaria', 0, NULL, '2026-12-18 19:40:00'),
 ('Paula Vera', NULL, 'paula@mail.test', 'Certificados y trámites', '¿Atienden en enero? Necesito una constancia de alumno regular.', 'secretaria', 1, NULL, '2026-12-10 11:00:00'),
 ('Marcelo Ríos', NULL, 'marcelo@mail.test', 'Alumnos y cursada', 'Mi hijo va a faltar el jueves por un turno médico. ¿El certificado lo lleva cuando vuelve?', 'preceptoria', 1, '2026-12-12 09:15:00', '2026-12-11 21:05:00'),
 ('Lucía Benítez', 'Talleres Benítez', 'lucia@benitez.test', 'Empresas: recibir una visita', 'Hola, somos Talleres Benítez de Maquinista Savio y nos dedicamos a la reparación de motores.\n\nQueremos recibir una visita para estudiantes de Electromecánica. Nos queda bien un martes a la mañana.\n\nPueden escribirle a Lucía Benítez a lucia@benitez.test.', 'direccion', 0, NULL, '2026-12-20 10:30:00');

-- ---------- Configuración ----------
INSERT INTO config (clave, valor) VALUES
 ('mesas_revisar_por_hora', '50'),
 ('sitio_nombre',     'EEST Nº 3 "Eva Perón"'),
 ('contacto_email',   'contacto@eest3.test'),
 ('contacto_telefono','(0348) 000-0000'),
 ('direccion',        'Maquinista Savio, Escobar, Buenos Aires'),
 ('horario_atencion', 'Lunes a viernes de 8 a 12 y de 13 a 17'),
 ('home_video_url',   '/video/home.mp4'),
 ('home_video_poster', NULL),
 ('mapa_url',         NULL),
 ('instagram_url',    NULL),
 ('facebook_url',     NULL),
 ('youtube_url',      NULL),
 ('reinscripcion_hasta_anio', '6'),
 ('reinscripcion_segunda_opcion', '1'),
 ('reinscripcion_firma_adulto', '0'),
 ('reinscripcion_papeles', NULL),
 ('inscripcion_papeles', NULL),
 ('pase_hasta_anio', '7');

-- ---------- Páginas nuevas (mismo contenido que sus migraciones) ----------
-- 005 · Perfil del egresado
INSERT IGNORE INTO pagina (slug, titulo, estado, publicado_en) VALUES ('perfil-egresado', 'Perfil del egresado', 'publicada', NOW());

INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'intro', 'texto_formato', '"<p>Qué sabés hacer cuando terminás 7º y dónde podés trabajar. Cambia según la especialidad que elijas.</p>"', '"<p>Qué sabés hacer cuando terminás 7º y dónde podés trabajar. Cambia según la especialidad que elijas.</p>"', 1 FROM pagina WHERE slug = 'perfil-egresado';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'salidas', 'lista', '[{"titulo": "Secundaria y título técnico", "texto": "Terminás la secundaria y además salís con un título técnico. Con eso podés trabajar de lo tuyo o seguir estudiando.", "enlace_texto": "", "enlace": ""}, {"titulo": "Experiencia real", "texto": "En 7º hacés al menos 200 horas de prácticas.", "enlace_texto": "Cómo son las prácticas", "enlace": "/practicas"}, {"titulo": "Trabajo por tu cuenta", "texto": "Todas las especialidades te preparan también para armar tu propio emprendimiento.", "enlace_texto": "", "enlace": ""}]', '[{"titulo": "Secundaria y título técnico", "texto": "Terminás la secundaria y además salís con un título técnico. Con eso podés trabajar de lo tuyo o seguir estudiando.", "enlace_texto": "", "enlace": ""}, {"titulo": "Experiencia real", "texto": "En 7º hacés al menos 200 horas de prácticas.", "enlace_texto": "Cómo son las prácticas", "enlace": "/practicas"}, {"titulo": "Trabajo por tu cuenta", "texto": "Todas las especialidades te preparan también para armar tu propio emprendimiento.", "enlace_texto": "", "enlace": ""}]', 2 FROM pagina WHERE slug = 'perfil-egresado';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'egresados', 'lista', '[{"foto": "", "nombre": "[Nombre y apellido]", "especialidad": "[Especialidad]", "anio": "[AAAA]", "texto": "[Qué hace hoy y dónde, contado en una o dos líneas.]"}, {"foto": "", "nombre": "[Nombre y apellido]", "especialidad": "[Especialidad]", "anio": "[AAAA]", "texto": "[Qué hace hoy y dónde, contado en una o dos líneas.]"}, {"foto": "", "nombre": "[Nombre y apellido]", "especialidad": "[Especialidad]", "anio": "[AAAA]", "texto": "[Qué hace hoy y dónde, contado en una o dos líneas.]"}]', '[{"foto": "", "nombre": "[Nombre y apellido]", "especialidad": "[Especialidad]", "anio": "[AAAA]", "texto": "[Qué hace hoy y dónde, contado en una o dos líneas.]"}, {"foto": "", "nombre": "[Nombre y apellido]", "especialidad": "[Especialidad]", "anio": "[AAAA]", "texto": "[Qué hace hoy y dónde, contado en una o dos líneas.]"}, {"foto": "", "nombre": "[Nombre y apellido]", "especialidad": "[Especialidad]", "anio": "[AAAA]", "texto": "[Qué hace hoy y dónde, contado en una o dos líneas.]"}]', 3 FROM pagina WHERE slug = 'perfil-egresado';

-- Prácticas profesionalizantes (006)
INSERT IGNORE INTO pagina (slug, titulo, estado, publicado_en) VALUES ('practicas', 'Prácticas profesionalizantes', 'publicada', NOW());
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'intro', 'texto_formato', '"<p>En 7º ponés a prueba lo que aprendiste con un trabajo o un proyecto de verdad. Son obligatorias: sin las prácticas no te dan el título.</p>"', '"<p>En 7º ponés a prueba lo que aprendiste con un trabajo o un proyecto de verdad. Son obligatorias: sin las prácticas no te dan el título.</p>"', 1 FROM pagina WHERE slug = 'practicas';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'horario', 'texto', '"[Días y horarios en nuestra escuela.]"', '"[Días y horarios en nuestra escuela.]"', 2 FROM pagina WHERE slug = 'practicas';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'lugares', 'lista', '[{"titulo": "En un lugar de trabajo", "frase": "Salís de la escuela y te sumás a la rutina de una empresa, un organismo o una organización.", "texto": "[Empresas e instituciones con las que trabaja la escuela.]"}, {"titulo": "En la escuela", "frase": "Investigás, fabricás algo o prestás un servicio desde nuestros talleres y laboratorios.", "texto": "[Ejemplo de un proyecto hecho en la escuela.]"}, {"titulo": "Para la comunidad", "frase": "Resolvés un problema concreto de una institución o del barrio.", "texto": "[Ejemplo: para quién fue y qué se hizo.]"}]', '[{"titulo": "En un lugar de trabajo", "frase": "Salís de la escuela y te sumás a la rutina de una empresa, un organismo o una organización.", "texto": "[Empresas e instituciones con las que trabaja la escuela.]"}, {"titulo": "En la escuela", "frase": "Investigás, fabricás algo o prestás un servicio desde nuestros talleres y laboratorios.", "texto": "[Ejemplo de un proyecto hecho en la escuela.]"}, {"titulo": "Para la comunidad", "frase": "Resolvés un problema concreto de una institución o del barrio.", "texto": "[Ejemplo: para quién fue y qué se hizo.]"}]', 3 FROM pagina WHERE slug = 'practicas';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'reglas', 'lista', '[{"titulo": "Desde los 16 años", "texto": "Si tenés menos de 18, un adulto responsable lo autoriza por escrito."}, {"titulo": "Con un docente a cargo", "texto": "Planifica la práctica, te sigue y la evalúa."}, {"titulo": "Con seguro", "texto": "Estás cubierto mientras hacés la práctica."}, {"titulo": "No es un empleo", "texto": "Es parte de la cursada: tu vínculo es con la escuela y no se cobra sueldo."}]', '[{"titulo": "Desde los 16 años", "texto": "Si tenés menos de 18, un adulto responsable lo autoriza por escrito."}, {"titulo": "Con un docente a cargo", "texto": "Planifica la práctica, te sigue y la evalúa."}, {"titulo": "Con seguro", "texto": "Estás cubierto mientras hacés la práctica."}, {"titulo": "No es un empleo", "texto": "Es parte de la cursada: tu vínculo es con la escuela y no se cobra sueldo."}]', 4 FROM pagina WHERE slug = 'practicas';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'referente', 'texto', '"[referente de prácticas]"', '"[referente de prácticas]"', 5 FROM pagina WHERE slug = 'practicas';
INSERT INTO faq (pregunta, respuesta, categoria, orden)
  SELECT n.pregunta, n.respuesta, 'practicas', n.orden FROM (SELECT '¿Quién me asigna el lugar?' AS pregunta, '[Cómo se reparten los lugares y cuándo se avisa.]' AS respuesta, 1 AS orden UNION ALL SELECT '¿Puedo proponer una empresa?' AS pregunta, '[Si se puede y con quién hay que hablarlo.]' AS respuesta, 2 AS orden UNION ALL SELECT 'Ya trabajo, ¿me lo cuentan?' AS pregunta, '[Respuesta de la escuela.]' AS respuesta, 3 AS orden UNION ALL SELECT '¿Y si no llego a las 200 horas?' AS pregunta, '[Cómo y cuándo se completan.]' AS respuesta, 4 AS orden) n
  WHERE NOT EXISTS (SELECT 1 FROM faq WHERE categoria = 'practicas');

-- Institucional: Infraestructura, biblioteca y Eva Perón (007)
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'eva_foto', 'imagen', '{"url": "", "alt": "Retrato de Eva Perón"}', '{"url": "", "alt": "Retrato de Eva Perón"}', 10 FROM pagina WHERE slug = 'institucional';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'eva_bajada', 'texto', '"Actriz, dirigente política y primera dama."', '"Actriz, dirigente política y primera dama."', 11 FROM pagina WHERE slug = 'institucional';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'eva_texto', 'texto_formato', '"<p>María Eva Duarte nació el 7 de mayo de 1919 en Los Toldos, provincia de Buenos Aires. A los 15 años se fue a la Capital para ser actriz. En 1945 se casó con Juan Domingo Perón, que al año siguiente fue elegido presidente.</p><p>Impulsó la ley 13.010, que en 1947 reconoció el derecho de las mujeres a votar y a ser elegidas. El 11 de noviembre de 1951 votaron por primera vez en una elección nacional.</p><p>En 1948 creó la Fundación que llevó su nombre, que hizo hogares, escuelas y hospitales. Murió el 26 de julio de 1952, a los 33 años.</p>"', '"<p>María Eva Duarte nació el 7 de mayo de 1919 en Los Toldos, provincia de Buenos Aires. A los 15 años se fue a la Capital para ser actriz. En 1945 se casó con Juan Domingo Perón, que al año siguiente fue elegido presidente.</p><p>Impulsó la ley 13.010, que en 1947 reconoció el derecho de las mujeres a votar y a ser elegidas. El 11 de noviembre de 1951 votaron por primera vez en una elección nacional.</p><p>En 1948 creó la Fundación que llevó su nombre, que hizo hogares, escuelas y hospitales. Murió el 26 de julio de 1952, a los 33 años.</p>"', 12 FROM pagina WHERE slug = 'institucional';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'eva_porque', 'texto', '"[Desde qué año se llama así y quién lo eligió.]"', '"[Desde qué año se llama así y quién lo eligió.]"', 13 FROM pagina WHERE slug = 'institucional';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'infra_intro', 'texto', '"Los talleres tienen edificio propio, enfrente de la escuela: tres plantas y 976 m², inaugurados en 2013."', '"Los talleres tienen edificio propio, enfrente de la escuela: tres plantas y 976 m², inaugurados en 2013."', 14 FROM pagina WHERE slug = 'institucional';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'espacios', 'lista', '[{"grupo": "Talleres", "nombre": "Electromecánica", "foto": "", "texto": "Dos talleres para trabajar con máquinas, motores y tableros. [Equipos que hay.]", "quienes": "Electromecánica, de 4º a 7º. [¿Ciclo Básico?]"}, {"grupo": "Talleres", "nombre": "Automatización", "foto": "", "texto": "[Qué se arma acá y con qué equipos.]", "quienes": "[Especialidades y años]"}, {"grupo": "Talleres", "nombre": "Instalaciones", "foto": "", "texto": "[Qué instalaciones se practican y con qué equipos.]", "quienes": "[Especialidades y años]"}, {"grupo": "Laboratorios", "nombre": "Informática", "foto": "", "texto": "Computadoras para programar, diseñar y hacer trabajos de otras materias. [Cuántas hay.]", "quienes": "Informática y Programación, de 4º a 7º. [¿Ciclo Básico?]"}, {"grupo": "Laboratorios", "nombre": "Alimentos", "foto": "", "texto": "Para elaborar alimentos y controlar su calidad. [Equipos que hay.]", "quienes": "Alimentos, de 4º a 7º. [¿Ciclo Básico?]"}, {"grupo": "Aulas especiales", "nombre": "Dibujo técnico", "foto": "", "texto": "Mesas para dibujar planos a mano. [Confirmar cuántas y si hay plotter.]", "quienes": "Maestro Mayor de Obras, de 4º a 7º. [¿Ciclo Básico?]"}]', '[{"grupo": "Talleres", "nombre": "Electromecánica", "foto": "", "texto": "Dos talleres para trabajar con máquinas, motores y tableros. [Equipos que hay.]", "quienes": "Electromecánica, de 4º a 7º. [¿Ciclo Básico?]"}, {"grupo": "Talleres", "nombre": "Automatización", "foto": "", "texto": "[Qué se arma acá y con qué equipos.]", "quienes": "[Especialidades y años]"}, {"grupo": "Talleres", "nombre": "Instalaciones", "foto": "", "texto": "[Qué instalaciones se practican y con qué equipos.]", "quienes": "[Especialidades y años]"}, {"grupo": "Laboratorios", "nombre": "Informática", "foto": "", "texto": "Computadoras para programar, diseñar y hacer trabajos de otras materias. [Cuántas hay.]", "quienes": "Informática y Programación, de 4º a 7º. [¿Ciclo Básico?]"}, {"grupo": "Laboratorios", "nombre": "Alimentos", "foto": "", "texto": "Para elaborar alimentos y controlar su calidad. [Equipos que hay.]", "quienes": "Alimentos, de 4º a 7º. [¿Ciclo Básico?]"}, {"grupo": "Aulas especiales", "nombre": "Dibujo técnico", "foto": "", "texto": "Mesas para dibujar planos a mano. [Confirmar cuántas y si hay plotter.]", "quienes": "Maestro Mayor de Obras, de 4º a 7º. [¿Ciclo Básico?]"}]', 15 FROM pagina WHERE slug = 'institucional';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'biblioteca_texto', 'texto', '"Abrió en 2011, con la remodelación de la escuela. Lleva el nombre de Tilo Wenner, poeta y periodista de Escobar, director del periódico El Actual. Lo secuestró y asesinó la dictadura en marzo de 1976."', '"Abrió en 2011, con la remodelación de la escuela. Lleva el nombre de Tilo Wenner, poeta y periodista de Escobar, director del periódico El Actual. Lo secuestró y asesinó la dictadura en marzo de 1976."', 16 FROM pagina WHERE slug = 'institucional';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'biblioteca_datos', 'lista', '[{"dato": "Horario", "texto": "[Días y horas en que está abierta]"}, {"dato": "Préstamos", "texto": "[Si se pueden llevar libros a casa y por cuánto tiempo]"}, {"dato": "A cargo", "texto": "[Nombre de la persona responsable]"}]', '[{"dato": "Horario", "texto": "[Días y horas en que está abierta]"}, {"dato": "Préstamos", "texto": "[Si se pueden llevar libros a casa y por cuánto tiempo]"}, {"dato": "A cargo", "texto": "[Nombre de la persona responsable]"}]', 17 FROM pagina WHERE slug = 'institucional';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'biblioteca_foto', 'imagen', '{"url": "", "alt": "La biblioteca Tilo Wenner"}', '{"url": "", "alt": "La biblioteca Tilo Wenner"}', 18 FROM pagina WHERE slug = 'institucional';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'tambien', 'texto', '"un patio cubierto en el edificio de talleres. [Confirmar gimnasio, cancha y comedor.]"', '"un patio cubierto en el edificio de talleres. [Confirmar gimnasio, cancha y comedor.]"', 19 FROM pagina WHERE slug = 'institucional';

-- Empresas e instituciones (008)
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

-- Expotécnica (009)
INSERT IGNORE INTO pagina (slug, titulo, estado, publicado_en) VALUES ('expotecnica', 'Expotécnica', 'publicada', NOW());
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'ficha', 'lista', '[{"titulo": "Cuándo", "linea1": "[DD/MM/AAAA]", "linea2": "de [HH:MM] a [HH:MM]"}, {"titulo": "Dónde", "linea1": "En la calle de la escuela", "linea2": "[Dirección]"}, {"titulo": "Entrada", "linea1": "[Libre y gratuita]", "linea2": "[Si hay que anotarse]"}]', '[{"titulo": "Cuándo", "linea1": "[DD/MM/AAAA]", "linea2": "de [HH:MM] a [HH:MM]"}, {"titulo": "Dónde", "linea1": "En la calle de la escuela", "linea2": "[Dirección]"}, {"titulo": "Entrada", "linea1": "[Libre y gratuita]", "linea2": "[Si hay que anotarse]"}]', 1 FROM pagina WHERE slug = 'expotecnica';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'calle_intro', 'texto', '"Elegí un puesto para ver qué hay. [La ubicación de cada uno se confirma para cada edición.]"', '"Elegí un puesto para ver qué hay. [La ubicación de cada uno se confirma para cada edición.]"', 2 FROM pagina WHERE slug = 'expotecnica';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'puestos', 'lista', '[{"nombre": "Ciclo Básico", "que": "Lo primero que sale del taller: trabajos de 1º, 2º y 3º.", "dato": "[Qué muestran este año.]", "foto": "", "curso": "[Curso · año]", "proyecto": "[Nombre del proyecto]", "proyecto_texto": "[Qué hace, en una línea.]", "enlace": "/ciclo-basico", "enlace_texto": "Conocer el Ciclo Básico"}, {"nombre": "Electromecánica", "que": "Máquinas, tableros y robots que se mueven.", "dato": "[Qué muestran este año.]", "foto": "/img/especialidades/electromecanica.jpg", "curso": "[Curso · año]", "proyecto": "[Nombre del proyecto]", "proyecto_texto": "[Qué hace, en una línea.]", "enlace": "/especialidades/electromecanica", "enlace_texto": "Conocer la especialidad"}, {"nombre": "Maestro Mayor de Obras", "que": "Planos, maquetas e instalaciones para mirar por dentro.", "dato": "[Qué muestran este año.]", "foto": "/img/especialidades/mmo.jpg", "curso": "[Curso · año]", "proyecto": "[Nombre del proyecto]", "proyecto_texto": "[Qué hace, en una línea.]", "enlace": "/especialidades/maestro-mayor-de-obras", "enlace_texto": "Conocer la especialidad"}, {"nombre": "Programación", "que": "Aplicaciones y sitios para probar ahí mismo.", "dato": "[Qué muestran este año.]", "foto": "/img/especialidades/programacion.jpg", "curso": "[Curso · año]", "proyecto": "[Nombre del proyecto]", "proyecto_texto": "[Qué hace, en una línea.]", "enlace": "/especialidades/programacion", "enlace_texto": "Conocer la especialidad"}, {"nombre": "Informática", "que": "Equipos abiertos, redes armadas y cómo se reparan.", "dato": "[Qué muestran este año.]", "foto": "/img/especialidades/informatica.jpg", "curso": "[Curso · año]", "proyecto": "[Nombre del proyecto]", "proyecto_texto": "[Qué hace, en una línea.]", "enlace": "/especialidades/informatica", "enlace_texto": "Conocer la especialidad"}, {"nombre": "Industria de los Alimentos", "que": "Productos elaborados en la escuela, del laboratorio al envase.", "dato": "[Qué muestran este año.]", "foto": "/img/especialidades/alimentos.jpg", "curso": "[Curso · año]", "proyecto": "[Nombre del proyecto]", "proyecto_texto": "[Qué hace, en una línea.]", "enlace": "/especialidades/alimentos", "enlace_texto": "Conocer la especialidad"}]', '[{"nombre": "Ciclo Básico", "que": "Lo primero que sale del taller: trabajos de 1º, 2º y 3º.", "dato": "[Qué muestran este año.]", "foto": "", "curso": "[Curso · año]", "proyecto": "[Nombre del proyecto]", "proyecto_texto": "[Qué hace, en una línea.]", "enlace": "/ciclo-basico", "enlace_texto": "Conocer el Ciclo Básico"}, {"nombre": "Electromecánica", "que": "Máquinas, tableros y robots que se mueven.", "dato": "[Qué muestran este año.]", "foto": "/img/especialidades/electromecanica.jpg", "curso": "[Curso · año]", "proyecto": "[Nombre del proyecto]", "proyecto_texto": "[Qué hace, en una línea.]", "enlace": "/especialidades/electromecanica", "enlace_texto": "Conocer la especialidad"}, {"nombre": "Maestro Mayor de Obras", "que": "Planos, maquetas e instalaciones para mirar por dentro.", "dato": "[Qué muestran este año.]", "foto": "/img/especialidades/mmo.jpg", "curso": "[Curso · año]", "proyecto": "[Nombre del proyecto]", "proyecto_texto": "[Qué hace, en una línea.]", "enlace": "/especialidades/maestro-mayor-de-obras", "enlace_texto": "Conocer la especialidad"}, {"nombre": "Programación", "que": "Aplicaciones y sitios para probar ahí mismo.", "dato": "[Qué muestran este año.]", "foto": "/img/especialidades/programacion.jpg", "curso": "[Curso · año]", "proyecto": "[Nombre del proyecto]", "proyecto_texto": "[Qué hace, en una línea.]", "enlace": "/especialidades/programacion", "enlace_texto": "Conocer la especialidad"}, {"nombre": "Informática", "que": "Equipos abiertos, redes armadas y cómo se reparan.", "dato": "[Qué muestran este año.]", "foto": "/img/especialidades/informatica.jpg", "curso": "[Curso · año]", "proyecto": "[Nombre del proyecto]", "proyecto_texto": "[Qué hace, en una línea.]", "enlace": "/especialidades/informatica", "enlace_texto": "Conocer la especialidad"}, {"nombre": "Industria de los Alimentos", "que": "Productos elaborados en la escuela, del laboratorio al envase.", "dato": "[Qué muestran este año.]", "foto": "/img/especialidades/alimentos.jpg", "curso": "[Curso · año]", "proyecto": "[Nombre del proyecto]", "proyecto_texto": "[Qué hace, en una línea.]", "enlace": "/especialidades/alimentos", "enlace_texto": "Conocer la especialidad"}]', 3 FROM pagina WHERE slug = 'expotecnica';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'ediciones', 'lista', '[{"foto": "/img/expotecnica/robots.svg", "edicion": "Expotécnica 2021", "titulo": "Fútbol de robots", "texto": "4º año de Electromecánica armó un torneo de robótica. Fue lo más visitado."}, {"foto": "/img/expotecnica/web.svg", "edicion": "Expotécnica 2022", "titulo": "Esta web", "texto": "Empezó como un proyecto de tres estudiantes de 7º de Programación."}, {"foto": "/img/expotecnica/yogur.svg", "edicion": "Expo Escobar 2023", "titulo": "Yogur propio", "texto": "Lo produjeron los estudiantes, de principio a fin, y lo llevaron a la muestra del distrito."}]', '[{"foto": "/img/expotecnica/robots.svg", "edicion": "Expotécnica 2021", "titulo": "Fútbol de robots", "texto": "4º año de Electromecánica armó un torneo de robótica. Fue lo más visitado."}, {"foto": "/img/expotecnica/web.svg", "edicion": "Expotécnica 2022", "titulo": "Esta web", "texto": "Empezó como un proyecto de tres estudiantes de 7º de Programación."}, {"foto": "/img/expotecnica/yogur.svg", "edicion": "Expo Escobar 2023", "titulo": "Yogur propio", "texto": "Lo produjeron los estudiantes, de principio a fin, y lo llevaron a la muestra del distrito."}]', 4 FROM pagina WHERE slug = 'expotecnica';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'con_curso', 'texto', '"[Cómo avisa una escuela que quiere venir con un grupo.]"', '"[Cómo avisa una escuela que quiere venir con un grupo.]"', 5 FROM pagina WHERE slug = 'expotecnica';

-- Retrato de Eva Perón (010)
UPDATE pagina_zona z JOIN pagina p ON p.id = z.pagina_id
  SET z.valor_borrador = '{"url": "/img/eva-peron.jpg", "alt": "Retrato oficial de Eva Perón, de 1948"}', z.valor_publicado = '{"url": "/img/eva-peron.jpg", "alt": "Retrato oficial de Eva Perón, de 1948"}'
  WHERE p.slug = 'institucional' AND z.clave = 'eva_foto'
    AND JSON_UNQUOTE(JSON_EXTRACT(z.valor_publicado, '$.url')) = '';
INSERT IGNORE INTO pagina_zona (pagina_id, clave, tipo, valor_borrador, valor_publicado, orden)
  SELECT id, 'eva_credito', 'texto', '"Retrato de Numa Ayrinhac, 1948. Museo del Bicentenario, vía Wikimedia Commons."', '"Retrato de Numa Ayrinhac, 1948. Museo del Bicentenario, vía Wikimedia Commons."', 11 FROM pagina WHERE slug = 'institucional';

-- 011 · Mesas de examen
-- El trámite "Anotarse a mesas" pasa a anotarse online (textos del diseño).
UPDATE tramite SET
  quien = 'Quien debe materias',
  como = 'Online o en preceptoría',
  donde_ir = 'Preceptoría',
  enlace = '/mesas/anotarse',
  requisitos = NULL,
  pasos = '<ol><li><strong>Fijate qué materias debés</strong> Si no te acordás, preguntá en preceptoría.</li><li><strong>Anotate</strong> Online o en preceptoría, antes de que cierre la fecha.</li><li><strong>Mirá el día y la hora</strong> Están en tu comprobante. Si algo cambia, te avisamos por correo.</li><li><strong>Vení con tu DNI</strong> [Libreta y permiso de examen: a definir con la escuela.]</li></ol>'
WHERE slug = 'anotarse-mesas';

-- Turno de prueba: inscripción abierta desde hace una semana y por dos semanas más.
INSERT INTO mesa_turno (nombre, inscripcion_desde, inscripcion_hasta, rinde_desde, rinde_hasta) VALUES
  ('Turno de prueba', CURDATE() - INTERVAL 7 DAY, CURDATE() + INTERVAL 14 DAY, CURDATE() + INTERVAL 21 DAY, CURDATE() + INTERVAL 25 DAY);

-- 013 · Mensajes: no hace falta nada (el esquema ya trae las columnas).
