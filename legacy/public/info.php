<?php
/**
 * Página de contenido informativo
 * Maneja todas las páginas estáticas: carreras, quiénes somos, FAQ, etc.
 */

require_once(__DIR__ . '/../app/config/require.php');

$url = "//" . $_SERVER['HTTP_HOST'] . "/eest3savio/public";
$root = dirname(__DIR__); // c:\dev\eest3savio

// Obtener tipo y slug de la URL
$tipo = $_GET['tipo'] ?? 'pagina';
$slug = $_GET['slug'] ?? '';

// Contenido de las páginas (hardcodeado por ahora)
$paginas = [
    // Carreras
    'carreras' => [
        'mmo' => [
            'titulo' => 'Maestro Mayor de Obras',
            'subtitulo' => 'Técnico en Construcciones',
            'icono' => 'fa-solid fa-building',
            'contenido' => '
                <p>La carrera de <strong>Maestro Mayor de Obras</strong> forma profesionales capacitados para proyectar, dirigir y construir edificios de hasta planta baja y dos pisos.</p>
                <h3>Perfil del egresado</h3>
                <ul>
                    <li>Proyectar y dirigir construcciones de hasta 3 plantas</li>
                    <li>Realizar cómputos y presupuestos de obra</li>
                    <li>Efectuar tasaciones de inmuebles</li>
                    <li>Administrar obras en construcción</li>
                </ul>
                <h3>Duración</h3>
                <p>7 años (3 de ciclo básico + 4 de especialidad)</p>
            '
        ],
        'alimentos' => [
            'titulo' => 'Técnico en Industria de los Alimentos',
            'subtitulo' => 'Tecnología Alimentaria',
            'icono' => 'fa-solid fa-flask',
            'contenido' => '
                <p>La carrera de <strong>Técnico en Industria de los Alimentos</strong> prepara profesionales para trabajar en la producción, control de calidad y desarrollo de productos alimenticios.</p>
                <h3>Perfil del egresado</h3>
                <ul>
                    <li>Control de calidad en industrias alimenticias</li>
                    <li>Supervisión de procesos de producción</li>
                    <li>Desarrollo de nuevos productos</li>
                    <li>Gestión de normas de higiene y seguridad alimentaria</li>
                </ul>
                <h3>Duración</h3>
                <p>7 años (3 de ciclo básico + 4 de especialidad)</p>
            '
        ],
        'informatica' => [
            'titulo' => 'Técnico en Informática',
            'subtitulo' => 'Sistemas y Redes',
            'icono' => 'fa-solid fa-desktop',
            'contenido' => '
                <p>La carrera de <strong>Técnico en Informática</strong> forma profesionales en el área de sistemas, redes y soporte técnico.</p>
                <h3>Perfil del egresado</h3>
                <ul>
                    <li>Instalación y mantenimiento de redes</li>
                    <li>Soporte técnico de hardware y software</li>
                    <li>Administración de sistemas operativos</li>
                    <li>Seguridad informática básica</li>
                </ul>
                <h3>Duración</h3>
                <p>7 años (3 de ciclo básico + 4 de especialidad)</p>
            '
        ],
        'programacion' => [
            'titulo' => 'Técnico en Programación',
            'subtitulo' => 'Desarrollo de Software',
            'icono' => 'fa-solid fa-code',
            'contenido' => '
                <p>La carrera de <strong>Técnico en Programación</strong> forma desarrolladores de software con conocimientos en múltiples lenguajes y tecnologías.</p>
                <h3>Perfil del egresado</h3>
                <ul>
                    <li>Desarrollo de aplicaciones web y móviles</li>
                    <li>Programación en diversos lenguajes</li>
                    <li>Diseño y gestión de bases de datos</li>
                    <li>Metodologías de desarrollo de software</li>
                </ul>
                <h3>Duración</h3>
                <p>7 años (3 de ciclo básico + 4 de especialidad)</p>
            '
        ],
        'electromecanica' => [
            'titulo' => 'Técnico Electromecánico',
            'subtitulo' => 'Electricidad y Mecánica',
            'icono' => 'fa-solid fa-bolt',
            'contenido' => '
                <p>La carrera de <strong>Técnico Electromecánico</strong> combina conocimientos de electricidad, electrónica y mecánica industrial.</p>
                <h3>Perfil del egresado</h3>
                <ul>
                    <li>Instalaciones eléctricas industriales y domiciliarias</li>
                    <li>Mantenimiento de máquinas y equipos</li>
                    <li>Automatización industrial</li>
                    <li>Diseño de sistemas electromecánicos</li>
                </ul>
                <h3>Duración</h3>
                <p>7 años (3 de ciclo básico + 4 de especialidad)</p>
            '
        ]
    ],
    
    // Páginas informativas
    'pagina' => [
        'quienes-somos' => [
            'titulo' => '¿Quiénes somos?',
            'subtitulo' => 'Nuestra historia',
            'icono' => 'fa-solid fa-school',
            'contenido' => '
                <p>La <strong>Escuela de Educación Secundaria Técnica N°3 "Eva Perón"</strong> es una institución educativa con más de 50 años de trayectoria formando técnicos profesionales.</p>
                <h3>Nuestra misión</h3>
                <p>Formar ciudadanos responsables y profesionales técnicos competentes, capaces de insertarse en el mundo laboral y continuar estudios superiores.</p>
                <h3>Nuestra visión</h3>
                <p>Ser una institución educativa de referencia en la formación técnica, reconocida por la calidad de sus egresados y su compromiso con la comunidad.</p>
            '
        ],
        'eva-peron' => [
            'titulo' => '¿Quién fue Eva Perón?',
            'subtitulo' => 'Historia',
            'icono' => 'fa-solid fa-landmark',
            'contenido' => '
                <p><strong>María Eva Duarte de Perón</strong> (1919-1952), conocida como Evita, fue una líder política argentina y actriz.</p>
                <p>Como Primera Dama de Argentina, luchó por los derechos de los trabajadores y las mujeres, siendo una figura central en la historia del país.</p>
            '
        ],
        'preguntas-frecuentes' => [
            'titulo' => 'Preguntas frecuentes',
            'subtitulo' => 'FAQ',
            'icono' => 'fa-solid fa-circle-question',
            'contenido' => '
                <h3>¿Cuáles son los horarios de la escuela?</h3>
                <p>Turno mañana: 7:30 a 12:30 hs. Turno tarde: 13:00 a 18:00 hs.</p>
                
                <h3>¿Cómo me inscribo?</h3>
                <p>Las inscripciones se realizan durante los meses de octubre y noviembre. Podés completar el formulario online o acercarte a la escuela.</p>
                
                <h3>¿Qué carreras ofrecen?</h3>
                <p>Ofrecemos 5 especialidades: Maestro Mayor de Obras, Técnico en Alimentos, Técnico en Informática, Técnico en Programación y Técnico Electromecánico.</p>
                
                <h3>¿El título tiene validez nacional?</h3>
                <p>Sí, todos nuestros títulos tienen validez nacional y están reconocidos por el Ministerio de Educación.</p>
            '
        ],
        'ciclo-basico' => [
            'titulo' => 'Ciclo Básico',
            'subtitulo' => '1°, 2° y 3° año',
            'icono' => 'fa-solid fa-book',
            'contenido' => '
                <p>El <strong>Ciclo Básico</strong> tiene una duración de 3 años y es común a todas las especialidades.</p>
                <h3>Materias</h3>
                <ul>
                    <li>Matemática</li>
                    <li>Lengua y Literatura</li>
                    <li>Ciencias Naturales</li>
                    <li>Ciencias Sociales</li>
                    <li>Educación Física</li>
                    <li>Inglés</li>
                    <li>Talleres (introducción a las especialidades)</li>
                </ul>
            '
        ],
        'educacion-fisica' => [
            'titulo' => 'Educación Física',
            'subtitulo' => 'Deportes y actividad física',
            'icono' => 'fa-solid fa-volleyball',
            'contenido' => '
                <p>El departamento de <strong>Educación Física</strong> ofrece actividades deportivas y recreativas para todos los alumnos.</p>
                <h3>Deportes</h3>
                <ul>
                    <li>Fútbol</li>
                    <li>Vóley</li>
                    <li>Básquet</li>
                    <li>Handball</li>
                    <li>Atletismo</li>
                </ul>
            '
        ],
        'contraturnos' => [
            'titulo' => 'Contraturnos',
            'subtitulo' => 'Actividades extra',
            'icono' => 'fa-solid fa-clock',
            'contenido' => '
                <p>Los <strong>contraturnos</strong> son espacios de apoyo y profundización para los alumnos.</p>
                <h3>Actividades disponibles</h3>
                <ul>
                    <li>Apoyo escolar en materias troncales</li>
                    <li>Talleres de robótica</li>
                    <li>Club de programación</li>
                    <li>Actividades deportivas</li>
                </ul>
            '
        ],
        'diseno-curricular' => [
            'titulo' => 'Diseño Curricular',
            'subtitulo' => 'Plan de estudios',
            'icono' => 'fa-solid fa-file-lines',
            'contenido' => '
                <p>El diseño curricular de la escuela técnica está aprobado por la Dirección General de Cultura y Educación de la Provincia de Buenos Aires.</p>
                <p>Para más información, podés consultar en secretaría o descargar los planes de estudio.</p>
            '
        ],
        'codigo-convivencia' => [
            'titulo' => 'Código de Convivencia',
            'subtitulo' => 'Normas institucionales',
            'icono' => 'fa-solid fa-handshake',
            'contenido' => '
                <p>El <strong>Código de Convivencia</strong> establece las normas que regulan la vida institucional.</p>
                <h3>Principios básicos</h3>
                <ul>
                    <li>Respeto mutuo entre todos los miembros de la comunidad educativa</li>
                    <li>Responsabilidad en el cumplimiento de las obligaciones</li>
                    <li>Cuidado de las instalaciones y materiales</li>
                    <li>Puntualidad y asistencia</li>
                </ul>
            '
        ],
        'infraestructura' => [
            'titulo' => 'Infraestructura',
            'subtitulo' => 'Nuestras instalaciones',
            'icono' => 'fa-solid fa-building-columns',
            'contenido' => '
                <p>La escuela cuenta con instalaciones modernas y equipadas para la formación técnica.</p>
                <h3>Espacios disponibles</h3>
                <ul>
                    <li>Aulas equipadas con proyectores</li>
                    <li>Laboratorios de informática</li>
                    <li>Laboratorios de química y física</li>
                    <li>Talleres de especialidades</li>
                    <li>Biblioteca</li>
                    <li>Gimnasio y cancha deportiva</li>
                    <li>Comedor</li>
                </ul>
            '
        ],
        'contacto' => [
            'titulo' => 'Contacto',
            'subtitulo' => 'Comunicate con nosotros',
            'icono' => 'fa-solid fa-envelope',
            'contenido' => '
                <h3>Dirección</h3>
                <p>Av. Ejemplo 1234, Ciudad, Provincia de Buenos Aires</p>
                
                <h3>Teléfono</h3>
                <p>(011) 1234-5678</p>
                
                <h3>Email</h3>
                <p>info@eest3evaperon.edu.ar</p>
                
                <h3>Horario de atención</h3>
                <p>Lunes a viernes de 8:00 a 18:00 hs</p>
            '
        ],
        'donaciones' => [
            'titulo' => 'Donaciones',
            'subtitulo' => 'Apoyá a la escuela',
            'icono' => 'fa-solid fa-heart',
            'contenido' => '
                <p>Tu donación ayuda a mejorar las instalaciones y equipamiento de la escuela.</p>
                <h3>¿Cómo donar?</h3>
                <p>Podés acercarte a la cooperadora escolar o contactarnos para coordinar la entrega de materiales o equipamiento.</p>
            '
        ],
        'quejas-sugerencias' => [
            'titulo' => 'Quejas y Sugerencias',
            'subtitulo' => 'Tu opinión nos importa',
            'icono' => 'fa-solid fa-comment',
            'contenido' => '
                <p>Queremos mejorar constantemente. Si tenés alguna queja o sugerencia, podés comunicarte con nosotros.</p>
                <h3>Canales disponibles</h3>
                <ul>
                    <li>Buzón de sugerencias en la entrada de la escuela</li>
                    <li>Email: sugerencias@eest3evaperon.edu.ar</li>
                    <li>Personalmente en secretaría</li>
                </ul>
            '
        ],
        'orientacion-profesional' => [
            'titulo' => 'Orientación Profesional',
            'subtitulo' => 'Tu futuro',
            'icono' => 'fa-solid fa-compass',
            'contenido' => '
                <p>El departamento de <strong>Orientación Profesional</strong> te ayuda a elegir tu carrera y planificar tu futuro.</p>
                <h3>Servicios</h3>
                <ul>
                    <li>Test vocacionales</li>
                    <li>Charlas con profesionales</li>
                    <li>Visitas a universidades</li>
                    <li>Asesoramiento personalizado</li>
                </ul>
            '
        ]
    ]
];

// Buscar la página solicitada
$pagina = null;
if ($tipo === 'carrera' && isset($paginas['carreras'][$slug])) {
    $pagina = $paginas['carreras'][$slug];
    $pagina['tipo'] = 'carrera';
} elseif (isset($paginas['pagina'][$slug])) {
    $pagina = $paginas['pagina'][$slug];
    $pagina['tipo'] = 'pagina';
}

// Si no existe, mostrar 404
if (!$pagina) {
    header("Location: {$url}/error/");
    exit;
}

include("{$root}/app/views/header.php");
?>

<main id="main-content" class="info-page">
    <section class="hero" aria-labelledby="page-title">
        <div class="max-width">
            <div class="icono" aria-hidden="true">
                <i class="<?= $pagina['icono'] ?>"></i>
            </div>
            <h1 id="page-title"><?= htmlspecialchars($pagina['titulo']) ?></h1>
            <p class="subtitulo"><?= htmlspecialchars($pagina['subtitulo']) ?></p>
        </div>
    </section>

    <section class="contenido" aria-label="Contenido principal">
        <div class="max-width">
            <article>
                <?= $pagina['contenido'] ?>
            </article>
            
            <?php if ($pagina['tipo'] === 'carrera'): ?>
            <div class="cta">
                <a href="<?= $url ?>/form/inscripcion/escuela/" class="btn-primary" aria-label="Inscribirse a la carrera de <?= htmlspecialchars($pagina['titulo']) ?>">Inscribite ahora</a>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<style>
    .info-page .hero {
        background: linear-gradient(135deg, #505cfd 0%, #3c4073 100%);
        color: white;
        padding: 80px 20px 60px;
        text-align: center;
        margin-top: 70px;
    }

    .info-page .hero .icono {
        font-size: 48px;
        margin-bottom: 20px;
    }

    .info-page .hero h1 {
        font-size: 2.5rem;
        margin: 0 0 10px;
    }

    .info-page .hero .subtitulo {
        font-size: 1.1rem;
        opacity: 0.9;
        margin: 0;
    }

    .info-page .contenido {
        padding: 60px 20px;
        background: #f8f9fa;
    }

    .info-page .contenido .max-width {
        max-width: 800px;
    }

    .info-page article {
        background: white;
        padding: 40px;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }

    .info-page article h3 {
        color: #505cfd;
        margin-top: 30px;
        margin-bottom: 15px;
        font-size: 1.3rem;
    }

    .info-page article h3:first-child {
        margin-top: 0;
    }

    .info-page article p {
        line-height: 1.7;
        color: #444;
        margin-bottom: 15px;
    }

    .info-page article ul {
        padding-left: 25px;
        margin-bottom: 20px;
    }

    .info-page article li {
        line-height: 1.8;
        color: #555;
    }

    .info-page .cta {
        text-align: center;
        margin-top: 30px;
    }

    .info-page .btn-primary {
        display: inline-block;
        background: #505cfd;
        color: white;
        padding: 15px 40px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .info-page .btn-primary:hover {
        background: #3c4073;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .info-page .hero h1 {
            font-size: 1.8rem;
        }

        .info-page article {
            padding: 25px;
        }
    }
</style>

<?php include("{$root}/app/views/footer.php"); ?>
