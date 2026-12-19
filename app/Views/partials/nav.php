<?php /** @var bool $sobre  transparente sobre un hero oscuro; al scrollear pasa a blanca y fija */ ?>
<div class="nav-wrap<?= $sobre ? ' nav-wrap--sobre' : '' ?>" data-nav>
  <nav class="nav" aria-label="Principal">
    <a class="nav__marca" href="/">
      <img src="<?= e(asset('img/escudo.png')) ?>" alt="Escudo EEST Nº 3 Eva Perón" width="50" height="50">
      <span class="d">EEST Nº 3</span>
    </a>
    <div class="nav__links">
      <a href="/especialidades">Carreras ›</a>
      <a href="/alumnos">Alumnos ›</a>
      <a href="/familias">Familias ›</a>
      <a href="/institucional">Institucional ›</a>
      <a href="/noticias">Novedades ›</a>
    </div>
    <div class="nav__acciones">
      <a href="/contacto">Contacto</a>
      <a href="/buscar" aria-label="Buscar"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg></a>
      <a class="btn nav__ingresar" href="/campus/ingresar"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>Ingresar</a>
      <a class="btn btn--amarillo nav__inscripciones" href="/inscripciones">Inscripciones</a>
    </div>
  </nav>
</div>
