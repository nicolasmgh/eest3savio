<?php
/**
 * Campus · Ingresar (Ingresar): alumnos con legajo y contraseña. Pantalla propia, sin el header del sitio.
 * @var ?string $error
 * @var string $legajo
 * @var string $csrf
 */
$layout = false;
?>
<!doctype html>
<html lang="es-AR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ingresar · Campus EEST Nº 3</title>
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
<body class="ci">
<section class="ci__lado">
  <a href="/" class="ci__volver"><img src="<?= e(asset('img/escudo.png')) ?>" alt="" width="44" height="44">← Volver al sitio</a>
  <div>
    <p class="d ci__titulo">Campus</p>
    <p class="ci__bajada">Tu espacio en la EEST Nº 3. Muy pronto vas a encontrar acá:</p>
    <ul class="ci__pildoras">
      <li class="cm-pildora">horarios</li>
      <li class="cm-pildora">materias</li>
      <li class="cm-pildora">boletín digital</li>
      <li class="cm-pildora">asistencia</li>
    </ul>
  </div>
  <p class="ci__pie">© <?= date('Y') ?> EEST Nº 3 Eva Perón · <a href="/privacidad">Privacidad</a></p>
</section>
<main class="ci__main" id="contenido">
  <form class="ci__form" method="post" action="/campus/ingresar">
    <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
    <h1 class="d ci__h">Ingresar</h1>
    <?php if ($error): ?>
    <p class="error" role="alert" id="ci-error"><?= e($error) ?></p>
    <?php endif ?>
    <div class="campo">
      <label for="ci-legajo" class="lb">Legajo</label>
      <input id="ci-legajo" class="in" name="legajo" autocomplete="username" required maxlength="20" value="<?= e($legajo) ?>"<?= $error ? ' aria-describedby="ci-error"' : '' ?><?= $legajo === '' ? ' autofocus' : '' ?>>
    </div>
    <div class="campo ci__campo">
      <label for="ci-pass" class="lb">Contraseña</label>
      <input id="ci-pass" class="in" name="password" type="password" autocomplete="current-password" required<?= $legajo !== '' ? ' autofocus' : '' ?>>
    </div>
    <details class="ci__olvido">
      <summary class="cm-link">Olvidé mi contraseña</summary>
      <p>Pedí en secretaría o preceptoría que te la restablezcan: vuelve a ser tu DNI y la cambiás al entrar.</p>
    </details>
    <button type="submit" class="bt bt--amarillo ci__boton">Ingresar</button>
    <p class="ci__nota">Tu contraseña inicial es tu DNI: la cambiás la primera vez que entrás. ¿La olvidaste? Pedí que te la restablezcan en secretaría.</p>
    <?= \App\Core\View::partial('aviso-datos', ['texto' => 'Tus datos los carga la escuela. Los ven solo vos y la administración.', 'clase' => 'aviso-datos--linea']) ?>
  </form>
</main>
</body>
</html>
