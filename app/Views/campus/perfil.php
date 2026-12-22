<?php
/**
 * Campus · Perfil del alumno (Perfil): saludo, ficha del curso, horario de la semana y lo que viene.
 * Pantalla propia con el header del Campus (sin el nav del sitio).
 * @var array $alumno  legajo, nombre, apellido
 * @var ?array $curso  anio, division, turno, entrada, salida, contraturno, preceptor, especialidad, horario_pdf
 * @var array $horario  dias, horas[{inicio,fin}], bloques[{id,dia,inicio,fin,materia,tipo clase|taller}], ahora (id), hoy (1-5|null)
 * @var list<array> $eventos
 * @var string $csrf
 * @var ?string $ok
 * @var ?array $reinscripcion  null o {ciclo, cierre, abierto, estado (null|enviada|falta_papel|confirmada|no_sigue), reinscripcion}
 */
$layout = false;
$dias = [1 => 'Lun', 2 => 'Mar', 3 => 'Mié', 4 => 'Jue', 5 => 'Vie'];
$diasLargos = [1 => 'lunes', 2 => 'martes', 3 => 'miércoles', 4 => 'jueves', 5 => 'viernes', 6 => 'sábado', 7 => 'domingo'];
$turnos = ['manana' => 'Mañana', 'tarde' => 'Tarde', 'vespertino' => 'Vespertino'];
$diaHoy = (int) date('N');
$hoy = $horario['hoy'] ?? null;
$bloques = $horario['bloques'] ?? [];
$hhmm = fn (?string $h): string => $h ? ltrim(substr($h, 0, 5), '0') : '';

// Grilla: una fila por franja (inicio-fin), una columna por día
$celdas = [];
$deHoy = 0;
$tallerHoy = false;
foreach ($bloques as $b) {
    $celdas[$b['inicio'] . '-' . $b['fin']][(int) $b['dia']] = $b;
    if ((int) $b['dia'] === $hoy) {
        $deHoy++;
        $tallerHoy = $tallerHoy || $b['tipo'] === 'taller';
    }
}

if ($hoy === null) {
    $resumen = 'Hoy no hay clases. Nos vemos el lunes.';
} elseif ($bloques) {
    $resumen = $deHoy ? 'Hoy tenés ' . $deHoy . ($deHoy === 1 ? ' módulo' : ' módulos') . ($tallerHoy ? ', con taller.' : ' de clase.') : 'Hoy no tenés clases.';
} elseif ($curso && $curso['entrada'] && $curso['salida']) {
    $resumen = 'Entrás a las ' . $hhmm($curso['entrada']) . ' y salís a las ' . $hhmm($curso['salida']) . '.' . ($curso['contraturno'] ? ' Contraturno: ' . en_oracion($curso['contraturno']) . '.' : '');
} else {
    $resumen = '';
}
$especialidad = $curso ? ($curso['especialidad'] ?? ($curso['anio'] <= 3 ? 'Ciclo Básico' : '—')) : '—';
?>
<!doctype html>
<html lang="es-AR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Mi perfil · Campus EEST Nº 3</title>
<link rel="icon" href="<?= e(asset('img/escudo.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Chivo:wght@100..900&family=Asap:wght@400..700&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/paginas.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/campus.css')) ?>">
</head>
<body class="cp">
<header class="cp-h">
  <div class="contenedor cp-h__fila">
    <a href="/campus" class="cp-h__marca"><img src="<?= e(asset('img/escudo.png')) ?>" alt="Escudo EEST Nº 3" width="38" height="38"><span class="d">Campus</span></a>
    <nav class="cp-h__nav" aria-label="Campus">
      <a href="/campus" aria-current="page">Mi perfil</a>
      <a href="#horario">Horarios</a>
      <a href="#boletin">Boletín</a>
    </nav>
    <span class="cp-h__acciones">
      <a href="/" class="cp-h__link">Ir al sitio de la escuela</a>
      <a href="/campus/cambiar-clave" class="cp-h__link">Cambiar contraseña</a>
      <form method="post" action="/campus/salir"><input type="hidden" name="_csrf" value="<?= e($csrf) ?>"><button type="submit" class="bt bt--chico bt--borde-claro">Salir</button></form>
    </span>
  </div>
</header>

<main id="contenido">
<?php $re = $reinscripcion ?? null; if ($re): $rr = $re['reinscripcion'] ?? []; ?>
<!-- Reinscripción: aviso mientras está abierta, y cómo va la que mandó -->
<?php if ($re['estado'] === null || $re['estado'] === 'falta_papel'):
  $falta = $re['estado'] === 'falta_papel'; ?>
<section class="cp-rein cp-rein--pendiente" aria-label="Reinscripción <?= (int) $re['ciclo'] ?>">
  <div class="contenedor cp-rein__fila">
    <div>
      <h2 class="d"><?= $falta ? 'Falta un papel para tu reinscripción' : 'Reinscribite para ' . (int) $re['ciclo'] ?></h2>
      <p><?= $falta
        ? e(rtrim((string) ($rr['falta_detalle'] ?? 'Lo que te pidió secretaría'), '.')) . '. Traelo a secretaría' . (!empty($rr['falta_hasta']) ? ' antes del ' . e(fecha($rr['falta_hasta'], 'd/m')) : '') . '.'
        : 'Hasta el ' . e(fecha($re['cierre'], 'd/m')) . '. Repasás tus datos, confirmás y listo: son unos 2 minutos.' ?></p>
    </div>
    <a href="/reinscripcion" class="bt bt--navy"><?= $falta ? 'Ver comprobante' : 'Reinscribirme' ?></a>
  </div>
</section>
<?php else:
  $txt = ['enviada' => ['en revisión.', 'La mandaste el ' . (!empty($rr['enviada']) ? fecha($rr['enviada'], 'd/m') : '') . '. Te avisamos por correo cuando secretaría la confirme.'],
          'confirmada' => ['confirmada.', 'Ya está todo. El curso y el turno los ves acá cuando se publiquen.'],
          'no_sigue' => ['avisaste que no seguís.', 'Si es un error, avisá en secretaría.']][$re['estado']] ?? ['', '']; ?>
<section class="cp-rein cp-rein--enviada" aria-label="Reinscripción <?= (int) $re['ciclo'] ?>">
  <div class="contenedor cp-rein__fila">
    <p><strong>Reinscripción <?= (int) $re['ciclo'] ?>: <?= e($txt[0]) ?></strong> <?= e($txt[1]) ?></p>
    <a href="/reinscripcion" class="cp-rein__link">Ver comprobante</a>
  </div>
</section>
<?php endif ?>
<?php endif ?>
<section class="cp-arranque">
  <div class="contenedor">
    <?php if ($ok): ?><p class="cp-ok" role="status"><?= e($ok) ?></p><?php endif ?>
    <div class="cp-arranque__fila">
      <div>
        <span class="pn-k cp-legajo">Legajo <?= e($alumno['legajo']) ?></span>
        <h1 class="d cp-hola">Hola, <?= e($alumno['nombre']) ?></h1>
      </div>
      <div>
        <p class="estado cp-hoy">Hoy: <?= e($diasLargos[$diaHoy] . ' ' . date('d/m')) ?></p>
        <?php if ($resumen): ?><p class="cp-resumen"><?= e($resumen) ?></p><?php endif ?>
      </div>
    </div>
    <dl class="cp-ficha">
      <div><dt class="pn-k">Curso</dt><dd class="d"><?= $curso ? e($curso['anio'] . 'º' . $curso['division']) : '—' ?></dd></div>
      <div><dt class="pn-k">Turno</dt><dd class="d"><?= e($curso ? $turnos[$curso['turno']] ?? '—' : '—') ?></dd></div>
      <div><dt class="pn-k">Especialidad</dt><dd class="d"><?= e($especialidad) ?></dd></div>
      <div><dt class="pn-k">Preceptor/a</dt><dd class="d"><?= e($curso['preceptor'] ?? '' ?: '—') ?></dd></div>
    </dl>
  </div>
</section>

<section class="seccion cp-cuerpo">
  <div class="contenedor cp-cols">
    <div id="horario">
      <div class="cp-cab">
        <h2 class="d cp-h2">Mi horario</h2>
        <?php if (!empty($curso['horario_pdf'])): ?><a href="<?= e($curso['horario_pdf']) ?>" class="bt bt--amarillo" target="_blank" rel="noopener">Descargar PDF</a><?php endif ?>
      </div>
      <?php if ($bloques): ?>
      <table class="cp-horario">
        <caption class="visually-hidden">Horario de la semana de <?= e($curso['anio'] . 'º' . $curso['division']) ?></caption>
        <thead><tr><th scope="col">Hora</th><?php foreach ($dias as $n => $d): ?><th scope="col"<?= $n === $hoy ? ' class="es-hoy"' : '' ?>><?= $d ?><?= $n === $hoy ? ' · hoy' : '' ?></th><?php endforeach ?></tr></thead>
        <tbody>
          <?php foreach ($horario['horas'] as $h): $fila = $celdas[$h['inicio'] . '-' . $h['fin']] ?? []; ?>
          <tr>
            <th scope="row"><?= e($h['inicio']) ?><small><?= e($h['fin']) ?></small></th>
            <?php foreach ($dias as $n => $d):
                $b = $fila[$n] ?? null;
                $clases = [];
                if ($n === $hoy) $clases[] = 'es-hoy';
                if ($b && $b['tipo'] === 'taller') $clases[] = 'es-taller';
                if ($b && $horario['ahora'] !== null && (int) $b['id'] === (int) $horario['ahora']) $clases[] = 'es-ahora';
                if (!$b) $clases[] = 'es-vacio';
            ?>
            <td<?= $clases ? ' class="' . implode(' ', $clases) . '"' : '' ?>><?= $b ? e($b['materia']) : '<span aria-label="Libre">—</span>' ?></td>
            <?php endforeach ?>
          </tr>
          <?php endforeach ?>
        </tbody>
      </table>
      <p class="cp-ley"><span><i class="cp-ley--ahora"></i>Ahora</span><span><i class="cp-ley--taller"></i>Taller o contraturno</span></p>
      <?php else: ?>
      <p class="cp-vacio"><?= !empty($curso['horario_pdf']) ? 'Tu horario está en el PDF del curso: descargalo con el botón de arriba.' : 'El horario de tu curso todavía no está cargado. Consultalo en preceptoría.' ?></p>
      <?php endif ?>
    </div>

    <aside>
      <h2 class="d cp-h3">Lo que viene</h2>
      <?php if ($eventos): ?>
      <ul class="cp-agenda">
        <?php foreach (array_slice($eventos, 0, 3) as $ev): $t = strtotime($ev['inicio']); ?>
        <li><a href="/agenda/<?= e($ev['slug']) ?>">
          <span class="cp-fecha d"><b><?= date('d', $t) ?></b><span><?= e(mes_corto((int) date('n', $t))) ?></span></span>
          <span><strong class="d"><?= e($ev['titulo']) ?></strong><small><?= e(ucfirst($diasLargos[(int) date('N', $t)]) . ($ev['todo_el_dia'] ? '' : ' · ' . date('G:i', $t)) . ($ev['lugar'] ? ' · ' . $ev['lugar'] : '')) ?></small></span>
        </a></li>
        <?php endforeach ?>
      </ul>
      <?php else: ?>
      <p class="cp-vacio">No hay nada en la agenda por ahora.</p>
      <?php endif ?>
      <div class="cp-pronto" id="boletin"><span class="cm-pildora">próximamente</span><strong class="d">Boletín digital</strong><p>Tus notas de cada trimestre, acá.</p></div>
      <div class="cp-pronto"><span class="cm-pildora">próximamente</span><strong class="d">Asistencia</strong><p>Tus faltas y cuántas te quedan.</p></div>
    </aside>
  </div>
</section>
</main>
</body>
</html>
