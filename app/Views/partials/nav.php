<?php
/**
 * Barra principal con mega menús (escritorio).
 * @var bool  $sobre  transparente sobre un hero oscuro; al scrollear pasa a blanca y fija
 * @var array $menu   App\Support\Menu::principal()
 */
$slug = fn (string $t) => strtolower(preg_replace('/[^a-z]/i', '', $t));
?>
<div class="nav-wrap<?= $sobre ? ' nav-wrap--sobre' : '' ?>" data-nav>
  <nav class="nav" aria-label="Principal">
    <a class="nav__marca" href="/">
      <img src="<?= e(asset('img/escudo.png')) ?>" alt="Escudo EEST Nº 3 Eva Perón" width="46" height="46">
      <span class="d">EEST Nº 3</span>
    </a>
    <ul class="nav__links">
      <?php foreach ($menu as $item): $id = 'mega-' . $slug($item['texto']); ?>
      <li class="nav__item" data-mega-item>
        <a class="nav__link" href="<?= e($item['url']) ?>"<?php if (!empty($item['columnas'])): ?> aria-controls="<?= e($id) ?>" aria-expanded="false"<?php endif ?>><?= e($item['texto']) ?><?= !empty($item['columnas']) ? ' ›' : '' ?></a>
        <?php if (!empty($item['columnas'])): ?>
        <div class="mega" id="<?= e($id) ?>" data-mega>
          <div class="contenedor mega__grilla">
            <?php foreach ($item['columnas'] as $col): ?>
            <div class="mega__col mega__col--<?= e($col['estilo']) ?>">
              <p class="mega__titulo"><?= e($col['titulo']) ?></p>
              <?php foreach ($col['links'] as $i => [$texto, $url]): ?>
                <?php if ($col['estilo'] === 'lista'): ?>
                <a class="d mega__lista" href="<?= e($url) ?>"><?= e($texto) ?><span aria-hidden="true">↘</span></a>
                <?php elseif ($col['estilo'] === 'grande' && $i === 0): ?>
                <a class="d mega__principal" href="<?= e($url) ?>"><?= e($texto) ?></a>
                <?php else: ?>
                <a class="mega__link" href="<?= e($url) ?>"><?= e($texto) ?></a>
                <?php endif ?>
              <?php endforeach ?>
            </div>
            <?php endforeach ?>
            <?php if (!empty($item['tarjeta'])): $t = $item['tarjeta']; ?>
            <a class="card mega__tarjeta<?= empty($t['img']) ? ' mega__tarjeta--sin-img' : '' ?>" href="<?= e($t['url']) ?>">
              <?php if (!empty($t['img'])): ?>
              <img src="<?= e(asset($t['img'])) ?>" alt="" loading="lazy">
              <?php endif ?>
              <span class="mega__tarjeta-cuerpo">
                <span class="eyebrow"><?= e($t['eyebrow']) ?></span>
                <strong class="d"><?= e($t['titulo']) ?></strong>
                <span class="ar" aria-hidden="true">↘</span>
              </span>
            </a>
            <?php endif ?>
          </div>
        </div>
        <?php endif ?>
      </li>
      <?php endforeach ?>
    </ul>
    <div class="nav__acciones">
      <a class="nav__contacto" href="/contacto">Contacto</a>
      <a class="nav__buscar" href="/buscar" aria-label="Buscar"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg></a>
      <?php
      // Con sesión iniciada, el mismo botón lleva al Campus (con el nombre) o al panel.
      $quien = \App\Core\Auth::alumno();
      $admin = $quien ? null : \App\Core\Auth::admin();
      [$url, $texto, $aria] = match (true) {
          $quien !== null => ['/campus', $quien['nombre'], 'Ir a mi campus'],
          $admin !== null => ['/admin', 'Panel', 'Ir al panel de gestión'],
          default         => ['/campus/ingresar', 'Ingresar', 'Ingresar al campus'],
      };
      ?>
      <a class="btn nav__ingresar<?= $quien || $admin ? ' nav__ingresar--sesion' : '' ?>" href="<?= e($url) ?>" aria-label="<?= e($aria) ?>"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg><b><?= e($texto) ?></b></a>
      <a class="btn btn--amarillo nav__inscripciones" href="/inscripciones">Inscripciones</a>
    </div>
  </nav>
</div>
