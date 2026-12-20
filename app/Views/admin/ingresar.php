<?php
/**
 * Panel · Ingresar (AdminIngresar): login del equipo de la escuela, con el marco del panel.
 * Formulario común (POST /admin/ingresar): si falla, el backend vuelve acá con el error y el correo.
 * @var ?string $error
 * @var string $email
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
<title>Ingresar · Panel EEST Nº 3</title>
<link rel="icon" href="<?= e(asset('img/escudo.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Chivo:wght@100..900&family=Asap:wght@400..700&display=swap">
<link rel="stylesheet" href="<?= e(asset('css/tokens.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/paginas.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/formulario.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/panel-ingresar.css')) ?>">
</head>
<body class="ai">
<aside class="ai__lado">
  <span class="ai__marca">
    <img src="<?= e(asset('img/escudo.png')) ?>" alt="" width="38" height="38">
    <span class="d">EEST Nº 3<small>Panel de gestión</small></span>
  </span>
  <a href="/" class="ai__volver">← Volver al sitio</a>
</aside>
<main class="ai__main" id="contenido">
  <form class="ai__form" method="post" action="/admin/ingresar" novalidate data-ingresar>
    <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
    <span class="pn-k ai__k">Panel de gestión</span>
    <h1 class="d ai__titulo">Ingresar</h1>
    <p class="ai__bajada">Para el equipo de la escuela que carga noticias, agenda, trámites y páginas.</p>
    <?php if ($error): ?>
    <p class="error ai__error" role="alert" id="ai-error"><?= e($error) ?></p>
    <?php endif ?>
    <div class="campo">
      <label for="ai-email" class="lb">Correo</label>
      <input id="ai-email" class="in" name="email" type="email" autocomplete="username" required maxlength="150" value="<?= e($email) ?>"<?= $error ? ' aria-describedby="ai-error"' : '' ?><?= $email === '' ? ' autofocus' : '' ?>>
    </div>
    <div class="campo ai__campo">
      <label for="ai-pass" class="lb">Contraseña</label>
      <div class="ai__pass">
        <input id="ai-pass" class="in" name="password" type="password" autocomplete="current-password" required<?= $email !== '' ? ' autofocus' : '' ?>>
        <button type="button" class="bt bt--borde" data-ver-pass aria-controls="ai-pass" aria-pressed="false">Ver</button>
      </div>
    </div>
    <div class="ai__pie">
      <details class="ai__olvido">
        <summary class="ai__link">Olvidé mi contraseña</summary>
        <p>Pedile a alguien con permiso de administración que te ponga una nueva desde Usuarios.</p>
      </details>
      <button type="submit" class="bt bt--amarillo">Ingresar</button>
    </div>
  </form>
  <div class="ai__nota"><span>¿Sos alumno o alumna? Tu ingreso es otro.</span><a href="/campus/ingresar" class="ai__link">Ir al Campus</a></div>
  <p class="ai__aclaracion">Las cuentas del panel las crea un administrador. Si necesitás una, pedila en dirección.</p>
</main>
<script src="<?= e(asset('js/panel-ingresar.js')) ?>" defer></script>
</body>
</html>
