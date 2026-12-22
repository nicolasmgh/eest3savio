<?php
/**
 * Perfil del egresado (/perfil-egresado).
 * "Cuando egresás, sabés…" sale de las especialidades (base + config/especialidades.php → egresado);
 * el resto, de las zonas editables de la página "perfil-egresado".
 * @var array $zonas  intro (html), salidas[{titulo,texto,enlace_texto,enlace}], egresados[{foto,nombre,especialidad,anio,texto}]
 * @var list<array> $especialidades  con 'extra'
 */
$titulo = 'Perfil del egresado';
$css = ['css/paginas.css', 'css/perfil-egresado.css'];
$js = ['js/paginas.js'];
$cierre = false;

$intro = zona($zonas, 'intro', '<p>Qué sabés hacer cuando terminás 7º y dónde podés trabajar. Cambia según la especialidad que elijas.</p>');
$salidas = zona($zonas, 'salidas', []) ?: [];
$egresados = zona($zonas, 'egresados', []) ?: [];
?>
<header class="arranque arranque--navy">
  <div class="contenedor">
    <p class="miga"><a href="/">Inicio</a> / <a href="/especialidades">Especialidades</a> / Perfil del egresado</p>
    <div class="pe-arranque">
      <h1 class="d titulo-pagina">Perfil del<br>egresado</h1>
      <div class="bajada"><?= $intro /* HTML ya limpio (panel) */ ?></div>
    </div>
  </div>
</header>

<section class="seccion">
  <div class="contenedor">
    <h2 class="d titulo-seccion pe-titulo">Cuando egresás, sabés…</h2>
    <ul class="pe-sabe" data-acordeon>
      <?php foreach ($especialidades as $i => $esp):
          $eg = $esp['extra']['egresado'] ?? [];
          $id = 'pe-' . $esp['slug'];
          $abierta = $i === 0;
          $foto = imagen($esp['imagen'] ?? null);
      ?>
      <li class="<?= $abierta ? 'is-abierta' : '' ?>">
        <button type="button" class="pe-fila" aria-expanded="<?= $abierta ? 'true' : 'false' ?>" aria-controls="<?= e($id) ?>">
          <span class="pe-fila__esp"><?= e($esp['nombre']) ?></span>
          <span class="d pe-fila__sabe"><?= e($eg['sabe'] ?? '[Qué sabe hacer]') ?></span>
          <span class="pe-fila__mas" aria-hidden="true">+</span>
        </button>
        <div class="pe-detalle" id="<?= e($id) ?>"<?= $abierta ? '' : ' hidden' ?>>
          <?php if ($foto): ?><img src="<?= e($foto) ?>" alt="" loading="lazy"><?php else: ?><span class="falta-foto">[Foto]</span><?php endif ?>
          <div><span class="etiqueta">En concreto</span><ul><?php foreach ($eg['concreto'] ?? [] as $x): ?><li><?= e($x) ?></li><?php endforeach ?></ul></div>
          <div><span class="etiqueta">Dónde trabajás</span><ul><?php foreach ($eg['donde'] ?? [] as $x): ?><li><?= e($x) ?></li><?php endforeach ?></ul></div>
          <div class="pe-detalle__pie">
            <span>Título: <b><?= e($esp['titulo_otorgado'] ?: '[Título]') ?></b></span>
            <a href="/especialidades/<?= e(rawurlencode($esp['slug'])) ?>" class="bt bt--borde-claro">Conocer la especialidad</a>
          </div>
        </div>
      </li>
      <?php endforeach ?>
    </ul>
  </div>
</section>

<?php if ($salidas): ?>
<section class="seccion seccion--celeste">
  <div class="contenedor columnas">
    <h2 class="d titulo-seccion">Salgas de<br>la que salgas</h2>
    <div class="pe-tres">
      <?php foreach ($salidas as $s): ?>
      <div>
        <h3 class="d titulo-tarjeta"><?= e($s['titulo'] ?? '') ?></h3>
        <p><?= e($s['texto'] ?? '') ?><?php if (!empty($s['enlace']) && !empty($s['enlace_texto'])): ?> <a href="<?= e($s['enlace']) ?>" class="link-en-texto"><?= e($s['enlace_texto']) ?></a><?php endif ?></p>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<section class="seccion seccion--profundo oscuro">
  <div class="contenedor">
    <div class="columnas columnas--abajo">
      <h2 class="d titulo-seccion">Egresaron acá.<br>Hoy hacen esto.</h2>
      <div class="pe-contar">
        <p class="bajada">¿Egresaste de la 3? Contanos en qué andás y te sumamos.</p>
        <a href="/contacto" class="bt bt--borde-claro">Contar mi historia</a>
      </div>
    </div>
    <?php if ($egresados): ?>
    <ul class="pe-hoy">
      <?php foreach ($egresados as $g): ?>
      <li>
        <?php if ($img = imagen($g['foto'] ?? null)): ?><img src="<?= e($img) ?>" alt="" loading="lazy"><?php else: ?><span class="pe-hoy__foto">[Foto]</span><?php endif ?>
        <div>
          <strong class="d titulo-tarjeta"><?= e($g['nombre'] ?? '') ?></strong>
          <small><?= e($g['especialidad'] ?? '') ?><?php if (!empty($g['anio'])): ?><br>Egresó en <?= e((string) $g['anio']) ?><?php endif ?></small>
        </div>
        <p><?= e($g['texto'] ?? '') ?></p>
      </li>
      <?php endforeach ?>
    </ul>
    <?php endif ?>
  </div>
</section>

<section class="cierre">
  <div class="contenedor">
    <h2 class="d titulo-seccion">¿Cuál va con vos?</h2>
    <div class="cierre__botones">
      <a href="/especialidades" class="bt bt--navy">Ver las especialidades</a>
      <a href="/especialidades#como" class="bt bt--borde">Cómo se elige</a>
    </div>
  </div>
</section>
