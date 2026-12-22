<?php
/**
 * Ayudanos a mejorar (/sugerencias): errores del sitio y sugerencias, anónimas por defecto.
 * Va sin la franja "¿Dudas?" (es un formulario).
 * @var string $csrf
 * @var string $desde  página desde la que vino (Referer o ?desde=)
 */
$titulo = 'Ayudanos a mejorar';
$css = ['css/paginas.css', 'css/formulario.css', 'css/sugerencias.css'];
$js = ['js/sugerencias.js'];
$cierre = false;
?>
<section class="contenedor su">
  <p class="miga"><a href="/">Inicio</a> / Ayudanos a mejorar</p>
  <div class="columnas">
    <div>
      <h1 class="d titulo-pagina su__titulo">Ayudanos a mejorar</h1>
      <p class="bajada su__bajada">¿Encontraste algo que no funciona o se te ocurre una mejora para el sitio? Contanos. Podés hacerlo sin dejar tus datos.</p>
      <p class="su__nota">Para consultas sobre trámites o inscripciones, usá <a class="link-en-texto" href="/contacto">Contacto</a>.</p>
    </div>

    <div>
      <form class="su-form" method="post" action="/sugerencias" novalidate data-sugerencia>
        <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
        <div class="fi-trampa" aria-hidden="true"><label for="su-web">No completar</label><input id="su-web" name="sitio_web" tabindex="-1" autocomplete="off"></div>
        <p class="error fi-error-general" role="alert" data-error-general hidden></p>

        <fieldset class="campo" data-campo="tipo">
          <legend class="lb">¿Qué querés contarnos?</legend>
          <div class="su-ops">
            <label class="op" for="su-error"><input type="radio" class="op__input" id="su-error" name="tipo" value="error" checked><span class="op__radio" aria-hidden="true"></span><strong>Algo no funciona</strong></label>
            <label class="op" for="su-sug"><input type="radio" class="op__input" id="su-sug" name="tipo" value="sugerencia"><span class="op__radio" aria-hidden="true"></span><strong>Tengo una sugerencia</strong></label>
          </div>
        </fieldset>

        <div class="campo" data-campo="url_origen">
          <label class="lb" for="su-pagina">¿En qué página?</label>
          <input id="su-pagina" class="in" name="url_origen" maxlength="255" value="<?= e($desde) ?>">
        </div>

        <div class="campo" data-campo="texto">
          <label class="lb" for="su-texto">Contanos qué pasó</label>
          <textarea id="su-texto" class="in" name="texto" rows="4" maxlength="5000" required placeholder="Por ejemplo: el botón de descargar no abre el PDF desde el celular."></textarea>
        </div>

        <label class="su-anonima" for="su-anonima">
          <input type="hidden" name="anonima" value="0">
          <input type="checkbox" id="su-anonima" name="anonima" value="1" checked>
          <span><strong>Enviar de forma anónima</strong><br><span>No guardamos tu nombre ni tu correo. Si querés que te respondamos, destildalo.</span></span>
        </label>
        <?= \App\Core\View::partial('aviso-datos', ['texto' => 'No escribas nombres ni datos de otras personas.', 'atributos' => 'data-su-aviso-anonima']) ?>

        <div class="campo" data-campo="email" data-su-email hidden>
          <label class="lb" for="su-email">Tu correo</label>
          <input id="su-email" class="in" type="email" name="email" maxlength="150" autocomplete="email">
          <?= \App\Core\View::partial('aviso-datos', ['texto' => 'Lo usamos solo para responderte.', 'clase' => 'hint']) ?>
        </div>

        <div><button type="submit" class="bt bt--amarillo">Enviar</button></div>
      </form>

      <div class="su-listo" data-listo hidden tabindex="-1">
        <h2 class="d titulo-bloque">¡Gracias!</h2>
        <p class="bajada" data-listo-texto>Lo vamos a revisar.</p>
        <button type="button" class="link" data-otra>Contarnos otra cosa</button>
      </div>
    </div>
  </div>
</section>
