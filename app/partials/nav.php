<?php
/** @var bool $navOverlay  true en la home: nav transparente sobre el video */
/** @var string $seccion  sección activa (carreras, alumnos, familias, institucional, novedades) */
$navOverlay = $navOverlay ?? false;
$seccion = $seccion ?? '';
$items = [
    'carreras' => ['Carreras', '/carreras'],
    'alumnos' => ['Alumnos', '/alumnos'],
    'familias' => ['Familias', '/familias'],
    'institucional' => ['Institucional', '/institucional'],
    'novedades' => ['Novedades', '/noticias'],
];
?>
<nav class="site-nav<?= $navOverlay ? ' site-nav--overlay' : '' ?>" data-nav aria-label="Principal">
  <div class="container site-nav__inner">
    <a class="site-nav__brand" href="/">
      <img src="<?= asset('assets/img/escudo.png') ?>" alt="Escudo EEST Nº 3 Eva Perón">
      <span class="display">EEST Nº 3</span>
    </a>
    <div class="site-nav__menu">
      <?php foreach ($items as $clave => [$texto, $url]): ?>
        <a href="<?= $url ?>"<?= $seccion === $clave ? ' aria-current="page"' : '' ?>><?= $texto ?> ›</a>
      <?php endforeach; ?>
    </div>
    <div class="site-nav__actions">
      <a href="/contacto">Contacto</a>
      <a href="/buscar" aria-label="Buscar">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
      </a>
      <a class="btn btn--outline" href="/ingresar">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
        Ingresar
      </a>
      <a class="btn btn--primary" href="/inscripciones">Inscripciones</a>
    </div>
  </div>
</nav>
