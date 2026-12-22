<?php
/**
 * Prácticas profesionalizantes (/practicas).
 * @var array $zonas  intro (html), horario, lugares[{titulo,frase,texto}], reglas[{titulo,texto}], referente
 * @var list<array> $faq  preguntas de la categoría "practicas"
 */
$titulo = 'Prácticas profesionalizantes';
$css = ['css/paginas.css', 'css/practicas.css'];
$js = ['js/paginas.js', 'js/practicas.js'];
$cierre = false;

$intro = zona($zonas, 'intro', '<p>En 7º ponés a prueba lo que aprendiste con un trabajo o un proyecto de verdad.</p>');
$horario = zona($zonas, 'horario', '');
$lugares = zona($zonas, 'lugares', []) ?: [];
$reglas = zona($zonas, 'reglas', []) ?: [];
$referente = zona($zonas, 'referente', 'preceptoría');

// 200 horas: un cuadrado por día; arranca en 4 h por día (el JS recalcula al cambiar).
const PR_HORAS = 200;
$h = 4;
$dias = (int) ceil(PR_HORAS / $h);
$colores = ['var(--sobre-oscuro)', 'var(--sobre-oscuro-2)', 'var(--azul)', 'var(--navy)'];
?>
<header class="arranque">
  <div class="contenedor">
    <p class="miga"><a href="/">Inicio</a> / <a href="/especialidades">Especialidades</a> / Prácticas profesionalizantes</p>
    <h1 class="d titulo-pagina">Prácticas<br>profesionalizantes</h1>
    <div class="bajada-grande pr-bajada"><?= $intro /* HTML ya limpio (panel) */ ?></div>
  </div>
</header>

<section class="seccion seccion--celeste">
  <div class="contenedor" data-horas="<?= PR_HORAS ?>">
    <div class="columnas columnas--abajo">
      <h2 class="d titulo-seccion">200 horas,<br>como mínimo</h2>
      <div class="pr-calc">
        <p class="bajada" aria-live="polite">Con <span data-h><?= $h ?></span> horas por día, de lunes a viernes, las completás en <b data-semanas><?= (int) ceil($dias / 5) ?> semanas</b>.</p>
        <div>
          <span class="etiqueta" id="pr-horas">Horas por día</span>
          <div class="pr-horas" role="group" aria-labelledby="pr-horas">
            <?php foreach ([2, 3, 4] as $x): ?>
            <button type="button" class="pr-hora" aria-pressed="<?= $x === $h ? 'true' : 'false' ?>" data-hora="<?= $x ?>"><?= $x ?></button>
            <?php endforeach ?>
          </div>
        </div>
      </div>
    </div>
    <div class="pr-cal" role="img" aria-label="<?= $dias ?> días de práctica de <?= $h ?> horas, repartidos en <?= (int) ceil($dias / 5) ?> semanas" data-cal>
      <div class="pr-cal__dias" aria-hidden="true"><span>Lunes</span><span>Martes</span><span>Miércoles</span><span>Jueves</span><span>Viernes</span></div>
      <div class="pr-cal__sem" data-sem>
        <?php for ($i = 0; $i < $dias; $i++): ?><span style="background: <?= $colores[min(3, intdiv($i * $h, 50))] ?>"></span><?php endfor ?>
      </div>
    </div>
    <div class="pr-ref" aria-hidden="true">
      <span><i style="--c: var(--sobre-oscuro)"></i>Primeras 50 horas</span><span><i style="--c: var(--sobre-oscuro-2)"></i>Hasta 100</span><span><i style="--c: var(--azul)"></i>Hasta 150</span><span><i style="--c: var(--navy)"></i>Hasta 200</span>
    </div>
    <p class="pr-nota">Cada cuadrado es un día. El máximo permitido es de 4 horas por día y 20 por semana.<?= $horario !== '' ? ' ' . e($horario) : '' ?></p>
  </div>
</section>

<?php if ($lugares): ?>
<section class="seccion seccion--celeste-2">
  <div class="contenedor">
    <h2 class="d titulo-seccion pr-titulo">Dónde se hacen</h2>
    <div class="pr-lugares">
      <?php foreach ($lugares as $l): ?>
      <div>
        <h3 class="d titulo-bloque"><?= e($l['titulo'] ?? '') ?></h3>
        <div>
          <?php if (!empty($l['frase'])): ?><p class="bajada-grande"><?= e($l['frase']) ?></p><?php endif ?>
          <?php if (!empty($l['texto'])): ?><p><?= e($l['texto']) ?></p><?php endif ?>
        </div>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<?php if ($reglas): ?>
<section class="seccion seccion--navy oscuro">
  <div class="contenedor columnas">
    <div>
      <h2 class="d titulo-seccion">Qué tenés<br>que saber</h2>
      <p class="bajada pr-reglas__bajada">Valen para todas las escuelas técnicas de la provincia.</p>
      <p class="pr-reglas__norma">Resolución 5356/2024 de la Dirección General de Cultura y Educación.</p>
    </div>
    <div class="pr-reglas">
      <?php foreach ($reglas as $r): ?>
      <div><h3 class="d titulo-tarjeta"><?= e($r['titulo'] ?? '') ?></h3><p><?= e($r['texto'] ?? '') ?></p></div>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<?php if ($faq): ?>
<section class="seccion seccion--profundo oscuro">
  <div class="contenedor columnas">
    <div>
      <h2 class="d titulo-seccion">Lo que se preguntan en 7º</h2>
      <p class="bajada pr-preg__bajada">¿Te quedó otra duda? Hablá con <?= e($referente) ?>.</p>
      <a href="/faq" class="link">Todas las preguntas</a>
    </div>
    <?= \App\Core\View::partial('faq', ['preguntas' => $faq, 'amarillo' => true, 'tarjeta' => true, 'abrirPrimera' => true]) ?>
  </div>
</section>
<?php endif ?>

<section class="cierre">
  <div class="contenedor">
    <div>
      <h2 class="d titulo-seccion">¿Tenés una empresa<br>o un taller?</h2>
      <p class="pr-cierre__texto">Recibí a estudiantes de 7º para que hagan sus prácticas con vos.</p>
    </div>
    <a href="/empresas" class="bt bt--navy">Escribinos</a>
  </div>
</section>
