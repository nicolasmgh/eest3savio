<?php
require __DIR__ . '/../app/config.php';

// Datos de ejemplo. Después salen de la base: especialidad, noticia (3 últimas),
// evento (próximos 4), tramite (destacados) y config de inscripciones.
$inscripciones = ['anio' => 2027, 'desde' => '[DD/MM]', 'hasta' => '[DD/MM]'];

$tramites = [
    ['publico' => 'Alumnos', 'titulo' => 'Mesas y previas', 'desc' => 'Inscripción a mesas de examen y cronograma del turno.', 'url' => '/alumnos'],
    ['publico' => 'Alumnos', 'titulo' => 'Horarios', 'desc' => 'Por curso y división, con talleres y contraturnos.', 'url' => '/alumnos'],
    ['publico' => 'Familias', 'titulo' => 'Autorizaciones', 'desc' => 'Salidas educativas, retiros y anexos para descargar.', 'url' => '/formularios'],
    ['publico' => 'Familias', 'titulo' => 'Avisar una inasistencia', 'desc' => 'Cómo y hasta cuándo justificar una falta.', 'url' => '/tramites'],
];

$especialidades = [
    ['nombre' => 'Maestro Mayor de Obras', 'slug' => 'maestro-mayor-de-obras', 'desc' => 'Proyecto, dibujo técnico y dirección de obras.', 'img' => 'mmo.jpg'],
    ['nombre' => 'Electromecánica', 'slug' => 'electromecanica', 'desc' => 'Máquinas, instalaciones eléctricas y mantenimiento.', 'img' => 'electromecanica.jpg'],
    ['nombre' => 'Programación', 'slug' => 'programacion', 'desc' => 'Desarrollo de software, bases de datos y web.', 'img' => 'programacion.jpg'],
    ['nombre' => 'Informática', 'slug' => 'informatica', 'desc' => 'Hardware, redes y soporte de sistemas.', 'img' => 'informatica.jpg'],
    ['nombre' => 'Industria de los Alimentos', 'slug' => 'industria-de-los-alimentos', 'desc' => 'Procesos, control de calidad y seguridad alimentaria.', 'img' => 'alimentos.jpg'],
];

$destacada = [
    'categoria' => 'Vida escolar', 'fecha' => '[DD / MM / AAAA]',
    'titulo' => '[Título de la nota destacada sobre la salida educativa]',
    'bajada' => '[Bajada de dos líneas que resume la nota.]',
    'img' => 'salida-rio.jpg', 'alt' => 'Alumnos en el río durante una salida educativa', 'url' => '/noticias',
];
$notas = [
    ['categoria' => 'Importante', 'importante' => true, 'fecha' => '[DD / MM / AAAA]', 'titulo' => 'Cronograma de mesas de examen de diciembre', 'url' => '/noticias'],
    ['categoria' => 'Programación', 'importante' => false, 'fecha' => '[DD / MM / AAAA]', 'titulo' => '[Resultado de las olimpíadas de programación]', 'url' => '/noticias'],
];

$agenda = [
    ['dia' => '[DD]', 'mes' => 'dic', 'titulo' => 'Mesas de examen', 'lugar' => 'Turno mañana y tarde'],
    ['dia' => '[DD]', 'mes' => 'dic', 'titulo' => 'Colación 7º año', 'lugar' => 'Patio central'],
    ['dia' => '[DD]', 'mes' => 'feb', 'titulo' => 'Mesas de previas', 'lugar' => 'Según cronograma'],
    ['dia' => '[DD]', 'mes' => 'mar', 'titulo' => 'Inicio de clases', 'lugar' => 'Todos los cursos'],
];

// Video de fondo: se muestra solo si existe el archivo (10–15 s, sin audio, comprimido).
$heroVideo = is_file(__DIR__ . '/assets/video/hero.mp4');

$estilos = ['assets/css/home.css'];
$navOverlay = true;
require __DIR__ . '/../app/partials/head.php';
require __DIR__ . '/../app/partials/nav.php';
?>
<main>
  <header class="hero">
    <?php if ($heroVideo): ?>
      <video class="hero__media" data-hero-video autoplay muted loop playsinline poster="<?= asset('assets/img/patio.jpg') ?>">
        <source src="<?= asset('assets/video/hero.mp4') ?>" type="video/mp4">
      </video>
    <?php else: ?>
      <img class="hero__media" src="<?= asset('assets/img/patio.jpg') ?>" alt="">
    <?php endif; ?>
    <span class="hero__veil"></span>

    <div class="container hero__content">
      <div class="hero__top">
        <p class="label hero__kicker">EEST Nº 3 Eva Perón · Maquinista Savio</p>
        <?php if ($heroVideo): ?>
          <button class="hero__pause" type="button" data-hero-pause aria-label="Pausar video de fondo">❚❚</button>
        <?php endif; ?>
      </div>
      <h1 class="display display-xl">Bienvenidos<br>a la Técnica 3</h1>
      <p class="hero__lead">Una secundaria pública donde se aprende haciendo: taller, laboratorio, salidas al río y proyectos que se presentan afuera.</p>
      <div class="hero__ctas">
        <a class="btn btn--primary" href="/institucional">Conocé la escuela</a>
        <a class="btn btn--outline" href="#">▶ Ver video con sonido</a>
      </div>

      <div class="hero__entries">
        <a class="card entry entry--highlight" href="/inscripciones">
          <span class="label">Inscripciones <?= $inscripciones['anio'] ?></span>
          <strong class="display">¿Querés sumarte?</strong>
          <span>Abiertas del <?= e($inscripciones['desde']) ?> al <?= e($inscripciones['hasta']) ?>.</span>
          <span class="arrow" aria-hidden="true">↘</span>
        </a>
        <a class="card entry" href="/ciclo-basico">
          <strong class="display">Termino la primaria</strong>
          <span>Ingreso a 1º y Ciclo Básico.</span>
          <span class="arrow" aria-hidden="true">↘</span>
        </a>
        <a class="card entry" href="/pases">
          <strong class="display">Me cambio de secundaria</strong>
          <span>Pases, equivalencias y vacantes.</span>
          <span class="arrow" aria-hidden="true">↘</span>
        </a>
        <a class="card entry" href="/carreras">
          <strong class="display">Termino 3º y elijo especialidad</strong>
          <span>Las 5 especialidades de 4º a 7º.</span>
          <span class="arrow" aria-hidden="true">↘</span>
        </a>
      </div>
    </div>
  </header>

  <section class="container tramites">
    <div class="section-head">
      <h2 class="display section-title">Trámites<br>más buscados</h2>
      <div class="section-head__aside">
        <p>Lo que alumnos y familias consultan seguido. ¿No está acá? Buscalo o escribinos.</p>
        <a class="btn btn--outline" href="/tramites">Ver todos los trámites</a>
      </div>
    </div>
    <div class="tramites__grid">
      <?php foreach ($tramites as $t): ?>
        <a class="card tile" href="<?= e($t['url']) ?>">
          <span class="label"><?= e($t['publico']) ?></span>
          <h3 class="display"><?= e($t['titulo']) ?></h3>
          <p><?= e($t['desc']) ?></p>
          <span class="arrow" aria-hidden="true">↘</span>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="especialidades">
    <div class="container">
      <div class="section-head">
        <h2 class="display section-title">Nuestras<br>especialidades</h2>
        <div class="section-head__aside">
          <p>Cada especialidad dura cuatro años, con taller, prácticas profesionalizantes y título técnico.</p>
          <a class="btn btn--outline" href="/carreras">Ver especialidades</a>
        </div>
      </div>
      <div class="especialidades__grid">
        <a class="card esp-card esp-card--basico" href="/ciclo-basico">
          <span class="label">1º a 3º año</span>
          <h3 class="display">Ciclo Básico</h3>
          <p>Todos pasan por todos los talleres. Así llegás a 3º sabiendo qué te gusta de verdad.</p>
          <span class="arrow" aria-hidden="true">↘</span>
        </a>
        <?php foreach ($especialidades as $esp): ?>
          <a class="card esp-card" href="/carreras/<?= e($esp['slug']) ?>">
            <img src="<?= asset('assets/img/' . $esp['img']) ?>" alt="<?= e($esp['nombre']) ?>">
            <div class="esp-card__body">
              <span class="label">4º a 7º año</span>
              <h3 class="display"><?= e($esp['nombre']) ?></h3>
              <p><?= e($esp['desc']) ?></p>
              <span class="arrow" aria-hidden="true">↘</span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="novedades">
    <div class="container">
      <div>
        <div class="novedades__head">
          <h2 class="display section-title">Noticias</h2>
          <a class="btn btn--outline" href="/noticias">Ver todas</a>
        </div>
        <a class="card nota-destacada" href="<?= e($destacada['url']) ?>">
          <img src="<?= asset('assets/img/' . $destacada['img']) ?>" alt="<?= e($destacada['alt']) ?>">
          <span class="nota-destacada__body">
            <span class="meta"><span class="tag"><?= e($destacada['categoria']) ?></span><?= e($destacada['fecha']) ?></span>
            <strong class="display"><?= e($destacada['titulo']) ?></strong>
            <span class="nota-destacada__bajada"><?= e($destacada['bajada']) ?></span>
            <span class="arrow" aria-hidden="true">↘</span>
          </span>
        </a>
        <div class="notas">
          <?php foreach ($notas as $n): ?>
            <a class="card nota" href="<?= e($n['url']) ?>">
              <span class="meta"><span class="tag<?= $n['importante'] ? ' tag--importante' : '' ?>"><?= e($n['categoria']) ?></span><?= e($n['fecha']) ?></span>
              <strong class="display"><?= e($n['titulo']) ?></strong>
              <span class="arrow" aria-hidden="true">↘</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <aside class="agenda">
        <h2 class="display section-title">Agenda</h2>
        <div class="agenda__list">
          <?php foreach ($agenda as $ev): ?>
            <a class="card evento" href="/agenda">
              <span class="display date-block"><strong><?= e($ev['dia']) ?></strong><span><?= e($ev['mes']) ?></span></span>
              <span class="evento__info"><strong class="display"><?= e($ev['titulo']) ?></strong><span><?= e($ev['lugar']) ?></span></span>
              <span class="arrow" aria-hidden="true">↘</span>
            </a>
          <?php endforeach; ?>
        </div>
      </aside>
    </div>
  </section>

  <section class="container escuela">
    <div>
      <h2 class="display section-title">Más que aulas.</h2>
      <p>Taller, laboratorio, salidas al río y proyectos que se presentan afuera. [Párrafo breve sobre la historia y el proyecto institucional.]</p>
      <a class="btn btn--primary" href="/institucional">Conocé la escuela</a>
    </div>
    <div class="escuela__fotos">
      <img class="ancha" src="<?= asset('assets/img/electromecanica.jpg') ?>" alt="Práctica en el taller de electrónica">
      <img class="alta" src="<?= asset('assets/img/kayak.jpg') ?>" alt="Alumno en salida de kayak">
      <img src="<?= asset('assets/img/programacion.jpg') ?>" alt="Código en una pantalla del laboratorio">
      <img src="<?= asset('assets/img/alimentos.jpg') ?>" alt="Práctica en el laboratorio de alimentos">
    </div>
  </section>
</main>
<?php require __DIR__ . '/../app/partials/footer.php'; ?>
