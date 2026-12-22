<?php
/**
 * Panel · Escuela → Materias (AdminMaterias): por plan (Ciclo Básico o especialidad) y año, todas juntas.
 * @var list<array{id:?int, nombre:string}> $planes  id null = Ciclo Básico
 * @var ?int $plan
 * @var array<int, list<array>> $porAnio  anio => materias (con 'mesas')
 */
$layout = 'panel';
$panel = 'Escuela';
$titulo = 'Materias';
$css = ['css/panel-config.css', 'css/panel-escuela.css'];
$js = ['js/panel-escuela.js'];
$cant = static fn (int $n): string => $n === 1 ? '1 materia' : "$n materias";
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Escuela', 'activa' => 'Materias']) ?>
<div class="pn-cabecera"><h1 class="d pn-titulo">Materias</h1></div>
<p class="pn-bajada pc-bajada">Se ven en la página de cada especialidad y son las que se pueden elegir al anotarse a mesas.</p>

<nav class="pn-pildoras es-planes" aria-label="Plan">
  <?php foreach ($planes as $p): ?>
  <a href="/admin/materias<?= $p['id'] ? '?plan=' . (int) $p['id'] : '' ?>" class="bt bt--borde"<?= $p['id'] === $plan ? ' aria-current="true"' : '' ?>><?= e($p['nombre']) ?></a>
  <?php endforeach ?>
</nav>

<form method="post" action="/admin/materias/lote" data-panel data-ok="Materias guardadas." data-materias>
  <input type="hidden" name="especialidad_id" value="<?= $plan ? (int) $plan : '' ?>">
  <div class="es-anios">
    <?php foreach ($porAnio as $anio => $materias): ?>
    <section class="es-anio" data-anio="<?= (int) $anio ?>">
      <header><h2 class="d"><?= (int) $anio ?>º</h2><span data-cant><?= $cant(count($materias)) ?></span></header>
      <div class="es-anio__lista">
        <div data-filas>
          <?php foreach ($materias as $m): $id = (int) $m['id']; ?>
          <div class="es-materia" data-campo="nombres[<?= $id ?>]">
            <input class="es-materia__in" name="nombres[<?= $id ?>]" value="<?= e($m['nombre']) ?>" maxlength="120" aria-label="Nombre de la materia" placeholder="Nombre de la materia">
            <?php if ($m['mesas'] > 0): ?>
            <span class="es-materia__mesa">En mesas</span>
            <?php else: ?>
            <button type="button" class="es-quitar" data-quitar-materia="<?= $id ?>" aria-label="Quitar <?= e($m['nombre']) ?>">✕</button>
            <?php endif ?>
          </div>
          <?php endforeach ?>
        </div>
        <p class="pc-ayuda es-vacio" data-vacio<?= $materias ? ' hidden' : '' ?>>Todavía sin materias.</p>
        <template><div class="es-materia"><input class="es-materia__in" name="nuevas[<?= (int) $anio ?>][]" maxlength="120" aria-label="Nombre de la materia nueva" placeholder="Nombre de la materia"><button type="button" class="es-quitar" data-quitar-materia aria-label="Quitar materia">✕</button></div></template>
        <button type="button" class="pc-agregar" data-agregar-materia>+ Agregar</button>
      </div>
    </section>
    <?php endforeach ?>
  </div>
  <p class="pc-nota"><strong>En mesas</strong>: hay una mesa armada para esa materia. Le podés cambiar el nombre, pero no borrarla.</p>
  <div class="pc-guardar"><button type="submit" class="bt bt--amarillo">Guardar</button></div>
</form>
