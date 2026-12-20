<?php
/**
 * Alumnos (/alumnos): lo que viene, mi horario por curso (año + división) y todo para alumnos.
 * @var array $zonas  intro
 * @var list<array> $eventos  próximos eventos para alumnos
 * @var ?array $mesas  próximo evento con etiqueta Mesas (para la píldora)
 * @var list<array> $cursos  1º1 a 7º7, cada uno con su turno
 * @var list<array> $tramites  trámites de alumnos
 * @var ?array $convivencia  PDF del código de convivencia
 */
$titulo = 'Alumnos';
$css = ['css/paginas.css', 'css/alumnos.css'];
$js = ['js/paginas.js', 'js/alumnos.js'];
$cierre = false;

$intro = zona($zonas, 'intro', '<p>Lo del día a día en la escuela: lo que viene, tu horario, las mesas y los trámites.</p>'); // HTML ya limpio (panel)
$hm = static fn (?string $t): ?string => $t ? substr($t, 0, 5) : null;
$turnos = ['manana' => 'mañana', 'tarde' => 'tarde', 'vespertino' => 'vespertino'];

// Cada curso, ya con los textos que se muestran (el JS solo los copia al panel).
$datosCursos = array_map(static fn (array $c): array => [
    'anio'        => (int) $c['anio'],
    'division'    => (int) $c['division'],
    'nombre'      => $c['anio'] . 'º' . $c['division'],
    'ciclo'       => $c['anio'] <= 3 ? 'Ciclo Básico' : 'Ciclo Superior · ' . ($c['especialidad'] ?? '[Especialidad]'),
    'turno'       => 'Turno ' . ($turnos[$c['turno']] ?? $c['turno']),
    'entrada'     => $hm($c['entrada'] ?? null) ?? '[HH:MM]',
    'salida'      => $hm($c['salida'] ?? null) ?? '[HH:MM]',
    'contraturno' => ($c['contraturno'] ?? null) ?: '[Días y horario]',
    'taller'      => ($c['taller'] ?? null) ?: '[Taller de este año]',
    'preceptor'   => ($c['preceptor'] ?? null) ?: '[Nombre]',
    'pdf'         => $c['horario_pdf'] ?? null,
], $cursos);
$actual = $datosCursos[0] ?? null;
$anios = array_values(array_unique(array_column($datosCursos, 'anio')));
$divisiones = $actual ? array_values(array_filter($datosCursos, fn ($c) => $c['anio'] === $actual['anio'])) : [];

// Todo para alumnos: los trámites de la base más los accesos fijos de la página.
$todo = array_map(fn ($t) => [
    'titulo' => $t['titulo'],
    'texto'  => $t['bajada'] ?? '',
    'href'   => '/tramites/' . $t['slug'],
], $tramites);
$todo[] = ['titulo' => 'Horarios', 'texto' => 'Por curso, con talleres y contraturnos.', 'href' => '#horario'];
$todo[] = ['titulo' => 'Calendario escolar', 'texto' => 'Feriados, recesos y cierres de trimestre.', 'href' => '/agenda'];
if ($convivencia) {
    $todo[] = ['titulo' => 'Código de convivencia', 'texto' => 'Normas, derechos y responsabilidades.', 'href' => $convivencia['ruta']];
}
$todo[] = ['titulo' => 'Boletín y asistencia', 'texto' => 'Próximamente, desde tu cuenta.', 'href' => '/campus/ingresar'];
// La ficha lleva al trámite de mesas (etiqueta Mesas) si está cargado.
$tMesas = array_values(array_filter($tramites, fn ($t) => ($t['etiqueta'] ?? '') === 'Mesas'))[0] ?? null;
$linkMesas = $tMesas ? '/tramites/' . $tMesas['slug'] : '/agenda';
$mitad = (int) ceil(count($todo) / 2);
$columnas = [array_slice($todo, 0, $mitad), array_slice($todo, $mitad)];
?>
<!-- ARRANQUE navy, con los accesos a caballo -->
<header class="arranque arranque--navy arranque--ficha">
  <div class="contenedor">
    <div class="arranque__grilla">
      <div>
        <p class="miga"><a href="/">Inicio</a> / Alumnos</p>
        <h1 class="d titulo-pagina">Alumnos</h1>
      </div>
      <div>
        <?php if ($mesas): ?>
        <p class="estado">Mesas: anotate hasta el <?= e(fecha($mesas['fin'] ?: $mesas['inicio'], 'd/m')) ?></p>
        <?php endif ?>
        <div class="bajada"><?= $intro ?></div>
      </div>
    </div>
    <nav class="ficha ficha--links" aria-label="Lo más buscado">
      <a href="<?= e($linkMesas) ?>"><span><span class="etiqueta">Lo más buscado</span><strong>Mesas y previas</strong></span><span class="flecha" aria-hidden="true">↘</span></a>
      <a href="#horario"><span><span class="etiqueta">Por curso</span><strong>Mi horario</strong></span><span class="flecha" aria-hidden="true">↘</span></a>
      <a href="/agenda"><span><span class="etiqueta">Fechas</span><strong>Calendario escolar</strong></span><span class="flecha" aria-hidden="true">↘</span></a>
    </nav>
  </div>
</header>

<!-- LO QUE VIENE: sale de la agenda -->
<section class="seccion tras-ficha" id="lo-que-viene">
  <div class="contenedor">
    <div class="cabecera-col">
      <h2 class="d titulo-seccion">Lo que viene</h2>
      <div class="cabecera-col__der">
        <p class="bajada al-bajada">Las próximas fechas que te tocan. Las mismas de la agenda, filtradas para alumnos.</p>
        <a href="/agenda" class="bt bt--chico bt--borde">Ver agenda</a>
      </div>
    </div>
    <?php if ($eventos): ?>
    <ul class="agenda-lista">
      <?php foreach ($eventos as $ev): $d = new DateTimeImmutable($ev['inicio']); ?>
      <li>
        <span class="fecha-cuadro"><b><?= $d->format('d') ?></b><span><?= e(mes_corto((int) $d->format('n'))) ?></span></span>
        <a href="/agenda/<?= e($ev['slug']) ?>"><strong><?= e($ev['titulo']) ?></strong><?php
          $sub = $ev['descripcion'] ?? $ev['lugar'] ?? null; if ($sub): ?><small><?= e($sub) ?></small><?php endif ?></a>
        <?php if (!empty($ev['etiqueta'])): ?><span class="tag"><?= e($ev['etiqueta']) ?></span><?php else: ?><span></span><?php endif ?>
      </li>
      <?php endforeach ?>
    </ul>
    <?php else: ?>
    <p class="bajada">No hay fechas cargadas por ahora. Mirá la <a class="link-en-texto" href="/agenda">agenda completa</a>.</p>
    <?php endif ?>
  </div>
</section>

<!-- MI HORARIO: cada curso (año + división) tiene su turno y su horario -->
<section id="horario" class="seccion seccion--celeste">
  <div class="contenedor">
    <div class="cabecera-col">
      <h2 class="d titulo-seccion">Mi horario</h2>
      <p class="bajada">Elegí tu año y tu división: cada curso tiene su turno y su horario.</p>
    </div>
    <?php if ($actual): ?>
    <div class="al-elegir" data-horario>
      <div>
        <span class="etiqueta al-elegir__lb" id="lb-anio">Año</span>
        <div class="chips" role="group" aria-labelledby="lb-anio" data-anios>
          <?php foreach ($anios as $a): ?>
          <button type="button" class="chip" data-anio="<?= $a ?>" aria-pressed="<?= $a === $actual['anio'] ? 'true' : 'false' ?>"><?= $a ?>º</button>
          <?php endforeach ?>
        </div>
      </div>
      <div>
        <span class="etiqueta al-elegir__lb" id="lb-div">División</span>
        <div class="chips" role="group" aria-labelledby="lb-div" data-divisiones>
          <?php foreach ($divisiones as $c): ?>
          <button type="button" class="chip" data-division="<?= $c['division'] ?>" aria-pressed="<?= $c === $actual ? 'true' : 'false' ?>"><?= $c['division'] ?></button>
          <?php endforeach ?>
        </div>
      </div>
    </div>
    <div class="al-horario" aria-live="polite">
      <div class="al-horario__izq">
        <span class="etiqueta" data-c="ciclo"><?= e($actual['ciclo']) ?></span>
        <h3 class="d titulo-seccion al-horario__curso">Curso <span data-c="nombre"><?= e($actual['nombre']) ?></span></h3>
        <p class="bajada-grande al-horario__turno"><span data-c="turno"><?= e($actual['turno']) ?></span>, con talleres y contraturno.</p>
        <div class="al-horario__bt">
          <a href="<?= e($actual['pdf'] ?? '#') ?>" class="bt bt--amarillo" data-c-pdf<?= $actual['pdf'] ? '' : ' hidden' ?>>Descargar horario (PDF)</a>
          <p class="al-horario__sin" data-c-sinpdf<?= $actual['pdf'] ? ' hidden' : '' ?>>El horario en PDF de este curso todavía no está cargado.</p>
        </div>
      </div>
      <dl class="al-horario__datos">
        <div><dt class="etiqueta">Entrada</dt><dd data-c="entrada"><?= e($actual['entrada']) ?></dd></div>
        <div><dt class="etiqueta">Salida</dt><dd data-c="salida"><?= e($actual['salida']) ?></dd></div>
        <div><dt class="etiqueta">Contraturno</dt><dd data-c="contraturno"><?= e($actual['contraturno']) ?></dd></div>
        <div><dt class="etiqueta">Taller</dt><dd data-c="taller"><?= e($actual['taller']) ?></dd></div>
        <div><dt class="etiqueta">Preceptor/a</dt><dd data-c="preceptor"><?= e($actual['preceptor']) ?></dd></div>
      </dl>
    </div>
    <script type="application/json" id="cursos-datos"><?= json_encode($datosCursos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
    <?php else: ?>
    <p class="bajada">Los horarios por curso todavía no están cargados.</p>
    <?php endif ?>
  </div>
</section>

<!-- TODO PARA ALUMNOS -->
<section class="seccion" id="tramites">
  <div class="contenedor">
    <div class="cabecera-col">
      <h2 class="d titulo-seccion">Todo para alumnos</h2>
      <p class="bajada">Trámites e información de siempre.</p>
    </div>
    <div class="dos-columnas">
      <?php foreach ($columnas as $col): ?>
      <ul class="filas">
        <?php foreach ($col as $t): ?>
        <li><a href="<?= e($t['href']) ?>"><span><strong><?= e($t['titulo']) ?></strong><?php if ($t['texto']): ?><small><?= e($t['texto']) ?></small><?php endif ?></span><span class="flecha" aria-hidden="true">↘</span></a></li>
        <?php endforeach ?>
      </ul>
      <?php endforeach ?>
    </div>
  </div>
</section>

<!-- CIERRE profundo: tu cuenta -->
<section class="seccion seccion--profundo oscuro" id="cuenta">
  <div class="contenedor columnas columnas--abajo">
    <h2 class="d titulo-seccion">Tu cuenta</h2>
    <div class="cabecera-col__der">
      <p class="bajada al-cuenta">Entrás con tu legajo. La primera vez, la contraseña es tu DNI y te pide cambiarla. Pronto vas a ver ahí tu boletín y tu asistencia.</p>
      <a href="/campus/ingresar" class="bt bt--borde-claro">Ingresar</a>
    </div>
  </div>
</section>
<div class="filete"></div>
