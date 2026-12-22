<?php
/**
 * Reinscripción (/reinscripcion), con la sesión del Campus: "de a una", como la Inscripción online.
 * Sigue → datos → adulto responsable → especialidad (solo si pasa a 4º) → revisar.
 * Si ya la mandó, muestra el comprobante (y la deja cambiar mientras no esté confirmada).
 * Datos: ReinscripcionService::paraAlumno (ver /mnt/project-files/backend/reinscripcion-datos.md).
 * @var ?array $periodo  @var bool $corresponde  @var array $alumno  @var ?array $curso
 * @var ?int $anio_siguiente  @var bool $pasa_a_cuarto  @var list<array> $especialidades
 * @var bool $pide_segunda  @var bool $pide_conformidad  @var array $datos  @var bool $primera_vez
 * @var ?array $reinscripcion  @var string $csrf
 */
$titulo = 'Reinscripción';
$css = ['css/paginas.css', 'css/formulario.css', 'css/inscripcion.css', 'css/reinscripcion.css'];
$js = ['js/reinscripcion.js'];
$cierre = false;

$ciclo = (int) ($periodo['ciclo_lectivo'] ?? (date('Y') + 1));
$turnos = ['manana' => 'Mañana', 'tarde' => 'Tarde', 'vespertino' => 'Vespertino'];
$nombre = trim($alumno['nombre'] . ' ' . $alumno['apellido']);
$cursoHoy = $curso ? (int) $curso['anio'] . 'º' . (int) $curso['division'] : '—';
$cursoHoyD = $curso ? ($curso['especialidad'] ?? 'Ciclo Básico') . ' · turno ' . ($turnos[$curso['turno']] ?? $curso['turno']) : '';
$prox = $anio_siguiente ? $anio_siguiente . 'º año' : '';
$proxD = $pasa_a_cuarto ? 'Elegís especialidad en este trámite' : ($curso['especialidad'] ?? null ? 'Seguís en ' . $curso['especialidad'] : 'Ciclo Básico');
$r = $reinscripcion;
$editar = !$r || ($r['editable'] ?? false);
$d = static fn (string $k): string => (string) ($datos[$k] ?? '');
$vinculos = ['Madre', 'Padre', 'Tutor o tutora', 'Otro familiar'];
$abierto = $periodo && $periodo['abierto'];

$opcion = function (string $name, string $value, string $titulo, string $detalle = '', bool $marcada = false): string {
    $id = 'rf-' . preg_replace('/\W+/', '-', $name) . '-' . $value;
    return '<label class="op" for="' . e($id) . '">'
        . '<input type="radio" class="op__input" id="' . e($id) . '" name="' . e($name) . '" value="' . e($value) . '"' . ($marcada ? ' checked' : '') . '>'
        . '<span class="op__radio" aria-hidden="true"></span>'
        . '<span><strong>' . e($titulo) . '</strong>' . ($detalle !== '' ? '<small>' . e($detalle) . '</small>' : '') . '</span></label>';
};
$campo = static fn (string $campo, string $name, string $label, string $valor, string $extra = '', string $hint = ''): string =>
    '<div class="campo" data-campo="' . $campo . '"><label class="lb" for="rf-' . $campo . '">' . $label . '</label>'
    . '<input class="in" id="rf-' . $campo . '" name="' . $name . '" value="' . e($valor) . '" ' . $extra . '>'
    . ($hint ? '<p class="hint">' . $hint . '</p>' : '') . '</div>';
?>
<div class="fi-barra">
  <div class="contenedor">
    <div class="fi-barra__fila">
      <p class="fi-barra__miga"><a href="/">Inicio</a> / <a href="/inscripciones#camino-reinscripcion">Inscripciones</a> / Reinscripción</p>
      <?php if ($periodo): ?><p class="fi-barra__nota">Reinscripción <?= $ciclo ?>: hasta el <?= e(fecha($periodo['cierre'], 'd/m')) ?>.</p><?php endif ?>
    </div>
    <?php if ($abierto && $corresponde && !$r): ?>
    <ol class="fi-progreso re-progreso" data-progreso hidden style="--partes: <?= $pasa_a_cuarto ? 5 : 4 ?>">
      <li data-parte="0"><span></span>Tu año</li>
      <li data-parte="1"><span></span>Tus datos</li>
      <li data-parte="2"><span></span>Adulto responsable</li>
      <?php if ($pasa_a_cuarto): ?><li data-parte="3"><span></span>Especialidad</li><?php endif ?>
      <li data-parte="4"><span></span>Revisar</li>
    </ol>
    <?php endif ?>
  </div>
</div>

<div class="contenedor fi-cuerpo<?= $r || !$abierto || !$corresponde ? ' re-cuerpo--ancho' : '' ?>">
  <div class="fi-principal">
  <?php if (!$periodo || !$abierto): ?>
    <section class="fi-paso">
      <h1 class="d titulo-pregunta fi-pregunta"><?= $periodo && !$periodo['empezo'] ? 'La reinscripción abre el ' . e(fecha($periodo['apertura'], 'd/m')) : 'La reinscripción está cerrada' ?></h1>
      <p class="fi-sub"><?= $periodo && !$periodo['empezo'] ? 'Te avisamos en el Campus cuando abra. Vas a tener hasta el ' . e(fecha($periodo['cierre'], 'd/m')) . '.' : 'Si todavía no la hiciste, pasá por secretaría con un adulto responsable.' ?></p>
      <a class="bt bt--borde" href="/campus">Volver al Campus</a>
    </section>
  <?php elseif (!$corresponde): ?>
    <section class="fi-paso">
      <h1 class="d titulo-pregunta fi-pregunta">Este año no te toca por acá</h1>
      <p class="fi-sub">La reinscripción online es para quienes siguen cursando en <?= $ciclo ?>. Si tenés dudas, consultá en secretaría.</p>
      <a class="bt bt--borde" href="/campus">Volver al Campus</a>
    </section>
  <?php elseif ($r && !$r['sigue']): ?>
    <!-- No sigue -->
    <section class="fi-paso re-hecha" data-hecha>
      <h1 class="d titulo-pregunta fi-pregunta" tabindex="-1">Le avisamos a secretaría</h1>
      <p class="fi-sub">Queda anotado que en <?= $ciclo ?> no seguís en la escuela. No tenés que completar nada más.</p>
      <div class="re-caja"><h2 class="d">Para pedir el pase</h2><p>Vení a secretaría con un adulto responsable, de [horario]. [Qué hay que llevar: a definir con la escuela.]</p></div>
      <div class="re-botones">
        <a href="/campus" class="bt bt--borde">Volver al Campus</a>
        <?php if ($editar): ?><button type="button" class="link" data-rehacer>Me equivoqué, sigo en la escuela</button><?php endif ?>
      </div>
    </section>
  <?php elseif ($r): ?>
    <!-- Ya la mandó: comprobante -->
    <section class="re-hecha" data-hecha>
      <div class="re-ok">
        <div class="re-ok__cab">
          <div><h1 class="d" tabindex="-1">Listo, ya la mandaste</h1><p><?= e($nombre) ?> · Legajo <?= e($alumno['legajo']) ?></p></div>
          <div class="d re-ok__codigo"><?= e($r['codigo']) ?></div>
        </div>
        <div class="re-ok__datos">
          <div><span class="etiqueta">Año</span><strong><?= (int) $r['anio_siguiente'] ?>º año</strong><small>Ciclo lectivo <?= $ciclo ?></small></div>
          <div><span class="etiqueta">Especialidad</span><strong><?= e($r['especialidad_asignada'] ?? $r['especialidad'] ?? ($curso['especialidad'] ?? 'Ciclo Básico')) ?></strong><small><?= $pasa_a_cuarto && $r['estado'] !== 'confirmada' ? 'Queda firme cuando la escuela la confirma' : '' ?></small></div>
          <div><span class="etiqueta">Estado</span><strong><?= e(['enviada' => 'En revisión', 'falta_papel' => 'Falta un papel', 'confirmada' => 'Confirmada'][$r['estado']] ?? $r['estado_texto']) ?></strong><small><?= $r['estado'] === 'confirmada' ? 'Ya está todo' : 'Te avisamos por correo' ?></small></div>
        </div>
        <?php if ($r['estado'] === 'falta_papel'): ?>
        <div class="re-ok__falta"><strong>Falta un papel:</strong> <?= e($r['falta_detalle']) ?><?= $r['falta_hasta'] ? ' Llevalo a secretaría antes del ' . e(fecha($r['falta_hasta'], 'd/m')) . '.' : '' ?></div>
        <?php endif ?>
        <div class="re-botones">
          <button type="button" class="bt bt--amarillo" data-imprimir>Descargar comprobante</button>
          <a href="/campus" class="bt bt--borde-claro">Volver al Campus</a>
          <?php if ($editar): ?><button type="button" class="link re-ok__cambiar" data-rehacer>Cambiar algo</button><?php endif ?>
        </div>
      </div>
      <div class="re-despues">
        <div><h2 class="d">Ahora</h2><p>Secretaría la revisa y te confirma por correo. En el Campus ves cómo va.</p></div>
        <div><h2 class="d">Los papeles</h2><p>[Qué hay que llevar y hasta cuándo: a definir con secretaría.]</p></div>
        <div><h2 class="d">Tu curso</h2><p>La división y el turno los ves en el Campus a partir del [DD/MM].</p></div>
      </div>
    </section>
  <?php endif ?>

  <?php if ($abierto && $corresponde && $editar): ?>
    <button type="button" class="link fi-volver" data-volver hidden>← Volver</button>
    <form class="fi-form" method="post" action="/reinscripcion" novalidate data-reinscripcion<?= $r ? ' hidden' : '' ?>
      data-primera="<?= $primera_vez ? '1' : '0' ?>" data-cuarto="<?= $pasa_a_cuarto ? '1' : '0' ?>" data-ciclo="<?= $ciclo ?>">
      <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">

      <!-- 1 · ¿Seguís? -->
      <section class="fi-paso" data-paso="sigue" data-parte="0">
        <h1 class="d titulo-pregunta fi-pregunta">¿Seguís en la escuela en <?= $ciclo ?>?</h1>
        <p class="fi-sub"><?= e($nombre) ?>, legajo <?= e($alumno['legajo']) ?>.</p>
        <div class="re-hoy">
          <div><span class="etiqueta">Este año</span><strong class="d"><?= e($cursoHoy) ?></strong><small><?= e($cursoHoyD) ?></small></div>
          <div><span class="etiqueta">En <?= $ciclo ?></span><strong class="d"><?= e($prox) ?></strong><small><?= e($proxD) ?></small></div>
        </div>
        <fieldset class="fi-ops" data-campo="sigue">
          <legend class="visually-hidden">¿Seguís en la escuela?</legend>
          <?= $opcion('sigue', '1', 'Sí, me reinscribo', $primera_vez ? 'Cargás tus datos una vez' : 'Repasás tus datos y listo', !$r || $r['sigue']) ?>
          <?= $opcion('sigue', '0', 'No, me cambio de escuela', 'Le avisamos a secretaría por tu pase', $r && !$r['sigue']) ?>
        </fieldset>
        <p class="re-pend">[Si repetís o te quedan materias, el año lo confirma la escuela. A definir con secretaría.]</p>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- 2 · Tus datos -->
      <section class="fi-paso" data-paso="datos" data-parte="1">
        <h1 class="d titulo-pregunta fi-pregunta"><?= $primera_vez ? '¿Dónde te ubicamos?' : '¿Tus datos siguen igual?' ?></h1>
        <p class="fi-sub"><?= $primera_vez ? 'Es la primera vez que la hacés online. Los cargás una vez: el año que viene ya aparecen.' : 'Esto es lo que tiene la escuela. Si algo cambió, corregilo acá.' ?></p>
        <?php if (!$primera_vez): ?>
        <dl class="re-datos" data-ver="datos">
          <div><dt>Domicilio</dt><dd><?= e(trim($d('domicilio') . ', ' . $d('localidad'), ', ')) ?></dd></div>
          <div><dt>Celular</dt><dd><?= e($d('telefono')) ?></dd></div>
          <div><dt>Correo</dt><dd><?= e($d('email')) ?></dd></div>
        </dl>
        <?php endif ?>
        <div class="fi-campos" data-editar="datos"<?= $primera_vez ? '' : ' hidden' ?>>
          <?= $campo('domicilio', 'domicilio', 'Domicilio', $d('domicilio'), 'maxlength="150" autocomplete="street-address"') ?>
          <?= $campo('localidad', 'localidad', 'Localidad', $d('localidad'), 'maxlength="80" autocomplete="address-level2" style="max-width: 320px"') ?>
          <?= $campo('telefono', 'telefono', 'Tu celular', $d('telefono'), 'maxlength="30" inputmode="tel" autocomplete="tel" style="max-width: 320px"', 'Con código de área, sin 0 ni 15.') ?>
          <?= $campo('email', 'email', 'Tu correo electrónico', $d('email'), 'type="email" maxlength="150" autocomplete="email"', 'Te mandamos el comprobante a este correo.') ?>
        </div>
        <?php if (!$primera_vez): ?>
        <fieldset class="fi-ops">
          <legend class="visually-hidden">¿Tus datos siguen igual?</legend>
          <?= $opcion('igual_datos', '1', 'Sí, está todo igual', 'No tenés que escribir nada', true) ?>
          <?= $opcion('igual_datos', '0', 'No, algo cambió', 'Corregís solo eso') ?>
        </fieldset>
        <?php endif ?>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <!-- 3 · Adulto responsable -->
      <section class="fi-paso" data-paso="adulto" data-parte="2">
        <h1 class="d titulo-pregunta fi-pregunta"><?= $primera_vez ? '¿Quién es tu adulto responsable?' : '¿Tu adulto responsable es el mismo?' ?></h1>
        <p class="fi-sub">La persona que firma y a la que llamamos si pasa algo.</p>
        <?php if (!$primera_vez): ?>
        <dl class="re-datos" data-ver="adulto">
          <div><dt>Nombre</dt><dd><?= e($d('responsable_nombre')) ?></dd></div>
          <div><dt>Vínculo</dt><dd><?= e($d('responsable_vinculo')) ?></dd></div>
          <div><dt>DNI</dt><dd><?= e($d('responsable_dni')) ?></dd></div>
          <div><dt>Celular</dt><dd><?= e($d('responsable_telefono')) ?></dd></div>
        </dl>
        <?php endif ?>
        <div class="fi-campos" data-editar="adulto"<?= $primera_vez ? '' : ' hidden' ?>>
          <?= $campo('responsable_nombre', 'responsable[nombre]', 'Nombre y apellido', $d('responsable_nombre'), 'maxlength="150" autocomplete="off"') ?>
          <div class="re-dos">
            <div class="campo" data-campo="responsable_vinculo"><label class="lb" for="rf-responsable_vinculo">Qué es tuyo</label>
              <select class="in" id="rf-responsable_vinculo" name="responsable[vinculo]">
                <?php $v = $d('responsable_vinculo'); foreach (in_array($v, $vinculos, true) || $v === '' ? $vinculos : [...$vinculos, $v] as $o): ?>
                <option<?= $o === $v ? ' selected' : '' ?>><?= e($o) ?></option>
                <?php endforeach ?>
              </select></div>
            <?= $campo('responsable_dni', 'responsable[dni]', 'DNI', $d('responsable_dni'), 'maxlength="12" inputmode="numeric" autocomplete="off"') ?>
          </div>
          <?= $campo('responsable_telefono', 'responsable[telefono]', 'Celular', $d('responsable_telefono'), 'maxlength="30" inputmode="tel" style="max-width: 320px"', 'Con código de área, sin 0 ni 15.') ?>
          <?= $campo('responsable_email', 'responsable[email]', 'Correo (opcional)', $d('responsable_email'), 'type="email" maxlength="150"') ?>
        </div>
        <?php if (!$primera_vez): ?>
        <fieldset class="fi-ops">
          <legend class="visually-hidden">¿Tu adulto responsable es el mismo?</legend>
          <?= $opcion('igual_adulto', '1', 'Sí, está todo igual', 'La misma persona y el mismo celular', true) ?>
          <?= $opcion('igual_adulto', '0', 'No, algo cambió', 'La persona o el teléfono') ?>
        </fieldset>
        <?php endif ?>
        <?php if ($pide_conformidad): ?>
        <div class="campo" data-campo="conformidad">
          <label class="re-check"><input type="checkbox" name="conformidad" value="1"> Mi adulto responsable está de acuerdo con esta reinscripción.</label>
        </div>
        <?php endif ?>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>

      <?php if ($pasa_a_cuarto): ?>
      <!-- 4 · Especialidad (solo quien pasa a 4º) -->
      <section class="fi-paso" data-paso="especialidad" data-parte="3">
        <h1 class="d titulo-pregunta fi-pregunta">¿Qué especialidad elegís?</h1>
        <p class="fi-sub">Es la que vas a cursar de 4º a 7º. ¿Todavía no sabés? <a href="/especialidades" class="link-en-texto">Mirá qué se hace en cada una</a>.</p>
        <fieldset class="fi-ops" data-campo="especialidad_id">
          <legend class="visually-hidden">Especialidad</legend>
          <?php foreach ($especialidades as $e): ?>
          <?= $opcion('especialidad_id', (string) $e['id'], $e['nombre'], strip_tags((string) $e['descripcion'])) ?>
          <?php endforeach ?>
        </fieldset>
        <?php if ($pide_segunda): ?>
        <div class="fi-campos">
          <div class="campo" data-campo="especialidad2_id"><label class="lb" for="rf-esp2">Si no hay lugar, ¿cuál sería la segunda?</label>
            <select class="in" id="rf-esp2" name="especialidad2_id" style="max-width: 420px">
              <option value="">Elegí una</option>
              <?php foreach ($especialidades as $e): ?><option value="<?= (int) $e['id'] ?>"><?= e($e['nombre']) ?></option><?php endforeach ?>
            </select>
            <p class="hint">[Va solo si la escuela asigna por cupo. A definir.]</p></div>
        </div>
        <?php endif ?>
        <button type="button" class="bt bt--amarillo" data-seguir>Seguir</button>
      </section>
      <?php endif ?>

      <!-- 5 · Revisar -->
      <section class="fi-paso" data-paso="revisar" data-parte="4">
        <h1 class="d titulo-pregunta fi-pregunta">Revisá antes de confirmar</h1>
        <p class="fi-sub">Si algo está mal, tocá Cambiar.</p>
        <dl class="fi-resumen" data-resumen></dl>
        <p class="fi-declaro">Al confirmar, declarás que los datos son correctos. [Si hace falta la firma del adulto responsable: a definir con secretaría.]</p>
        <?= \App\Core\View::partial('aviso-datos', ['texto' => 'La escuela los usa solo para esta reinscripción y para ubicarte.', 'clase' => 'fi-aviso-datos']) ?>
        <p class="fi-error-general" data-error-general hidden></p>
        <button type="submit" class="bt bt--amarillo" data-enviar>Confirmar reinscripción</button>
      </section>
    </form>
  <?php endif ?>
  </div>

  <?php if ($abierto && $corresponde && $editar): ?>
  <aside class="fi-ayuda" data-ayuda<?= $r ? ' hidden' : '' ?>>
    <div class="fi-ayuda__caja">
      <h2 class="d">Tené a mano</h2>
      <p><?= $primera_vez ? 'Tu domicilio, y el DNI y el celular de tu adulto responsable.' : 'Tu legajo. Tus datos ya están cargados: solo los repasás.' ?></p>
      <p><?= $primera_vez ? 'Son unos 5 minutos.' : 'Son unos 2 minutos.' ?></p>
    </div>
    <?= \App\Core\View::partial('aviso-datos', ['texto' => 'Los datos los ve solo la administración de la escuela.', 'clase' => 'fi-aviso-datos']) ?>
    <p class="fi-ayuda__nota">¿Preferís hacerla en papel? Vení a <a class="link-en-texto" href="/contacto">secretaría</a>, de [horario].</p>
  </aside>
  <?php endif ?>
</div>
