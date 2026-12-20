<?php
/**
 * Pases (/pases): "Me cambio de secundaria", las cuatro preguntas en orden.
 * Zonas: intro (texto con formato), requisitos (lista de {texto}). Vacantes: tabla vacante.
 * @var array $zonas  @var array $periodos  @var array $config
 */
$titulo = 'Pases';
$css = ['css/paginas.css', 'css/pases.css'];
$js = ['js/paginas.js'];
$cierre = false;

$intro = zona($zonas, 'intro', '<p>Si ya cursás en otra secundaria, podés pasarte a la técnica. Estas son las preguntas que nos hacen siempre, en el orden en que te las vas a hacer.</p>');
$docs = array_map(fn ($r) => is_array($r) ? ($r['texto'] ?? '') : (string) $r, zona($zonas, 'requisitos', [
    ['texto' => 'DNI del estudiante y del adulto responsable'], ['texto' => 'Constancia de pase'],
    ['texto' => 'Analítico parcial / boletín'], ['texto' => '[Otro documento]'],
]));
$pase = periodo($periodos, 'pase');
$vacantes = $pase['vacantes'] ?? [];
$horario = $config['horario_atencion'] ?? '[días y horario]';
$telefono = $config['contacto_telefono'] ?? '[teléfono]';

$pasos = [
    ['Consultá si hay vacante', '<p>Llamá o pasá por secretaría y decí a qué año querés entrar. Si es de 4º en adelante, también qué especialidad. <a class="link-en-texto" href="#q2">Ver vacantes</a></p>'],
    ['Pedí el pase en tu escuela', '<p>En tu escuela actual te dan la constancia de pase.</p>'
        . '<div class="conector"><b>y</b><div><h4>El analítico parcial</h4><p>O el boletín, con las materias que ya aprobaste. [Cuánto suele tardar.]</p></div></div>'],
    ['Presentá los papeles en secretaría', '<p>Con un adulto responsable, en el horario de secretaría: ' . e($horario) . '. <a class="link-en-texto" href="#q3">Qué tenés que llevar</a></p>'],
    ['Equivalencias', '<p>La escuela revisa lo que cursaste y te dice qué te falta.</p>'
        . '<div class="conector"><b>o</b><div><h4>Si venís de otra técnica</h4><p>[Materias que cambian según la especialidad.]</p></div></div>'
        . '<div class="conector"><b>o</b><div><h4>Si venís de una escuela no técnica</h4><p>[Talleres y materias técnicas de años anteriores.] <a class="link-en-texto" href="#q4">Cómo se resuelve</a></p></div></div>'],
];
?>
<!-- ARRANQUE: las cuatro preguntas que se hace quien se cambia -->
<header class="arranque">
  <div class="contenedor pa-arranque">
    <div>
      <p class="miga"><a href="/">Inicio</a> / Pases</p>
      <h1 class="d titulo-pagina pa-arranque__titulo">Me cambio de secundaria</h1>
      <div class="pa-arranque__bajada"><?= $intro ?></div>
    </div>
    <ul class="pa-indice">
      <li><a href="#q1"><span><span class="pa-indice__color" style="--c: #fff"></span>¿Cómo es el trámite?</span><i>↓</i></a></li>
      <li><a href="#q2"><span><span class="pa-indice__color" style="--c: var(--gris-fondo)"></span>¿Hay lugar?</span><i>↓</i></a></li>
      <li><a href="#q3"><span><span class="pa-indice__color" style="--c: var(--borde)"></span>¿Qué llevo a secretaría?</span><i>↓</i></a></li>
      <li><a href="#q4"><span><span class="pa-indice__color" style="--c: var(--navy)"></span>¿Y lo que no cursé?</span><i>↓</i></a></li>
    </ul>
  </div>
</header>

<!-- 1 · ¿CÓMO ES EL TRÁMITE? -->
<section class="seccion pa-q1" id="q1">
  <div class="contenedor columnas">
    <h2 class="d titulo-pregunta fijo">¿Cómo es el trámite?</h2>
    <?= \App\Core\View::partial('paso-a-paso', ['id' => 'pase', 'intro' => 'Cuatro pasos, entre tu escuela y la nuestra.', 'pasos' => $pasos, 'resultado' => 'Empezás a cursar', 'grande' => true]) ?>
  </div>
</section>

<!-- 2 · ¿HAY LUGAR? -->
<section class="seccion seccion--celeste" id="q2">
  <div class="contenedor columnas">
    <h2 class="d titulo-pregunta">¿Hay lugar?</h2>
    <div>
      <p class="pa-texto">Depende del año y, de 4º en adelante, de la especialidad.<?php if ($pase): ?> Estas son las vacantes para <?= e((string) $pase['ciclo_lectivo']) ?>.<?php endif ?> Igual, consultá antes de venir: cambian a lo largo del año.</p>
      <div class="pa-vacantes">
        <?php for ($a = 1; $a <= 7; $a++): $n = $vacantes[$a] ?? null; ?>
        <div><span class="d pa-vacantes__anio"><?= $a ?>º</span><span class="pa-vacantes__n"><?= $n === null ? '[N] lugares' : ($n === 0 ? 'Sin lugar' : $n . ($n === 1 ? ' lugar' : ' lugares')) ?></span></div>
        <?php endfor ?>
      </div>
      <div class="pa-vacantes__grupos"><span>Ciclo Básico</span><span>Por especialidad · ver detalle</span></div>
      <p class="pa-actualizado">Actualizado al [DD/MM].</p>
    </div>
  </div>
</section>

<!-- 3 · ¿QUÉ LLEVO A SECRETARÍA? -->
<section class="seccion seccion--celeste-2" id="q3">
  <div class="contenedor columnas">
    <h2 class="d titulo-pregunta">¿Qué llevo a secretaría?</h2>
    <div>
      <p class="pa-texto">Todo esto, con un adulto responsable, en el horario de secretaría: <?= e($horario) ?>.</p>
      <ul class="lista-cuadros"><?php foreach ($docs as $d): ?><li><?= e($d) ?></li><?php endforeach ?></ul>
    </div>
  </div>
</section>

<!-- 4 · ¿Y LO QUE NO CURSÉ? -->
<section class="seccion seccion--navy oscuro" id="q4">
  <div class="contenedor columnas">
    <h2 class="d titulo-pregunta">¿Y lo que no cursé?</h2>
    <div>
      <p class="pa-texto">La escuela revisa tu analítico y te dice qué te falta. Cómo se resuelve depende de dónde venís.</p>
      <div class="pa-equivalencias">
        <div><h3 class="d">De otra técnica</h3><p>[Cómo se resuelve: materias que cambian según la especialidad.]</p></div>
        <div><h3 class="d">De una escuela no técnica</h3><p>[Cómo se resuelve: talleres y materias técnicas de años anteriores. Si se rinden, se cursan en contraturno o se compensan.]</p></div>
      </div>
    </div>
  </div>
</section>

<!-- ¿OTRA PREGUNTA? -->
<section class="seccion--profundo oscuro">
  <div class="contenedor columnas pa-otra">
    <h2 class="d titulo-seccion">¿Otra pregunta?</h2>
    <div class="pa-otra__fila">
      <p class="bajada">Secretaría: <?= e($telefono) ?> · <?= e($horario) ?>. También podés escribirnos.</p>
      <a class="bt bt--amarillo" href="/contacto">Escribinos</a>
    </div>
  </div>
</section>
<div class="filete"></div>
