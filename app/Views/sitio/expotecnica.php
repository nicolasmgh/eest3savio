<?php
/**
 * Expotécnica (/expotecnica): ficha a caballo, la calle con un puesto por especialidad,
 * ediciones anteriores, a quién le sirve venir y "Te avisamos" (suscripción a eventos).
 * @var array $zonas  ficha[{titulo,linea1,linea2}], calle_intro,
 *                    puestos[{nombre,que,dato,foto,curso,proyecto,proyecto_texto,enlace,enlace_texto}],
 *                    ediciones[{foto,edicion,titulo,texto}], con_curso
 * @var string $csrf
 */
$titulo = 'Expotécnica';
$css = ['css/paginas.css', 'css/expotecnica.css'];
$js = ['js/expotecnica.js', 'js/suscripcion.js'];
$cierre = false;

$ficha = zona($zonas, 'ficha', []) ?: [];
$puestos = zona($zonas, 'puestos', []) ?: [];
$ediciones = zona($zonas, 'ediciones', []) ?: [];
$elegido = isset($puestos[1]) ? 1 : 0;  // arranca en el segundo puesto, como el diseño
$filas = array_chunk($puestos, (int) ceil(count($puestos) / 2), true);

$toldo = '<svg class="ex-toldo" viewBox="0 0 104 104" aria-hidden="true"><path fill="currentColor" d="M0 0h104v104H0z"/><path d="M0 0l104 104M104 0L0 104" stroke="#0A1426" stroke-width="3"/><path fill="#0A1426" fill-opacity=".22" d="M0 104L52 52l52 52zM104 0v104L52 52z"/></svg>';
?>
<header class="arranque arranque--navy ex-arranque">
  <div class="contenedor">
    <p class="miga"><a href="/">Inicio</a> / <a href="/noticias">Novedades</a> / Expotécnica</p>
    <div class="ex-cabeza">
      <h1 class="d titulo-pagina">Expotécnica</h1>
      <p class="bajada">Los talleres salen a la calle y cada especialidad muestra lo que hizo en el año.</p>
    </div>
  </div>
</header>

<?php if ($ficha): ?>
<div class="contenedor ex-ficha-caja">
  <dl class="ex-ficha">
    <?php foreach ($ficha as $f): ?>
    <div><dt class="etiqueta"><?= e($f['titulo'] ?? '') ?></dt><dd class="d titulo-tarjeta"><?= e($f['linea1'] ?? '') ?><?php if (!empty($f['linea2'])): ?><br><?= e($f['linea2']) ?><?php endif ?></dd></div>
    <?php endforeach ?>
  </dl>
</div>
<?php endif ?>

<?php if ($puestos): ?>
<section class="ex-calle-seccion" data-puestos>
  <div class="contenedor ex-cabeza">
    <h2 class="d titulo-seccion">La calle,<br>puesto por puesto</h2>
    <?php if ($intro = zona($zonas, 'calle_intro', '')): ?><p class="bajada"><?= e($intro) ?></p><?php endif ?>
  </div>
  <div class="ex-calle">
    <div class="ex-escuela"><div class="contenedor"><span class="d titulo-tarjeta">La escuela</span></div></div>
    <div class="ex-vereda"></div>
    <div class="ex-asfalto"><div class="contenedor">
      <?php foreach ($filas as $n => $fila): ?>
      <?php if ($n > 0): ?><div class="ex-raya"></div><?php endif ?>
      <div class="ex-fila">
        <?php foreach ($fila as $i => $p): ?>
        <button type="button" class="ex-puesto" aria-pressed="<?= $i === $elegido ? 'true' : 'false' ?>" aria-controls="puesto-<?= $i ?>"><?= $toldo ?><strong><?= e($p['nombre'] ?? '') ?></strong></button>
        <?php endforeach ?>
      </div>
      <?php endforeach ?>
    </div></div>
    <div class="ex-vereda"></div>
  </div>
  <div class="ex-paneles" aria-live="polite">
    <?php foreach ($puestos as $i => $p): ?>
    <div class="contenedor ex-panel" id="puesto-<?= $i ?>"<?= $i === $elegido ? '' : ' hidden' ?>>
      <div>
        <h3 class="d titulo-seccion"><?= e($p['nombre'] ?? '') ?></h3>
        <?php if (!empty($p['que'])): ?><p class="bajada-grande ex-panel__que"><?= e($p['que']) ?></p><?php endif ?>
        <?php if (!empty($p['dato'])): ?><p class="ex-panel__dato"><?= e($p['dato']) ?></p><?php endif ?>
        <?php if (!empty($p['enlace'])): ?><a href="<?= e($p['enlace']) ?>" class="bt bt--borde"><?= e($p['enlace_texto'] ?: 'Ver más') ?></a><?php endif ?>
      </div>
      <div class="ex-foto">
        <?php if ($img = imagen($p['foto'] ?? null)): ?>
        <img src="<?= e($img) ?>" alt="" loading="lazy">
        <?php else: ?>
        <div class="falta-foto">[Foto del puesto]</div>
        <?php endif ?>
        <?php if (!empty($p['proyecto'])): ?>
        <div class="ex-placa">
          <?php if (!empty($p['curso'])): ?><span class="etiqueta"><?= e($p['curso']) ?></span><?php endif ?>
          <strong class="d titulo-tarjeta"><?= e($p['proyecto']) ?></strong>
          <?php if (!empty($p['proyecto_texto'])): ?><span class="ex-placa__texto"><?= e($p['proyecto_texto']) ?></span><?php endif ?>
        </div>
        <?php endif ?>
      </div>
    </div>
    <?php endforeach ?>
  </div>
</section>
<?php endif ?>

<?php if ($ediciones): ?>
<section class="seccion seccion--celeste-2">
  <div class="contenedor">
    <h2 class="d titulo-seccion">Lo que ya mostramos</h2>
    <div class="ex-ediciones">
      <?php foreach ($ediciones as $ed): ?>
      <div>
        <?php if ($img = imagen($ed['foto'] ?? null)): ?><img src="<?= e($img) ?>" alt="" loading="lazy"><?php else: ?><div class="falta-foto ex-ediciones__falta">[Foto]</div><?php endif ?>
        <div class="ex-ediciones__texto">
          <span class="etiqueta"><?= e($ed['edicion'] ?? '') ?></span>
          <h3 class="d titulo-bloque"><?= e($ed['titulo'] ?? '') ?></h3>
          <p><?= e($ed['texto'] ?? '') ?></p>
        </div>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<section class="seccion seccion--navy oscuro">
  <div class="contenedor columnas">
    <h2 class="d titulo-seccion">Vení<br>a verla</h2>
    <div class="ex-ven">
      <a href="/ciclo-basico"><h3 class="d titulo-tarjeta">Terminás la primaria</h3><p>Vas a ver los talleres funcionando y podés preguntarles a los que ya cursan.</p><span class="ex-flecha" aria-hidden="true">↘</span></a>
      <a href="/especialidades"><h3 class="d titulo-tarjeta">Estás en 3º</h3><p>Las cinco especialidades juntas, justo antes de elegir la tuya.</p><span class="ex-flecha" aria-hidden="true">↘</span></a>
      <a href="/empresas"><h3 class="d titulo-tarjeta">Tenés una empresa</h3><p>Conocé a los próximos técnicos y pensemos algo juntos.</p><span class="ex-flecha" aria-hidden="true">↘</span></a>
      <?php if ($curso = zona($zonas, 'con_curso', '')): ?>
      <div><h3 class="d titulo-tarjeta">Venís con un curso</h3><p><?= e($curso) ?></p></div>
      <?php endif ?>
    </div>
  </div>
</section>

<section class="cierre" id="avisarme" data-sus-bloque>
  <div class="contenedor">
    <h2 class="d titulo-seccion"><span data-sus-antes>Te avisamos cuando<br>haya fecha</span><span data-sus-despues hidden>Revisá<br>tu correo</span></h2>
    <?= \App\Core\View::partial('suscripcion-revisa', ['clase' => 'ex-revisa']) ?>
    <form data-sus-antes class="ex-avisar" method="post" action="/suscripcion" novalidate data-suscripcion>
      <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
      <input type="hidden" name="noticias" value="0"><input type="hidden" name="eventos" value="1">
      <div class="fi-trampa" aria-hidden="true"><label for="ex-web">No completar</label><input id="ex-web" name="sitio_web" tabindex="-1" autocomplete="off"></div>
      <input type="email" name="email" aria-label="Correo electrónico" placeholder="Tu correo electrónico" autocomplete="email" required>
      <button type="submit" class="bt bt--navy">Avisarme</button>
      <p class="suscribir__msj" role="status" data-suscripcion-msj hidden></p>
      <?= \App\Core\View::partial('aviso-datos', ['texto' => 'Te llegan también los demás eventos de la escuela. Te das de baja cuando quieras.', 'clase' => 'ex-aviso-datos']) ?>
    </form>
  </div>
</section>
