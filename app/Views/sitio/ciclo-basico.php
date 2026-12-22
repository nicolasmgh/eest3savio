<?php
/**
 * Ciclo Básico (/ciclo-basico): "tres escalones".
 * Zonas: intro (texto con formato), imagen. El resto sale del diseño hasta que tenga zona.
 * @var array $zonas  @var array $periodos  @var list<array> $especialidades
 */
$titulo = 'Ciclo Básico';
$css = ['css/paginas.css', 'css/ciclo-basico.css'];
$cierre = false;

$intro = zona($zonas, 'intro', '<p>Los tres primeros años son iguales para todos. Cursás las materias de la secundaria y además pasás por los talleres de todas las especialidades.</p>');
$imagen = zona($zonas, 'imagen');
$primero = periodo($periodos, 'primero');
$cuarto = periodo($periodos, 'reinscripcion'); // la especialidad se elige al reinscribirse para 4º
$cursada = [
    ['A la mañana o a la tarde,', 'Aula', 'Las materias de toda secundaria: Lengua, Matemática, Ciencias, Historia y más.'],
    ['con las manos,', 'Taller', 'Rotás por los talleres: carpintería, electricidad, informática y más. [Ajustar a los talleres reales.]'],
    ['y algunos días, de vuelta.', 'Contraturno', 'Algunos días se vuelve a la escuela en el otro turno. [Días y horarios.]'],
];
$proyectos = [
    ['curso' => '[1º · Taller de carpintería]', 'img' => '/img/especialidades/electromecanica.jpg'],
    ['curso' => '[2º · Ciencias Naturales]', 'img' => null],
    ['curso' => '[3º · Taller de electricidad]', 'img' => null],
];
?>
<!-- ARRANQUE: tres escalones hasta elegir -->
<header class="arranque cb-arranque">
  <div class="contenedor">
    <p class="miga"><a href="/">Inicio</a> / Ciclo Básico</p>
    <div class="cb-escalones">
      <div class="cb-escalones__texto">
        <p class="d cb-escalones__antetitulo">De 1º a 3º año</p>
        <h1 class="d titulo-pagina">Ciclo<br>Básico</h1>
        <div class="bajada cb-escalones__bajada"><?= $intro ?></div>
      </div>
      <ol class="cb-escalones__lista" role="list">
        <li class="cb-escalon cb-escalon--1"><span class="d">1º</span><p>Llegás, conocés la escuela y empezás a pasar por los talleres.</p></li>
        <li class="cb-escalon cb-escalon--2"><span class="d">2º</span><p>Seguís rotando y te vas dando cuenta de qué te gusta.</p></li>
        <li class="cb-escalon cb-escalon--3"><span class="d">3º</span><p>Terminás el ciclo y elegís la especialidad que vas a cursar de 4º a 7º.</p>
          <a class="bt bt--amarillo" href="/especialidades">Ver las especialidades</a></li>
      </ol>
    </div>
  </div>
</header>

<!-- CÓMO ES LA CURSADA -->
<section class="seccion seccion--navy oscuro">
  <div class="contenedor">
    <?php if ($imagen): ?>
    <img class="cb-foto" src="<?= e($imagen['url']) ?>" alt="<?= e($imagen['alt'] ?? '') ?>">
    <?php else: ?>
    <div class="cb-foto cb-foto--vacia">[Foto del Ciclo Básico]</div>
    <?php endif ?>
    <h2 class="d titulo-seccion cb-cursada__titulo">Cómo es la cursada</h2>
    <div class="cb-cursada">
      <?php foreach ($cursada as [$ante, $t, $d]): ?>
      <div><span class="bajada-grande"><?= e($ante) ?></span><h3 class="d"><?= e($t) ?></h3><p><?= e($d) ?></p></div>
      <?php endforeach ?>
    </div>
  </div>
</section>

<!-- Y EN 3º, ELEGÍS: las tarjetas de la Home -->
<section class="seccion seccion--celeste">
  <div class="contenedor">
    <div class="cabecera">
      <h2 class="d titulo-seccion">Y en 3º,<br>elegís</h2>
      <p class="cb-elegis__texto">Son <?= count($especialidades) ?: 'cinco' ?> especialidades, de 4º a 7º, y las conociste todas en el taller.</p>
    </div>
    <?= \App\Core\View::partial('tarjetas-especialidades', [
      'especialidades' => $especialidades,
      'primera' => ['href' => '/especialidades', 'etiqueta' => 'Al terminar 3º', 'titulo' => 'Cómo se elige',
                    'texto' => 'Cómo funciona la elección y qué tener en cuenta.' . ($cuarto ? ' Se elige del ' . fecha($cuarto['apertura'], 'd/m') . ' al ' . fecha($cuarto['cierre'], 'd/m') . '.' : ' [Fechas.]')],
    ]) ?>
  </div>
</section>

<!-- HECHO EN EL CICLO BÁSICO: uno grande y dos chicos -->
<section class="seccion seccion--profundo oscuro">
  <div class="contenedor">
    <div class="columnas columnas--abajo cb-hecho__cabecera">
      <h2 class="d titulo-seccion">Hecho en el<br>Ciclo Básico</h2>
      <div class="cb-hecho__bajada">
        <p class="bajada">Lo primero que arman en el taller y en el aula, antes de elegir especialidad.</p>
        <a class="bt bt--borde-claro" href="/galeria">Ver todos</a>
      </div>
    </div>
    <div class="cb-hecho">
      <?php foreach ($proyectos as $i => $p): ?>
      <?php if ($i === 1): ?><div class="cb-hecho__chicos"><?php endif ?>
      <a class="proyecto<?= $i === 0 ? ' proyecto--grande' : '' ?>" href="/galeria">
        <span class="proyecto__foto"><span class="proyecto__img"<?= $p['img'] ? ' style="background-image: url(' . e($p['img']) . ')"' : '' ?>><?= $p['img'] ? '' : '[Foto]' ?></span></span>
        <span class="placa"><span class="etiqueta"><?= e($p['curso']) ?></span><strong>[Nombre del proyecto]</strong><?php if ($i === 0): ?><span class="placa__desc">[Qué es, en una línea.]</span><?php endif ?></span>
      </a>
      <?php endforeach ?>
      </div>
    </div>
  </div>
</section>

<!-- CIERRE PROPIO -->
<section class="cierre">
  <div class="contenedor">
    <div>
      <h2 class="d titulo-seccion cb-cierre__titulo">Anotate a 1º año</h2>
      <p class="cb-cierre__texto"><?php if ($primero): ?><?= $primero['abierto'] ? 'Inscripciones abiertas' : 'Inscripciones' ?> del <?= e(fecha($primero['apertura'], 'd/m')) ?> al <?= e(fecha($primero['cierre'], 'd/m')) ?>.<?php else: ?>Inscripciones: [fechas a confirmar].<?php endif ?></p>
    </div>
    <a class="bt bt--navy" href="/inscripciones">Ver requisitos y fechas</a>
  </div>
</section>
