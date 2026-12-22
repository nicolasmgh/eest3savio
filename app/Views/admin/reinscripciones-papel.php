<?php
/**
 * Panel · Cargar en papel la reinscripción de un estudiante (sin tablero propio: piezas del panel,
 * con las mismas preguntas que el formulario del sitio). El correo no es obligatorio.
 * @var array $periodo
 * @var bool  $corresponde
 * @var array $alumno {legajo, nombre, apellido}
 * @var ?array $curso {id, anio, division, turno, especialidad}
 * @var int   $anio_siguiente
 * @var bool  $pasa_a_cuarto
 * @var list<array> $especialidades
 * @var bool  $pide_segunda
 * @var bool  $pide_conformidad
 * @var array $datos  domicilio, localidad, telefono, email, responsable_*
 * @var ?array $reinscripcion  la que ya tiene, si hay
 * @var int   $alumno_id
 */
$layout = 'panel';
$panel = 'Inscripciones';
$titulo = 'Cargar en papel';
$css = ['css/panel-inscripciones.css', 'css/panel-reinscripciones.css'];
$nombreCurso = $curso ? $curso['anio'] . 'º' . $curso['division'] : null;
$volver = '/admin/reinscripciones' . ($curso ? '?' . http_build_query(['anio' => $curso['anio'], 'curso' => $curso['id']]) . '#curso' : '');
$campo = static function (string $name, string $etiqueta, ?string $valor, string $tipo = 'text', string $error = '', bool $ancho = false): string {
    $id = 'rp-' . preg_replace('/[^a-z]/', '', $name);
    $error = $error ?: $name;
    return '<div class="campo' . ($ancho ? ' rn-ancho' : '') . '" data-campo="' . e($error) . '">'
        . '<label class="lb" for="' . $id . '">' . e($etiqueta) . '</label>'
        . '<input id="' . $id . '" class="in" type="' . $tipo . '" name="' . e($name) . '" value="' . e((string) $valor) . '"></div>';
};
?>
<a href="<?= e($volver) ?>" class="rn-volver">← Reinscripciones<?= $nombreCurso ? ' de ' . e($nombreCurso) : '' ?></a>
<h1 class="d pn-titulo pn-titulo--ficha"><?= e($alumno['apellido'] . ', ' . $alumno['nombre']) ?></h1>
<p class="rn-sub-titulo">Legajo <?= e($alumno['legajo']) ?><?= $nombreCurso ? ' · cursa ' . e($nombreCurso) : '' ?> · cargar en papel la reinscripción <?= e($periodo['ciclo_lectivo'] ?? '') ?></p>

<?php if ($reinscripcion): ?>
<div class="pn-caja"><p class="pn-vacio">Ya tiene una reinscripción (<?= e($reinscripcion['codigo']) ?>, <?= e(lcfirst($reinscripcion['estado_texto'] ?? '')) ?>). Buscala en su curso.</p></div>
<?php elseif (!$corresponde): ?>
<div class="pn-caja"><p class="pn-vacio">A este estudiante no le toca reinscribirse por acá (por su año o porque no tiene curso cargado).</p></div>
<?php else: ?>
<form method="post" action="/admin/reinscripciones/papel/<?= (int) $alumno_id ?>" class="pn-form pn-form-cols" data-panel
      data-ok="Reinscripción cargada." data-volver="/admin/reinscripciones/{id}">
  <div class="pn-form-principal rn-papel">
    <fieldset class="campo rn-ancho" data-campo="sigue">
      <legend class="lb">¿Sigue en la escuela en <?= e($periodo['ciclo_lectivo']) ?>?</legend>
      <div class="rn-radios">
        <label class="pn-check"><input type="radio" name="sigue" value="1" checked> Sí, pasa a <?= (int) $anio_siguiente ?>º</label>
        <label class="pn-check"><input type="radio" name="sigue" value="0"> No sigue</label>
      </div>
    </fieldset>

    <h2 class="d pn-caja__titulo">Sus datos</h2>
    <?= $campo('domicilio', 'Domicilio', $datos['domicilio'] ?? '') ?>
    <?= $campo('localidad', 'Localidad', $datos['localidad'] ?? '') ?>
    <?= $campo('telefono', 'Celular', $datos['telefono'] ?? '', 'tel') ?>
    <?= $campo('email', 'Correo (si tiene)', $datos['email'] ?? '', 'email') ?>

    <h2 class="d pn-caja__titulo">Adulto responsable</h2>
    <?= $campo('responsable[nombre]', 'Nombre y apellido', $datos['responsable_nombre'] ?? '', 'text', 'responsable_nombre') ?>
    <?= $campo('responsable[vinculo]', 'Vínculo', $datos['responsable_vinculo'] ?? '', 'text', 'responsable_vinculo') ?>
    <?= $campo('responsable[dni]', 'DNI', $datos['responsable_dni'] ?? '', 'text', 'responsable_dni') ?>
    <?= $campo('responsable[telefono]', 'Celular', $datos['responsable_telefono'] ?? '', 'tel', 'responsable_telefono') ?>
    <?= $campo('responsable[email]', 'Correo (si tiene)', $datos['responsable_email'] ?? '', 'email', 'responsable_email', true) ?>
    <?php if ($pide_conformidad): ?>
    <div class="campo rn-ancho" data-campo="conformidad">
      <label class="pn-check"><input type="checkbox" name="conformidad" value="1"> El adulto responsable firmó la conformidad</label>
    </div>
    <?php endif ?>

    <?php if ($pasa_a_cuarto): ?>
    <h2 class="d pn-caja__titulo">Especialidad para 4º</h2>
    <div class="campo" data-campo="especialidad_id">
      <label class="lb" for="rp-esp">La que eligió</label>
      <select id="rp-esp" class="in" name="especialidad_id">
        <option value="">Elegí</option>
        <?php foreach ($especialidades as $esp): ?><option value="<?= (int) $esp['id'] ?>"><?= e($esp['nombre']) ?></option><?php endforeach ?>
      </select>
    </div>
    <?php if ($pide_segunda): ?>
    <div class="campo" data-campo="especialidad2_id">
      <label class="lb" for="rp-esp2">Segunda opción</label>
      <select id="rp-esp2" class="in" name="especialidad2_id">
        <option value="">Ninguna</option>
        <?php foreach ($especialidades as $esp): ?><option value="<?= (int) $esp['id'] ?>"><?= e($esp['nombre']) ?></option><?php endforeach ?>
      </select>
    </div>
    <?php endif ?>
    <?php endif ?>
  </div>

  <div class="pn-form-lado">
    <div class="pn-lado-campos rn-lado">
      <p class="rn-nota">Viene con los datos que tiene la escuela. Cambiá solo lo que anotó distinto en el papel.</p>
      <button type="submit" class="bt bt--amarillo">Cargar reinscripción</button>
      <p class="rn-nota">Queda para confirmar, como las que llegan por la web.</p>
    </div>
  </div>
</form>
<?php endif ?>
