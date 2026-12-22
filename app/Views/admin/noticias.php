<?php
/**
 * Panel · Noticias (AdminNoticias): listado con filtro por estado y buscador.
 * @var array{items:list<array>, total:int, pagina:int, paginas:int} $res
 * @var array<int,string> $categorias  id => nombre
 * @var array{todas:int, publicada:int, borrador:int} $conteos
 */
$layout = 'panel';
$panel = 'Noticias';
$titulo = 'Noticias';
$estado = $_GET['estado'] ?? '';
$filtros = [['Todas', '', $conteos['todas']], ['Publicadas', 'publicada', $conteos['publicada']], ['Borradores', 'borrador', $conteos['borrador']]];
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Noticias', 'activa' => 'Noticias']) ?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Noticias</h1>
  <a href="/admin/noticias/nueva" class="bt bt--amarillo">+ Nueva noticia</a>
</div>

<div class="pn-filtros">
  <nav class="pn-pildoras" aria-label="Filtrar por estado">
    <?php foreach ($filtros as [$texto, $valor, $n]): ?>
    <a href="/admin/noticias<?= $valor ? '?estado=' . $valor : '' ?>" class="bt bt--borde"<?= $estado === $valor ? ' aria-current="true"' : '' ?>><?= e($texto) ?> · <?= (int) $n ?></a>
    <?php endforeach ?>
  </nav>
  <?= \App\Core\View::partial('panel-buscar', ['placeholder' => 'Buscar por título', 'etiqueta' => 'Buscar noticia']) ?>
</div>

<div class="pn-caja pn-caja--tabla">
  <?php if ($res['items']): ?>
  <table class="pn-tabla">
    <thead><tr><th colspan="2">Título</th><th>Categoría</th><th>Estado</th><th>Fecha</th><th><span class="visually-hidden">Acciones</span></th></tr></thead>
    <tbody>
      <?php foreach ($res['items'] as $n): $pub = $n['estado'] === 'publicada'; ?>
      <tr>
        <td style="width: 64px"><?php if ($img = imagen($n['portada'])): ?><img class="pn-tabla__mini" src="<?= e($img) ?>" alt=""><?php else: ?><span class="pn-tabla__mini falta-foto" aria-hidden="true">Sin foto</span><?php endif ?></td>
        <td><a href="/admin/noticias/<?= (int) $n['id'] ?>"><strong><?= e($n['titulo']) ?></strong></a></td>
        <td><?php if ($n['importante']): ?><span class="tag tag--importante">Importante</span><?php else: ?><span class="tag"><?= e($categorias[$n['categoria_id']] ?? '') ?></span><?php endif ?></td>
        <td><span class="pn-estado<?= $pub ? ' pn-estado--ok' : '' ?>"><?= $pub ? 'Publicada' : 'Borrador' ?></span></td>
        <td class="pn-tenue"><?= e(fecha($n['publicada_en'] ?? $n['creado_en'], 'd/m/Y')) ?></td>
        <td class="pn-acciones">
          <a href="/admin/noticias/<?= (int) $n['id'] ?>" class="pn-accion">Editar</a>
          <details class="pn-mas">
            <summary aria-label="Más acciones">⋯</summary>
            <div>
              <?php if ($pub): ?><a href="/noticias/<?= e($n['slug']) ?>" target="_blank" rel="noopener">Ver en el sitio ↗</a><?php endif ?>
              <form method="post" action="/admin/noticias/<?= (int) $n['id'] ?>/borrar" data-panel data-confirmar="¿Borrar «<?= e($n['titulo']) ?>»? No se puede deshacer." data-ok="Noticia borrada."><button type="submit">Borrar</button></form>
            </div>
          </details>
        </td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
  <?= \App\Core\View::partial('panel-paginas', ['res' => $res]) ?>
  <?php else: ?>
  <p class="pn-vacio"><?= ($_GET['q'] ?? '') !== '' ? 'No hay noticias con ese título.' : 'Todavía no hay noticias acá.' ?></p>
  <?php endif ?>
</div>
