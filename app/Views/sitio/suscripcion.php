<?php
/**
 * Suscripción por correo (diseño "Suscripcion"): la página que abre el enlace del mail.
 * @var string $caso  confirmada | baja | bajaLista | vencido
 * @var ?string $email
 * @var ?string $token  (caso baja: para el formulario)
 * @var ?string $csrf
 * @var bool $soloEventos  la suscripción es solo de eventos (Expotécnica, mesas)
 */
$titulo = ['confirmada' => 'Suscripción confirmada', 'baja' => 'Darte de baja', 'bajaLista' => 'Te diste de baja', 'vencido' => 'Este enlace ya no sirve'][$caso];
$css = ['css/paginas.css', 'css/suscripcion.css'];
$cierre = false;
$correo = static fn (?string $e): string => '<strong>' . e($e ?? '') . '</strong>';
?>
<section class="arranque arranque--navy oscuro su">
  <div class="contenedor">
    <p class="miga"><a href="/">Inicio</a> / <a href="/noticias">Novedades</a> / Suscripción por correo</p>
    <div class="su__grilla">
      <?php if ($caso === 'confirmada'): ?>
      <h1 class="d titulo-pagina">Listo, te vamos a&nbsp;escribir</h1>
      <div>
        <p class="su__texto">Tu suscripción quedó confirmada. Te llega un correo cada vez que la escuela publica <?= $soloEventos ? 'un evento' : 'una noticia o un evento' ?>.</p>
        <a href="/noticias" class="bt bt--amarillo">Ir a Novedades</a>
      </div>
      <?php elseif ($caso === 'baja'): ?>
      <h1 class="d titulo-pagina">¿Dejamos de escribirte?</h1>
      <div>
        <p class="su__texto">Si confirmás, sacamos <?= $correo($email) ?> de la lista y no te llegan más novedades de la escuela.</p>
        <form class="su__acciones" method="post" action="/suscripcion/baja/<?= e($token) ?>">
          <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
          <button type="submit" class="bt bt--amarillo">Darme de baja</button>
          <a href="/noticias" class="link su__link">Mejor no</a>
        </form>
      </div>
      <?php elseif ($caso === 'bajaLista'): ?>
      <h1 class="d titulo-pagina">Listo, no te escribimos más</h1>
      <div>
        <p class="su__texto">Sacamos <?= $correo($email) ?> de la lista. Si cambiás de idea, te podés volver a suscribir desde Novedades.</p>
        <a href="/noticias#suscribirse" class="bt bt--amarillo">Ir a Novedades</a>
      </div>
      <?php else: ?>
      <h1 class="d titulo-pagina">Este enlace ya&nbsp;no&nbsp;sirve</h1>
      <div>
        <p class="su__texto">Puede que esté incompleto o que ya te hayas dado de baja. Para recibir las novedades, suscribite de nuevo.</p>
        <a href="/noticias#suscribirse" class="bt bt--amarillo">Ir a Novedades</a>
      </div>
      <?php endif ?>
    </div>
  </div>
</section>
