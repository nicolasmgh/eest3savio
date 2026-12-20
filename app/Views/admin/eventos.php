<?php
/**
 * Panel · Agenda (AdminAgenda): formulario navy para cargar (o editar) un evento y la lista por mes.
 * La usa también eventos-ficha.php (editar): ahí $fila trae el evento.
 * @var ?array $fila
 * @var list<array> $lista  próximos (o pasados con ?pasados=1)
 * @var bool $pasados
 * @var list<array{id:int, titulo:string}> $albumes
 */
$layout = 'panel';
$panel = 'Agenda';
$fila ??= null;
$titulo = $fila ? 'Editar evento' : 'Agenda';
$js = ['js/panel-editor.js', 'js/panel-agenda.js'];
$css = ['css/panel-agenda.css'];
$ev = $fila ?? ['titulo' => '', 'inicio' => '', 'fin' => null, 'todo_el_dia' => 0, 'lugar' => '', 'publico' => 'todos', 'etiqueta' => '', 'descripcion' => '', 'portada' => null, 'album_id' => null];
$ini = $ev['inicio'] ? new DateTimeImmutable($ev['inicio']) : null;
$fin = $ev['fin'] ? new DateTimeImmutable($ev['fin']) : null;
$publicos = ['todos' => 'Todos', 'alumnos' => 'Alumnos', 'familias' => 'Familias'];
$meses = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
$porMes = [];
foreach ($lista as $e) {
    $d = new DateTimeImmutable($e['inicio']);
    $porMes[$meses[(int) $d->format('n')] . ' ' . $d->format('Y')][] = $e + ['_d' => $d];
}
$masDatos = $fila && ($ev['descripcion'] || $ev['etiqueta'] || $ev['portada'] || $ev['album_id'] || $fin);
?>
<?php if ($fila): ?><p class="pn-miga"><a href="/admin/eventos">Agenda</a> / <?= e($ev['titulo']) ?></p><?php endif ?>
<h1 class="d pn-titulo pn-titulo--ficha"><?= $fila ? 'Editar evento' : 'Agenda' ?></h1>

<div class="ag-panel">
  <form class="pn-form ag-form" id="nuevo" method="post" action="<?= $fila ? '/admin/eventos/' . (int) $fila['id'] : '/admin/eventos' ?>" enctype="multipart/form-data" data-panel data-volver="/admin/eventos" data-ok="<?= $fila ? 'Evento guardado.' : 'Evento agregado a la agenda.' ?>" data-agenda>
    <h2 class="d ag-form__titulo"><?= $fila ? 'Datos del evento' : 'Nuevo evento' ?></h2>
    <div class="campo" data-campo="titulo">
      <label class="lb" for="ev-titulo">Qué</label>
      <input id="ev-titulo" class="in" name="titulo" maxlength="200" required placeholder="Ej: Mesas de examen" value="<?= e($ev['titulo']) ?>">
    </div>
    <div class="ag-form__par">
      <div class="campo" data-campo="inicio">
        <label class="lb" for="ev-fecha">Fecha</label>
        <input id="ev-fecha" class="in" type="date" required value="<?= $ini ? $ini->format('Y-m-d') : '' ?>" data-fecha>
      </div>
      <div class="campo">
        <label class="lb" for="ev-hora">Hora</label>
        <input id="ev-hora" class="in" type="time" value="<?= $ini && !$ev['todo_el_dia'] ? $ini->format('H:i') : '' ?>" data-hora>
      </div>
    </div>
    <p class="ag-form__ayuda">Sin hora, queda como "todo el día".</p>
    <div class="campo" data-campo="lugar">
      <label class="lb" for="ev-lugar">Dónde</label>
      <input id="ev-lugar" class="in" name="lugar" maxlength="200" placeholder="Ej: Patio central" value="<?= e($ev['lugar'] ?? '') ?>">
    </div>
    <div class="campo" data-campo="publico">
      <label class="lb" for="ev-publico">Para quién</label>
      <select id="ev-publico" class="in" name="publico">
        <?php foreach ($publicos as $v => $t): ?><option value="<?= $v ?>"<?= $ev['publico'] === $v ? ' selected' : '' ?>><?= $t ?></option><?php endforeach ?>
      </select>
    </div>

    <details class="ag-mas"<?= $masDatos ? ' open' : '' ?>>
      <summary>Más datos (opcional)</summary>
      <div class="ag-mas__campos">
        <div class="ag-form__par">
          <div class="campo" data-campo="fin">
            <label class="lb" for="ev-fin">Hasta el día</label>
            <input id="ev-fin" class="in" type="date" value="<?= $fin ? $fin->format('Y-m-d') : '' ?>" data-fin-fecha>
          </div>
          <div class="campo">
            <label class="lb" for="ev-fin-hora">Hasta la hora</label>
            <input id="ev-fin-hora" class="in" type="time" value="<?= $fin && !$ev['todo_el_dia'] ? $fin->format('H:i') : '' ?>" data-fin-hora>
          </div>
        </div>
        <div class="campo" data-campo="etiqueta">
          <label class="lb" for="ev-etiqueta">Etiqueta</label>
          <input id="ev-etiqueta" class="in" name="etiqueta" maxlength="40" placeholder="Ej: Mesas, Feriado, Acto" value="<?= e($ev['etiqueta'] ?? '') ?>">
        </div>
        <div class="campo" data-campo="descripcion">
          <label class="lb" for="ev-desc">Descripción</label>
          <textarea id="ev-desc" class="in" name="descripcion" rows="4"><?= e($ev['descripcion'] ?? '') ?></textarea>
        </div>
        <?= \App\Core\View::partial('panel-imagen', ['campo' => 'portada', 'actual' => $ev['portada'], 'etiqueta' => 'Foto']) ?>
        <div class="campo" data-campo="album_id">
          <label class="lb" for="ev-album">Álbum de fotos</label>
          <select id="ev-album" class="in" name="album_id">
            <option value="">Sin álbum</option>
            <?php foreach ($albumes as $a): ?><option value="<?= (int) $a['id'] ?>"<?= (int) $ev['album_id'] === (int) $a['id'] ? ' selected' : '' ?>><?= e($a['titulo']) ?></option><?php endforeach ?>
          </select>
        </div>
      </div>
    </details>

    <button type="submit" class="bt bt--amarillo"><?= $fila ? 'Guardar cambios' : 'Agregar a la agenda' ?></button>
    <?php if ($fila): ?><a href="/admin/eventos" class="ag-form__cancelar">Cancelar</a><?php endif ?>
  </form>

  <section class="pn-caja ag-lista">
    <nav class="pn-pildoras ag-lista__filtro" aria-label="Qué eventos ver">
      <a href="/admin/eventos" class="bt bt--chico bt--borde"<?= !$pasados ? ' aria-current="true"' : '' ?>>Próximos</a>
      <a href="/admin/eventos?pasados=1" class="bt bt--chico bt--borde"<?= $pasados ? ' aria-current="true"' : '' ?>>Pasados</a>
    </nav>
    <?php foreach ($porMes as $mes => $eventos): ?>
    <div class="ag-mes">
      <h2 class="pn-k ag-mes__titulo"><?= e($mes) ?></h2>
      <?php foreach ($eventos as $e): ?>
      <div class="ag-fila<?= $fila && (int) $fila['id'] === (int) $e['id'] ? ' ag-fila--actual' : '' ?>">
        <span class="pn-fecha ag-fila__fecha"><strong><?= $e['_d']->format('d') ?></strong><span><?= e(mes_corto((int) $e['_d']->format('n'))) ?></span></span>
        <span class="ag-fila__texto"><strong><?= e($e['titulo']) ?></strong><small><?= e(implode(' · ', array_filter([$e['todo_el_dia'] ? 'Todo el día' : $e['_d']->format('H:i'), $e['lugar'], $publicos[$e['publico']] ?? null]))) ?></small></span>
        <a href="/admin/eventos/<?= (int) $e['id'] ?>" class="pn-accion">Editar</a>
        <form method="post" action="/admin/eventos/<?= (int) $e['id'] ?>/borrar" data-panel data-volver="/admin/eventos" data-confirmar="¿Borrar «<?= e($e['titulo']) ?>» de la agenda?" data-ok="Evento borrado."><button type="submit" class="pn-borrar" aria-label="Borrar «<?= e($e['titulo']) ?>»">✕</button></form>
      </div>
      <?php endforeach ?>
    </div>
    <?php endforeach ?>
    <?php if (!$porMes): ?><p class="pn-vacio"><?= $pasados ? 'No hay eventos pasados.' : 'No hay eventos próximos. Cargá el primero con el formulario.' ?></p><?php endif ?>
  </section>
</div>
