<?php
/**
 * Comprobante de inscripción a mesas (/mesas/comprobante/{codigo}): hoja para imprimir o guardar como PDF.
 * Solo la ve quien se anotó desde esa sesión, el alumno dueño o el panel (MesasController::accesible).
 * @var array $i  inscripción con turno, materias[{nombre,anio,fecha,aula}], legajo, curso, especialidad
 * @var array $config
 */
$layout = false;
$dni = number_format((int) $i['dni'], 0, ',', '.');
$quien = $i['alumno_id']
    ? 'Legajo ' . $i['legajo'] . ($i['curso_anio'] ? ' · ' . $i['curso_anio'] . 'º' . $i['curso_division'] : '')
    : trim(($i['especialidad'] ?? '') . ($i['ultimo_anio'] ? ' · Cursó hasta ' . $i['ultimo_anio'] : ''), ' ·');
?>
<!doctype html>
<html lang="es-AR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Comprobante <?= e($i['codigo']) ?> · Mesas de examen · EEST Nº 3</title>
<link rel="icon" href="<?= e(asset('img/escudo.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Chivo:wght@100..900&family=Asap:wght@400..700&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/paginas.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/mesas-comprobante.css')) ?>">
</head>
<body class="mc">
<div class="mc__acciones">
  <a href="/tramites/anotarse-mesas" class="link">← Mesas de examen</a>
  <button type="button" class="bt bt--navy" data-imprimir>Imprimir o guardar PDF</button>
</div>

<main class="mc__hoja">
  <header class="mc__cabeza">
    <img src="<?= e(asset('img/escudo.png')) ?>" alt="" width="56" height="56">
    <div>
      <p class="d mc__escuela">EEST Nº 3 "Eva Perón"</p>
      <p class="mc__sub">Comprobante de inscripción a mesas de examen</p>
    </div>
  </header>

  <div class="mc__datos">
    <div>
      <p class="etiqueta">Mesas de <?= e($i['turno']) ?></p>
      <h1 class="d titulo-bloque"><?= e($i['nombre'] . ' ' . $i['apellido']) ?></h1>
      <p>DNI <?= e($dni) ?><?= $quien !== '' ? ' · ' . e($quien) : '' ?></p>
    </div>
    <div class="d mc__codigo"><?= e($i['codigo']) ?></div>
  </div>

  <table class="mc__tabla">
    <thead><tr><th>Día y hora</th><th>Materia</th><th>Año</th><th>Aula</th></tr></thead>
    <tbody>
      <?php foreach ($i['materias'] as $m): ?>
      <tr>
        <td class="mc__cuando"><?= $m['fecha'] ? e(fecha($m['fecha'], 'd/m · H:i')) : 'A confirmar' ?></td>
        <td><strong><?= e($m['nombre']) ?></strong></td>
        <td><?= (int) $m['anio'] ?>º</td>
        <td><?= e($m['aula'] ?: '—') ?></td>
      </tr>
      <?php endforeach ?>
      <?php if ($i['otra_materia']): ?>
      <tr><td class="mc__cuando">A confirmar</td><td colspan="3"><strong><?= e($i['otra_materia']) ?></strong> <span class="mc__nota">(la escribiste vos: preceptoría la revisa)</span></td></tr>
      <?php endif ?>
    </tbody>
  </table>

  <ul class="mc__avisos">
    <li><b>El día de la mesa</b> traé tu DNI. [Libreta y permiso de examen: a definir con la escuela.]</li>
    <li><b>Si cambia el día, la hora o el aula</b> te avisamos a <?= e($i['email']) ?>.</li>
    <li><b>Si no vas a ir,</b> avisá en preceptoría antes del día de la mesa.</li>
  </ul>
  <p class="mc__pie">Te anotaste el <?= e(fecha($i['creada_en'], 'd/m/Y \a \l\a\s H:i')) ?>. Consultas: <?= e($config['contacto_telefono'] ?? '') ?> · <?= e($config['contacto_email'] ?? '') ?></p>
</main>
<script src="<?= e(asset('js/imprimir.js')) ?>"></script>
</body>
</html>
