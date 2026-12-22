<?php
/**
 * Privacidad (/privacidad): "Qué hacemos con tus datos". Informa lo que pide el art. 6 de la
 * Ley 25.326; la leyenda de la AAIP va literal (Res. AAIP 14/2018). Lo que está [entre corchetes]
 * lo completa la escuela.
 */
$titulo = 'Privacidad';
$css = ['css/paginas.css', 'css/privacidad.css'];
$cierre = false;
$guardamos = [
    ['Inscripción', 'Del estudiante: nombre, DNI, fecha de nacimiento, año, turno que prefiere y escuela de la que viene. Del adulto responsable: nombre, DNI, vínculo, celular y correo (opcional).', 'Tomar la inscripción y avisarte si hay vacante.', '[Plazo que fije la escuela.]'],
    ['Mesas de examen', 'Si estás cursando, tu legajo. Si ya terminaste, nombre, DNI, especialidad y último año. Además, las materias, un celular y un correo.', 'Anotarte, armar la lista de cada mesa y avisarte si algo cambia.', '[Plazo que fije la escuela.]'],
    ['Campus', 'La escuela carga tu nombre, DNI, legajo, curso y correo (opcional). La contraseña se guarda codificada: nadie la puede leer. También queda la fecha de tu último ingreso.', 'Que entres a ver tu curso y tu horario.', 'Mientras cursás. [Qué pasa cuando egresás.]'],
    ['Contacto y Empresas', 'Nombre, correo y lo que escribas. En Empresas, también la institución, la localidad, a qué se dedican y un teléfono (opcional).', 'Responderte.', '[Plazo que fije la escuela.]'],
    ['Sugerencias', 'Nada tuyo. Si destildás “Enviar de forma anónima”, tu correo.', 'Mejorar el sitio y responderte, si dejaste el correo.', '[Plazo que fije la escuela.]'],
    ['Novedades por correo', 'Tu correo.', 'Mandarte noticias y eventos.', 'Hasta que te des de baja con el enlace que viene en cada correo. Ahí se borra.'],
];
$quien = [
    ['La escuela', 'Solo las personas con usuario de administración: [cargos]. Quienes cargan noticias y fotos no ven los datos de nadie. Si te anotás a una mesa, tu nombre y tu DNI salen en la lista impresa para tomar asistencia.'],
    ['Nadie más', 'No se venden ni se usan para publicidad. [La escuela confirma si los comparte con la Dirección General de Cultura y Educación.]'],
    ['Los servicios que usa el sitio', 'Las páginas están alojadas en [empresa] y los correos salen por [servicio]. La tipografía y el mapa de Contacto vienen de Google, que recibe la dirección de internet (IP) de quien entra.'],
    ['Tu navegador', 'Hay una sola cookie, la que mantiene tu sesión, y se va al cerrar el navegador. Si dejás una inscripción a medias, lo que escribiste queda guardado en ese navegador hasta que la envíes: si la computadora no es tuya, no la dejes sin terminar.'],
];
?>
<!-- ARRANQUE: azul, con la ficha a caballo -->
<header class="arranque arranque--navy arranque--ficha">
  <div class="contenedor">
    <div class="arranque__grilla pv-grilla">
      <div>
        <p class="miga"><a href="/">Inicio</a> / Privacidad</p>
        <h1 class="d titulo-pagina">Qué hacemos con&nbsp;tus&nbsp;datos</h1>
      </div>
      <p class="bajada-grande">Qué guarda este sitio cuando completás un formulario, quién lo ve y cómo pedir que se corrija o se borre.</p>
    </div>
    <dl class="ficha">
      <div><dt class="etiqueta">Responsable</dt><dd>[Nombre legal de la escuela y domicilio]</dd></div>
      <div><dt class="etiqueta">Para pedir algo</dt><dd>[Correo de la escuela]</dd></div>
      <div><dt class="etiqueta">Vale desde</dt><dd>[DD/MM/AAAA]</dd></div>
    </dl>
  </div>
</header>

<!-- QUÉ GUARDAMOS -->
<section class="seccion tras-ficha" id="que-guardamos">
  <div class="contenedor">
    <div class="pv-cab">
      <h2 class="d titulo-seccion">Qué guardamos</h2>
      <p class="bajada-grande">Depende de lo que hagas en el sitio. Para leer noticias, ver la agenda o bajar un formulario no hace falta dejar ningún dato.</p>
    </div>
    <table class="pv-tabla">
      <thead><tr><th scope="col">Dónde</th><th scope="col">Qué te pedimos</th><th scope="col">Para qué</th><th scope="col">Hasta cuándo</th></tr></thead>
      <tbody>
        <?php foreach ($guardamos as [$donde, $que, $para, $hasta]): ?>
        <tr><th scope="row" class="d"><?= e($donde) ?></th><td><?= e($que) ?></td><td><?= e($para) ?></td><td><?= e($hasta) ?></td></tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</section>

<!-- QUIÉN LOS VE -->
<section class="seccion seccion--celeste">
  <div class="contenedor columnas">
    <h2 class="d titulo-seccion">Quién los ve</h2>
    <dl class="pv-quien">
      <?php foreach ($quien as [$t, $d]): ?>
      <div><dt class="d"><?= e($t) ?></dt><dd><?= e($d) ?></dd></div>
      <?php endforeach ?>
    </dl>
  </div>
</section>

<!-- FOTOS Y VIDEOS -->
<section class="seccion pv-fotos">
  <div class="contenedor columnas">
    <h2 class="d titulo-seccion">Fotos y videos</h2>
    <div>
      <p class="bajada-grande">En Novedades y en Galería se ven actividades de la escuela. Para publicar la imagen de un estudiante tiene que haber una autorización firmada. [La escuela confirma cómo la pide.]</p>
      <p class="bajada-grande">¿Salís en una foto y no querés que esté? Decinos cuál es y la sacamos.</p>
      <a href="/contacto" class="bt bt--navy">Pedir que la saquen</a>
    </div>
  </div>
</section>

<!-- VER, CORREGIR O BORRAR -->
<section class="seccion seccion--navy oscuro" id="derechos">
  <div class="contenedor">
    <div class="pv-cab">
      <h2 class="d titulo-seccion">Ver, corregir o&nbsp;borrar</h2>
      <p class="bajada-grande">Son tus datos y lo podés pedir cuando quieras. Escribí a [correo de la escuela] con tu nombre y tu DNI. Si sos menor, lo pedís vos o tu adulto responsable.</p>
    </div>
    <div class="pv-derechos">
      <div><span class="etiqueta">Ver</span><h3 class="d">10 días corridos</h3><p>Te decimos qué datos tuyos hay y para qué se usan. Es gratis una vez cada seis meses.</p></div>
      <div><span class="etiqueta">Corregir</span><h3 class="d">5 días hábiles</h3><p>Cambiamos lo que esté mal o haya quedado viejo.</p></div>
      <div><span class="etiqueta">Borrar</span><h3 class="d">5 días hábiles</h3><p>Lo sacamos, salvo lo que la escuela está obligada a conservar: [qué y por cuánto tiempo].</p></div>
    </div>
    <div class="columnas pv-reclamo">
      <h3 class="d">Si no te respondemos</h3>
      <div>
        <p>La Agencia de Acceso a la Información Pública, en su carácter de Órgano de Control de la Ley Nº 25.326, tiene la atribución de atender las denuncias y reclamos que interpongan quienes resulten afectados en sus derechos por incumplimiento de las normas vigentes en materia de protección de datos personales. Se le escribe a <a class="link-en-texto" href="mailto:datospersonales@aaip.gob.ar">datospersonales@aaip.gob.ar</a>.</p>
        <p>También podés ir a la Justicia con un hábeas data (Ley 14.214 de la Provincia de Buenos Aires).</p>
      </div>
    </div>
  </div>
</section>
