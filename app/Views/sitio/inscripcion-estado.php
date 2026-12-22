<?php
/**
 * ¿Cómo va mi inscripción? (/inscripcion/estado): número de trámite + DNI → POST /inscripcion/consultar.
 * Sirve para inscripciones (I27-, P27-) y reinscripciones (R27-). La respuesta la arma js/inscripcion-estado.js.
 * @var string $codigo  (si viene ?codigo=)  @var string $csrf  @var array $config
 */
$titulo = '¿Cómo va mi inscripción?';
$css = ['css/paginas.css', 'css/formulario.css', 'css/inscripcion.css', 'css/inscripcion-estado.css'];
$js = ['js/inscripcion-estado.js'];
$cierre = false;
$horario = en_oracion($config['horario_atencion'] ?? '[horario]');
?>
<div data-estado-app data-horario="<?= e($horario) ?>">
  <!-- CONSULTAR -->
  <header class="ie-buscar" data-buscar>
    <div class="contenedor">
      <p class="miga"><a href="/">Inicio</a> / <a href="/inscripciones">Inscripciones</a> / Cómo va la mía</p>
      <h1 class="d titulo-pagina ie-titulo">¿Cómo va mi inscripción?</h1>
      <div class="ie-panel">
        <form method="post" action="/inscripcion/consultar" novalidate data-consultar>
          <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
          <p class="ie-bajada">Con el número de trámite y el DNI te decimos en qué está y si te falta algo.</p>
          <div class="ie-campos">
            <div class="campo" data-campo="codigo"><label class="lb" for="ie-codigo">Número de trámite</label><input class="in" id="ie-codigo" name="codigo" value="<?= e($codigo) ?>" placeholder="I27-XXXXXX" maxlength="12" autocomplete="off" autocapitalize="characters" required><p class="hint">Está en el comprobante y en el correo.</p></div>
            <div class="campo" data-campo="dni"><label class="lb" for="ie-dni">DNI del estudiante</label><input class="in" id="ie-dni" name="dni" inputmode="numeric" maxlength="12" autocomplete="off" required><p class="hint">Sin puntos.</p></div>
          </div>
          <p class="ie-mal" role="alert" data-mal hidden></p>
          <button type="submit" class="bt bt--amarillo">Consultar</button>
        </form>
        <div class="ie-lado">
          <h2 class="d">¿Ya sos alumno?</h2>
          <p>Tu reinscripción la ves en el Campus, sin número.</p>
          <a href="/campus" class="bt bt--borde-claro">Entrar al Campus</a>
          <h2 class="d">¿Perdiste el número?</h2>
          <p>Pedilo en <a href="/contacto" class="ie-lado__link">secretaría</a> con el DNI, <?= e($horario) ?>.</p>
        </div>
      </div>
    </div>
  </header>

  <!-- RESPUESTA -->
  <div data-respuesta hidden>
    <header class="arranque arranque--navy ie-resp">
      <div class="contenedor">
        <p class="miga"><a href="/">Inicio</a> / <a href="/inscripciones">Inscripciones</a> / Cómo va la mía</p>
        <div class="ie-resp__grilla">
          <h1 class="d titulo-pagina" tabindex="-1" data-r="h"></h1>
          <div><p class="ie-pildora" data-r="p"></p><p class="ie-resp__d" data-r="d"></p></div>
        </div>
        <ol class="fi-progreso ie-pasos" data-pasos></ol>
      </div>
    </header>
    <section class="seccion">
      <div class="contenedor ie-detalle">
        <div>
          <h2 class="d titulo-seccion" data-r="t"></h2>
          <ul class="ie-lista" data-r="l"></ul>
        </div>
        <div class="ie-ficha">
          <h2 class="d">La inscripción</h2>
          <dl data-ficha></dl>
          <button type="button" class="link" data-otra>Consultar otra</button>
        </div>
      </div>
    </section>
  </div>
</div>
