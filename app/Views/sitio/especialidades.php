<?php
/**
 * Termino 3º y elijo especialidad (/especialidades).
 * @var list<array> $especialidades  con 'extra' (config/especialidades.php)
 * @var ?array $periodo  período de reinscripción vigente (ahí se elige la especialidad)
 * @var list<array> $faq  categoría especialidades
 */
$titulo = 'Termino 3º y elijo especialidad';
$css = ['css/paginas.css', 'css/especialidades.css'];
$js = ['js/paginas.js'];
$cierre = false;

[$estado, $abierta] = estado_periodo($periodo, 'Elegís hasta el');
$periodoTexto = $periodo ? 'Del ' . fecha($periodo['apertura'], 'd/m') . ' al ' . fecha($periodo['cierre'], 'd/m') : '[Período de elección]';

$pasos = [
    ['Conocé las cinco', '<p>Pasá por los talleres, mirá los proyectos y preguntá a los profes. [Charlas o talleres abiertos: fechas.]</p>'],
    ['Elegí al reinscribirte', '<p>Es una pregunta más de la <a href="/reinscripcion">reinscripción online</a>, hasta el ' . e($periodo ? fecha($periodo['cierre'], 'd/m') : '[DD/MM]') . '. No hay otro trámite.</p>'],
    ['Asignación', '<p>Si una especialidad tiene más pedidos que lugares: [criterio de la escuela].</p>'],
    ['Confirmación', '<p>Te avisamos por correo en qué especialidad quedaste, y lo ves en el Campus.</p>'],
];
// Preguntas del diseño mientras la escuela no cargue las suyas
$faq = $faq ?: [
    ['pregunta' => '¿Puedo cambiar de especialidad después?', 'respuesta' => '[Respuesta de la escuela]'],
    ['pregunta' => '¿Las especialidades tienen el mismo turno?', 'respuesta' => '[Respuesta de la escuela]'],
    ['pregunta' => '¿Qué pasa si no entro en la que elegí?', 'respuesta' => '[Respuesta de la escuela]'],
    ['pregunta' => 'Vengo de otra escuela, ¿puedo elegir?', 'respuesta' => 'Sí, si hay vacante en esa especialidad. Mirá la página de Pases.'],
];
?>
<!-- ARRANQUE en navy; la ficha queda a caballo entre el arranque y el blanco -->
<header class="arranque arranque--navy t3-arranque">
  <div class="contenedor">
    <div class="t3-arranque__grilla">
      <div>
        <p class="miga"><a href="/">Inicio</a> / Especialidades</p>
        <h1 class="d titulo-pagina">Termino 3º y elijo especialidad</h1>
      </div>
      <div>
        <p class="estado<?= $abierta ? '' : ' estado--prox' ?> t3-arranque__estado"><?= e($estado) ?></p>
        <p class="bajada">Al terminar el Ciclo Básico elegís en qué especialidad vas a cursar de 4º a 7º. Probá cada una acá abajo.</p>
      </div>
    </div>
    <dl class="ficha">
      <div><dt class="etiqueta">Cuándo se elige</dt><dd class="d"><?= e($periodoTexto) ?></dd></div>
      <div><dt class="etiqueta">Cómo</dt><dd class="d">[Formulario / en preceptoría]</dd></div>
      <div><dt class="etiqueta">Cupos</dt><dd class="d">[Vacantes por especialidad]</dd></div>
    </dl>
  </div>
</header>

<!-- PROBALAS: pestañas por especialidad y panel navy -->
<section class="seccion t3-probalas">
  <div class="contenedor">
    <div class="pestanas" role="tablist" aria-label="Especialidades" style="--n: <?= count($especialidades) ?>">
      <?php foreach ($especialidades as $i => $esp): ?>
      <button type="button" role="tab" class="pestana" id="tab-<?= e($esp['slug']) ?>" aria-controls="panel-<?= e($esp['slug']) ?>"
              aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"<?= $i === 0 ? '' : ' tabindex="-1"' ?>>
        <span class="etiqueta"><?= e($esp['extra']['area'] ?? '') ?></span><strong><?= e($esp['nombre']) ?></strong>
      </button>
      <?php endforeach ?>
    </div>
    <?php foreach ($especialidades as $i => $esp): $x = $esp['extra']; ?>
    <div class="panel t3-panel" role="tabpanel" id="panel-<?= e($esp['slug']) ?>" aria-labelledby="tab-<?= e($esp['slug']) ?>"<?= $i === 0 ? '' : ' hidden' ?>>
      <div class="t3-panel__foto">
        <?php if ($esp['imagen']): ?>
        <img src="<?= e($esp['imagen']) ?>" alt="" loading="<?= $i === 0 ? 'eager' : 'lazy' ?>">
        <?php endif ?>
        <div class="placa">
          <span class="etiqueta">Proyecto de alumnos</span>
          <strong>[Nombre del proyecto]</strong>
          <span class="placa__chico">[Curso] · [Autores]</span>
        </div>
      </div>
      <div class="t3-panel__texto">
        <h2 class="d titulo-seccion"><?= e($esp['nombre']) ?></h2>
        <p class="bajada-grande"><?= e($esp['descripcion'] ?? '') ?></p>
        <dl class="t3-datos">
          <div><dt>En el taller</dt><dd><?= e($x['taller'] ?? '[En el taller]') ?></dd></div>
          <div><dt>Título</dt><dd><?= e($esp['titulo_otorgado'] ?: '[Título]') ?></dd></div>
          <div><dt>Para trabajar en</dt><dd><?= e($x['trabajo'] ?? '[Para trabajar en]') ?></dd></div>
        </dl>
        <div class="t3-panel__botones">
          <a class="bt bt--borde-claro" href="/especialidades/<?= e($esp['slug']) ?>">Conocer la especialidad</a>
          <a class="bt bt--amarillo" href="#como">Cómo se elige</a>
        </div>
      </div>
    </div>
    <?php endforeach ?>
  </div>
</section>

<!-- ¿CÓMO SE ELIGE? -->
<section class="seccion seccion--celeste" id="como">
  <div class="contenedor columnas">
    <h2 class="d titulo-pregunta fijo">¿Cómo se elige?</h2>
    <?= \App\Core\View::partial('paso-a-paso', ['id' => 'elegir', 'intro' => 'Cuatro pasos, durante 3º año.', 'pasos' => $pasos, 'resultado' => 'Empezás 4º']) ?>
  </div>
</section>

<!-- ¿TODAVÍA NO SABÉS? + PREGUNTAS -->
<section class="seccion seccion--profundo oscuro">
  <div class="contenedor columnas">
    <div>
      <h2 class="d titulo-seccion t3-dudas__titulo">¿Todavía no sabés cuál?</h2>
      <p class="bajada t3-dudas__texto">Es normal. Pasá por los talleres, preguntá a los profes de cada especialidad o hablá con [preceptoría / equipo de orientación].</p>
      <a class="bt bt--amarillo" href="/contacto">Hablar con alguien</a>
    </div>
    <?= \App\Core\View::partial('faq', ['preguntas' => $faq, 'amarillo' => true]) ?>
  </div>
</section>
<div class="filete"></div>
