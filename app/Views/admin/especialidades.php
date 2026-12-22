<?php
/**
 * Panel · Escuela → Especialidades (AdminEspecialidades): en el orden del menú, la Home y Termino 3º.
 * @var list<array> $lista  especialidades con 'faltan' (partes sin completar)
 */
$layout = 'panel';
$panel = 'Escuela';
$titulo = 'Especialidades';
$css = ['css/panel-config.css', 'css/panel-tramites.css', 'css/panel-escuela.css'];
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Escuela', 'activa' => 'Especialidades']) ?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Especialidades</h1>
  <a href="/admin/especialidades/nueva" class="bt bt--amarillo">+ Nueva especialidad</a>
</div>
<p class="pn-bajada pc-bajada">En este orden salen en el menú, en la Home y en Termino 3º y elijo.</p>

<div class="es-lista">
  <?php foreach ($lista as $i => $e): ?>
  <article class="es-item">
    <div class="es-item__foto" role="img" aria-label="Foto de <?= e($e['nombre']) ?>"<?= imagen($e['imagen']) ? ' style="background-image: url(' . e(imagen($e['imagen'])) . ')"' : '' ?>></div>
    <div class="es-item__texto">
      <h2 class="d"><?= e($e['nombre']) ?></h2>
      <p class="pn-tenue">Título: <?= e($e['titulo_otorgado'] ?: 'sin cargar') ?></p>
      <?php if ($e['faltan']): ?>
      <p class="es-item__falta"><span class="es-punto" aria-hidden="true"></span><span><strong>Falta completar:</strong> <?= e(implode(', ', $e['faltan'])) ?></span></p>
      <?php else: ?>
      <p class="es-item__falta"><span class="es-punto es-punto--ok" aria-hidden="true"></span><span>Completa</span></p>
      <?php endif ?>
    </div>
    <div class="es-item__acciones">
      <span class="pt-flechas">
        <?php foreach (['subir' => ['↑', 'Subir', $i === 0], 'bajar' => ['↓', 'Bajar', $i === count($lista) - 1]] as $dir => [$f, $txt, $tope]): ?>
        <form method="post" action="/admin/orden/especialidades/<?= (int) $e['id'] ?>/<?= $dir ?>" data-panel data-ok="Orden guardado."><button type="submit" class="pt-flecha" aria-label="<?= $txt ?> <?= e($e['nombre']) ?>"<?= $tope ? ' disabled' : '' ?>><?= $f ?></button></form>
        <?php endforeach ?>
      </span>
      <a href="/admin/especialidades/<?= (int) $e['id'] ?>" class="bt bt--navy bt--chico">Editar</a>
    </div>
  </article>
  <?php endforeach ?>
</div>
