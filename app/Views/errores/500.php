<?php
/**
 * Error 500 "Algo falló de nuestro lado". Se muestra desde el manejador de errores de
 * app/bootstrap.php: no usa la base, el menú, el layout ni los helpers (pueden ser lo que falló).
 * Teléfono, horario y correo van escritos acá. [Completar con los datos de la escuela.]
 * @var ?string $detalle  solo con APP_DEBUG: el error, para quien desarrolla
 */
$h = static fn (string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
$aca = $_SERVER['REQUEST_URI'] ?? '/';
?>
<!doctype html>
<html lang="es-AR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Algo falló · EEST Nº 3 "Eva Perón"</title>
<link rel="icon" href="/img/escudo.png">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Chivo:wght@100..900&family=Asap:wght@400..700&display=swap">
<style>
  :root { --navy: #013062; --amarillo: #F1CF50; --azul: #0C59A1; --texto-2: #3F5170; --borde: #E3E9F1; --linea: #C9D8EA; }
  * { box-sizing: border-box; }
  body { margin: 0; background: #fff; color: var(--navy); font: 400 16px/1.5 Asap, system-ui, sans-serif; }
  a { color: inherit; }
  .w { max-width: 1120px; margin: 0 auto; padding: 0 32px; }
  .d { font-family: Chivo, system-ui, sans-serif; font-weight: 800; letter-spacing: -.03em; }
  .k { display: block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: var(--azul); }
  .cab { border-bottom: 1px solid var(--borde); }
  .cab .w { padding-top: 18px; padding-bottom: 18px; }
  .marca { display: inline-flex; align-items: center; gap: 12px; text-decoration: none; }
  .marca img { width: 50px; height: 50px; object-fit: contain; }
  .marca span { font-size: 22px; line-height: 1; letter-spacing: -.02em; }
  main .w { display: grid; grid-template-columns: minmax(0, 1fr) 400px; gap: 64px; padding-top: 104px; padding-bottom: 104px; }
  h1 { margin: 20px 0 28px; font-size: 88px; line-height: .88; letter-spacing: -.045em; }
  .ld { max-width: 520px; margin: 0 0 40px; font-size: 17px; line-height: 1.6; color: var(--texto-2); }
  .acciones { display: flex; flex-wrap: wrap; align-items: center; gap: 24px; }
  .bt { display: inline-flex; align-items: center; height: 44px; padding: 0 22px; border-radius: 999px; background: var(--amarillo); font: 700 12px/1 Asap, sans-serif; text-transform: uppercase; letter-spacing: .04em; text-decoration: none; }
  .bt:hover { background: #E5BF34; }
  .lk { font-weight: 700; font-size: 14px; color: var(--azul); text-underline-offset: 4px; }
  ul { margin: 0; padding: 0; list-style: none; border-top: 2px solid var(--navy); }
  li { padding: 20px 0; border-bottom: 1px solid var(--linea); }
  li strong { display: block; font-size: 17px; }
  li small { display: block; margin-top: 4px; font-size: 15px; line-height: 1.55; color: var(--texto-2); }
  .mientras { margin-bottom: 14px; }
  pre { max-width: 1120px; margin: 0 auto 48px; padding: 16px 32px; overflow: auto; background: #F3F6FA; font-size: 12px; color: #B3240F; }
  @media (max-width: 900px) { main .w { grid-template-columns: 1fr; gap: 48px; padding-top: 56px; } h1 { font-size: 52px; } }
</style>
</head>
<body>
<header class="cab"><div class="w"><a class="marca" href="/"><img src="/img/escudo.png" alt="Escudo de la escuela"><span class="d">EEST Nº 3</span></a></div></header>
<main>
  <div class="w">
    <div>
      <span class="k">Error 500</span>
      <h1 class="d">Algo falló de nuestro lado.</h1>
      <p class="ld">No es tu conexión ni hiciste nada mal. Esperá unos minutos y probá de nuevo.</p>
      <div class="acciones"><a class="bt" href="<?= $h($aca) ?>">Probar de nuevo</a><a class="lk" href="/">Ir al inicio</a></div>
    </div>
    <div>
      <span class="k mientras">Mientras tanto</span>
      <ul>
        <li><strong>¿Estabas mandando algo?</strong><small>Puede que no haya llegado. Cuando la página vuelva, mandalo otra vez.</small></li>
        <li><strong>¿Es urgente?</strong><small>Llamá a la escuela al [Teléfono], de lunes a viernes de [horario].</small></li>
        <li><strong>¿Sigue sin andar?</strong><small>Avisanos a [Correo] y contanos qué página era.</small></li>
      </ul>
    </div>
  </div>
</main>
<?php if (!empty($detalle)): ?>
<pre><?= $h($detalle) ?></pre>
<?php endif ?>
</body>
</html>
