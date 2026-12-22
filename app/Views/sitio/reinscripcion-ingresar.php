<?php
/**
 * Reinscripción sin sesión (/reinscripcion): entrar con el legajo del Campus. El form va a
 * POST /campus/ingresar con volver=/reinscripcion (si es la primera vez, pasa por cambiar la clave).
 * @var ?array $periodo  @var ?string $error  @var string $legajo  @var string $volver  @var string $csrf
 */
$titulo = 'Reinscripción';
$css = ['css/paginas.css', 'css/formulario.css', 'css/inscripcion.css', 'css/reinscripcion.css'];
$cierre = false;
$ciclo = (int) ($periodo['ciclo_lectivo'] ?? (date('Y') + 1));
?>
<div class="fi-barra">
  <div class="contenedor">
    <div class="fi-barra__fila">
      <p class="fi-barra__miga"><a href="/">Inicio</a> / <a href="/inscripciones#camino-reinscripcion">Inscripciones</a> / Reinscripción</p>
      <?php if ($periodo): ?><p class="fi-barra__nota">Reinscripción <?= $ciclo ?>: hasta el <?= e(fecha($periodo['cierre'], 'd/m')) ?>.</p><?php endif ?>
    </div>
  </div>
</div>

<div class="contenedor fi-cuerpo">
  <div class="fi-principal">
    <section class="fi-paso">
      <h1 class="d titulo-pregunta fi-pregunta">Entrá con tu legajo</h1>
      <p class="fi-sub">Es el mismo usuario del Campus. Con eso te mostramos lo que la escuela ya sabe de vos.</p>
      <?php if ($periodo && !$periodo['abierto']): ?>
      <p class="re-pend re-pend--aviso"><?= !$periodo['empezo'] ? 'La reinscripción abre el ' . e(fecha($periodo['apertura'], 'd/m')) . '.' : 'La reinscripción ya cerró. Si no la hiciste, pasá por secretaría.' ?></p>
      <?php endif ?>
      <form method="post" action="/campus/ingresar" class="re-entrar">
        <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
        <input type="hidden" name="volver" value="<?= e($volver) ?>">
        <?php if ($error): ?><p class="error" role="alert" id="re-error"><?= e($error) ?></p><?php endif ?>
        <div class="campo"><label class="lb" for="re-legajo">Legajo</label><input class="in" id="re-legajo" name="legajo" value="<?= e($legajo) ?>" autocomplete="username" required maxlength="20" style="max-width: 260px"<?= $error ? ' aria-describedby="re-error"' : '' ?>></div>
        <div class="campo"><label class="lb" for="re-pass">Contraseña</label><input class="in" id="re-pass" name="password" type="password" autocomplete="current-password" required style="max-width: 420px"><p class="hint">Si nunca entraste, es tu DNI sin puntos. Te vamos a pedir que la cambies.</p></div>
        <div class="re-entrar__acciones"><button type="submit" class="bt bt--amarillo">Entrar y seguir</button><a href="/contacto" class="link-en-texto">No me acuerdo la contraseña</a></div>
      </form>
    </section>
  </div>
  <aside class="fi-ayuda">
    <div class="fi-ayuda__caja">
      <h2 class="d">Tené a mano</h2>
      <p>Tu legajo y tu contraseña del Campus.</p>
      <p>Son unos 2 minutos. Si es la primera vez, unos 5.</p>
    </div>
    <?= \App\Core\View::partial('aviso-datos', ['texto' => 'Los datos los ve solo la administración de la escuela.', 'clase' => 'fi-aviso-datos']) ?>
    <p class="fi-ayuda__nota">¿Preferís hacerla en papel? Vení a <a class="link-en-texto" href="/contacto">secretaría</a>, de [horario].</p>
  </aside>
</div>
