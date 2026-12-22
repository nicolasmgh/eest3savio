<?php
/**
 * Inscripción online (/inscripcion): una pregunta por pantalla (patrón GOV.UK).
 * Envía por fetch a POST /inscripcion (InscripcionService) y muestra el código.
 * Sin JavaScript se ven todas las preguntas juntas, en orden.
 * @var array $periodos  períodos vigentes con vacantes
 * @var list<array> $especialidades
 * @var string $csrf
 * @var array $config
 */
$titulo = 'Inscripción online';
$css = ['css/paginas.css', 'css/formulario.css', 'css/inscripcion.css'];
$js = ['js/inscripcion.js'];
$cierre = false;

$ciclo = (int) ($periodos[0]['ciclo_lectivo'] ?? (date('Y') + 1));
$horario = $config['horario_atencion'] ?? '[horario]';
$horario = en_oracion($horario);

$tipos = [
    'primero' => ['1º año', 'Termina la primaria este año'],
    'cuarto'  => ['4º año', 'Viene de otra escuela a hacer la especialidad'],
    'pase'    => ['Otro año', 'Se cambia de escuela (pase)'],
];
$abiertos = array_filter(array_map(fn ($t) => periodo($periodos, $t), array_keys($tipos)), fn ($p) => $p && $p['abierto']);
$pase = periodo($periodos, 'pase');
$vacantesPase = $pase['vacantes'] ?? [];

$opcion = function (string $name, string $value, string $titulo, string $detalle = '', bool $deshabilitada = false, ?string $id = null): string {
    $id ??= $name . '-' . $value;
    return '<label class="op' . ($deshabilitada ? ' op--off' : '') . '" for="' . e($id) . '">'
        . '<input type="radio" class="op__input" id="' . e($id) . '" name="' . e($name) . '" value="' . e($value) . '"' . ($deshabilitada ? ' disabled' : '') . '>'
        . '<span class="op__radio" aria-hidden="true"></span>'
        . '<span><strong>' . e($titulo) . '</strong>' . ($detalle !== '' ? '<small>' . e($detalle) . '</small>' : '') . '</span></label>';
};
?>
<div class="fi-barra">
  <div class="contenedor">
    <div class="fi-barra__fila">
      <p class="fi-barra__miga"><a href="/inscripciones">Inscripciones <?= $ciclo ?></a> / Inscripción online</p>
      <p class="fi-barra__nota">Se guarda sola en este navegador. Podés seguir otro día.</p>
    </div>
    <ol class="fi-progreso" data-progreso hidden>
      <li data-parte="0"><span></span>Año</li>
      <li data-parte="1"><span></span>Estudiante</li>
      <li data-parte="2"><span></span>Adulto responsable</li>
      <li data-parte="3"><span></span>Turno</li>
      <li data-parte="4"><span></span>Revisar</li>
    </ol>
  </div>
</div>

<div class="contenedor fi-cuerpo">
  <div class="fi-principal">
  <?php if (!$abiertos): ?>
    <section class="fi-paso">
      <h1 class="d titulo-pregunta fi-pregunta">La inscripción online no está abierta</h1>
      <p class="fi-sub">Mirá las fechas de cada inscripción y qué tenés que llevar.</p>
      <a class="bt bt--amarillo" href="/inscripciones">Ver fechas y requisitos</a>
    </section>
  <?php else: ?>
    <button type="button" class="link fi-volver" data-volver hidden>← Volver</button>

    <form class="fi-form" method="post" action="/inscripcion" novalidate data-inscripcion>
      <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
      <input type="hidden" name="aspirante_nacimiento" value="">
      <div class="fi-trampa" aria-hidden="true"><label>Sitio web <input type="text" name="sitio_web" tabindex="-1" autocomplete="off"></label></div>

      <!-- Año -->
      <section class="fi-paso" data-paso="anio" data-parte="0">
        <h1 class="d titulo-pregunta fi-pregunta">¿A qué año se anota?</h1>
        <p class="fi-sub">Elegí una. Si se cambia de escuela en medio del año, también es por acá.</p>
        <fieldset class="fi-ops" data-campo="tipo">
          <legend class="visually-hidden">Año al que se anota</legend>
          <?php foreach ($tipos as $tipo => [$t, $d]):
            $p = periodo($periodos, $tipo);
            $off = !$p || !$p['abierto'];
            $d = $off ? ($p ? 'La inscripción abre el ' . fecha($p['apertura'], 'd/m') : 'La inscripción no está abierta') : $d; ?>
          <?= $opcion('tipo', $tipo, $t, $d, $off) ?>
          <?php endforeach ?>
        </fieldset>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- Año del pase y especialidad (solo si hace falta) -->
      <section class="fi-paso" data-paso="detalle" data-parte="0">
        <h1 class="d titulo-pregunta fi-pregunta" data-detalle-titulo>¿A qué año pide el pase?</h1>
        <p class="fi-sub">De 4º en adelante, también la especialidad.</p>
        <fieldset class="fi-ops fi-ops--anios" data-campo="anio" data-solo="pase">
          <legend class="lb">Año</legend>
          <?php for ($a = 1; $a <= 7; $a++):
            $n = $vacantesPase[$a] ?? null; ?>
          <?= $opcion('anio', (string) $a, $a . 'º año', $n === null ? '' : ($n === 0 ? 'Sin vacantes' : $n . ($n === 1 ? ' vacante' : ' vacantes')), $n === 0) ?>
          <?php endfor ?>
        </fieldset>
        <fieldset class="fi-ops" data-campo="especialidad_id" data-solo="especialidad">
          <legend class="lb">Especialidad</legend>
          <?php foreach ($especialidades as $esp): ?>
          <?= $opcion('especialidad_id', (string) $esp['id'], $esp['nombre'], '', false, 'esp-' . $esp['id']) ?>
          <?php endforeach ?>
        </fieldset>
        <div class="fi-campos" data-solo="otra-escuela">
          <div class="campo" data-campo="escuela_procedencia">
            <label class="lb" for="f-escuela">Escuela de la que viene</label>
            <input class="in" id="f-escuela" name="escuela_procedencia" maxlength="150" autocomplete="off">
            <p class="hint">Nombre y localidad. Si no la sabés exacta, como la conozcas.</p>
          </div>
        </div>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- Nombre -->
      <section class="fi-paso" data-paso="nombre" data-parte="1">
        <h1 class="d titulo-pregunta fi-pregunta">¿Cómo se llama el estudiante?</h1>
        <p class="fi-sub">Escribilo como figura en el DNI, con todos los nombres.</p>
        <div class="fi-campos">
          <div class="campo" data-campo="aspirante_nombre"><label class="lb" for="f-nombre">Nombres</label><input class="in" id="f-nombre" name="aspirante_nombre" maxlength="80" autocomplete="off" required></div>
          <div class="campo" data-campo="aspirante_apellido"><label class="lb" for="f-apellido">Apellidos</label><input class="in" id="f-apellido" name="aspirante_apellido" maxlength="80" autocomplete="off" required></div>
        </div>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- DNI y nacimiento -->
      <section class="fi-paso" data-paso="dni" data-parte="1">
        <h1 class="d titulo-pregunta fi-pregunta">¿Cuál es su DNI?</h1>
        <p class="fi-sub">Sin puntos. Con el DNI después podés consultar cómo va la inscripción.</p>
        <div class="fi-campos">
          <div class="campo" data-campo="aspirante_dni"><label class="lb" for="f-dni">DNI del estudiante</label><input class="in fi-corto" id="f-dni" name="aspirante_dni" inputmode="numeric" maxlength="10" autocomplete="off" required></div>
          <fieldset class="campo" data-campo="aspirante_nacimiento">
            <legend class="lb">Fecha de nacimiento</legend>
            <div class="fi-fecha">
              <label><span class="visually-hidden">Día</span><input class="in" data-fecha="dia" inputmode="numeric" maxlength="2" placeholder="Día"></label>
              <label><span class="visually-hidden">Mes</span><input class="in" data-fecha="mes" inputmode="numeric" maxlength="2" placeholder="Mes"></label>
              <label><span class="visually-hidden">Año</span><input class="in fi-fecha__anio" data-fecha="anio" inputmode="numeric" maxlength="4" placeholder="Año"></label>
            </div>
          </fieldset>
        </div>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- Adulto responsable -->
      <section class="fi-paso" data-paso="adulto" data-parte="2">
        <h1 class="d titulo-pregunta fi-pregunta">¿Quién es el adulto responsable?</h1>
        <p class="fi-sub">La persona que firma y a la que llamamos si pasa algo.</p>
        <div class="fi-campos">
          <div class="campo" data-campo="responsables[0][nombre]"><label class="lb" for="f-r-nombre">Nombre y apellido</label><input class="in" id="f-r-nombre" name="responsables[0][nombre]" maxlength="150" autocomplete="name" required></div>
          <div class="campo" data-campo="responsables[0][vinculo]"><label class="lb" for="f-r-vinculo">Qué es del estudiante</label>
            <select class="in fi-medio" id="f-r-vinculo" name="responsables[0][vinculo]" required>
              <option>Madre</option><option>Padre</option><option>Tutor o tutora</option><option>Otro familiar</option>
            </select></div>
          <div class="campo" data-campo="responsables[0][dni]"><label class="lb" for="f-r-dni">DNI</label><input class="in fi-corto" id="f-r-dni" name="responsables[0][dni]" inputmode="numeric" maxlength="10" autocomplete="off" required></div>
        </div>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- Contacto -->
      <section class="fi-paso" data-paso="contacto" data-parte="2">
        <h1 class="d titulo-pregunta fi-pregunta">¿Cómo te contactamos?</h1>
        <p class="fi-sub">Por acá te avisamos si hay vacante.</p>
        <div class="fi-campos">
          <div class="campo" data-campo="responsables[0][telefono]"><label class="lb" for="f-r-tel">Celular</label><input class="in fi-medio" id="f-r-tel" name="responsables[0][telefono]" inputmode="tel" maxlength="30" autocomplete="tel" required><p class="hint">Con código de área, sin 0 ni 15.</p></div>
          <div class="campo" data-campo="responsables[0][email]"><label class="lb" for="f-r-mail">Correo electrónico</label><input class="in" id="f-r-mail" name="responsables[0][email]" type="email" maxlength="150" autocomplete="email"><p class="hint">Te mandamos el número de trámite a este correo.</p></div>
        </div>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- Turno -->
      <section class="fi-paso" data-paso="turno" data-parte="3">
        <h1 class="d titulo-pregunta fi-pregunta">¿En qué turno prefiere cursar?</h1>
        <p class="fi-sub">Es una preferencia: el turno final depende de las vacantes de cada curso.</p>
        <fieldset class="fi-ops" data-campo="turno_preferido">
          <legend class="visually-hidden">Turno que prefiere</legend>
          <?= $opcion('turno_preferido', 'manana', 'Mañana') ?>
          <?= $opcion('turno_preferido', 'tarde', 'Tarde') ?>
          <?= $opcion('turno_preferido', 'indistinto', 'Me da igual') ?>
        </fieldset>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- Revisar -->
      <section class="fi-paso" data-paso="revisar" data-parte="4">
        <h1 class="d titulo-pregunta fi-pregunta">Revisá antes de enviar</h1>
        <p class="fi-sub">Si algo está mal, tocá Cambiar: volvés a esa pregunta y después seguís desde acá.</p>
        <dl class="fi-resumen" data-resumen></dl>
        <p class="fi-declaro">Al enviar, declarás que los datos son correctos. Los papeles se presentan después en secretaría.</p>
        <?= \App\Core\View::partial('aviso-datos', ['texto' => 'La escuela los usa solo para esta inscripción.', 'clase' => 'fi-aviso-datos']) ?>
        <p class="fi-error-general" data-error-general hidden></p>
        <button type="submit" class="bt bt--amarillo" data-enviar>Enviar inscripción</button>
      </section>
    </form>

    <!-- Enviada -->
    <section class="fi-listo" data-listo hidden>
      <div class="fi-listo__panel">
        <h1 class="d titulo-seccion" tabindex="-1">Listo, la inscripción está enviada</h1>
        <div class="d fi-listo__codigo" data-codigo></div>
        <p class="fi-listo__texto">Ese es tu número de trámite. Si dejaste un correo, también te lo mandamos por ahí.</p>
        <ul>
          <li><b>Secretaría revisa los datos.</b> Si falta algo, te escribimos.</li>
          <li><b>Te avisamos si hay vacante</b> y en qué turno, antes del [DD/MM].</li>
          <li><b>Llevás los papeles</b> a secretaría cuando te confirmemos. [A definir con la escuela.]</li>
        </ul>
      </div>
      <a class="link fi-listo__volver" href="/inscripciones">Volver a Inscripciones</a>
    </section>
  <?php endif ?>
  </div>

  <aside class="fi-ayuda" data-ayuda>
    <div class="fi-ayuda__caja">
      <h2 class="d">Tené a mano</h2>
      <p>El DNI del estudiante y el del adulto responsable.</p>
      <p>Son unos 5 minutos. Nada de subir archivos.</p>
      <?= \App\Core\View::partial('aviso-datos', ['texto' => 'Los datos son para tomar la inscripción y los ve solo la administración de la escuela. El correo es opcional; sin los demás no la podemos tomar.', 'clase' => 'aviso-datos--linea']) ?>
    </div>
    <p class="fi-ayuda__nota">¿Te trabaste? Escribinos a <a class="link-en-texto" href="/contacto">secretaría</a> o vení de <?= e($horario) ?>.</p>
  </aside>
</div>
