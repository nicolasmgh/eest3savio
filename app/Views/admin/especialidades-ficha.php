<?php
/**
 * Panel · Escuela → Editar especialidad (AdminEspecialidad): toda su página en una pantalla.
 * @var ?array $fila  la especialidad (null = nueva)
 * @var array $x  contenido de la página (EscuelaController::extra)
 * @var list<string> $faltan  partes sin completar
 * @var array<int, list<string>> $materias  4..7 => nombres
 * @var list<array{id:int, titulo:string}> $pdfs  diseños curriculares de Formularios
 */
$layout = 'panel';
$panel = 'Escuela';
$e = $fila ?? ['id' => null, 'nombre' => '', 'slug' => '', 'descripcion' => '', 'imagen' => null, 'titulo_otorgado' => '', 'diseno_archivo_id' => null];
$nuevo = $fila === null;
$titulo = $nuevo ? 'Nueva especialidad' : $e['nombre'];
$css = ['css/panel-config.css', 'css/panel-tramites.css', 'css/panel-escuela.css'];
$js = ['js/panel-listas.js', 'js/panel-escuela.js'];
$accion = $nuevo ? '/admin/especialidades/guardar' : '/admin/especialidades/' . (int) $e['id'] . '/guardar';

$hacer = array_pad(array_slice($x['hacer'] ?? [], 0, 3), 3, ['', '']);
$anios = array_pad(array_slice($x['anios'] ?? [], 0, 4), 4, ['', '']);
$egresado = ($x['egresado'] ?? []) + ['sabe' => '', 'concreto' => [], 'donde' => []];
$proyectos = $x['proyectos'] ?? [];
$vacioA = static fn (array $l): array => $l ?: [''];
$completa = static fn (string $parte): bool => !in_array($parte, $faltan, true);
$partes = [
    'e1' => ['Presentación', $completa('presentación')],
    'e2' => ['Lo que vas a hacer', $completa('lo que vas a hacer')],
    'e3' => ['Año por año', $completa('año por año')],
    'e4' => ['Con el título podés', $completa('con el título podés')],
    'e5' => ['Perfil del egresado', $completa('perfil del egresado')],
    'e6' => ['Para comparar en 3º', $completa('para comparar en 3º')],
    'e7' => ['Proyectos de alumnos', $completa('proyectos de alumnos')],
    'e8' => ['Diseño curricular', !empty($e['diseno_archivo_id'])],
];
$cab = static fn (string $id, string $h, string $donde): string =>
    '<div class="pc-sec__cab"><h2 class="d pt-h">' . e($h) . '</h2><span>' . e($donde) . '</span></div>';
$in = static fn (string $name, string $valor, string $etiqueta, string $ph = '', int $max = 200): string =>
    '<input class="in" name="' . $name . '" value="' . e($valor) . '" maxlength="' . $max . '" aria-label="' . e($etiqueta) . '" placeholder="' . e($ph) . '">';
// Lista de una línea por renglón, con ↑ y ✕
$lista = static function (string $name, array $items, string $etiqueta, string $ph) use ($in): string {
    $fila = static fn (string $v): string => '<div class="pt-fila" data-fila>' . $in($name . '[]', $v, $etiqueta, $ph)
        . '<span class="pt-flechas"><button type="button" class="pt-flecha" data-subir aria-label="Subir">↑</button>'
        . '<button type="button" class="pt-flecha" data-quitar aria-label="Quitar">✕</button></span></div>';
    return '<div class="es-lineas" data-lista><div class="pt-filas" data-filas>' . implode('', array_map($fila, $items ?: [''])) . '</div>'
        . '<template>' . $fila('') . '</template><button type="button" class="pc-agregar" data-agregar>+ Agregar</button></div>';
};
$proyecto = static function (array $p) use ($in): string {
    $foto = imagen($p['foto'] ?? null);
    return '<div class="es-proy" data-fila>'
        . '<label class="es-proy__foto"' . ($foto ? ' style="background-image: url(' . e($foto) . ')"' : '') . '><span>' . ($foto ? 'Cambiar foto' : 'Elegir foto') . '</span>'
        . '<input type="file" name="proyecto_foto[]" accept="image/jpeg,image/png,image/webp" class="visually-hidden" data-foto-previa></label>'
        . '<input type="hidden" name="proyecto_foto_actual[]" value="' . e($p['foto'] ?? '') . '">'
        . '<div class="es-proy__campos">'
        . $in('proyecto_nombre[]', $p['nombre'] ?? '', 'Nombre del proyecto', 'Nombre del proyecto', 150)
        . '<span class="es-proy__dos">' . $in('proyecto_curso[]', $p['curso'] ?? '', 'Año del curso', '6º', 20) . $in('proyecto_anio[]', $p['anio'] ?? '', 'Año en que se hizo', date('Y'), 4) . '</span>'
        . $in('proyecto_desc[]', $p['desc'] ?? '', 'Qué hace y para quién', 'Qué hace y para quién, en una línea', 300)
        . $in('proyecto_autores[]', $p['autores'] ?? '', 'Quiénes lo hicieron y con qué', 'Quiénes lo hicieron y con qué herramientas', 300)
        . '</div><span class="pt-flechas es-proy__mover"><button type="button" class="pt-flecha" data-subir aria-label="Subir">↑</button>'
        . '<button type="button" class="pt-flecha" data-bajar aria-label="Bajar">↓</button>'
        . '<button type="button" class="pt-flecha" data-quitar aria-label="Quitar">✕</button></span></div>';
};
?>
<?= \App\Core\View::partial('panel-solapas', ['grupo' => 'Escuela', 'activa' => 'Especialidades']) ?>
<p class="pn-miga"><a href="/admin/especialidades">Especialidades</a> / <?= $nuevo ? 'Nueva' : e($e['nombre']) ?></p>
<div class="pn-cabecera pn-titulo--ficha">
  <h1 class="d pn-titulo"><?= e($titulo) ?></h1>
  <?php if (!$nuevo): ?><a class="pn-accion" href="/especialidades/<?= e($e['slug']) ?>" target="_blank" rel="noopener">Ver en el sitio ↗</a><?php endif ?>
</div>

<form class="pn-form pt-ficha" method="post" action="<?= e($accion) ?>" enctype="multipart/form-data" data-panel data-ok="Especialidad guardada." data-volver="<?= $nuevo ? '/admin/especialidades/{id}' : '' ?>">
  <div class="pt-secciones">
    <section class="pc-sec" id="e1">
      <?= $cab('e1', 'Presentación', 'Arriba de todo en su página y en la tarjeta de la Home') ?>
      <div class="es-nombre">
        <div class="campo" data-campo="prefijo"><label class="lb" for="es-prefijo">Antes del nombre</label><input id="es-prefijo" class="in" name="prefijo" maxlength="40" value="<?= e($x['prefijo'] ?? '') ?>" placeholder="Técnico/a en"></div>
        <div class="campo" data-campo="nombre"><label class="lb" for="es-nombre">Nombre</label><input id="es-nombre" class="in d pn-in-titulo" name="nombre" maxlength="100" required value="<?= e($e['nombre']) ?>"></div>
      </div>
      <div class="campo" data-campo="bajada"><label class="lb" for="es-bajada">Qué aprendés</label><textarea id="es-bajada" class="in" name="bajada" rows="2" maxlength="400"><?= e($x['bajada'] ?? '') ?></textarea></div>
      <div class="campo" data-campo="descripcion"><label class="lb" for="es-desc">Resumen para la tarjeta</label><input id="es-desc" class="in" name="descripcion" maxlength="300" value="<?= e(strip_tags((string) $e['descripcion'])) ?>"></div>
      <div class="campo" data-campo="imagen">
        <label class="es-foto">
          <span class="es-foto__vista"<?= imagen($e['imagen']) ? ' style="background-image: url(' . e(imagen($e['imagen'])) . ')"' : '' ?>><?= imagen($e['imagen']) ? '' : 'Sin foto' ?></span>
          <span>Arrastrá una foto nueva o <u>elegila de tu compu</u>.<br><small>JPG o PNG, horizontal.</small></span>
          <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp" class="visually-hidden" data-foto-previa>
        </label>
      </div>
    </section>

    <section class="pc-sec" id="e2" data-lista>
      <?= $cab('e2', 'Lo que vas a hacer', 'Son siempre tres') ?>
      <div class="pt-filas" data-filas>
        <?php foreach ($hacer as [$a, $b]): ?>
        <div class="pt-fila" data-fila>
          <div class="pt-paso"><?= $in('hacer_titulo[]', $a, 'Qué hacés', 'Qué hacés', 200) ?><?= $in('hacer_texto[]', $b, 'Una línea que lo explique', 'Una línea que lo explique', 300) ?></div>
          <span class="pt-flechas"><button type="button" class="pt-flecha" data-subir aria-label="Subir">↑</button><button type="button" class="pt-flecha" data-bajar aria-label="Bajar">↓</button></span>
        </div>
        <?php endforeach ?>
      </div>
    </section>

    <section class="pc-sec" id="e3">
      <?= $cab('e3', 'Año por año', 'Las materias se cargan en Materias') ?>
      <div class="es-tabs" role="tablist" aria-label="Años">
        <?php foreach ($anios as $i => [$eje, $taller]): $n = $i + 4; $ok = trim($eje) !== '' && trim($taller) !== '' && !str_contains($eje . $taller, '['); ?>
        <button type="button" role="tab" id="es-tab-<?= $n ?>" aria-controls="es-anio-<?= $n ?>" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>" tabindex="<?= $i === 0 ? '0' : '-1' ?>" data-tab>
          <strong class="d"><?= $n ?>º</strong><span><?= $ok ? 'Completo' : 'Falta' ?></span>
        </button>
        <?php endforeach ?>
      </div>
      <?php foreach ($anios as $i => [$eje, $taller]): $n = $i + 4; ?>
      <div class="es-anio-panel" role="tabpanel" id="es-anio-<?= $n ?>" aria-labelledby="es-tab-<?= $n ?>"<?= $i ? ' hidden' : '' ?>>
        <div class="campo"><label class="lb" for="es-eje-<?= $n ?>">De qué se trata el año</label><input id="es-eje-<?= $n ?>" class="in" name="anio_eje[]" maxlength="200" value="<?= e($eje) ?>" placeholder="Ej: Lógica y algoritmos"></div>
        <div class="campo"><label class="lb" for="es-taller-<?= $n ?>">Qué se hace en el taller</label><textarea id="es-taller-<?= $n ?>" class="in" name="anio_taller[]" rows="2" maxlength="300" placeholder="Una o dos líneas"><?= e($taller) ?></textarea></div>
        <div class="es-materias-ro">
          <p><strong>Materias:</strong> <?= e(implode(', ', $materias[$n] ?? []) ?: 'todavía sin cargar') ?></p>
          <a href="/admin/materias<?= $nuevo ? '' : '?plan=' . (int) $e['id'] ?>" class="pn-accion">Cambiar en Materias</a>
        </div>
      </div>
      <?php endforeach ?>
    </section>

    <section class="pc-sec" id="e4">
      <?= $cab('e4', 'Con el título podés', 'En su página') ?>
      <div class="campo" data-campo="titulo_otorgado"><label class="lb" for="es-titulo">Título que da</label><input id="es-titulo" class="in" name="titulo_otorgado" maxlength="150" value="<?= e((string) $e['titulo_otorgado']) ?>" placeholder="Técnico en …"></div>
      <div class="pc-dos">
        <div><span class="lb">Trabajar en</span><?= $lista('trabajar', $x['trabajar'] ?? [], 'Salida laboral', 'Salida laboral') ?></div>
        <div><span class="lb">Seguir estudiando</span><?= $lista('estudiar', $x['estudiar'] ?? [], 'Carrera', 'Carrera') ?></div>
      </div>
    </section>

    <section class="pc-sec" id="e5">
      <?= $cab('e5', 'Perfil del egresado', 'En la página Perfil del egresado') ?>
      <div class="campo"><label class="lb" for="es-sabe">Cuando egresás, sabés…</label><input id="es-sabe" class="in" name="egresado_sabe" maxlength="120" value="<?= e($egresado['sabe']) ?>" placeholder="escribir software que funciona"></div>
      <div class="pc-dos">
        <div><span class="lb">En concreto</span><?= $lista('egresado_concreto', $egresado['concreto'], 'Qué sabe hacer', 'Qué sabe hacer') ?></div>
        <div><span class="lb">Dónde podés trabajar</span><?= $lista('egresado_donde', $egresado['donde'], 'Lugar', 'Lugar') ?></div>
      </div>
    </section>

    <section class="pc-sec" id="e6">
      <?= $cab('e6', 'Para comparar en 3º', 'En la página Termino 3º y elijo') ?>
      <div class="es-comparar">
        <div class="campo"><label class="lb" for="es-area">En una palabra</label><input id="es-area" class="in" name="area" maxlength="40" value="<?= e($x['area'] ?? '') ?>" placeholder="Software"></div>
        <div class="campo"><label class="lb" for="es-ctaller">En el taller</label><input id="es-ctaller" class="in" name="comparar_taller" maxlength="300" value="<?= e($x['taller'] ?? '') ?>"></div>
      </div>
      <div class="campo"><label class="lb" for="es-ctrabajo">Para trabajar en</label><input id="es-ctrabajo" class="in" name="comparar_trabajo" maxlength="300" value="<?= e($x['trabajo'] ?? '') ?>"></div>
    </section>

    <section class="pc-sec" id="e7" data-lista>
      <?= $cab('e7', 'Proyectos de alumnos', 'Los tres primeros van arriba, en la foto grande') ?>
      <div class="pt-filas" data-filas>
        <?php foreach ($proyectos as $p): ?><?= $proyecto($p) ?><?php endforeach ?>
      </div>
      <template><?= $proyecto([]) ?></template>
      <button type="button" class="pc-agregar" data-agregar>+ Agregar proyecto</button>
    </section>

    <section class="pc-sec" id="e8">
      <?= $cab('e8', 'Diseño curricular', 'Botón en Año por año') ?>
      <div class="es-pdf">
        <span class="d pn-pdf">PDF</span>
        <select class="in" name="diseno_archivo_id" aria-label="Diseño curricular">
          <option value="">Sin PDF</option>
          <?php foreach ($pdfs as $a): ?>
          <option value="<?= (int) $a['id'] ?>"<?= (int) $a['id'] === (int) $e['diseno_archivo_id'] ? ' selected' : '' ?>><?= e($a['titulo']) ?></option>
          <?php endforeach ?>
        </select>
        <a href="/admin/archivos?tipo=curricular" class="pn-accion">Subir en Formularios</a>
      </div>
    </section>
  </div>

  <aside class="pc-conf__lado">
    <div class="pc-conf__guardar">
      <button type="submit" class="bt bt--amarillo">Guardar</button>
      <p class="pc-ayuda">Al guardar, el cambio ya se ve en el sitio. Lo que dejes vacío no aparece.</p>
    </div>
    <nav class="pc-conf__guardar es-partes" aria-label="Partes">
      <span class="lb">En esta pantalla</span>
      <?php foreach ($partes as $id => [$t, $ok]): ?>
      <a href="#<?= $id ?>"><span class="es-punto<?= $ok ? ' es-punto--ok' : '' ?>" role="img" aria-label="<?= $ok ? 'Completa' : 'Falta completar' ?>"></span><?= e($t) ?></a>
      <?php endforeach ?>
      <p class="es-partes__ref"><span><span class="es-punto es-punto--ok"></span>Completa</span><span><span class="es-punto"></span>Falta</span></p>
    </nav>
  </aside>
</form>
