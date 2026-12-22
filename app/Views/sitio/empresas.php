<?php
/**
 * Empresas e instituciones (/empresas): cuatro vías, ideas por especialidad, plazos, quién se ocupa de qué
 * y la carta con huecos para completar (POST /empresas, se guarda como mensaje de contacto).
 * @var array $zonas  ideas[{especialidad,texto}], plazos_nota, seguro, recibe, plazo
 * @var list<array> $especialidades
 * @var array $config  contacto_telefono, horario_atencion
 * @var string $csrf
 */
use App\Controllers\FormularioController;

$titulo = 'Empresas e instituciones';
$css = ['css/paginas.css', 'css/empresas.css'];
$js = ['js/empresas.js'];
$cierre = false;

$ideas = zona($zonas, 'ideas', []) ?: [];
$recibe = zona($zonas, 'recibe', 'secretaría');
$plazo = zona($zonas, 'plazo', 'unos días');
$telefono = $config['contacto_telefono'] ?? '';
$horario = $config['horario_atencion'] ?? '';
$motivos = FormularioController::EMPRESA_MOTIVOS;
$detalle = ['visita' => 'día o época del año', 'practica' => 'qué tareas', 'charla' => 'tema', 'dona' => 'qué es y en qué estado está'];

$vias = [
    ['practica', 'Recibí practicantes', 'Estudiantes de 7º hacen sus prácticas con vos.'],
    ['charla', 'Vení a contar qué hacés', 'Una charla o una demostración en nuestros talleres.'],
    ['dona', 'Doná materiales o equipos', 'Lo que ya no usás puede servir para aprender.'],
];
?>
<header class="arranque">
  <div class="contenedor">
    <p class="miga"><a href="/">Inicio</a> / <a href="/institucional">Institucional</a> / Empresas e instituciones</p>
    <div class="em-cabeza">
      <h1 class="d titulo-pagina">Acercate<br>a la escuela</h1>
      <p class="bajada">Para empresas, talleres e instituciones que quieran hacer algo con nuestros estudiantes. Elegí por dónde empezar.</p>
    </div>
    <div class="em-vias">
      <a href="#carta" class="em-via em-via--grande" data-motivo="visita">
        <h2 class="d titulo-seccion">Llevanos<br>de visita</h2>
        <p class="bajada-grande">Un curso va a conocer tu planta, tu obra o tu oficina y ve cómo se trabaja de verdad.</p>
        <span class="em-flecha" aria-hidden="true">↘</span>
      </a>
      <div class="em-vias__chicas">
        <?php foreach ($vias as [$m, $t, $p]): ?>
        <a href="#carta" class="em-via" data-motivo="<?= $m ?>"><h3 class="d titulo-tarjeta"><?= $t ?></h3><span class="em-flecha" aria-hidden="true">↘</span><p><?= $p ?></p></a>
        <?php endforeach ?>
      </div>
    </div>
  </div>
</header>

<?php if ($ideas): ?>
<section class="seccion seccion--celeste">
  <div class="contenedor columnas">
    <div>
      <h2 class="d titulo-seccion">Qué nos<br>sirve ver</h2>
      <p class="bajada em-bajada">Son ideas por especialidad. Si lo tuyo no está en la lista, escribinos igual.</p>
    </div>
    <div class="em-ideas">
      <?php foreach ($ideas as $i): ?>
      <div><h3 class="d titulo-tarjeta"><?= e($i['especialidad'] ?? '') ?></h3><p><?= e($i['texto'] ?? '') ?></p></div>
      <?php endforeach ?>
    </div>
  </div>
</section>
<?php endif ?>

<section class="seccion seccion--celeste-2">
  <div class="contenedor">
    <div class="em-cabeza em-cabeza--seccion">
      <h2 class="d titulo-seccion">Cuanto más lejos,<br>antes avisamos</h2>
      <p class="bajada">Para sacar un curso de la escuela hay que presentar la salida con anticipación. Tenelo en cuenta al proponer la fecha.</p>
    </div>
    <div class="em-ruta">
      <div style="--c: var(--sobre-oscuro-2)"><h3 class="d titulo-bloque">El mismo día</h3><p>Si estás en el barrio.</p></div>
      <div style="--c: var(--azul)"><h3 class="d titulo-bloque">5 días antes</h3><p>En Escobar o en otro distrito de la provincia, volviendo en el día.</p></div>
      <div style="--c: var(--navy)"><h3 class="d titulo-bloque">20 días antes</h3><p>En la Ciudad de Buenos Aires o en otra provincia.</p></div>
    </div>
    <?php if ($nota = zona($zonas, 'plazos_nota', '')): ?><p class="em-nota"><?= e($nota) ?></p><?php endif ?>
  </div>
</section>

<section class="seccion seccion--navy oscuro">
  <div class="contenedor columnas">
    <div>
      <h2 class="d titulo-seccion">Quién se ocupa de qué</h2>
      <p class="bajada em-bajada">En una visita, los papeles corren por nuestra cuenta.</p>
    </div>
    <div class="em-pone">
      <div><h3 class="d titulo-bloque">Tu empresa</h3><ul><li>Propone día, horario y cuántos pueden entrar.</li><li>Pone a alguien que reciba al grupo y lo acompañe.</li><li>Avisa qué hace falta para entrar: calzado, casco, documento.</li></ul></div>
      <div><h3 class="d titulo-bloque">La escuela</h3><ul><li>Pide la autorización a las familias.</li><li>Manda docentes con el curso todo el tiempo.</li><li><?= e(zona($zonas, 'seguro', 'Presenta la salida y el seguro.')) ?></li></ul></div>
    </div>
  </div>
</section>

<section id="carta" class="seccion em-carta">
  <div class="contenedor columnas">
    <div>
      <h2 class="d titulo-seccion">Escribinos</h2>
      <p class="bajada em-bajada">Completá la carta y la recibe <?= e($recibe) ?>. Te contestamos en <?= e($plazo) ?>.</p>
      <?php if ($telefono): ?><p class="bajada em-bajada">¿Preferís hablar? Llamá al <?= e($telefono) ?><?= $horario ? ', ' . e(en_oracion($horario)) : '' ?>.</p><?php endif ?>
    </div>
    <div class="em-hoja">
      <div class="em-listo" role="status" tabindex="-1" data-listo hidden>
        <h3 class="d titulo-bloque">Listo, nos llegó tu carta</h3>
        <p class="bajada">Te contestamos por correo en <?= e($plazo) ?>.</p>
        <button type="button" class="bt bt--borde" data-otra>Escribir otra</button>
      </div>
      <form action="/empresas" method="post" novalidate data-carta
            data-motivos="<?= e(json_encode(array_combine(array_keys($motivos), array_map(fn ($m, $k) => [$m[1], $m[2], $detalle[$k]], $motivos, array_keys($motivos))), JSON_UNESCAPED_UNICODE)) ?>">
        <input type="hidden" name="_csrf" value="<?= e($csrf) ?>">
        <div class="fi-trampa" aria-hidden="true"><label for="em-web">No completar</label><input id="em-web" name="sitio_web" tabindex="-1" autocomplete="off"></div>
        <p class="em-fr">Hola, somos <input name="empresa" aria-label="Nombre de la empresa o institución" placeholder="empresa o institución" required maxlength="120" style="width: 340px"> de <input name="localidad" aria-label="Localidad" placeholder="localidad" required maxlength="80" style="width: 450px"> y nos dedicamos a <input name="rubro" aria-label="A qué se dedican" placeholder="qué hacen" required maxlength="150" style="width: 270px">.</p>
        <p class="em-fr">Queremos <select name="motivo" aria-label="Qué quieren hacer" style="width: 370px">
          <?php foreach ($motivos as $k => $m): ?><option value="<?= $k ?>"><?= e($m[0]) ?></option><?php endforeach ?>
        </select> <span data-nexo><?= e($motivos['visita'][1]) ?></span> <select name="especialidad" aria-label="Especialidad" style="width: 250px">
          <option>cualquier especialidad</option>
          <?php foreach ($especialidades as $esp): ?><option><?= e($esp['nombre']) ?></option><?php endforeach ?>
          <option>Ciclo Básico</option>
        </select>. <span data-antes><?= e($motivos['visita'][2]) ?></span> <input name="detalle" aria-label="<?= e($detalle['visita']) ?>" placeholder="<?= e($detalle['visita']) ?>" maxlength="300" style="width: 300px">.</p>
        <p class="em-fr">Pueden escribirle a <input name="nombre" aria-label="Nombre y apellido" placeholder="nombre y apellido" autocomplete="name" required maxlength="120" style="width: 270px"> a <input name="email" type="email" aria-label="Correo electrónico" placeholder="correo electrónico" autocomplete="email" required maxlength="150" style="width: 460px"> o llamar al <input name="telefono" type="tel" aria-label="Teléfono (opcional)" placeholder="teléfono (opcional)" autocomplete="tel" maxlength="40" style="width: 340px">.</p>
        <p class="em-error" data-error hidden></p>
        <div class="em-enviar"><button type="submit" class="bt bt--navy">Enviar la carta</button><?= \App\Core\View::partial('aviso-datos', ['texto' => 'Usamos estos datos solo para contestarles.']) ?></div>
      </form>
    </div>
  </div>
</section>
