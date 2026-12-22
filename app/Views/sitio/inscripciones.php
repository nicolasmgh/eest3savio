<?php
/**
 * Inscripciones (/inscripciones): tres caminos según desde dónde venís.
 * Zonas: intro (texto con formato). Fechas: periodo_inscripcion.
 * @var array $zonas  @var array $periodos  @var list<array> $faq  @var array $config
 */
$ciclo = (int) ($periodos[0]['ciclo_lectivo'] ?? (date('Y') + 1));
$titulo = 'Inscripciones ' . $ciclo;
$css = ['css/paginas.css', 'css/inscripciones.css'];
$js = ['js/paginas.js'];

$intro = zona($zonas, 'intro', '<p>Elegí desde dónde venís y te mostramos solo lo que te toca: fechas, pasos y papeles.</p>');
$horario = $config['horario_atencion'] ?? '[horario]';
$horario = en_oracion($horario); // va en medio de una oración
$dm = fn (?array $p, string $campo) => $p ? fecha($p[$campo], 'd/m') : '[DD/MM]';

$primero = periodo($periodos, 'primero');
$cuarto = periodo($periodos, 'cuarto');
$pase = periodo($periodos, 'pase');
// La píldora habla de la inscripción a 1º (la de todos los años); 4º y pases tienen sus fechas en su pestaña
[$estado, $hayAbierta] = estado_periodo($primero);
// Inscripción online (/inscripcion): abierta si alguno de los tres períodos lo está.
$abiertoOnline = fn (?array $p) => $p && $p['abierto'];
$online = array_filter([$primero, $cuarto, $pase], $abiertoOnline);
$abreOnline = array_filter([$primero, $cuarto, $pase], fn ($p) => $p && !$p['abierto']);
$abreOnline = $abreOnline ? min(array_column($abreOnline, 'apertura')) : null;
$anotate = fn (?array $p) => $abiertoOnline($p) ? 'Online, desde esta página, o en secretaría, de ' . $horario . '.' : 'En secretaría, de ' . $horario . '. Online, cuando abra la inscripción.';

$caminos = [
    ['id' => 'primero', 'etiqueta' => 'Termino la primaria', 'nombre' => '1º año',
     'intro' => 'Entrás al Ciclo Básico: tres años con materias y talleres antes de elegir especialidad.',
     'abre' => $dm($primero, 'apertura'), 'cierra' => $dm($primero, 'cierre'),
     'pasos' => [['Revisá los requisitos', 'Tener [edad] y terminar 6º grado en ' . ($ciclo - 1) . '.'], ['Juntá los papeles', 'Los de la lista de al lado.'],
                 ['Anotate', $anotate($primero)], ['Esperá la confirmación', 'Te avisamos si hay vacante y en qué turno.']],
     'docs' => ['DNI del estudiante y del adulto responsable', 'Partida de nacimiento', 'Certificado de 6º grado [o constancia de cursada]', '[Otro documento]'],
     'link' => '/ciclo-basico', 'linkT' => 'Cómo es el Ciclo Básico'],
    ['id' => 'cuarto', 'etiqueta' => 'Termino 3º', 'nombre' => '4º año',
     'intro' => 'Elegís una de las cinco especialidades. Si venís del Ciclo Básico de la escuela, solo tenés que elegir.',
     'abre' => $dm($cuarto, 'apertura'), 'cierra' => $dm($cuarto, 'cierre'),
     'pasos' => [['Conocé las especialidades', 'Mirá qué se hace en cada una y qué salidas tiene.'], ['Elegí y anotate', 'En secretaría o con tu preceptor, hasta el ' . $dm($cuarto, 'cierre') . '.'],
                 ['Asignación', 'Si una especialidad tiene más pedidos que lugares: [criterio].'], ['Confirmación', 'Te avisamos en qué especialidad quedaste.']],
     'docs' => ['Boletín de 3º año', '[Formulario de elección]', 'DNI del estudiante', '[Otro documento]'],
     'link' => '/especialidades', 'linkT' => 'Cómo elegir especialidad'],
    ['id' => 'pase', 'etiqueta' => 'Vengo de otra escuela', 'nombre' => 'Pase',
     'intro' => 'Podés entrar en cualquier año, si hay vacante. Lo que no cursaste se resuelve con equivalencias.',
     'abre' => 'Todo el año', 'cierra' => 'Si hay vacante',
     'pasos' => [['Consultá la vacante', 'Llamá o pasá por secretaría.'], ['Pedí el pase', 'En tu escuela actual: constancia y analítico parcial.'],
                 ['Presentá los papeles', 'En secretaría, con un adulto responsable.'], ['Equivalencias', 'Te decimos qué te falta y cómo ponerte al día.']],
     'docs' => ['DNI del estudiante y del adulto responsable', 'Constancia de pase', 'Analítico parcial / boletín', '[Otro documento]'],
     'link' => '/pases', 'linkT' => 'Todo sobre los pases'],
];
$faq = $faq ?: [
    ['pregunta' => '¿Hay vacantes para todos?', 'respuesta' => '[Respuesta de la escuela]'],
    ['pregunta' => '¿Puedo elegir el turno?', 'respuesta' => '[Respuesta de la escuela]'],
    ['pregunta' => '¿Cuándo se elige la especialidad?', 'respuesta' => 'Al terminar el Ciclo Básico, en 3º año.'],
    ['pregunta' => '¿Qué pasa si me inscribo fuera de fecha?', 'respuesta' => '[Respuesta de la escuela]'],
];
?>
<!-- ARRANQUE: título y tres caminos según desde dónde venís -->
<header class="arranque">
  <div class="contenedor">
    <p class="miga"><a href="/">Inicio</a> / Inscripciones</p>
    <div class="in-arranque">
      <h1 class="d titulo-pagina">Inscripciones <?= $ciclo ?></h1>
      <div>
        <p class="estado<?= $hayAbierta ? '' : ' estado--prox' ?> in-arranque__estado"><?= e($estado) ?></p>
        <div class="bajada"><?= $intro ?></div>
      </div>
    </div>
    <div class="pestanas" role="tablist" aria-label="Desde dónde venís" style="--n: 3">
      <?php foreach ($caminos as $i => $c): ?>
      <button type="button" role="tab" class="pestana" id="tab-<?= $c['id'] ?>" aria-controls="camino-<?= $c['id'] ?>"
              aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"<?= $i === 0 ? '' : ' tabindex="-1"' ?>>
        <span class="etiqueta"><?= e($c['etiqueta']) ?></span><strong><?= e($c['nombre']) ?></strong>
      </button>
      <?php endforeach ?>
    </div>
    <?php foreach ($caminos as $i => $c): ?>
    <div class="panel in-panel" role="tabpanel" id="camino-<?= $c['id'] ?>" aria-labelledby="tab-<?= $c['id'] ?>"<?= $i === 0 ? '' : ' hidden' ?>>
      <div>
        <p class="bajada-grande in-panel__intro"><?= e($c['intro']) ?></p>
        <h3 class="d in-panel__titulo">Paso a paso</h3>
        <ol class="in-pasos">
          <?php foreach ($c['pasos'] as $k => [$t, $d]): ?>
          <li><b class="in-pasos__n in-pasos__n--<?= $k + 1 ?>"><?= $k + 1 ?></b><div><strong><?= e($t) ?></strong><span><?= e($d) ?></span></div></li>
          <?php endforeach ?>
        </ol>
      </div>
      <div>
        <div class="in-fechas">
          <div><span class="etiqueta">Abre</span><strong><?= e($c['abre']) ?></strong></div>
          <div><span class="etiqueta">Cierra</span><strong><?= e($c['cierra']) ?></strong></div>
        </div>
        <h3 class="d in-panel__titulo">Qué tenés que traer</h3>
        <ul class="in-docs"><?php foreach ($c['docs'] as $d): ?><li><?= e($d) ?></li><?php endforeach ?></ul>
        <a class="in-panel__link" href="<?= e($c['link']) ?>"><?= e($c['linkT']) ?> <span class="ar" aria-hidden="true">↘</span></a>
      </div>
    </div>
    <?php endforeach ?>
  </div>
</header>

<!-- PREGUNTAS FRECUENTES -->
<section class="seccion">
  <div class="contenedor columnas">
    <div>
      <h2 class="d titulo-seccion in-faq__titulo">Preguntas frecuentes</h2>
      <a class="bt bt--chico bt--borde" href="/faq">Ver todas</a>
    </div>
    <?= \App\Core\View::partial('faq', ['preguntas' => $faq]) ?>
  </div>
</section>

<!-- INSCRIPCIÓN ONLINE: botón al formulario si hay un período abierto; si no, cuándo abre -->
<section class="seccion--celeste" id="online">
  <div class="contenedor in-online">
    <div>
      <h2 class="d titulo-seccion in-online__titulo">Inscripción online</h2>
      <?php if ($online): ?>
      <p class="bajada">Completala desde acá en unos 5 minutos y guardá el código que te damos para seguir el estado. Si preferís, acercate a la escuela de <?= e($horario) ?>.</p>
      <?php else: ?>
      <p class="bajada">Vas a poder hacerla desde acá cuando abra la inscripción. Mientras tanto, acercate a la escuela de <?= e($horario) ?>.</p>
      <?php endif ?>
    </div>
    <?php if ($online): ?>
    <a class="bt bt--amarillo in-online__boton" href="/inscripcion">Inscribirme online</a>
    <?php else: ?>
    <span class="estado estado--prox in-online__estado"><?= $abreOnline ? 'Abre el ' . e(fecha($abreOnline, 'd/m')) : 'Todavía sin fecha' ?></span>
    <?php endif ?>
  </div>
</section>
