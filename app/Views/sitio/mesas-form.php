<?php
/**
 * Anotarse a mesas (/mesas/anotarse): de a una pregunta, mismo formato que la Inscripción online.
 * Quién sos (legajo, o nombre + DNI + especialidad) → materias por año → contacto → revisar → comprobante.
 * Envía por fetch a POST /mesas/anotarse (MesasController). Sin JavaScript se ven todas las preguntas juntas.
 * @var ?array $turno  vigente, con estado
 * @var ?array $alumno  si ya entró al Campus: legajo, nombre, apellido, anio, division, especialidad_id, email
 * @var array<int, list<array>> $materias  por año: id, nombre, anio, especialidad_id, fecha, aula
 * @var list<array> $especialidades
 * @var array $config
 * @var string $csrf
 */
$titulo = 'Anotarse a mesas de examen';
$css = ['css/paginas.css', 'css/formulario.css', 'css/inscripcion.css', 'css/mesas.css'];
$js = ['js/mesas.js'];
$cierre = false;

$abierta = ($turno['estado'] ?? null) === 'abierta';
$horario = en_oracion($config['horario_atencion'] ?? '[horario]');
$datosAlumno = $alumno ? [
    'nombre' => $alumno['nombre'] . ' ' . $alumno['apellido'], 'legajo' => $alumno['legajo'],
    'curso' => $alumno['anio'] . 'º' . $alumno['division'], 'anio' => (int) $alumno['anio'],
    'especialidad_id' => $alumno['especialidad_id'] ? (int) $alumno['especialidad_id'] : null,
] : null;

$opcion = static function (string $name, string $value, string $titulo, string $detalle = '', ?string $id = null): string {
    $id ??= $name . '-' . $value;
    return '<label class="op" for="' . e($id) . '">'
        . '<input type="radio" class="op__input" id="' . e($id) . '" name="' . e($name) . '" value="' . e($value) . '">'
        . '<span class="op__radio" aria-hidden="true"></span>'
        . '<span><strong>' . e($titulo) . '</strong>' . ($detalle !== '' ? '<small>' . e($detalle) . '</small>' : '') . '</span></label>';
};
?>
<div class="fi-barra">
  <div class="contenedor">
    <div class="fi-barra__fila">
      <p class="fi-barra__miga"><a href="/">Inicio</a> / <a href="/alumnos">Alumnos</a> / <a href="/tramites/anotarse-mesas">Mesas de examen</a> / Anotarse</p>
      <?php if ($abierta): ?><p class="fi-barra__nota">Mesas de <?= e($turno['nombre']) ?>: te anotás hasta el <?= e(fecha($turno['inscripcion_hasta'], 'd/m')) ?>.</p><?php endif ?>
    </div>
    <ol class="fi-progreso me-progreso" data-progreso hidden>
      <li data-parte="0"><span></span>Quién sos</li>
      <li data-parte="1"><span></span>Materias</li>
      <li data-parte="2"><span></span>Contacto</li>
      <li data-parte="3"><span></span>Revisar</li>
    </ol>
  </div>
</div>

<div class="contenedor fi-cuerpo" data-cuerpo>
  <div class="fi-principal">
  <?php if (!$abierta): ?>
    <section class="fi-paso">
      <h1 class="d titulo-pregunta fi-pregunta">La inscripción a mesas no está abierta</h1>
      <p class="fi-sub"><?= $turno ? 'Abre el ' . e(fecha($turno['inscripcion_desde'], 'd/m')) . '. Mirá las fechas y dejanos tu correo para que te avisemos.' : 'Mirá las fechas de las próximas mesas y qué tenés que hacer.' ?></p>
      <a class="bt bt--amarillo" href="/tramites/anotarse-mesas">Ver las fechas</a>
    </section>
  <?php else: ?>
    <button type="button" class="link fi-volver" data-volver hidden>← Volver</button>

    <form class="fi-form" method="post" action="/mesas/anotarse" novalidate data-mesas
          data-alumno="<?= e(json_encode($datosAlumno, JSON_UNESCAPED_UNICODE)) ?>">
      <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
      <div class="fi-trampa" aria-hidden="true"><label>Sitio web <input type="text" name="sitio_web" tabindex="-1" autocomplete="off"></label></div>

      <!-- Quién -->
      <section class="fi-paso" data-paso="quien" data-parte="0">
        <h1 class="d titulo-pregunta fi-pregunta">¿Seguís cursando en la escuela?</h1>
        <p class="fi-sub" data-quien-sub>Así sabemos qué datos pedirte.</p>
        <fieldset class="fi-ops" data-campo="quien">
          <legend class="visually-hidden">¿Seguís cursando?</legend>
          <?= $opcion('quien', 'alumno', 'Sí, estoy cursando', $datosAlumno ? 'Entraste como ' . $datosAlumno['nombre'] . ' · ' . $datosAlumno['curso'] : 'Entrás con tu legajo') ?>
          <?= $opcion('quien', 'egresado', 'No, ya terminé de cursar', 'Te quedaron materias por rendir') ?>
        </fieldset>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- Legajo (alumno sin sesión) -->
      <section class="fi-paso" data-paso="legajo" data-parte="0">
        <h1 class="d titulo-pregunta fi-pregunta">Entrá con tu legajo</h1>
        <p class="fi-sub">Es el mismo usuario del Campus. Así no cargás tus datos de nuevo.</p>
        <div class="fi-campos">
          <div class="campo" data-campo="legajo"><label class="lb" for="me-legajo">Legajo</label><input class="in fi-medio" id="me-legajo" name="legajo" maxlength="20" autocomplete="username"></div>
          <div class="campo" data-campo="password"><label class="lb" for="me-pass">Contraseña</label><input class="in fi-medio" id="me-pass" name="password" type="password" autocomplete="current-password"><p class="hint">Si nunca entraste, es tu DNI sin puntos. Te vamos a pedir que la cambies.</p></div>
        </div>
        <div class="me-acciones"><button type="button" class="bt bt--amarillo" data-entrar>Entrar y seguir</button><a href="/tramites/reset-contrasena" class="link">No me acuerdo la contraseña</a></div>
      </section>

      <!-- Datos (ya terminó) -->
      <section class="fi-paso" data-paso="datos" data-parte="0">
        <h1 class="d titulo-pregunta fi-pregunta">¿Cómo te llamás?</h1>
        <p class="fi-sub">Como figura en tu DNI. Con eso te buscamos en los registros de la escuela.</p>
        <div class="fi-campos">
          <div class="campo" data-campo="nombre"><label class="lb" for="me-nombre">Nombres</label><input class="in" id="me-nombre" name="nombre" maxlength="80" autocomplete="given-name"></div>
          <div class="campo" data-campo="apellido"><label class="lb" for="me-apellido">Apellidos</label><input class="in" id="me-apellido" name="apellido" maxlength="80" autocomplete="family-name"></div>
          <div class="campo" data-campo="dni"><label class="lb" for="me-dni">DNI</label><input class="in fi-corto" id="me-dni" name="dni" inputmode="numeric" maxlength="10" autocomplete="off"><p class="hint">Sin puntos.</p></div>
        </div>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- Especialidad (ya terminó) -->
      <section class="fi-paso" data-paso="especialidad" data-parte="0">
        <h1 class="d titulo-pregunta fi-pregunta">¿Qué especialidad hiciste?</h1>
        <p class="fi-sub">Con esto te mostramos las materias que corresponden.</p>
        <fieldset class="fi-ops" data-campo="especialidad_id">
          <legend class="visually-hidden">Especialidad</legend>
          <?php foreach ($especialidades as $esp): ?>
          <?= $opcion('especialidad_id', (string) $esp['id'], $esp['nombre'], '', 'me-esp-' . $esp['id']) ?>
          <?php endforeach ?>
        </fieldset>
        <div class="fi-campos">
          <div class="campo" data-campo="ultimo_anio"><label class="lb" for="me-ultimo">Último año que cursaste acá</label><input class="in fi-corto" id="me-ultimo" name="ultimo_anio" inputmode="numeric" maxlength="4" placeholder="Ej.: <?= (int) date('Y') - 1 ?>"></div>
        </div>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- Materias -->
      <section class="fi-paso" data-paso="materias" data-parte="1">
        <h1 class="d titulo-pregunta fi-pregunta">¿Qué materias vas a rendir?</h1>
        <p class="fi-sub">Tocá el año de la materia y marcala. Podés elegir de varios años.</p>
        <div class="me-anios" role="group" aria-label="Año de la materia">
          <?php foreach (array_keys($materias) as $a): ?>
          <button type="button" class="me-anio" aria-pressed="false" data-anio="<?= (int) $a ?>"><?= (int) $a ?>º</button>
          <?php endforeach ?>
        </div>
        <div class="campo" data-campo="materias">
          <div class="me-materias">
            <?php foreach ($materias as $a => $lista): foreach ($lista as $m): ?>
            <label class="me-materia" data-anio="<?= (int) $a ?>" data-esp="<?= e((string) ($m['especialidad_id'] ?? '')) ?>">
              <input type="checkbox" name="materias[]" value="<?= (int) $m['id'] ?>" data-nombre="<?= e($m['nombre']) ?>">
              <span class="me-materia__caja" aria-hidden="true"><svg viewBox="0 0 12 10" width="12" height="10"><path d="M1 5l3.5 3.5L11 1" fill="none" stroke="currentColor" stroke-width="2.4"/></svg></span>
              <strong><?= e($m['nombre']) ?></strong>
              <small><?= $m['fecha'] ? e(fecha($m['fecha'], 'd/m · H:i')) : 'Fecha a confirmar' ?></small>
            </label>
            <?php endforeach; endforeach ?>
          </div>
        </div>
        <div class="campo me-otra" data-campo="otra_materia">
          <label class="lb" for="me-otra">¿No está en la lista?</label>
          <input class="in" id="me-otra" name="otra_materia" maxlength="200" placeholder="Escribí la materia y el año">
          <p class="hint">Preceptoría la revisa y te confirma por correo.</p>
        </div>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- Contacto -->
      <section class="fi-paso" data-paso="contacto" data-parte="2">
        <h1 class="d titulo-pregunta fi-pregunta">¿Cómo te avisamos?</h1>
        <p class="fi-sub">Por si cambia el día, la hora o el aula de una mesa.</p>
        <div class="fi-campos">
          <div class="campo" data-campo="telefono"><label class="lb" for="me-tel">Celular</label><input class="in fi-medio" id="me-tel" name="telefono" inputmode="tel" maxlength="30" autocomplete="tel"><p class="hint">Con código de área, sin 0 ni 15.</p></div>
          <div class="campo" data-campo="email"><label class="lb" for="me-mail">Correo electrónico</label><input class="in" id="me-mail" name="email" type="email" maxlength="150" autocomplete="email" value="<?= e($alumno['email'] ?? '') ?>"><p class="hint">Te mandamos el comprobante a este correo.</p></div>
        </div>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- Revisar -->
      <section class="fi-paso" data-paso="revisar" data-parte="3">
        <h1 class="d titulo-pregunta fi-pregunta">Revisá antes de anotarte</h1>
        <p class="fi-sub">Si algo está mal, tocá Cambiar.</p>
        <dl class="fi-resumen" data-resumen></dl>
        <p class="fi-error-general" data-error-general hidden></p>
        <button type="submit" class="bt bt--amarillo" data-enviar>Anotarme</button>
      </section>
    </form>

    <!-- Listo: el comprobante (lo arma mesas.js con la respuesta) -->
    <section class="me-listo" data-listo hidden>
      <div class="me-comp">
        <div class="me-comp__cabeza">
          <div><h1 class="d titulo-seccion" tabindex="-1">Listo, ya te anotaste</h1><p data-listo-quien></p></div>
          <div class="d me-comp__codigo" data-listo-codigo></div>
        </div>
        <div class="me-comp__lista" data-listo-materias></div>
        <div class="me-comp__botones">
          <a href="#" class="bt bt--amarillo" data-listo-descargar>Descargar comprobante</a>
          <a href="#" class="bt bt--borde-claro" data-listo-calendario>Agregar al calendario</a>
        </div>
      </div>
      <div class="me-despues">
        <div><h2 class="d titulo-tarjeta">Ahora</h2><p>[Preceptoría revisa que debas esas materias y te confirma por correo. A definir con la escuela.]</p></div>
        <div><h2 class="d titulo-tarjeta">El día de la mesa</h2><p>Traé tu DNI. [Libreta y permiso de examen: a definir con la escuela.]</p></div>
        <div><h2 class="d titulo-tarjeta">Si no vas a ir</h2><p>Avisá en preceptoría antes del día de la mesa, así sacan tu nombre de la lista.</p></div>
      </div>
      <a class="link fi-listo__volver" href="/alumnos">Volver a Alumnos</a>
    </section>
  <?php endif ?>
  </div>

  <aside class="fi-ayuda" data-ayuda>
    <div class="me-elegidas" data-elegidas hidden>
      <h2 class="d" data-elegidas-cuenta>Elegiste 1 materia</h2>
      <ul data-elegidas-lista></ul>
    </div>
    <div class="fi-ayuda__caja" data-a-mano>
      <h2 class="d">Tené a mano</h2>
      <p>Tu DNI o tu legajo, y qué materias debés.</p>
      <p>Son unos 3 minutos.</p>
    </div>
    <?= \App\Core\View::partial('aviso-datos', ['texto' => 'Los datos son para anotarte y avisarte si cambia una mesa. Los ve la administración, y tu nombre y DNI salen en la lista de la mesa. Sin ellos no te podemos anotar.', 'clase' => 'fi-aviso-datos']) ?>
    <p class="fi-ayuda__nota">¿No sabés qué materias debés? Preguntá en <a class="link-en-texto" href="/contacto">preceptoría</a>, de <?= e($horario) ?>.</p>
  </aside>
</div>
