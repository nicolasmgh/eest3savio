<?php
/**
 * Lista de una mesa para imprimir: anotados con lugar para firmar.
 * @var array $mesa  nombre, anio, especialidad, turno, fecha, aula
 * @var list<array> $anotados
 */
$layout = false;
?>
<!doctype html>
<html lang="es-AR">
<head>
<meta charset="utf-8">
<title>Mesa de <?= e($mesa['nombre']) ?> · <?= e($mesa['turno']) ?></title>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Chivo:wght@100..900&family=Asap:wght@400..700&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/paginas.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/mesas-comprobante.css')) ?>">
</head>
<body class="mc">
<div class="mc__acciones"><span></span><button type="button" class="bt bt--navy" data-imprimir>Imprimir</button></div>
<main class="mc__hoja">
  <header class="mc__cabeza">
    <img src="<?= e(asset('img/escudo.png')) ?>" alt="" width="56" height="56">
    <div><p class="d mc__escuela">EEST Nº 3 "Eva Perón"</p><p class="mc__sub">Mesas de <?= e($mesa['turno']) ?></p></div>
  </header>
  <div class="mc__datos">
    <div>
      <p class="etiqueta"><?= (int) $mesa['anio'] ?>º año<?= $mesa['especialidad'] ? ' · ' . e($mesa['especialidad']) : '' ?></p>
      <h1 class="d titulo-bloque"><?= e($mesa['nombre']) ?></h1>
      <p><?= $mesa['fecha'] ? e(fecha($mesa['fecha'], 'd/m/Y · H:i')) : 'Fecha a confirmar' ?><?= $mesa['aula'] ? ' · Aula ' . e($mesa['aula']) : '' ?></p>
    </div>
    <div class="d mc__codigo"><?= count($anotados) ?> <?= count($anotados) === 1 ? "anotado" : "anotados" ?></div>
  </div>
  <table class="mc__tabla">
    <thead><tr><th>Estudiante</th><th>DNI</th><th>Situación</th><th>Firma</th></tr></thead>
    <tbody>
      <?php foreach ($anotados as $a): ?>
      <tr>
        <td><strong><?= e($a['apellido'] . ', ' . $a['nombre']) ?></strong></td>
        <td><?= e(number_format((int) $a['dni'], 0, ',', '.')) ?></td>
        <td><?= $a['curso_anio'] !== null ? 'Cursa ' . (int) $a['curso_anio'] . 'º' . (int) $a['curso_division'] : 'Terminó' . ($a['ultimo_anio'] ? ' en ' . (int) $a['ultimo_anio'] : '') ?></td>
        <td class="mc__firma"></td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</main>
<script src="<?= e(asset('js/imprimir.js')) ?>"></script>
</body>
</html>
