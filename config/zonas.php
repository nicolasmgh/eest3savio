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
        'eva_foto'    => ['nombre' => 'Eva Perón · Retrato', 'ayuda' => 'Vertical. Se muestra entero, sin recortar.'],
        'eva_credito' => ['nombre' => 'Eva Perón · Crédito del retrato', 'etiqueta' => 'Texto', 'ayuda' => 'Autor, año y de dónde sale la imagen. Va debajo del retrato.', 'max' => 200],
        'eva_bajada'  => ['nombre' => 'Eva Perón · Bajada', 'etiqueta' => 'Texto', 'ayuda' => 'Una línea debajo de "¿Quién fue Eva Perón?".', 'max' => 120],
        'eva_texto'   => ['nombre' => 'Eva Perón · Texto', 'ayuda' => 'Su historia, en pocos párrafos.'],
        'eva_porque'  => ['nombre' => 'Eva Perón · Por qué la escuela lleva su nombre', 'etiqueta' => 'Texto', 'max' => 400],
        'infra_intro' => ['nombre' => 'Infraestructura · Bajada', 'etiqueta' => 'Texto', 'max' => 240],
        'espacios'    => ['nombre' => 'Infraestructura · Espacios', 'item' => 'espacio', 'ayuda' => 'Los espacios se agrupan por "Grupo" (por ejemplo Talleres, Laboratorios, Aulas especiales), en el orden de la lista.', 'columnas' => [
            'grupo' => ['Grupo', 'corto'], 'nombre' => ['Nombre', 'corto'], 'foto' => ['Foto', 'foto'], 'texto' => ['Qué hay', 'texto'], 'quienes' => ['Quiénes lo usan', 'texto'],
        ]],
        'biblioteca_texto' => ['nombre' => 'Biblioteca · Texto', 'etiqueta' => 'Texto', 'max' => 600],
        'biblioteca_datos' => ['nombre' => 'Biblioteca · Datos', 'item' => 'dato', 'columnas' => ['dato' => ['Dato', 'corto'], 'texto' => ['Texto', 'texto']]],
        'biblioteca_foto'  => ['nombre' => 'Biblioteca · Foto', 'ayuda' => 'Vertical u horizontal: se recorta al alto del texto.'],
        'tambien'     => ['nombre' => 'También hay', 'etiqueta' => 'Texto', 'ayuda' => 'Sigue a "También hay": otros espacios de la escuela.', 'max' => 300],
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
    'empresas' => [
        'ideas'       => ['nombre' => 'Qué nos sirve ver', 'item' => 'idea', 'columnas' => ['especialidad' => ['Especialidad', 'corto'], 'texto' => ['Qué les sirve ver', 'texto']]],
        'plazos_nota' => ['nombre' => 'Nota de los plazos', 'etiqueta' => 'Texto', 'ayuda' => 'Va debajo de "Cuanto más lejos, antes avisamos".', 'max' => 300],
        'seguro'      => ['nombre' => 'La escuela: salida y seguro', 'etiqueta' => 'Texto', 'ayuda' => 'Último punto de lo que pone la escuela.', 'max' => 200],
        'recibe'      => ['nombre' => 'Quién recibe la carta', 'etiqueta' => 'Nombre o área', 'ayuda' => 'Completa "Completá la carta y la recibe …". Las cartas llegan al correo de contacto y se guardan con los mensajes de contacto.', 'max' => 80],
        'plazo'       => ['nombre' => 'En cuánto contestan', 'etiqueta' => 'Plazo', 'ayuda' => 'Completa "Te contestamos en …" (por ejemplo: una semana).', 'max' => 60],
    ],
    'expotecnica' => [
        'ficha'       => ['nombre' => 'Cuándo, dónde y entrada', 'item' => 'dato', 'ayuda' => 'Los tres cuadros a caballo debajo del título. Cada uno tiene dos líneas.', 'columnas' => [
            'titulo' => ['Título', 'corto'], 'linea1' => ['Primera línea', 'corto'], 'linea2' => ['Segunda línea', 'corto'],
        ]],
        'calle_intro' => ['nombre' => 'La calle · Bajada', 'etiqueta' => 'Texto', 'max' => 240],
        'puestos'     => ['nombre' => 'La calle · Puestos', 'item' => 'puesto', 'ayuda' => 'Se reparten en dos filas, en el orden de la lista. El proyecto va en la placa sobre la foto.', 'columnas' => [
            'nombre' => ['Puesto', 'corto'], 'foto' => ['Foto', 'foto'], 'que' => ['Qué hay', 'texto'], 'dato' => ['Qué muestran este año', 'texto'],
            'curso' => ['Placa: curso y año', 'corto'], 'proyecto' => ['Placa: proyecto', 'corto'], 'proyecto_texto' => ['Placa: qué hace', 'texto'],
            'enlace_texto' => ['Texto del botón', 'corto'], 'enlace' => ['Enlace del botón', 'corto'],
        ]],
        'ediciones'   => ['nombre' => 'Lo que ya mostramos', 'item' => 'proyecto', 'columnas' => [
            'foto' => ['Foto', 'foto'], 'edicion' => ['Edición', 'corto'], 'titulo' => ['Proyecto', 'corto'], 'texto' => ['Texto', 'texto'],
        ]],
        'con_curso'   => ['nombre' => 'Venís con un curso', 'etiqueta' => 'Texto', 'ayuda' => 'Cómo avisa una escuela que quiere venir con un grupo.', 'max' => 300],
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
