<?php
/**
 * Home (diseño Home-v6, desktop).
 * @var array $config
 * @var ?string $video
 * @var array $inscripciones  períodos vigentes
 * @var array $tramites_destacados
 * @var array $especialidades
 * @var array $noticias  hasta 3 (la primera va destacada)
 * @var array $agenda    hasta 4 próximos eventos
 * @var array $galeria   últimas fotos de álbumes publicados
 */
$titulo = null;
$css = ['css/home.css'];
$js = ['js/home.js'];
$navSobre = true;

// Tarjeta amarilla: prioriza el ingreso a 1º; si no, el primer período vigente.
$periodo = null;
foreach ($inscripciones as $p) {
    if ($p['tipo'] === 'primero') { $periodo = $p; break; }
}
$periodo ??= $inscripciones[0] ?? null;

$publicoTramite = ['alumnos' => 'Alumnos', 'familias' => 'Familias', 'ambos' => 'Alumnos y familias'];
$tramites = array_slice($tramites_destacados, 0, 4);
$destacada = $noticias[0] ?? null;
$otrasNoticias = array_slice($noticias, 1, 2);
$anchosFoto = [760, 280, 420, 300, 480, 480]; // ritmo de la tira (se repite)
?>
<!-- ================================================= HERO CON VIDEO -->
<header class="hero">
  <?php if ($video): ?>
  <video class="hero__video" src="<?= e($video) ?>" poster="<?= e($config['home_video_poster'] ?? asset('video/home.jpg')) ?>" muted loop playsinline preload="auto" aria-hidden="true" data-video-fondo></video>
  <?php else: ?>
  <img class="hero__video" src="<?= e($config['home_video_poster'] ?? asset('video/home.jpg')) ?>" alt="">
  <?php endif ?>
  <span class="hero__velo" aria-hidden="true"></span>

  <div class="hero__cuerpo contenedor">
    <p class="hero__lugar">EEST Nº 3 Eva Perón · Maquinista Savio</p>
    <h1 class="d hero__titulo">Bienvenidos<br>a la Técnica 3</h1>
    <p class="hero__bajada">Una secundaria pública donde se aprende haciendo: taller, laboratorio, salidas al río y proyectos que se presentan afuera.</p>
    <div><a class="btn btn--amarillo" href="/institucional">Conocé la escuela</a></div>

    <div class="hero__accesos">
      <a class="card acceso acceso--amarillo" href="/inscripciones">
        <span class="eyebrow">Inscripciones <?= e((string) ($periodo['ciclo_lectivo'] ?? (date('Y') + 1))) ?></span>
        <strong class="d acceso__titulo-grande">¿Querés sumarte?</strong>
        <span class="acceso__texto">
          <?php if ($periodo): ?>
            <?= $periodo['abierto'] ? 'Abiertas' : 'Abren' ?> del <?= e(fecha($periodo['apertura'], 'd/m')) ?> al <?= e(fecha($periodo['cierre'], 'd/m')) ?>.
          <?php else: ?>
            Te avisamos cuando abran.
          <?php endif ?>
        </span>
        <span class="ar acceso__flecha">↘</span>
      </a>
      <a class="card acceso" href="/ciclo-basico">
        <strong class="d acceso__titulo">Termino la primaria</strong>
        <span class="acceso__texto">Ingreso a 1º y Ciclo Básico.</span>
        <span class="ar acceso__flecha">↘</span>
      </a>
      <a class="card acceso" href="/pases">
        <strong class="d acceso__titulo">Me cambio de secundaria</strong>
        <span class="acceso__texto">Pases, equivalencias y vacantes.</span>
        <span class="ar acceso__flecha">↘</span>
      </a>
      <a class="card acceso" href="/especialidades">
        <strong class="d acceso__titulo">Termino 3º y elijo especialidad</strong>
        <span class="acceso__texto">Las <?= count($especialidades) ?: 5 ?> especialidades de 4º a 7º.</span>
        <span class="ar acceso__flecha">↘</span>
      </a>
    </div>
  </div>
</header>

<!-- ================================================= TRÁMITES MÁS BUSCADOS -->
<?php if ($tramites): ?>
<section class="contenedor home-tramites">
  <div class="seccion-cabecera">
    <h2 class="d titulo-seccion">Trámites<br>más buscados</h2>
    <div class="seccion-cabecera__texto">
      <p>Lo que alumnos y familias consultan seguido. ¿No está acá? Buscalo o escribinos.</p>
      <a class="btn btn--borde" href="/tramites">Ver todos los trámites</a>
    </div>
  </div>
  <div class="tramites">
    <?php foreach ($tramites as $t): ?>
    <a class="card tramite" href="/tramites/<?= e($t['slug']) ?>">
      <span class="eyebrow tramite__publico"><?= e($publicoTramite[$t['publico']] ?? '') ?></span>
      <h3 class="d tramite__titulo"><?= e($t['titulo']) ?></h3>
      <?php if (!empty($t['resumen'])): ?>
      <p class="tramite__texto"><?= e($t['resumen']) ?></p>
      <?php endif ?>
      <span class="ar tramite__flecha">↘</span>
    </a>
    <?php endforeach ?>
  </div>
</section>
<?php endif ?>

<!-- ================================================= ESPECIALIDADES -->
<section class="home-especialidades">
  <div class="contenedor">
    <div class="seccion-cabecera">
      <h2 class="d titulo-seccion">Nuestras<br>especialidades</h2>
      <div class="seccion-cabecera__texto">
        <p>Cada especialidad dura cuatro años, con taller, prácticas profesionalizantes y título técnico.</p>
        <a class="btn btn--borde" href="/especialidades">Ver especialidades</a>
      </div>
    </div>
    <div class="especialidades">
      <a class="card esp esp--basico" href="/ciclo-basico">
        <span class="eyebrow esp__anios">1º a 3º año</span>
        <h3 class="d esp__titulo-basico">Ciclo Básico</h3>
        <p class="esp__texto-basico">Todos pasan por todos los talleres. Así llegás a 3º sabiendo qué te gusta de verdad.</p>
        <span class="ar esp__flecha">↘</span>
      </a>
      <?php foreach ($especialidades as $esp): ?>
      <a class="card esp" href="/especialidades/<?= e($esp['slug']) ?>">
        <?php if ($esp['imagen']): ?>
        <img class="esp__img" src="<?= e($esp['imagen']) ?>" alt="" loading="lazy">
        <?php else: ?>
        <span class="esp__img esp__img--vacia" aria-hidden="true"></span>
        <?php endif ?>
        <span class="esp__cuerpo">
          <span class="eyebrow esp__anios">4º a 7º año</span>
          <h3 class="d esp__titulo"><?= e($esp['nombre']) ?></h3>
          <?php if ($esp['descripcion']): ?>
          <p class="esp__texto"><?= e($esp['descripcion']) ?></p>
          <?php endif ?>
          <span class="ar esp__flecha">↘</span>
        </span>
      </a>
      <?php endforeach ?>
    </div>
  </div>
</section>

<!-- ================================================= NOTICIAS Y AGENDA -->
<section class="home-novedades">
  <div class="contenedor novedades">
    <div class="novedades__noticias">
      <div class="novedades__cabecera">
        <h2 class="d titulo-seccion">Noticias</h2>
        <a class="btn btn--borde-chico" href="/noticias">Ver todas</a>
      </div>
      <?php if ($destacada): ?>
      <a class="card nota-destacada" href="/noticias/<?= e($destacada['slug']) ?>">
        <?php if ($destacada['portada']): ?>
        <img class="nota-destacada__img" src="<?= e($destacada['portada']) ?>" alt="" loading="lazy">
        <?php else: ?>
        <span class="nota-destacada__img nota-destacada__img--vacia" aria-hidden="true"></span>
        <?php endif ?>
        <span class="nota-destacada__cuerpo">
          <?= \App\Core\View::partial('nota-meta', ['n' => $destacada]) ?>
          <strong class="d nota-destacada__titulo"><?= e($destacada['titulo']) ?></strong>
          <?php if ($destacada['bajada']): ?>
          <span class="nota-destacada__bajada"><?= e($destacada['bajada']) ?></span>
          <?php endif ?>
          <span class="ar flecha-amarilla">↘</span>
        </span>
      </a>
      <?php else: ?>
      <p class="novedades__vacio">Todavía no hay noticias publicadas.</p>
      <?php endif ?>
      <?php if ($otrasNoticias): ?>
      <div class="notas">
        <?php foreach ($otrasNoticias as $n): ?>
        <a class="card nota" href="/noticias/<?= e($n['slug']) ?>">
          <?= \App\Core\View::partial('nota-meta', ['n' => $n]) ?>
          <strong class="d nota__titulo"><?= e($n['titulo']) ?></strong>
          <span class="ar flecha-amarilla">↘</span>
        </a>
        <?php endforeach ?>
      </div>
      <?php endif ?>
    </div>

    <aside class="novedades__agenda" aria-labelledby="titulo-agenda">
      <h2 class="d titulo-seccion" id="titulo-agenda">Agenda</h2>
      <div class="agenda">
        <?php foreach ($agenda as $ev): ?>
        <a class="card evento" href="/agenda/<?= e($ev['slug']) ?>">
          <span class="d evento__fecha">
            <strong><?= e(fecha($ev['inicio'], 'j')) ?></strong>
            <span><?= e(mes_corto((int) fecha($ev['inicio'], 'n'))) ?></span>
          </span>
          <span class="evento__cuerpo">
            <strong class="d evento__titulo"><?= e($ev['titulo']) ?></strong>
            <span class="evento__lugar"><?= e($ev['lugar'] ?: ($ev['todo_el_dia'] ? 'Todo el día' : fecha($ev['inicio'], 'H:i') . ' h')) ?></span>
          </span>
          <span class="ar flecha-amarilla">↘</span>
        </a>
        <?php endforeach ?>
        <?php if (!$agenda): ?>
        <p class="novedades__vacio">No hay eventos próximos.</p>
        <?php endif ?>
      </div>
    </aside>
  </div>
</section>

<!-- ================================================= GALERÍA -->
<?php if ($galeria): ?>
<section class="home-galeria">
  <div class="contenedor seccion-cabecera">
    <h2 class="d titulo-seccion">Más que aulas.</h2>
    <div class="galeria__controles">
      <div class="seccion-cabecera__texto">
        <p>Fotos y videos de talleres, laboratorios, salidas y proyectos.</p>
        <a class="btn btn--borde" href="/galeria">Ver galería</a>
      </div>
      <div class="galeria__flechas">
        <button type="button" class="galeria__flecha" aria-label="Fotos anteriores" data-tira-prev>←</button>
        <button type="button" class="galeria__flecha" aria-label="Fotos siguientes" data-tira-next>→</button>
      </div>
    </div>
  </div>
  <div class="galeria__marco">
    <div class="tira" data-tira>
      <?php foreach ($galeria as $i => $f): ?>
      <a class="foto" href="/galeria/<?= e($f['album_slug']) ?>" draggable="false" style="width: <?= $anchosFoto[$i % count($anchosFoto)] ?>px">
        <img src="<?= e($f['url']) ?>" alt="<?= e($f['alt'] ?? '') ?>" draggable="false" loading="lazy">
        <span class="foto__pie">
          <span class="foto__textos">
            <span class="eyebrow foto__album"><?= e($f['album']) ?></span>
            <?php if (!empty($f['alt'])): ?>
            <strong class="d foto__titulo"><?= e($f['alt']) ?></strong>
            <?php endif ?>
          </span>
          <span class="ar">↘</span>
        </span>
      </a>
      <?php endforeach ?>
    </div>
    <span class="cursor-arrastre" aria-hidden="true" data-cursor>Arrastrá</span>
  </div>
</section>
<?php endif ?>
