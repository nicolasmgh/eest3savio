<?php
declare(strict_types=1);

/*
 * Cómo se muestra cada zona editable en el panel (Páginas → Editar). La base solo guarda clave y tipo;
 * acá van el nombre que ve quien edita, una ayuda y, para las listas, las columnas de cada elemento.
 * Solo aparecen en el panel las zonas que el sitio usa: si una zona de la base no está acá, no se muestra.
 *
 * Columnas de lista: clave => [etiqueta, tipo], tipo = texto | corto (año, etiqueta) | largo | foto.
 */
return [
    'institucional' => [
        'titular'  => ['nombre' => 'Título del encabezado', 'etiqueta' => 'Título', 'ayuda' => 'Una oración. Hasta 80 caracteres.', 'max' => 80],
        'portada'  => ['nombre' => 'Foto principal', 'ayuda' => 'Horizontal, de al menos 1600 px de ancho.'],
        'proyecto' => ['nombre' => 'Proyecto institucional', 'ayuda' => 'Solo texto, negrita, listas y enlaces: el título y el resto los pone el diseño.'],
        'historia' => ['nombre' => 'Historia', 'item' => 'hito', 'columnas' => ['anio' => ['Año', 'corto'], 'texto' => ['Texto', 'texto']]],
        'talleres' => ['nombre' => 'Talleres y laboratorios', 'item' => 'espacio', 'columnas' => ['foto' => ['Foto', 'foto'], 'nombre' => ['Nombre', 'texto']]],
        'equipo'   => ['nombre' => 'Equipo directivo', 'item' => 'integrante', 'columnas' => [
            'foto' => ['Foto', 'foto'], 'cargo' => ['Cargo', 'corto'], 'nombre' => ['Nombre', 'texto'], 'perfil' => ['Perfil', 'texto'],
        ]],
    ],
    'perfil-egresado' => [
        'intro'     => ['nombre' => 'Bajada', 'ayuda' => 'El párrafo al lado del título.'],
        'salidas'   => ['nombre' => 'Salgas de la que salgas', 'item' => 'punto', 'columnas' => [
            'titulo' => ['Título', 'corto'], 'texto' => ['Texto', 'texto'], 'enlace_texto' => ['Texto del enlace (opcional)', 'corto'], 'enlace' => ['Enlace (opcional)', 'corto'],
        ]],
        'egresados' => ['nombre' => 'Egresaron acá. Hoy hacen esto.', 'item' => 'egresado', 'columnas' => [
            'foto' => ['Foto', 'foto'], 'nombre' => ['Nombre y apellido', 'corto'], 'especialidad' => ['Especialidad', 'corto'], 'anio' => ['Año de egreso', 'corto'], 'texto' => ['Qué hace hoy', 'texto'],
        ]],
    ],
    'practicas' => [
        'intro'     => ['nombre' => 'Bajada', 'ayuda' => 'El párrafo debajo del título.'],
        'horario'   => ['nombre' => 'Días y horarios', 'etiqueta' => 'Texto', 'ayuda' => 'Va al final del calendario de 200 horas: días y horarios de las prácticas en la escuela.', 'max' => 200],
        'lugares'   => ['nombre' => 'Dónde se hacen', 'item' => 'lugar', 'columnas' => [
            'titulo' => ['Título', 'corto'], 'frase' => ['Frase', 'texto'], 'texto' => ['Ejemplo o detalle', 'texto'],
        ]],
        'reglas'    => ['nombre' => 'Qué tenés que saber', 'item' => 'regla', 'columnas' => ['titulo' => ['Título', 'corto'], 'texto' => ['Texto', 'texto']]],
        'referente' => ['nombre' => 'Con quién hablar', 'etiqueta' => 'Nombre o área', 'ayuda' => 'Completa "¿Te quedó otra duda? Hablá con …". Las preguntas se editan en Preguntas frecuentes (categoría practicas).', 'max' => 80],
    ],
    'ciclo-basico' => [
        'intro'  => ['nombre' => 'Bajada', 'ayuda' => 'El párrafo debajo del título.'],
        'imagen' => ['nombre' => 'Foto', 'ayuda' => 'Horizontal, de al menos 1600 px de ancho.'],
    ],
    'pases' => [
        'intro'      => ['nombre' => 'Bajada', 'ayuda' => 'El párrafo debajo del título.'],
        'requisitos' => ['nombre' => 'Qué tenés que traer', 'item' => 'papel', 'columnas' => ['texto' => ['Papel', 'texto']]],
    ],
    'inscripciones' => [
        'intro' => ['nombre' => 'Bajada', 'ayuda' => 'El párrafo debajo del título.'],
    ],
    'alumnos' => [
        'intro' => ['nombre' => 'Bajada', 'ayuda' => 'El párrafo debajo del título.'],
    ],
    'familias' => [
        'intro'       => ['nombre' => 'Bajada', 'ayuda' => 'El párrafo debajo del título.'],
        'imagen'      => ['nombre' => 'Foto', 'ayuda' => 'Horizontal, de al menos 1600 px de ancho.'],
        'areas'       => ['nombre' => 'Con quién hablar', 'item' => 'área', 'columnas' => [
            'titulo' => ['Área', 'corto'], 'texto' => ['Para qué', 'texto'], 'telefono' => ['Teléfono', 'corto'], 'horario' => ['Horario', 'texto'],
        ]],
        'cooperadora' => ['nombre' => 'Cooperadora', 'ayuda' => 'Qué hace la cooperadora y cómo colaborar.'],
    ],
    'contacto' => [
        'intro'  => ['nombre' => 'Bajada', 'ayuda' => 'El párrafo debajo del título.'],
        'mapa'   => ['nombre' => 'Mapa', 'etiqueta' => 'Dirección del mapa', 'ayuda' => 'En Google Maps: Compartir → Insertar un mapa, y pegá acá solo la dirección que va en src="…".', 'max' => 2000],
        'llegar' => ['nombre' => 'Cómo llegar', 'item' => 'forma de llegar', 'columnas' => [
            'etiqueta' => ['Etiqueta', 'corto'], 'titulo' => ['Título', 'texto'], 'texto' => ['Detalle', 'texto'],
        ]],
    ],
];
