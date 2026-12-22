<?php
/**
 * Preguntas frecuentes (/faq): agrupadas por categoría, con buscador.
 * @var array<string, list<array{pregunta:string, respuesta:string}>> $grupos  categoría => preguntas
 * @var array<string, string> $temas  clave => nombre, en orden
 */
$titulo = 'Preguntas frecuentes';
$css = ['css/paginas.css', 'css/faq.css'];
$js = ['js/faq.js'];
$cierre = false;

// Orden y nombre de cada tema (tabla faq_tema, se edita en el panel); si la base no la tiene, los de siempre.
$nombres = ($temas ?? []) ?: [
    'inscripciones' => 'Inscripciones', 'cursada' => 'Cursada', 'tramites' => 'Trámites',
    'familias' => 'Familias', 'alumnos' => 'Alumnos', 'especialidades' => 'Especialidades', 'practicas' => 'Prácticas', 'general' => 'Generales',
];
uksort($grupos, static function (string $a, string $b) use ($nombres): int {
    $orden = array_flip(array_keys($nombres));
    return ($orden[$a] ?? 99) <=> ($orden[$b] ?? 99) ?: strcmp($a, $b);
});
$q = trim((string) ($_GET['q'] ?? ''));
?>
<header class="arranque arranque--navy">
  <div class="contenedor fq-arranque">
    <div>
      <p class="miga"><a href="/">Inicio</a> / Preguntas frecuentes</p>
      <h1 class="d titulo-pagina">Preguntas<br>frecuentes</h1>
    </div>
    <form class="fq-buscar" role="search" action="/faq" method="get" data-faq-buscar>
      <label class="visually-hidden" for="fq-q">Buscar pregunta</label>
      <input id="fq-q" type="search" name="q" value="<?= e($q) ?>" placeholder="Buscá tu pregunta" autocomplete="off">
      <button type="submit" class="bt bt--amarillo">Buscar</button>
    </form>
  </div>
</header>

<section class="contenedor fq-cuerpo">
  <div class="fq-grupos">
    <?php foreach ($grupos as $cat => $preguntas): ?>
    <div class="fq-grupo" id="faq-<?= e($cat) ?>" data-faq-grupo>
      <h2 class="etiqueta fq-grupo__titulo"><?= e($nombres[$cat] ?? ucfirst($cat)) ?></h2>
      <?= \App\Core\View::partial('faq', ['preguntas' => $preguntas]) ?>
    </div>
    <?php endforeach ?>
    <p class="bajada fq-nada" data-faq-nada<?= $grupos ? ' hidden' : '' ?>><?= $grupos ? 'No encontramos preguntas con esas palabras. Probá con otras o escribinos.' : 'Todavía no hay preguntas cargadas.' ?></p>
  </div>
  <aside class="fq-lado">
    <h2 class="d fq-lado__titulo">¿No está tu pregunta?</h2>
    <p>Escribinos y te respondemos por correo.</p>
    <a href="/contacto" class="bt bt--navy">Contacto</a>
  </aside>
</section>
