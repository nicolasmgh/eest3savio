<?php
/**
 * Página de una especialidad (/especialidades/{slug}): "la vitrina".
 * @var array $e  especialidad (materias_por_anio, diseno_curricular) con 'extra'
 */
$x = $e['extra'];
$titulo = $e['nombre'];
$css = ['css/paginas.css', 'css/especialidad.css'];
$js = ['js/paginas.js'];
$cierre = false;

// Proyectos de alumnos (Panel · Especialidades): los tres primeros van arriba, el resto en "Más proyectos".
// Sin cargar, se muestran las placas del diseño.
$cargados = array_map(static fn (array $p): array => [
    'img' => imagen($p['foto'] ?? null),
    'curso' => trim(($p['curso'] ?? '') . ' · ' . ($p['anio'] ?? ''), ' ·'),
    'nombre' => $p['nombre'] ?? '',
    'desc' => $p['desc'] ?? '',
    'autores' => $p['autores'] ?? '',
], $x['proyectos'] ?? []);
$molde = ['nombre' => '[Nombre del proyecto]', 'desc' => '[Una línea que cuente qué hace y para quién.]', 'autores' => '[Nombres de los alumnos] · [Lenguajes usados]'];
$proyectos = array_slice($cargados, 0, 3) ?: [
    ['img' => $e['imagen'], 'curso' => '[6º · AAAA]'] + $molde,
    ['img' => null, 'curso' => '[7º · AAAA]'] + $molde,
    ['img' => null, 'curso' => '[5º · AAAA]'] + $molde,
];
$mas = $cargados ? array_slice($cargados, 3) : [
    ['img' => $e['imagen'], 'curso' => '[5º · AAAA]'] + $molde,
    ['img' => null, 'curso' => '[6º · AAAA]'] + $molde,
    ['img' => null, 'curso' => '[7º · AAAA]'] + $molde,
];
$anios = [4, 5, 6, 7];
$materias = $e['materias_por_anio'] ?? [];
$largo = largo($e['nombre']) > 16;
?>
<!-- ARRANQUE: la vitrina, un proyecto de alumnos como portada -->
<header class="arranque arranque--profundo">
  <div class="contenedor esp-arranque">
    <div class="esp-arranque__texto">
      <p class="miga"><a href="/">Inicio</a> / <a href="/especialidades">Especialidades</a> / <?= e($e['nombre']) ?></p>
      <?php if (!empty($x['prefijo'])): ?>
      <p class="d esp-arranque__prefijo"><?= e($x['prefijo']) ?></p>
      <?php endif ?>
      <h1 class="d titulo-pagina esp-arranque__titulo<?= $largo ? ' esp-arranque__titulo--largo' : '' ?>"><?= e($e['nombre']) ?></h1>
      <p class="bajada esp-arranque__bajada"><?= e($x['bajada'] ?? $e['descripcion'] ?? '') ?></p>
      <p class="esp-arranque__datos">De 4º a 7º año · Título técnico<br>Con prácticas profesionalizantes</p>
    </div>
    <div class="esp-vitrina" data-carrusel>
      <?php foreach ($proyectos as $i => $p): ?>
      <figure class="esp-vitrina__item" data-carrusel-item<?= $i ? ' hidden' : '' ?>>
        <div class="esp-vitrina__foto">
          <?php if ($p['img']): ?><img src="<?= e($p['img']) ?>" alt="<?= e($cargados ? 'Foto del proyecto ' . $p['nombre'] : '[Descripción de la foto del proyecto]') ?>"><?php else: ?><span>[Foto]</span><?php endif ?>
        </div>
        <figcaption class="placa esp-vitrina__placa">
          <span class="etiqueta">Hecho por alumnos<?= $p['curso'] !== '' ? ' · ' . e($p['curso']) : '' ?></span>
          <strong><?= e($p['nombre']) ?></strong>
          <?php if ($p['desc'] !== ''): ?><span class="esp-vitrina__desc"><?= e($p['desc']) ?></span><?php endif ?>
          <?php if ($p['autores'] !== ''): ?><span class="esp-vitrina__autores"><?= e($p['autores']) ?></span><?php endif ?>
        </figcaption>
      </figure>
      <?php endforeach ?>
      <div class="esp-vitrina__control">
        <span data-carrusel-cuenta aria-live="polite">1 de <?= count($proyectos) ?></span>
        <button type="button" class="circulo" data-carrusel-prev aria-label="Proyecto anterior">←</button>
        <button type="button" class="circulo" data-carrusel-next aria-label="Proyecto siguiente">→</button>
      </div>
    </div>
  </div>
</header>

<!-- LO QUE VAS A HACER -->
<section class="seccion">
  <div class="contenedor columnas">
    <h2 class="d titulo-seccion">Lo que vas<br>a hacer</h2>
    <div class="esp-hacer">
      <?php foreach ($x['hacer'] ?? [] as [$t, $d]): ?>
      <div><h3 class="d"><?= e($t) ?></h3><p><?= e($d) ?></p></div>
      <?php endforeach ?>
    </div>
  </div>
</section>

<!-- AÑO POR AÑO -->
<section class="seccion seccion--celeste">
  <div class="contenedor">
    <div class="cabecera esp-anios__cabecera">
      <h2 class="d titulo-seccion">Año por año</h2>
      <?php if (!empty($e['diseno_curricular']['url'])): ?>
      <a class="bt bt--borde" href="<?= e($e['diseno_curricular']['url']) ?>">Diseño curricular (PDF)</a>
      <?php endif ?>
    </div>
    <div class="esp-anios__tabs" role="tablist" aria-label="Años">
      <?php foreach ($anios as $i => $a): ?>
      <button type="button" role="tab" class="esp-anio" id="tab-anio-<?= $a ?>" aria-controls="panel-anio-<?= $a ?>"
              aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"<?= $i === 0 ? '' : ' tabindex="-1"' ?>>
        <span class="d esp-anio__n"><?= $a ?>º</span><span class="esp-anio__h"><?= $i === 0 ? 'Primer año del ciclo superior' : ($a === 7 ? 'Último año' : '') ?></span>
      </button>
      <?php endforeach ?>
    </div>
    <?php foreach ($anios as $i => $a): [$eje, $taller] = $x['anios'][$i] ?? ['[Eje del año]', '[Qué se hace en el taller.]']; ?>
    <div class="esp-anios__panel" role="tabpanel" id="panel-anio-<?= $a ?>" aria-labelledby="tab-anio-<?= $a ?>"<?= $i === 0 ? '' : ' hidden' ?>>
      <div>
        <strong class="d esp-anios__eje"><?= e($eje) ?></strong>
        <ul class="esp-materias">
          <?php foreach ($materias[$a] ?? array_fill(0, 6, '[Materia]') as $m): ?>
          <li><?= e($m) ?></li>
          <?php endforeach ?>
        </ul>
      </div>
      <div class="esp-anios__taller">
        <span class="etiqueta">Taller del año</span>
        <p class="d"><?= e($taller) ?></p>
      </div>
    </div>
    <?php endforeach ?>
  </div>
</section>

<!-- CON EL TÍTULO PODÉS -->
<section class="seccion">
  <div class="contenedor columnas">
    <h2 class="d titulo-seccion">Con el título<br>podés</h2>
    <div class="esp-titulo">
      <div><h3 class="d titulo-bloque">Trabajar</h3><ul class="esp-lista"><?php foreach ($x['trabajar'] ?? [] as $t): ?><li><?= e($t) ?></li><?php endforeach ?></ul></div>
      <div><h3 class="d titulo-bloque">Seguir estudiando</h3><ul class="esp-lista"><?php foreach ($x['estudiar'] ?? [] as $t): ?><li><?= e($t) ?></li><?php endforeach ?></ul></div>
    </div>
  </div>
</section>

<!-- MÁS PROYECTOS DE ALUMNOS -->
<?php if ($mas): ?>
<section class="seccion seccion--profundo oscuro">
  <div class="contenedor">
    <div class="cabecera esp-mas__cabecera">
      <h2 class="d titulo-seccion">Más proyectos<br>de alumnos</h2>
      <a class="bt bt--borde-claro" href="/galeria">Ver todos</a>
    </div>
    <div class="proyectos">
      <?php foreach ($mas as $p): $img = $p['img']; ?>
      <a class="proyecto" href="/galeria">
        <span class="proyecto__foto"><span class="proyecto__img"<?= $img ? ' style="background-image: url(' . e($img) . ')"' : '' ?>><?= $img ? '' : '[Foto]' ?></span></span>
        <span class="placa"><?php if ($p['curso'] !== ''): ?><span class="etiqueta"><?= e($p['curso']) ?></span><?php endif ?><strong><?= e($p['nombre']) ?></strong></span>
      </a>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<!-- CIERRE PROPIO -->
<section class="cierre">
  <div class="contenedor">
    <h2 class="d titulo-seccion">¿Va con vos?</h2>
    <div class="cierre__botones">
      <a class="bt bt--navy" href="/inscripciones">Inscribite</a>
      <a class="bt bt--borde" href="/especialidades#como">Cómo se elige</a>
    </div>
  </div>
</section>
