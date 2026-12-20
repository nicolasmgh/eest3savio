<?php
/**
 * Campus · Cambiar contraseña (CambiarPass «De a una»). En el primer ingreso es obligatoria y no pide la actual;
 * desde el Perfil pide la actual y se puede volver.
 * @var string $nombre
 * @var bool $obligatorio
 * @var ?string $error
 * @var int $min
 * @var string $csrf
 */
$layout = false;
?>
<!doctype html>
<html lang="es-AR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Tu contraseña · Campus EEST Nº 3</title>
<link rel="icon" href="<?= e(asset('img/escudo.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Chivo:wght@100..900&family=Asap:wght@400..700&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/paginas.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/formulario.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/campus.css')) ?>">
</head>
<body class="cp">
<header class="cp-h">
  <div class="contenedor cp-h__fila">
    <<?= $obligatorio ? 'span' : 'a href="/campus"' ?> class="cp-h__marca"><img src="<?= e(asset('img/escudo.png')) ?>" alt="Escudo EEST Nº 3" width="38" height="38"><span class="d">Campus</span></<?= $obligatorio ? 'span' : 'a' ?>>
    <?php if ($obligatorio): ?>
    <span class="cc-paso">Primer ingreso · <b>último paso: tu contraseña</b></span>
    <?php else: ?>
    <span class="cp-h__acciones"><a href="/" class="cp-h__link">Ir al sitio de la escuela</a><a href="/campus" class="cp-h__link">← Volver a mi perfil</a></span>
    <?php endif ?>
  </div>
</header>
<?php if ($obligatorio): ?><div class="cc-barra" aria-hidden="true"><span></span></div><?php endif ?>
<main class="cc" id="contenido">
  <span class="pn-k cc-hola">Hola, <?= e($nombre) ?></span>
  <h1 class="d cc-titulo"><?= $obligatorio ? 'Elegí una contraseña nueva' : 'Cambiá tu contraseña' ?></h1>
  <p class="cc-bajada"><?= $obligatorio ? 'Hasta ahora entraste con tu DNI. Desde hoy, solo vos vas a saber tu contraseña.' : 'Primero confirmá la que usás ahora.' ?></p>
  <?php if ($error): ?><p class="error" role="alert" id="cc-error"><?= e($error) ?></p><?php endif ?>
  <form method="post" action="/campus/cambiar-clave" data-cambiar-clave>
    <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
    <?php if (!$obligatorio): ?>
    <div class="campo cc-campo">
      <label class="lb" for="cc-actual">Contraseña actual</label>
      <input id="cc-actual" class="in" name="actual" type="password" autocomplete="current-password" required autofocus>
    </div>
    <?php endif ?>
    <div class="campo">
      <label class="lb" for="cc-nueva">Contraseña nueva</label>
      <div class="cc-pass">
        <input id="cc-nueva" class="in" name="nueva" type="password" autocomplete="new-password" required minlength="<?= (int) $min ?>" aria-describedby="cc-reglas<?= $error ? ' cc-error' : '' ?>"<?= $obligatorio ? ' autofocus' : '' ?>>
        <button type="button" class="bt bt--borde" data-ver-pass aria-controls="cc-nueva" aria-pressed="false">Ver</button>
      </div>
    </div>
    <ul class="cc-reglas" id="cc-reglas" aria-live="polite">
      <li data-regla="largo"><span class="cc-reglas__marca" aria-hidden="true"></span><?= (int) $min ?> caracteres o más</li>
      <li data-regla="mezcla"><span class="cc-reglas__marca" aria-hidden="true"></span>Una letra y un número</li>
      <li data-regla="dni"><span class="cc-reglas__marca" aria-hidden="true"></span>Distinta de tu DNI</li>
    </ul>
    <div class="campo">
      <label class="lb" for="cc-repetir">Repetila</label>
      <input id="cc-repetir" class="in" name="confirmacion" type="password" autocomplete="new-password" required>
    </div>
    <div class="cc-pie">
      <p>No la compartas: la escuela nunca te la va a pedir.</p>
      <button type="submit" class="bt bt--navy"><?= $obligatorio ? 'Guardar y entrar' : 'Guardar' ?></button>
    </div>
  </form>
</main>
<script src="<?= e(asset('js/campus.js')) ?>" defer></script>
</body>
</html>
