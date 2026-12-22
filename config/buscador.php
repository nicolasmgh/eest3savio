<?php
declare(strict_types=1);

/**
 * Buscador y 404.
 * - mas_buscado: lista "Lo más buscado" de la 404.
 * - atajos: píldoras cuando la búsqueda no encuentra nada (diseño Estados).
 * - paginas: páginas fijas que también aparecen en los resultados. Se buscan por
 *   título, descripción y palabras (sin tildes ni mayúsculas).
 */
return [
    'mas_buscado' => [
        ['Mesas y previas', '/tramites?etiqueta=Mesas'],
        ['Inscripciones', '/inscripciones'],
        ['Horarios', '/alumnos#horario'],
        ['Calendario escolar', '/agenda'],
        ['Contacto', '/contacto'],
    ],
    'atajos' => [
        ['Mesas y previas', '/tramites?etiqueta=Mesas'],
        ['Inscripciones', '/inscripciones'],
        ['Autorizaciones', '/tramites?etiqueta=Salidas&publico=familias'],
        ['Preguntar', '/contacto'],
    ],
    'paginas' => [
        ['Alumnos', '/alumnos', 'Todo sobre trámites, horarios y mesas', 'alumno horario horarios mesas previas examen campus legajo'],
        ['Familias', '/familias', 'Trámites, autorizaciones y cooperadora', 'familia padres madres tutor responsable cooperadora autorizacion'],
        ['Inscripciones', '/inscripciones', 'Cómo entrar a la escuela', 'inscripcion inscribirse vacantes primer 1 ingreso anotarse'],
        ['Ciclo Básico', '/ciclo-basico', '1º a 3º año', 'ciclo basico primero segundo tercero talleres'],
        ['Privacidad', '/privacidad', 'Qué hacemos con tus datos', 'privacidad datos personales borrar corregir fotos imagen'],
        ['Pases', '/pases', 'Me cambio de secundaria', 'pase pases cambio otra escuela secundaria'],
        ['Especialidades', '/especialidades', 'Ciclo Superior · 4º a 7º', 'especialidad especialidades ciclo superior carrera tecnico'],
        ['Perfil del egresado', '/perfil-egresado', 'Qué sabés hacer y dónde trabajás', 'perfil egresado egresados titulo trabajo salida laboral'],
        ['Empresas e instituciones', '/empresas', 'Visitas, prácticas, charlas y donaciones', 'empresas instituciones visitas practicantes donaciones donar charla'],
        ['Expotécnica', '/expotecnica', 'La muestra de los talleres en la calle', 'expotecnica expo muestra feria proyectos talleres'],
        ['Prácticas profesionalizantes', '/practicas', '200 horas en 7º', 'practicas profesionalizantes pasantias 7 septimo empresa horas'],
        ['Formularios', '/formularios', 'Planillas para descargar', 'formulario formularios planilla pdf descargar autorizacion'],
        ['Preguntas frecuentes', '/faq', 'Lo que más nos preguntan', 'preguntas frecuentes faq dudas'],
        ['Agenda', '/agenda', 'Calendario escolar', 'agenda calendario fechas eventos feriados'],
        ['Noticias', '/noticias', 'Lo que pasa en la escuela', 'noticias novedades'],
        ['Galería', '/galeria', 'Fotos y videos', 'galeria fotos videos albumes'],
        ['Institucional', '/institucional', 'Historia, infraestructura, equipo y documentos', 'institucional historia equipo directivos convivencia documentos infraestructura talleres laboratorios biblioteca'],
        ['Eva Perón', '/institucional#eva-peron', 'Quién fue y por qué la escuela lleva su nombre', 'eva peron evita nombre de la escuela'],
        ['Contacto', '/contacto', 'Teléfono, correo y cómo llegar', 'contacto telefono correo mail direccion mapa'],
        ['Sugerencias', '/sugerencias', 'Contanos, también sin dar tu nombre', 'sugerencias anonima buzon'],
        ['Campus', '/campus', 'Tu horario y lo que viene', 'campus ingresar login alumnos'],
    ],
];
