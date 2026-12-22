<?php
/**
 * Panel · Escuela → Cursos y horarios (AdminCursos): grilla de 1º1 a 7º7 por año.
 * @var array<int, list<array>> $porAnio  anio => cursos (con especialidad y 'horario': grilla | pdf | null)
 * @var string $filtro  todos | manana | tarde | sin
 */
$layout = 'panel';
$panel = 'Escuela';
$titulo = 'Cursos y horarios';
$css = ['css/panel-config.css', 'css/panel-escuela.css'];
$filtros = ['todos' => 'Todos', 'manana' => 'Mañana', 'tarde' => 'Tarde', 'sin' => 'Sin horario'];
$horario = ['grilla' => 'Con horario', 'pdf' => 'Solo PDF', '' => 'Sin horario'];
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Escuela', 'activa' => 'Cursos y horarios']) ?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Cursos y horarios</h1>
  <a href="/admin/cursos/nueva" class="bt bt--amarillo">+ Nuevo curso</a>
</div>
<div class="pn-filtros">
  <nav class="pn-pildoras" aria-label="Filtrar">
    <?php foreach ($filtros as $v => $t): ?>
    <a href="/admin/cursos<?= $v !== 'todos' ? '?ver=' . $v : '' ?>" class="bt bt--borde"<?= $filtro === $v ? ' aria-current="true"' : '' ?>><?= $t ?></a>
    <?php endforeach ?>
  </nav>
  <p class="es-ref"><span><i class="es-ref__m"></i>Mañana</span><span><i class="es-ref__t"></i>Tarde</span><span><i class="es-ref__v"></i>Vespertino</span></p>
</div>

<?php if (!$porAnio): ?>
<p class="pn-vacio">Todavía no hay cursos cargados.</p>
<?php endif ?>
<div class="es-cursos">
  <?php foreach ($porAnio as $anio => $cursos): ?>
  <div class="es-fila">
    <div class="d es-fila__anio"><?= (int) $anio ?>º</div>
    <?php foreach ($cursos as $c):
      $apaga = $filtro !== 'todos' && !($filtro === $c['turno'] || ($filtro === 'sin' && !$c['horario']));
    ?>
    <a href="/admin/cursos/<?= (int) $c['id'] ?>" class="es-curso es-curso--<?= e($c['turno']) ?><?= $apaga ? ' es-curso--apagado' : '' ?>">
      <strong class="d"><?= (int) $c['anio'] ?>º<?= (int) $c['division'] ?></strong>
      <span><?= e($c['especialidad'] ?? ($c['anio'] <= 3 ? 'Ciclo Básico' : 'Sin especialidad')) ?></span>
      <span class="es-curso__horario<?= $c['horario'] ? ' es-curso__horario--si' : '' ?>"><?= $horario[$c['horario'] ?? ''] ?></span>
    </a>
    <?php endforeach ?>
  </div>
  <?php endforeach ?>
</div>
