<?php
declare(strict_types=1);

/**
 * Menú principal y sus mega menús (escritorio).
 * Carreras sigue el diseño "Mega menú — Carreras". Las otras cuatro usan la misma
 * plantilla (columnas de links + tarjeta navy) con las páginas que ya existen.
 *
 * Columna: ['titulo' => ..., 'estilo' => 'grande'|'lista'|'simple', 'links' => [[texto, url], ...]]
 *  - 'grande': primer link en Archivo 20px y el resto chicos (columna "Empezar")
 *  - 'lista' : links en Archivo con ↘ y línea divisoria (columna de especialidades)
 *  - 'simple': links de 15px
 * Si 'links' === 'especialidades', se llena con las especialidades de la base;
 * si es 'noticias', con Todas, Importantes y las categorías de noticias con notas.
 * Tarjeta: ['eyebrow', 'titulo', 'url', 'img' (opcional)].
 */
return [
    [
        'texto' => 'Carreras', 'url' => '/especialidades',
        'columnas' => [
            ['titulo' => 'Empezar', 'estilo' => 'grande', 'links' => [
                ['Ciclo Básico', '/ciclo-basico'],
                ['Entro a 1º año', '/inscripciones#camino-primero'],
                ['Me cambio de secundaria', '/pases'],
                ['Termino 3º y elijo', '/especialidades'],
            ]],
            ['titulo' => 'Especialidades · 4º a 7º', 'estilo' => 'lista', 'links' => 'especialidades'],
            ['titulo' => 'Información', 'estilo' => 'simple', 'links' => [
                ['Diseño curricular', '/institucional#documentos'],
                ['Perfil del egresado', '/perfil-egresado'],
                ['Prácticas profesionalizantes', '/practicas'],
                ['Inscripciones', '/inscripciones'],
            ]],
        ],
        'tarjeta' => ['eyebrow' => '¿Terminás 3º?', 'titulo' => 'Así se elige la especialidad', 'url' => '/especialidades#como', 'img' => '/img/especialidades/electromecanica.jpg'],
    ],
    [
        'texto' => 'Alumnos', 'url' => '/alumnos',
        'columnas' => [
            ['titulo' => 'Cursada', 'estilo' => 'grande', 'links' => [
                ['Todo para alumnos', '/alumnos'],
                ['Mesas y previas', '/tramites?etiqueta=Mesas'],
                ['Horarios y contraturnos', '/alumnos#horario'],
            ]],
            ['titulo' => 'Trámites', 'estilo' => 'simple', 'links' => [
                ['Trámites para alumnos', '/alumnos#tramites'],
                ['Formularios para descargar', '/formularios'],
                ['Preguntas frecuentes', '/faq'],
            ]],
            ['titulo' => 'Ayuda', 'estilo' => 'simple', 'links' => [
                ['Me olvidé la contraseña', '/tramites?etiqueta=Campus'],
                ['Sugerencias y errores', '/sugerencias'],
                ['Contacto', '/contacto'],
            ]],
        ],
        'tarjeta' => ['eyebrow' => 'Campus', 'titulo' => 'Entrá con tu legajo', 'url' => '/campus/ingresar'],
    ],
    [
        'texto' => 'Familias', 'url' => '/familias',
        'columnas' => [
            ['titulo' => 'Inscripciones', 'estilo' => 'grande', 'links' => [
                ['Inscripciones', '/inscripciones'],
                ['Entro a 1º año', '/inscripciones#camino-primero'],
                ['Me cambio de secundaria', '/pases'],
                ['Termino 3º y elijo', '/especialidades'],
            ]],
            ['titulo' => 'Trámites', 'estilo' => 'simple', 'links' => [
                ['Todo para familias', '/familias'],
                ['Autorizaciones', '/tramites?etiqueta=Salidas&publico=familias'],
                ['Formularios para descargar', '/formularios'],
            ]],
            ['titulo' => 'Ayuda', 'estilo' => 'simple', 'links' => [
                ['Preguntas frecuentes', '/faq'],
                ['Contacto', '/contacto'],
                ['Cooperadora', '/familias#cooperadora'],
            ]],
        ],
        'tarjeta' => ['eyebrow' => '¿Querés sumarte?', 'titulo' => 'Fechas, requisitos y vacantes', 'url' => '/inscripciones'],
    ],
    [
        'texto' => 'Institucional', 'url' => '/institucional',
        'columnas' => [
            ['titulo' => 'La escuela', 'estilo' => 'grande', 'links' => [
                ['Institucional', '/institucional'],
                ['Historia y proyecto', '/institucional#historia'],
                ['Infraestructura', '/institucional#infraestructura'],
                ['Eva Perón', '/institucional#eva-peron'],
                ['Equipo directivo', '/institucional#equipo'],
                ['Código de convivencia', '/institucional#documentos'],
            ]],
            ['titulo' => 'Propuesta', 'estilo' => 'simple', 'links' => [
                ['Ciclo Básico', '/ciclo-basico'],
                ['Especialidades', '/especialidades'],
                ['Galería', '/galeria'],
            ]],
            ['titulo' => 'Participá', 'estilo' => 'simple', 'links' => [
                ['Empresas e instituciones', '/empresas'],
                ['Sugerencias y errores', '/sugerencias'],
                ['Contacto', '/contacto'],
            ]],
        ],
        'tarjeta' => ['eyebrow' => 'Más que aulas', 'titulo' => 'Fotos de talleres, salidas y proyectos', 'url' => '/galeria'],
    ],
    [
        'texto' => 'Novedades', 'url' => '/noticias',
        'columnas' => [
            // Todas, Importantes y las categorías que tienen notas (salen de la base)
            ['titulo' => 'Noticias', 'estilo' => 'grande', 'links' => 'noticias'],
            ['titulo' => 'Agenda', 'estilo' => 'simple', 'links' => [
                ['Próximos eventos', '/agenda'],
                ['Eventos pasados', '/agenda?pasados=1'],
                ['Sumar la agenda a mi calendario', '/agenda.ics'],
                ['Expotécnica', '/expotecnica'],
            ]],
            ['titulo' => 'Galería', 'estilo' => 'simple', 'links' => [
                ['Álbumes de fotos y videos', '/galeria'],
            ]],
        ],
        'tarjeta' => ['eyebrow' => 'Suscribite', 'titulo' => 'Recibí las novedades por correo', 'url' => '/noticias#suscribirse'],
    ],
];
