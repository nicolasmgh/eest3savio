<?php
declare(strict_types=1);

/**
 * Contenido de cada especialidad que todavía NO está en la base (tabla especialidad
 * tiene nombre, descripción, perfil, título e imagen). Sale del diseño; lo que está
 * entre [corchetes] lo tiene que completar la escuela. Cuando el backend sume estos
 * campos, las vistas los leen de la base y este archivo se borra.
 *
 *   area     etiqueta de la pestaña en "Termino 3º"
 *   prefijo  línea chica arriba del nombre en la página de la especialidad
 *   taller   "En el taller" (Termino 3º)
 *   trabajo  "Para trabajar en" (Termino 3º)
 *   bajada   texto del arranque de la especialidad
 *   hacer    "Lo que vas a hacer": 3 × [título, texto]
 *   anios    "Año por año": 4 × [eje, taller]   (las materias salen de la tabla materia)
 *   trabajar / estudiar  "Con el título podés"
 */
$pendiente = [
    'hacer'    => [['[Qué vas a hacer]', '[Una línea.]'], ['[Qué vas a hacer]', '[Una línea.]'], ['[Qué vas a hacer]', '[Una línea.]']],
    'anios'    => [['[Eje del año]', '[Qué se hace en el taller de 4º.]'], ['[Eje del año]', '[Qué se hace en el taller de 5º.]'],
                   ['[Eje del año]', '[Qué se hace en el taller de 6º.]'], ['[Eje del año]', '[Qué se hace en el taller de 7º.]']],
    'trabajar' => ['[Salida laboral]', '[Salida laboral]', '[Salida laboral]'],
    'estudiar' => ['[Carrera]', '[Carrera]', '[Carrera]'],
    'bajada'   => '[Qué aprendés en la especialidad, en dos o tres líneas.]',
];

return [
    'programacion' => [
        'area'    => 'Software',
        'prefijo' => 'Técnico/a en',
        'taller'  => 'Algoritmos, bases de datos, desarrollo web y de aplicaciones. [Confirmar.]',
        'trabajo' => 'Empresas de software, áreas de sistemas, trabajo independiente. [Confirmar.]',
        'bajada'  => 'Aprendés a diseñar, escribir y probar software: desde tu primer algoritmo hasta una aplicación web completa con base de datos.',
        'hacer'   => [
            ['Programar desde cero', 'Lógica, algoritmos y tus primeros programas en varios lenguajes.'],
            ['Construir para la web', 'Páginas, aplicaciones y bases de datos que funcionan de verdad.'],
            ['Trabajar en equipo', 'Proyectos reales con metodologías como las de la industria.'],
        ],
        'anios'   => [['[Lógica y algoritmos]', '[Qué se hace en el taller de 4º, en una o dos líneas.]'], ['[Eje del año]', '[Qué se hace en el taller de 5º.]'],
                      ['[Eje del año]', '[Qué se hace en el taller de 6º.]'], ['[Proyecto final y prácticas]', '[Qué se hace en el taller de 7º.]']],
        'trabajar' => ['Desarrollo web', 'Soporte de sistemas', 'Testing de software', 'Programación freelance'],
        'estudiar' => ['Ingeniería en Sistemas', 'Licenciatura en Informática', 'Tecnicaturas universitarias en programación'],
    ],
    'informatica' => [
        'area'    => 'Equipos y redes',
        'prefijo' => 'Técnico/a en',
        'taller'  => 'Armado y reparación de equipos, redes y sistemas operativos. [Confirmar.]',
        'trabajo' => 'Soporte técnico, redes, servicio técnico propio. [Confirmar.]',
    ] + $pendiente,
    'alimentos' => [
        'area'    => 'Alimentos',
        'prefijo' => 'Técnico/a en',
        'taller'  => 'Procesos de elaboración, laboratorio y control de calidad. [Confirmar.]',
        'trabajo' => 'Industria alimentaria, laboratorios, emprendimientos. [Confirmar.]',
    ] + $pendiente,
    'electromecanica' => [
        'area'    => 'Industria',
        'prefijo' => 'Técnico/a en',
        'taller'  => 'Máquinas, tornería, instalaciones eléctricas y automatismos. [Confirmar.]',
        'trabajo' => 'Industrias, mantenimiento, instalaciones. [Confirmar.]',
    ] + $pendiente,
    'maestro-mayor-de-obras' => [
        'area'    => 'Construcción',
        'prefijo' => null,
        'taller'  => 'Dibujo técnico, materiales, estructuras e instalaciones. [Confirmar.]',
        'trabajo' => 'Estudios de arquitectura, constructoras, municipios, obra propia. [Confirmar.]',
    ] + $pendiente,
];
