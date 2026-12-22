<?php
/**
 * Contacto (/contacto): arranque navy con teléfono/correo/dirección a caballo, formulario con motivo
 * (el motivo dice quién lo recibe) y cómo llegar. Cierra sin la franja "¿Dudas?".
 * @var array $zonas  intro (html), mapa (url de Google Maps), llegar[{etiqueta,titulo,texto}]
 * @var array $config
 * @var string $csrf
 */
$titulo = 'Contacto';
$css = ['css/paginas.css', 'css/formulario.css', 'css/contacto.css'];
$js = ['js/contacto.js'];
$cierre = false;

$tel = $config['contacto_telefono'] ?? null;
$mail = $config['contacto_email'] ?? null;
$dir = $config['direccion'] ?? null;
$horario = $config['horario_atencion'] ?? null;
$intro = zona($zonas, 'intro', '<p>Escribinos, llamanos o acercate a la escuela.' . ($horario ? ' Atención: ' . e(en_oracion($horario)) . '.' : '') . '</p>');
$mapa = (string) zona($zonas, 'mapa', '');
$mapa = str_starts_with($mapa, 'https://www.google.com/maps') ? $mapa : null; // solo mapas de Google
$llegar = zona($zonas, 'llegar', []) ?: [];

// El motivo le dice a quien escribe quién lo va a leer. Todos llegan al correo de contacto con el motivo como asunto.
$motivos = [
    ['Inscripciones', 'Ingreso, pases y vacantes.', 'Secretaría', 'Inscripciones, pases y vacantes.'],
    ['Alumnos y cursada', 'Faltas, horarios, mesas.', 'Preceptoría', 'Asistencia, horarios y mesas.'],
    ['Certificados y trámites', 'Constancias, títulos, legajo.', 'Secretaría', 'Certificados, constancias y documentación.'],
    ['Cooperadora', 'Cuota y colaboraciones.', 'Cooperadora', 'Cuota, colaboraciones y compras.'],
    ['Prensa e instituciones', 'Visitas, convenios, notas.', 'Dirección', 'Temas institucionales y visitas.'],
    ['Otro tema', 'Lo derivamos nosotros.', 'Secretaría', 'Lo derivamos a quien corresponda.'],
];
?>
<header class="arranque arranque--navy arranque--ficha">
  <div class="contenedor">
    <div class="arranque__grilla co-grilla">
      <div>
        <p class="miga"><a href="/">Inicio</a> / Contacto</p>
        <h1 class="d titulo-pagina">Contacto</h1>
      </div>
      <div class="bajada-grande co-intro"><?= $intro /* HTML ya limpiado al guardar */ ?></div>
    </div>
    <nav class="ficha ficha--links" aria-label="Datos de contacto">
      <?php if ($tel): ?>
      <a href="tel:<?= e(preg_replace('/[^\d+]/', '', $tel)) ?>"><span><span class="etiqueta">Teléfono</span><strong><?= e($tel) ?></strong></span><span class="flecha" aria-hidden="true">↘</span></a>
      <?php endif ?>
      <?php if ($mail): ?>
      <a href="mailto:<?= e($mail) ?>"><span><span class="etiqueta">Correo</span><strong><?= e($mail) ?></strong></span><span class="flecha" aria-hidden="true">↘</span></a>
      <?php endif ?>
      <a href="#mapa"><span><span class="etiqueta">Dirección</span><strong><?= e($dir ?: '[Dirección]') ?></strong></span><span class="flecha" aria-hidden="true">↘</span></a>
    </nav>
  </div>
</header>

<!-- ESCRIBINOS: el motivo dice quién responde -->
<section class="seccion tras-ficha">
  <div class="contenedor columnas">
    <div>
      <h2 class="d titulo-seccion">Escribinos</h2>
      <p class="bajada-grande co-bajada">Contanos de qué se trata y el mensaje le llega directo a quien lo resuelve.</p>
      <div class="co-recibe" aria-live="polite">
        <span class="etiqueta">Lo recibe</span>
        <strong data-recibe><?= e($motivos[0][2]) ?></strong>
        <p><span data-recibe-que><?= e($motivos[0][3]) ?></span> Te respondemos por correo.</p>
      </div>
    </div>

    <div>
      <form class="co-form" method="post" action="/contacto" novalidate data-contacto>
        <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
        <div class="fi-trampa" aria-hidden="true"><label for="co-web">No completar</label><input id="co-web" name="sitio_web" tabindex="-1" autocomplete="off"></div>
        <p class="error fi-error-general" role="alert" data-error-general hidden></p>

        <fieldset class="campo co-motivos" data-campo="asunto">
          <legend class="lb">¿De qué se trata?</legend>
          <div class="co-ops">
            <?php foreach ($motivos as $i => [$t, $s, $quien, $que]): ?>
            <label class="op" for="co-m<?= $i ?>">
              <input type="radio" class="op__input" id="co-m<?= $i ?>" name="asunto" value="<?= e($t) ?>" data-quien="<?= e($quien) ?>" data-que="<?= e($que) ?>"<?= $i === 0 ? ' checked' : '' ?>>
              <span class="op__radio" aria-hidden="true"></span>
              <span><strong><?= e($t) ?></strong><small><?= e($s) ?></small></span>
            </label>
            <?php endforeach ?>
          </div>
        </fieldset>

        <div class="co-campos">
          <div class="campo" data-campo="nombre">
            <label class="lb" for="co-nombre">Nombre y apellido</label>
            <input id="co-nombre" class="in" name="nombre" maxlength="120" autocomplete="name" required>
          </div>
          <div class="campo" data-campo="email">
            <label class="lb" for="co-email">Correo</label>
            <input id="co-email" class="in" type="email" name="email" maxlength="150" autocomplete="email" required>
          </div>
          <div class="campo co-campos__ancho" data-campo="mensaje">
            <label class="lb" for="co-mensaje">Mensaje</label>
            <textarea id="co-mensaje" class="in" name="mensaje" rows="6" maxlength="5000" required></textarea>
          </div>
        </div>

        <div class="co-pie">
          <div class="co-pie__avisos">
            <?= \App\Core\View::partial('aviso-datos', ['texto' => 'Usamos tu nombre y tu correo solo para responderte.']) ?>
            <p class="aviso-datos">¿Preferís no dar tu nombre? <a href="/sugerencias" class="aviso-datos__enlace">Sugerencias anónimas</a></p>
          </div>
          <button type="submit" class="bt bt--amarillo">Enviar</button>
        </div>
      </form>

      <div class="co-listo" data-listo hidden tabindex="-1">
        <span class="d co-listo__ok" aria-hidden="true">✓</span>
        <h2 class="d titulo-seccion">¡Listo! Recibimos tu mensaje.</h2>
        <p class="co-listo__texto">Te respondemos a <strong data-listo-correo></strong> lo antes posible.<?php if ($tel): ?> Si es urgente, llamá al <?= e($tel) ?>.<?php endif ?></p>
        <div class="co-listo__acciones">
          <a href="/" class="bt bt--navy">Volver al inicio</a>
          <button type="button" class="link" data-otra>Escribir otra consulta</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CÓMO LLEGAR -->
<section class="seccion seccion--celeste" id="mapa">
  <div class="contenedor">
    <div class="cabecera-col">
      <h2 class="d titulo-seccion">Cómo llegar</h2>
      <?php if ($dir): ?><p class="bajada-grande co-dir"><?= e($dir) ?>.</p><?php endif ?>
    </div>
    <?php if ($mapa): ?>
    <iframe class="co-mapa" src="<?= e($mapa) ?>" title="Mapa: cómo llegar a la escuela" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    <?php else: ?>
    <div class="co-mapa falta-foto">[Mapa]</div>
    <?php endif ?>
    <?php if ($llegar): ?>
    <ul class="co-llegar">
      <?php foreach ($llegar as $l): ?>
      <li><span class="etiqueta"><?= e($l['etiqueta'] ?? '') ?></span><strong class="d"><?= e($l['titulo'] ?? '') ?></strong><?php if (!empty($l['texto'])): ?><p><?= e($l['texto']) ?></p><?php endif ?></li>
      <?php endforeach ?>
    </ul>
    <?php endif ?>
  </div>
</section>
