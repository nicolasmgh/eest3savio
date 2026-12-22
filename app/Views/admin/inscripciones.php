<?php
/**
 * Panel · Inscripciones (AdminInscripciones): resumen, filtro por estado y listado.
 * @var array{items:list<array>, total:int, pagina:int, paginas:int} $res
 * @var array<int, array{tipo:string, ciclo_lectivo:int}> $periodos
 * @var array<int,string> $especialidades
 * @var array{nueva:int, en_revision:int, aceptada:int, rechazada:int} $conteos
 * @var ?int $vacantesLibres
 * @var ?int $ciclo
 */
$layout = 'panel';
$panel = 'Inscripciones';
$titulo = 'Inscripciones';
$css = ['css/panel-inscripciones.css'];
$estado = $_GET['estado'] ?? '';
$estados = \App\Admin\Estados::INSCRIPCION;
$ingresa = static function (array $i) use ($periodos, $especialidades): string {
    $tipo = $periodos[$i['periodo_id']]['tipo'] ?? '';
    $esp = $i['especialidad_id'] !== null ? $especialidades[$i['especialidad_id']] ?? null : null;
    return match ($tipo) {
        'pase'  => 'Pase · ' . $i['anio'] . 'º año' . ($esp ? ' · ' . $esp : ''),
        default => $i['anio'] . 'º año' . ($esp ? ' · ' . $esp : ''),
    };
};
$exportar = '/admin/inscripciones/exportar' . ($estado ? '?estado=' . rawurlencode($estado) : '');
?>
<nav class="pn-pildoras" aria-label="Inscripciones" style="margin-bottom: 24px">
  <a href="/admin/inscripciones" class="bt bt--borde" aria-current="true">A la escuela</a>
  <a href="/admin/mesas" class="bt bt--borde">A mesas</a>
</nav>

<div class="pn-cabecera">
  <h1 class="d pn-titulo">Inscripciones<?= $ciclo ? ' ' . (int) $ciclo : '' ?></h1>
  <a href="<?= e($exportar) ?>" class="bt bt--borde">Exportar planilla ↓</a>
</div>

<div class="is-resumen">
  <a href="/admin/inscripciones?estado=nueva" class="is-dato is-dato--amarillo"><span class="d"><?= (int) $conteos['nueva'] ?></span><span class="pn-k">Nuevas</span></a>
  <a href="/admin/inscripciones?estado=en_revision" class="is-dato is-dato--navy"><span class="d"><?= (int) $conteos['en_revision'] ?></span><span class="pn-k">En revisión</span></a>
  <a href="/admin/inscripciones?estado=aceptada" class="is-dato"><span class="d"><?= (int) $conteos['aceptada'] ?></span><span class="pn-k">Aceptadas</span></a>
  <div class="is-dato is-dato--fijo"><span class="d"><?= $vacantesLibres === null ? '—' : (int) $vacantesLibres ?></span><span class="pn-k">Vacantes libres</span></div>
</div>

<div class="pn-filtros">
  <nav class="pn-pildoras" aria-label="Filtrar por estado">
    <a href="/admin/inscripciones" class="bt bt--borde"<?= $estado === '' ? ' aria-current="true"' : '' ?>>Todas</a>
    <?php foreach ($estados as $v => [$texto]): ?>
    <a href="/admin/inscripciones?estado=<?= $v ?>" class="bt bt--borde"<?= $estado === $v ? ' aria-current="true"' : '' ?>><?= e($texto) ?></a>
    <?php endforeach ?>
  </nav>
  <?= \App\Core\View::partial('panel-buscar', ['placeholder' => 'Buscar por apellido, DNI o N.º', 'etiqueta' => 'Buscar inscripción']) ?>
</div>

<div class="pn-caja pn-caja--tabla">
  <?php if ($res['items']): ?>
  <table class="pn-tabla">
    <thead><tr><th>N.º</th><th>Estudiante</th><th>Ingresa a</th><th>Estado</th><th>Recibida</th><th><span class="visually-hidden">Acciones</span></th></tr></thead>
    <tbody>
      <?php foreach ($res['items'] as $i): [$textoEstado, $clase] = $estados[$i['estado']] ?? [$i['estado'], '']; ?>
      <tr>
        <td class="pn-tenue"><?= e($i['codigo']) ?></td>
        <td><a href="/admin/inscripciones/<?= (int) $i['id'] ?>"><strong><?= e($i['aspirante_apellido'] . ', ' . $i['aspirante_nombre']) ?></strong></a></td>
        <td><?= e($ingresa($i)) ?></td>
        <td><span class="pn-estado <?= $clase ?>"><?= e($textoEstado) ?></span></td>
        <td class="pn-tenue"><?= e(fecha($i['creada_en'], 'd/m/Y')) ?></td>
        <td class="pn-acciones"><a href="/admin/inscripciones/<?= (int) $i['id'] ?>" class="pn-accion">Revisar</a></td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
  <?= \App\Core\View::partial('panel-paginas', ['res' => $res]) ?>
  <?php else: ?>
  <p class="pn-vacio">No hay inscripciones<?= $estado || ($_GET['q'] ?? '') !== '' ? ' con ese filtro' : ' todavía' ?>.</p>
  <?php endif ?>
</div>
