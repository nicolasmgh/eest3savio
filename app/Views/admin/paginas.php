<?php
/**
 * Panel · Páginas (AdminPaginas): las páginas fijas del sitio y el estado de sus zonas editables.
 * @var list<array> $paginas  pagina + editado_por_nombre
 * @var array<string,array> $meta  config/zonas.php
 */
$layout = 'panel';
$panel = 'Páginas';
$titulo = 'Páginas';
$css = ['css/panel-paginas.css'];
?>
<h1 class="d pn-titulo">Páginas</h1>
<p class="pn-bajada pg-titulo-bajada">Las páginas fijas del sitio. El diseño no cambia: desde acá editás solo los textos, fotos y listas de las zonas marcadas.</p>

<div class="pg-cols">
  <div class="pn-caja pn-caja--tabla pg-tabla">
    <table class="pn-tabla">
      <thead><tr><th scope="col">Página</th><th scope="col">Editables</th><th scope="col">Última edición</th><th scope="col">Estado</th><th scope="col"><span class="visually-hidden">Acciones</span></th></tr></thead>
      <tbody>
        <?php foreach ($paginas as $p):
            $n = count($meta[$p['slug']] ?? []);
            $cambios = $p['estado'] === 'cambios_sin_publicar';
        ?>
        <tr>
          <th scope="row" class="pg-nombre"><strong class="d"><?= e($p['titulo']) ?></strong><span>/<?= e($p['slug']) ?></span></th>
          <td><?= $n ?> <?= $n === 1 ? 'zona' : 'zonas' ?></td>
          <td class="pn-tenue"><?= $p['editado_en'] ? e(fecha($p['editado_en'], 'd/m')) . ($p['editado_por_nombre'] ? ' · ' . e($p['editado_por_nombre']) : '') : '—' ?></td>
          <td><span class="pg-chip<?= $cambios ? ' pg-chip--cambios' : '' ?>"><?= $cambios ? 'Cambios sin publicar' : 'Publicada' ?></span></td>
          <td class="pn-acciones">
            <a href="/<?= e($p['slug']) ?>" class="pn-accion" target="_blank" rel="noopener">Ver en el sitio</a>
            <a href="/admin/paginas/<?= e($p['slug']) ?>" class="bt bt--chico bt--navy">Editar</a>
          </td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
  <aside class="pn-caja pg-ayuda">
    <span class="lb">Cómo se edita</span>
    <p>Cambiás una zona y la guardás: queda como borrador, el sitio todavía no cambia.</p>
    <p>Con «Vista previa» ves la página como va a quedar.</p>
    <p>«Publicar cambios» la pone en el sitio. Si no te convence, «Descartar» vuelve a lo publicado.</p>
    <p class="pg-ayuda__nota">Lo que sale de otras secciones (especialidades, trámites, inscripciones, agenda) se edita en su sección.</p>
  </aside>
</div>
