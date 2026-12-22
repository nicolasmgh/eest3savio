<?php
/** Footer C (contacto primero). @var array $config  @var bool $cierre  con la franja "¿Dudas?" */
$direccion = $config['direccion'] ?? null;
$telefono  = $config['contacto_telefono'] ?? null;
$correo    = $config['contacto_email'] ?? null;
$horario   = $config['horario_atencion'] ?? null;
$mapaUrl   = $config['mapa_url'] ?? null;   // URL de "Cómo llegar" (Google Maps)
$redes = array_filter([
    'Instagram' => $config['instagram_url'] ?? null,
    'Facebook'  => $config['facebook_url'] ?? null,
    'YouTube'   => $config['youtube_url'] ?? null,
]);
if (!$mapaUrl && $direccion) {
    $mapaUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('EEST N° 3 ' . $direccion);
}
?>
<footer class="footer">
  <?php if ($cierre ?? true): ?>
  <div class="footer__cta">
    <div class="contenedor">
      <h2 class="d titulo-seccion">¿Dudas? Acercate<br>o escribinos.</h2>
      <div class="footer__cta-botones">
        <a class="btn btn--navy" href="/contacto">Contacto</a>
        <a class="btn btn--borde-grande" href="/faq">Preguntas frecuentes</a>
      </div>
    </div>
  </div>
  <?php endif ?>
  <div class="footer__cuerpo">
    <div class="contenedor footer__grilla">
      <div class="footer__col footer__ubicacion">
        <div class="footer__mapa" role="img" aria-label="Mapa con la ubicación de la escuela">
          <span class="footer__pin"></span>
        </div>
        <span><strong><?= e($direccion ?? 'Maquinista Savio, Escobar') ?></strong></span>
        <?php if ($mapaUrl): ?>
        <a class="k footer__como-llegar" href="<?= e($mapaUrl) ?>" target="_blank" rel="noopener">Cómo llegar ↗</a>
        <?php endif ?>
      </div>
      <div class="footer__col">
        <strong>Secretaría</strong>
        <?php if ($telefono): ?>
        <a class="d footer__tel" href="tel:<?= e(preg_replace('/[^\d+]/', '', $telefono)) ?>"><?= e($telefono) ?></a>
        <?php endif ?>
        <?php if ($correo): ?>
        <a href="mailto:<?= e($correo) ?>"><?= e($correo) ?></a>
        <?php endif ?>
        <?php if ($horario): ?>
        <span><?= e($horario) ?></span>
        <?php endif ?>
      </div>
      <div class="footer__col">
        <strong>Alumnos</strong>
        <a href="/tramites?etiqueta=Mesas">Mesas y previas</a>
        <a href="/alumnos#horario">Horarios y contraturnos</a>
        <a href="/campus/ingresar">Ingresar al campus</a>
      </div>
      <div class="footer__col">
        <strong>Familias</strong>
        <a href="/inscripciones">Inscripciones</a>
        <a href="/tramites?etiqueta=Salidas&amp;publico=familias">Autorizaciones</a>
        <a href="/formularios">Formularios</a>
        <a href="/familias#cooperadora">Cooperadora</a>
      </div>
    </div>
    <div class="contenedor footer__base">
      <div class="footer__legal">
        <span class="footer__firma">
          <img src="<?= e(asset('img/escudo.png')) ?>" alt="" width="36" height="36">
          <span class="d">EEST Nº 3</span>
          <span>Eva Perón · © <?= date('Y') ?></span>
        </span>
        <span class="footer__links-legales">
          <a href="/institucional">Institucional</a>
          <a href="/sugerencias">Sugerencias y errores</a>
          <a href="/privacidad">Privacidad</a>
          <?php foreach ($redes as $red => $url): ?>
          <a href="<?= e($url) ?>" target="_blank" rel="noopener"><?= e($red) ?></a>
          <?php endforeach ?>
        </span>
      </div>
    </div>
  </div>
</footer>
