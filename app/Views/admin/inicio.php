<?php
/**
 * Panel · Inicio (AdminInicio): accesos rápidos, borradores, próximos eventos y últimos cambios.
 * @var array $usuario  nombre, rol
 * @var array $pendientes  conteos (Menu::conteos)
 * @var list<array> $borradores
 * @var list<array> $eventos
 * @var list<array> $ultimos_cambios
 */
$layout = 'panel';
$panel = 'Inicio';
$titulo = 'Inicio';
$css = ['css/panel-inicio.css'];
$esAdmin = $usuario['rol'] === 'admin';

$primerNombre = explode(' ', trim($usuario['nombre']))[0];
$hace = static function (string $fecha): string {
    $dias = (int) (new DateTimeImmutable('today'))->diff(new DateTimeImmutable(substr($fecha, 0, 10)))->days;
    return match (true) {
        $dias === 0 => 'hoy',
        $dias === 1 => 'ayer',
        $dias < 7   => "hace $dias días",
        $dias < 14  => 'hace 1 semana',
        $dias < 31  => 'hace ' . intdiv($dias, 7) . ' semanas',
        default     => 'el ' . fecha($fecha, 'd/m/Y'),
    };
};
$tipos = [
    'noticia' => ['la noticia', '/admin/noticias/'],
    'evento'  => ['el evento', '/admin/eventos/'],
    'tramite' => ['el trámite', '/admin/tramites/'],
    'pagina'  => ['la página', '/admin/paginas/'],
];
$publicos = ['todos' => 'Todos', 'alumnos' => 'Alumnos', 'familias' => 'Familias'];

// Pendientes que piden atención (solo los que hay)
$p = $pendientes;
$avisos = array_filter([
    $esAdmin && $p['inscripciones_nuevas'] ? [$p['inscripciones_nuevas'], $p['inscripciones_nuevas'] > 1 ? 'inscripciones nuevas' : 'inscripción nueva', '/admin/inscripciones?estado=nueva'] : null,
    $esAdmin && $p['sugerencias_nuevas'] ? [$p['sugerencias_nuevas'], $p['sugerencias_nuevas'] > 1 ? 'sugerencias sin leer' : 'sugerencia sin leer', '/admin/sugerencias?estado=nueva'] : null,
    $esAdmin && $p['mensajes_sin_leer'] ? [$p['mensajes_sin_leer'], $p['mensajes_sin_leer'] > 1 ? 'mensajes de contacto sin leer' : 'mensaje de contacto sin leer', '/admin/mensajes?ver=todos'] : null,
    $p['paginas_sin_publicar'] ? [$p['paginas_sin_publicar'], $p['paginas_sin_publicar'] > 1 ? 'páginas con cambios sin publicar' : 'página con cambios sin publicar', '/admin/paginas'] : null,
]);
?>
<div class="pn-cabecera">
  <h1 class="d pn-titulo">Hola, <?= e($primerNombre) ?></h1>
  <a href="/" class="bt bt--chico bt--borde" target="_blank" rel="noopener">Ver sitio ↘</a>
</div>

<div class="in-accesos">
  <a href="/admin/noticias/nueva" class="in-acceso in-acceso--amarillo"><span class="pn-k">Noticias</span><span class="in-acceso__pie"><strong class="d">Publicar una noticia</strong><span class="flecha" aria-hidden="true">↘</span></span></a>
  <a href="/admin/eventos#nuevo" class="in-acceso in-acceso--navy"><span class="pn-k">Agenda</span><span class="in-acceso__pie"><strong class="d">Agregar un evento</strong><span class="flecha" aria-hidden="true">↘</span></span></a>
  <a href="/admin/albumes" class="in-acceso in-acceso--profundo"><span class="pn-k">Galería</span><span class="in-acceso__pie"><strong class="d">Subir fotos</strong><span class="flecha" aria-hidden="true">↘</span></span></a>
</div>

<?php if ($avisos): ?>
<ul class="in-avisos">
  <?php foreach ($avisos as [$n, $que, $href]): ?>
  <li><a href="<?= e($href) ?>"><b><?= (int) $n ?></b> <?= e($que) ?> <span aria-hidden="true">→</span></a></li>
  <?php endforeach ?>
</ul>
<?php endif ?>

<div class="in-dos">
  <section class="pn-caja">
    <div class="pn-caja__cabecera"><h2 class="d pn-caja__titulo">Borradores</h2><a href="/admin/noticias?estado=borrador" class="pn-accion">Ver todos</a></div>
    <?php foreach ($borradores as $b): ?>
    <a href="/admin/noticias/<?= (int) $b['id'] ?>" class="in-fila"><span><strong><?= e($b['titulo']) ?></strong><small>Editado <?= e($hace($b['actualizado_en'])) ?></small></span><span class="pn-accion">Seguir</span></a>
    <?php endforeach ?>
    <?php if (!$borradores): ?><p class="pn-vacio">No hay notas en borrador.</p><?php endif ?>
  </section>
  <section class="pn-caja">
    <div class="pn-caja__cabecera"><h2 class="d pn-caja__titulo">Próximos eventos</h2><a href="/admin/eventos" class="pn-accion">Agenda</a></div>
    <?php foreach ($eventos as $ev): $d = new DateTimeImmutable($ev['inicio']); ?>
    <a href="/admin/eventos/<?= (int) $ev['id'] ?>" class="in-fila in-fila--evento">
      <span class="pn-fecha"><strong><?= $d->format('d') ?></strong><span><?= e(mes_corto((int) $d->format('n'))) ?></span></span>
      <span><strong><?= e($ev['titulo']) ?></strong><small><?= e(implode(' · ', array_filter([$ev['lugar'], $publicos[$ev['publico']] ?? null]))) ?></small></span>
    </a>
    <?php endforeach ?>
    <?php if (!$eventos): ?><p class="pn-vacio">No hay eventos próximos cargados.</p><?php endif ?>
  </section>
</div>

<section class="pn-caja in-actividad">
  <h2 class="d pn-caja__titulo">Última actividad</h2>
  <?php foreach ($ultimos_cambios as $c): [$que, $base] = $tipos[$c['tipo']]; ?>
  <p><a href="<?= e($base . ($c['tipo'] === 'pagina' ? $c['slug'] : $c['id'])) ?>">Se editó <?= e($que) ?> <strong>«<?= e($c['titulo']) ?>»</strong></a> <span class="pn-tenue">· <?= e(fecha($c['actualizado_en'], 'd/m/Y H:i')) ?></span></p>
  <?php endforeach ?>
</section>
