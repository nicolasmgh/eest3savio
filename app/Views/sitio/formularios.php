<?php
/**
 * Formularios y anexos (/formularios): PDFs agrupados, con filtro por grupo.
 * @var list<array{id:int, nombre:string, descripcion:?string, archivos:list<array>}> $grupos
 */
$titulo = 'Formularios y anexos';
$css = ['css/paginas.css', 'css/formularios.css'];
$js = ['js/formularios.js'];
$cierre = false;

?>
<header class="arranque arranque--navy">
  <div class="contenedor fo-arranque">
    <div>
      <p class="miga"><a href="/">Inicio</a> / <a href="/familias">Familias</a> / Formularios</p>
      <h1 class="d titulo-pagina">Formularios<br>y anexos</h1>
    </div>
    <p class="bajada fo-arranque__bajada">Descargalos en PDF, imprimilos y entregalos firmados en preceptoría. Los que necesitan aprobación los revisa dirección.</p>
  </div>
</header>

<section class="contenedor fo-lista">
  <?php if ($grupos): ?>
  <div class="fo-filtros" role="group" aria-label="Mostrar" data-filtros hidden>
    <button type="button" class="bt bt--chico fo-filtro" data-grupo="" aria-pressed="true">Todos</button>
    <?php foreach ($grupos as $g): ?>
    <button type="button" class="bt bt--chico fo-filtro" data-grupo="<?= (int) $g['id'] ?>" aria-pressed="false"><?= e($g['nombre']) ?></button>
    <?php endforeach ?>
  </div>

  <?php foreach ($grupos as $g): ?>
  <div class="fo-grupo" data-grupo-id="<?= (int) $g['id'] ?>">
    <div class="fo-grupo__cabecera">
      <h2 class="d titulo-bloque"><?= e($g['nombre']) ?></h2>
      <?php if ($g['descripcion']): ?><span><?= e($g['descripcion']) ?></span><?php endif ?>
    </div>
    <?php foreach ($g['archivos'] as $a): ?>
    <a href="<?= e($a['ruta']) ?>" class="fo-item" download>
      <span class="d fo-item__pdf" aria-hidden="true">PDF</span>
      <span class="fo-item__texto">
        <strong class="d"><?= e($a['titulo']) ?></strong>
        <?php if ($a['descripcion'] ?? null): ?><span><?= e($a['descripcion']) ?></span><?php endif ?>
      </span>
      <span class="fo-item__nota"><?= $a['requiere_aprobacion'] ? 'Requiere aprobación' : '' ?></span>
      <span class="etiqueta fo-item__bajar">Descargar ↓</span>
    </a>
    <?php endforeach ?>
  </div>
  <?php endforeach ?>
  <?php else: ?>
  <p class="bajada fo-vacio">Todavía no hay formularios cargados.</p>
  <?php endif ?>

  <div class="fo-ayuda">
    <p><strong>¿No encontrás el formulario que necesitás?</strong> Pedilo en preceptoría o escribinos.</p>
    <a href="/contacto" class="bt bt--borde">Contacto</a>
  </div>
</section>
