// Anotarse a mesas: una pregunta por pantalla, materias por año y comprobante al final.
(() => {
  const form = document.querySelector('[data-mesas]');
  if (!form) return;

  let alumno = JSON.parse(form.dataset.alumno || 'null');
  const pasos = [...form.querySelectorAll('[data-paso]')];
  const paso = (nombre) => pasos.find((p) => p.dataset.paso === nombre);
  const progreso = document.querySelector('[data-progreso]');
  const volver = document.querySelector('[data-volver]');
  const ayuda = document.querySelector('[data-ayuda]');
  const elegidas = document.querySelector('[data-elegidas]');
  const aMano = document.querySelector('[data-a-mano]');
  const listo = document.querySelector('[data-listo]');
  const errorGeneral = form.querySelector('[data-error-general]');
  const enviar = form.querySelector('[data-enviar]');
  const chips = [...form.querySelectorAll('.me-anio')];
  const materias = [...form.querySelectorAll('.me-materia')];

  let actual = 'quien';
  let vengoDeRevisar = false;
  let anioVisto = null;
  const historial = [];
  const visitados = new Set();

  const valor = (name) => {
    const el = form.elements[name];
    if (!el) return '';
    if (el instanceof RadioNodeList) return el.value;
    return el.value.trim();
  };
  const digitos = (s) => s.replace(/\D/g, '');
  const esAlumno = () => valor('quien') === 'alumno';

  // ---------- qué materias corresponden ----------
  const especialidad = () => (esAlumno() ? (alumno?.especialidad_id ?? null) : (Number(valor('especialidad_id')) || null));
  const hastaAnio = () => (esAlumno() ? (alumno?.anio ?? 7) : 7);
  const corresponde = (m) => {
    const esp = m.dataset.esp;
    return Number(m.dataset.anio) <= hastaAnio() && (esp === '' || Number(esp) === especialidad());
  };
  const marcadas = () => materias.filter((m) => m.querySelector('input').checked);

  const filtrarMaterias = () => {
    materias.forEach((m) => { if (!corresponde(m)) m.querySelector('input').checked = false; });
    const anios = chips.filter((c) => materias.some((m) => m.dataset.anio === c.dataset.anio && corresponde(m)));
    chips.forEach((c) => { c.hidden = !anios.includes(c); });
    if (!anios.some((c) => Number(c.dataset.anio) === anioVisto)) anioVisto = Number(anios[0]?.dataset.anio) || null;
    chips.forEach((c) => c.setAttribute('aria-pressed', String(Number(c.dataset.anio) === anioVisto)));
    materias.forEach((m) => { m.hidden = Number(m.dataset.anio) !== anioVisto || !corresponde(m); });
    contar();
  };

  const contar = () => {
    const sel = marcadas();
    chips.forEach((c) => {
      const n = sel.filter((m) => m.dataset.anio === c.dataset.anio).length;
      let b = c.querySelector('.me-anio__n');
      if (n && !b) { b = document.createElement('span'); b.className = 'me-anio__n'; c.append(b); }
      if (b) { if (n) b.textContent = n; else b.remove(); }
    });
    const lista = elegidas.querySelector('[data-elegidas-lista]');
    elegidas.querySelector('[data-elegidas-cuenta]').textContent = sel.length === 1 ? 'Elegiste 1 materia' : `Elegiste ${sel.length} materias`;
    lista.replaceChildren(...sel.map((m) => {
      const input = m.querySelector('input');
      const li = document.createElement('li');
      const span = document.createElement('span');
      const st = document.createElement('strong'); st.textContent = input.dataset.nombre;
      const sm = document.createElement('small'); sm.textContent = `${m.dataset.anio}º año`;
      span.append(st, sm);
      const b = document.createElement('button');
      b.type = 'button'; b.className = 'me-quitar'; b.textContent = 'Quitar';
      b.setAttribute('aria-label', `Quitar ${input.dataset.nombre}`);
      b.addEventListener('click', () => { input.checked = false; contar(); });
      li.append(span, b);
      return li;
    }));
    lateral();
  };

  const lateral = () => {
    const enMaterias = actual === 'materias';
    const hay = marcadas().length > 0;
    elegidas.hidden = !(enMaterias && hay);
    aMano.hidden = ['contacto', 'revisar'].includes(actual) || (enMaterias && hay);
  };

  chips.forEach((c) => c.addEventListener('click', () => { anioVisto = Number(c.dataset.anio); filtrarMaterias(); }));
  form.addEventListener('change', (e) => {
    if (e.target.name === 'materias[]') { contar(); limpiarErrores(paso('materias')); }
    if (e.target.name === 'especialidad_id' || e.target.name === 'quien') filtrarMaterias();
    const caja = e.target.closest('.tiene-error');
    if (caja && e.target.type === 'radio') limpiarErrores(caja);
  });

  // ---------- orden de las preguntas ----------
  const orden = () => {
    const quien = esAlumno() ? (alumno ? [] : ['legajo']) : ['datos', 'especialidad'];
    return ['quien', ...quien, 'materias', 'contacto', 'revisar'];
  };

  // ---------- errores ----------
  const limpiarErrores = (contenedor) => {
    contenedor.querySelectorAll('.error').forEach((e) => e.remove());
    contenedor.querySelectorAll('.tiene-error').forEach((e) => e.classList.remove('tiene-error'));
    contenedor.querySelectorAll('[aria-invalid]').forEach((e) => e.removeAttribute('aria-invalid'));
  };
  const marcarError = (campo, mensaje) => {
    const caja = form.querySelector(`[data-campo="${CSS.escape(campo)}"]`);
    if (!caja) return false;
    caja.classList.add('tiene-error');
    const p = document.createElement('p');
    p.className = 'error';
    p.id = 'error-' + campo.replace(/\W+/g, '-');
    p.textContent = mensaje;
    const ref = caja.querySelector('.lb');
    if (ref && ref.tagName !== 'LEGEND') ref.after(p); else caja.prepend(p);
    caja.querySelectorAll('input:not([type="checkbox"]), select').forEach((i) => {
      i.setAttribute('aria-invalid', 'true');
      i.setAttribute('aria-describedby', p.id);
    });
    return true;
  };

  const validar = (nombre) => {
    const err = {};
    if (nombre === 'quien' && !valor('quien')) err.quien = 'Elegí una opción.';
    if (nombre === 'legajo') {
      if (!valor('legajo')) err.legajo = 'Escribí tu legajo.';
      if (!form.elements.password.value) err.password = 'Escribí tu contraseña.';
    }
    if (nombre === 'datos') {
      if (!valor('nombre')) err.nombre = 'Escribí tu nombre.';
      if (!valor('apellido')) err.apellido = 'Escribí tu apellido.';
      const dni = digitos(valor('dni'));
      if (dni.length < 7 || dni.length > 8) err.dni = 'Escribí el DNI, con 7 u 8 números.';
    }
    if (nombre === 'especialidad') {
      if (!valor('especialidad_id')) err.especialidad_id = 'Elegí la especialidad.';
      const a = valor('ultimo_anio');
      if (a && !/^(19[5-9]\d|20\d\d)$/.test(a)) err.ultimo_anio = 'Escribí el año con 4 números, por ejemplo 2024.';
    }
    if (nombre === 'materias' && !marcadas().length && !valor('otra_materia')) err.materias = 'Marcá al menos una materia para seguir.';
    if (nombre === 'contacto') {
      if (digitos(valor('telefono')).length < 8) err.telefono = 'Escribí el celular con código de área.';
      const mail = valor('email');
      if (!mail) err.email = 'Escribí tu correo: te mandamos el comprobante ahí.';
      else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail)) err.email = 'Revisá el correo: falta algo (por ejemplo, la @).';
    }
    return err;
  };

  // ---------- navegación ----------
  const mostrar = (nombre, { foco = true } = {}) => {
    actual = nombre;
    if (nombre === 'materias') filtrarMaterias();
    if (nombre === 'revisar') armarResumen();
    pasos.forEach((p) => p.classList.toggle('is-actual', p.dataset.paso === nombre));
    const parte = Number(paso(nombre).dataset.parte);
    progreso.hidden = false;
    progreso.querySelectorAll('li').forEach((li) => {
      const n = Number(li.dataset.parte);
      li.classList.toggle('is-hecha', n < parte);
      li.classList.toggle('is-actual', n === parte);
      if (n === parte) li.setAttribute('aria-current', 'step'); else li.removeAttribute('aria-current');
    });
    volver.hidden = historial.length === 0;
    lateral();
    if (foco) {
      window.scrollTo({ top: 0 });
      const h = paso(nombre).querySelector('h1');
      h.tabIndex = -1;
      h.focus({ preventScroll: true });
    }
  };

  const errores = (p, err) => {
    const campos = Object.keys(err);
    if (!campos.length) return false;
    campos.forEach((c) => marcarError(c, err[c]));
    p.querySelector('[aria-invalid="true"], .tiene-error input')?.focus();
    return true;
  };

  const avanzar = () => {
    const lista = orden();
    visitados.add(actual);
    let siguiente = lista[lista.indexOf(actual) + 1];
    // Desde "Cambiar" se vuelve a Revisar, salvo que falte contestar una pregunta nueva
    if (vengoDeRevisar) {
      siguiente = lista.slice(lista.indexOf(actual) + 1).find((n) => n === 'revisar' || !visitados.has(n));
    }
    if (siguiente === 'revisar') vengoDeRevisar = false;
    historial.push(actual);
    mostrar(siguiente);
  };

  const seguir = () => {
    const p = paso(actual);
    limpiarErrores(p);
    if (errores(p, validar(actual))) return;
    avanzar();
  };

  // Paso del legajo: entra al Campus en segundo plano y sigue
  const entrar = async () => {
    const p = paso('legajo');
    limpiarErrores(p);
    if (errores(p, validar('legajo'))) return;
    const boton = p.querySelector('[data-entrar]');
    boton.disabled = true;
    const datos = new FormData();
    datos.set('_csrf', valor('_csrf'));
    datos.set('legajo', valor('legajo'));
    datos.set('password', form.elements.password.value);
    let r = null;
    let cuerpo = {};
    try {
      r = await fetch('/mesas/legajo', { method: 'POST', body: datos, headers: { Accept: 'application/json' } });
      cuerpo = await r.json().catch(() => ({}));
    } catch { r = null; }
    boton.disabled = false;
    if (r && r.ok && cuerpo.alumno) {
      alumno = cuerpo.alumno;
      form.elements.password.value = '';
      const op = form.querySelector('#quien-alumno')?.closest('.op')?.querySelector('small');
      if (op) op.textContent = `Entraste como ${alumno.nombre} · ${alumno.curso}`;
      visitados.add('legajo');
      historial.push('legajo');
      vengoDeRevisar = false;
      mostrar(visitados.has('materias') ? 'revisar' : 'materias');
      return;
    }
    if (r && r.status === 422 && cuerpo.errores) { errores(p, cuerpo.errores); return; }
    errores(p, { legajo: cuerpo.error || 'No se pudo entrar. Revisá la conexión y probá de nuevo.' });
  };

  form.querySelectorAll('[data-seguir]').forEach((b) => b.addEventListener('click', seguir));
  form.querySelector('[data-entrar]').addEventListener('click', entrar);
  form.addEventListener('keydown', (e) => {
    if (e.key !== 'Enter' || !e.target.matches('input:not([type="radio"]):not([type="checkbox"])')) return;
    e.preventDefault();
    if (actual === 'legajo') entrar(); else seguir();
  });
  volver.addEventListener('click', () => { if (historial.length) mostrar(historial.pop()); });

  // ---------- revisar ----------
  const armarResumen = () => {
    const dl = form.querySelector('[data-resumen]');
    const sel = marcadas().map((m) => `${m.querySelector('input').dataset.nombre} · ${m.dataset.anio}º año`);
    if (valor('otra_materia')) sel.push(`${valor('otra_materia')} (escrita por vos)`);
    const filas = esAlumno()
      ? [['Estudiante', `${alumno?.nombre ?? ''}\nLegajo ${alumno?.legajo ?? ''} · ${alumno?.curso ?? ''}`, 'quien']]
      : [
          ['Estudiante', `${valor('nombre')} ${valor('apellido')}\nDNI ${digitos(valor('dni'))}`, 'datos'],
          ['Especialidad', form.querySelector('input[name="especialidad_id"]:checked')?.closest('.op')?.querySelector('strong')?.textContent
            + (valor('ultimo_anio') ? `\nCursaste hasta ${valor('ultimo_anio')}` : ''), 'especialidad'],
        ];
    filas.push(['Materias', sel.join('\n'), 'materias'], ['Contacto', `${valor('telefono')}\n${valor('email')}`, 'contacto']);
    dl.replaceChildren(...filas.map(([k, v, destino]) => {
      const fila = document.createElement('div');
      const dt = document.createElement('dt'); dt.textContent = k;
      const dd = document.createElement('dd'); dd.textContent = v; dd.style.whiteSpace = 'pre-line';
      const b = document.createElement('button');
      b.type = 'button'; b.className = 'link'; b.textContent = 'Cambiar';
      b.setAttribute('aria-label', `Cambiar ${k.toLowerCase()}`);
      b.addEventListener('click', () => { vengoDeRevisar = true; historial.push('revisar'); mostrar(destino); });
      fila.append(dt, dd, b);
      return fila;
    }));
  };

  // ---------- enviar ----------
  const pasoDeCampo = (campo) => form.querySelector(`[data-campo="${CSS.escape(campo)}"]`)?.closest('[data-paso]')?.dataset.paso;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (actual !== 'revisar') { seguir(); return; }
    errorGeneral.hidden = true;
    const datos = new FormData(form);
    datos.delete('legajo');
    datos.delete('password');
    if (esAlumno()) ['nombre', 'apellido', 'dni', 'especialidad_id', 'ultimo_anio'].forEach((k) => datos.delete(k));
    else datos.set('dni', digitos(valor('dni')));
    datos.delete('materias[]');
    marcadas().forEach((m) => datos.append('materias[]', m.querySelector('input').value));

    enviar.disabled = true;
    enviar.textContent = 'Anotando…';
    let r = null;
    let cuerpo = {};
    try {
      r = await fetch(form.action, { method: 'POST', body: datos, headers: { Accept: 'application/json' } });
      cuerpo = await r.json().catch(() => ({}));
    } catch { r = null; }
    enviar.disabled = false;
    enviar.textContent = 'Anotarme';

    if (r && r.ok && cuerpo.comprobante) { mostrarListo(cuerpo.comprobante); return; }
    if (r && r.status === 422 && cuerpo.errores) {
      limpiarErrores(form);
      const campos = Object.keys(cuerpo.errores);
      const destino = campos.map(pasoDeCampo).find(Boolean);
      if (destino) {
        campos.forEach((c) => marcarError(c, cuerpo.errores[c]));
        vengoDeRevisar = true;
        historial.push('revisar');
        mostrar(destino);
        return;
      }
      errorGeneral.textContent = Object.values(cuerpo.errores).join(' ');
    } else {
      errorGeneral.textContent = cuerpo.error || 'No se pudo enviar. Revisá la conexión y probá de nuevo en un rato.';
    }
    errorGeneral.className = 'error fi-error-general';
    errorGeneral.hidden = false;
  });

  const mostrarListo = (c) => {
    form.hidden = true;
    volver.hidden = true;
    progreso.hidden = true;
    ayuda.hidden = true;
    document.querySelector('.fi-barra__nota')?.setAttribute('hidden', '');
    document.querySelector('[data-cuerpo]').classList.add('me-cuerpo--listo');
    listo.querySelector('[data-listo-quien]').textContent = `${c.nombre} · DNI ${c.dni}`;
    listo.querySelector('[data-listo-codigo]').textContent = c.codigo;
    listo.querySelector('[data-listo-materias]').replaceChildren(...c.materias.map((m) => {
      const fila = document.createElement('div');
      const f = document.createElement('span'); f.className = 'me-comp__cuando'; f.textContent = m.cuando;
      const st = document.createElement('strong'); st.textContent = m.nombre;
      const sm = document.createElement('small'); sm.textContent = m.anio + (m.aula ? ` · Aula ${m.aula}` : '');
      fila.append(f, st, sm);
      return fila;
    }));
    listo.querySelector('[data-listo-descargar]').href = c.comprobante;
    const cal = listo.querySelector('[data-listo-calendario]');
    cal.href = c.calendario;
    cal.hidden = !c.hayFechas;
    listo.hidden = false;
    window.scrollTo({ top: 0 });
    listo.querySelector('h1').focus({ preventScroll: true });
  };

  // ---------- arranque ----------
  form.classList.add('js-pasos');
  if (alumno) form.querySelector('#quien-alumno').checked = true;
  filtrarMaterias();
  mostrar('quien', { foco: false });
})();
