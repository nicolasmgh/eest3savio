<?php
/**
 * Panel · Configuración (AdminConfiguracion): contacto, dirección, redes y video de la Home.
 * @var array<string,?string> $valores  tabla config
 */
$layout = 'panel';
$panel = 'Configuración';
$titulo = 'Configuración';
$css = ['css/panel-config.css'];
$js = ['js/panel-config.js'];
$v = static fn (string $k): string => (string) ($valores[$k] ?? '');
$campo = static function (string $clave, string $etiqueta, string $placeholder, string $ayuda = '', string $tipo = 'text') use ($v): string {
    $id = 'c_' . $clave;
    return '<div class="campo" data-campo="' . $clave . '"><label class="lb" for="' . $id . '">' . e($etiqueta) . '</label>'
        . '<input id="' . $id . '" type="' . $tipo . '" class="in" name="' . $clave . '" value="' . e($v($clave)) . '" placeholder="' . e($placeholder) . '">'
        . ($ayuda ? '<p class="pc-ayuda">' . e($ayuda) . '</p>' : '') . '</div>';
};
$redes = implode(' · ', array_keys(array_filter(['Instagram' => $v('instagram_url'), 'Facebook' => $v('facebook_url'), 'YouTube' => $v('youtube_url')])));
$video = $v('home_video_url');
$poster = $v('home_video_poster') ?: asset('video/home.jpg');
?>
<div class="pn-cabecera"><h1 class="d pn-titulo">Configuración</h1></div>

<form class="pc-conf" method="post" action="/admin/configuracion" enctype="multipart/form-data" data-panel data-ok="Configuración guardada." data-configuracion>
  <div class="pc-conf__secciones">
    <section class="pc-sec">
      <div class="pc-sec__cab"><h2 class="d">Contacto</h2><span>Pie de página, Contacto y trámites</span></div>
      <div class="pc-dos">
        <?= $campo('contacto_telefono', 'Teléfono', '(0348) 000-0000') ?>
        <?= $campo('contacto_email', 'Correo', 'correo@escuela.edu.ar', 'Acá llegan los avisos de mensajes nuevos.', 'email') ?>
      </div>
      <?= $campo('horario_atencion', 'Horario de atención', 'Lunes a viernes, de 8 a 12') ?>
    </section>
    <section class="pc-sec">
      <div class="pc-sec__cab"><h2 class="d">Dónde queda</h2><span>Pie de página y Contacto</span></div>
      <?= $campo('direccion', 'Dirección', 'Calle y número, localidad') ?>
      <?= $campo('mapa_url', 'Enlace de Google Maps', 'https://maps.google.com/…', 'Es el de “Cómo llegar”. Si lo dejás vacío, se busca la dirección.', 'url') ?>
    </section>
    <section class="pc-sec">
      <div class="pc-sec__cab"><h2 class="d">Redes</h2><span>La que dejes vacía no aparece</span></div>
      <?= $campo('instagram_url', 'Instagram', 'https://…', '', 'url') ?>
      <?= $campo('facebook_url', 'Facebook', 'https://…', '', 'url') ?>
      <?= $campo('youtube_url', 'YouTube', 'https://…', '', 'url') ?>
    </section>
    <section class="pc-sec">
      <div class="pc-sec__cab"><h2 class="d">Video de la Home</h2><span>Arriba de todo, sin sonido</span></div>
      <div class="pc-dos">
        <div class="campo" data-campo="home_video_url">
          <span class="lb">Video</span>
          <div class="pc-medio">
            <div class="pc-medio__vista pc-medio__vista--video"><?php if ($video): ?><video src="<?= e($video) ?>" muted playsinline preload="metadata"></video><?php else: ?>Sin video<?php endif ?></div>
            <div class="pc-medio__acciones">
              <label class="pn-accion pn-archivo-boton">Cambiar video<input type="file" name="home_video_url" accept="video/mp4,video/webm" data-medio="video"></label>
              <span class="pc-ayuda">MP4, horizontal.</span>
            </div>
          </div>
        </div>
        <div class="campo" data-campo="home_video_poster">
          <span class="lb">Foto mientras carga</span>
          <div class="pc-medio">
            <div class="pc-medio__vista"><img src="<?= e($poster) ?>" alt=""></div>
            <div class="pc-medio__acciones">
              <label class="pn-accion pn-archivo-boton">Cambiar foto<input type="file" name="home_video_poster" accept="image/jpeg,image/png,image/webp" data-medio="imagen"></label>
              <span class="pc-ayuda">También se ve si el video no anda.</span>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <aside class="pc-conf__lado">
    <div class="pc-conf__guardar">
      <button type="submit" class="bt bt--amarillo">Guardar</button>
      <p class="pc-ayuda">Cambia en todo el sitio a la vez.</p>
    </div>
    <section class="pc-pie" aria-label="Así se ve en el pie de página" data-pie>
      <span class="pn-k">Así se ve en el sitio</span>
      <span class="d" data-pie-tel><?= e($v('contacto_telefono') ?: '[Teléfono]') ?></span>
      <span><span data-pie-mail><?= e($v('contacto_email') ?: '[Correo]') ?></span><br><span data-pie-hor><?= e($v('horario_atencion') ?: '[Horario]') ?></span></span>
      <span class="pc-pie__lugar"><strong data-pie-dir><?= e($v('direccion') ?: '[Dirección]') ?></strong><br><span class="pn-k pc-pie__llegar">Cómo llegar ↗</span></span>
      <span class="pc-pie__redes" data-pie-redes<?= $redes ? '' : ' hidden' ?>><?= e($redes) ?></span>
    </section>
  </aside>
</form>
