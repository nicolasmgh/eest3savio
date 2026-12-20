// Inscripción online: una pregunta por pantalla, se guarda en el navegador y se envía por fetch.
(() => {
  const form = document.querySelector('[data-inscripcion]');
  if (!form) return;

  const CLAVE = 'eest3-inscripcion';
  const pasos = [...form.querySelectorAll('[data-paso]')];
  const paso = (nombre) => pasos.find((p) => p.dataset.paso === nombre);
  const progreso = document.querySelector('[data-progreso]');
  const volver = document.querySelector('[data-volver]');
  const ayuda = document.querySelector('[data-ayuda]');
  const listo = document.querySelector('[data-listo]');
  const errorGeneral = form.querySelector('[data-error-general]');
  const enviar = form.querySelector('[data-enviar]');
  const fecha = Object.fromEntries([...form.querySelectorAll('[data-fecha]')].map((i) => [i.dataset.fecha, i]));

  let actual = 'anio';
  let vengoDeRevisar = false;
  const historial = [];

  const valor = (name) => {
    const el = form.elements[name];
    if (!el) return '';
    if (el instanceof RadioNodeList) return el.value;
    return el.value.trim();
  };
  const textoOpcion = (name) => form.querySelector(`input[name="${CSS.escape(name)}"]:checked`)?.closest('.op')?.querySelector('strong')?.textContent ?? '';

  // ---------- qué preguntas tocan según el año ----------
  const tipo = () => valor('tipo');
  const anioPase = () => Number(valor('anio')) || 0;
  const pideEspecialidad = () => tipo() === 'cuarto' || (tipo() === 'pase' && anioPase() >= 4);
  const pideDetalle = () => tipo() === 'cuarto' || tipo() === 'pase';

  const ajustarDetalle = () => {
    const d = paso('detalle');
    d.querySelector('[data-solo="pase"]').hidden = tipo() !== 'pase';
    d.querySelector('[data-solo="especialidad"]').hidden = !pideEspecialidad();
    d.querySelector('[data-solo="otra-escuela"]').hidden = !pideDetalle();
    d.querySelector('[data-detalle-titulo]').textContent = tipo() === 'pase' ? '¿A qué año pide el pase?' : '¿Qué especialidad elige?';
    d.querySelector('.fi-sub').textContent = tipo() === 'pase'
      ? 'De 4º en adelante, también la especialidad.'
      : 'La que va a cursar de 4º a 7º.';
  };

  const orden = () => pasos.map((p) => p.dataset.paso).filter((n) => n !== 'detalle' || pideDetalle());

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
    caja.querySelectorAll('input, select').forEach((i) => {
      i.setAttribute('aria-invalid', 'true');
      i.setAttribute('aria-describedby', p.id);
    });
    return true;
  };

  const digitos = (s) => s.replace(/\D/g, '');
  const validar = (nombre) => {
    const err = {};
    if (nombre === 'anio' && !tipo()) err.tipo = 'Elegí a qué año se anota.';
    if (nombre === 'detalle') {
      if (tipo() === 'pase' && !valor('anio')) err.anio = 'Elegí el año al que pide el pase.';
      if (pideEspecialidad() && !valor('especialidad_id')) err.especialidad_id = 'Elegí la especialidad.';
    }
    if (nombre === 'nombre') {
      if (!valor('aspirante_nombre')) err.aspirante_nombre = 'Escribí el nombre.';
      if (!valor('aspirante_apellido')) err.aspirante_apellido = 'Escribí el apellido.';
    }
    if (nombre === 'dni') {
      const dni = digitos(valor('aspirante_dni'));
      if (dni.length < 7 || dni.length > 8) err.aspirante_dni = 'Escribí el DNI, con 7 u 8 números.';
      const [d, m, a] = [fecha.dia.value, fecha.mes.value, fecha.anio.value].map(Number);
      const f = new Date(a, m - 1, d);
      if (!(a > 1900 && f.getFullYear() === a && f.getMonth() === m - 1 && f.getDate() === d)) {
        err.aspirante_nacimiento = 'Escribí el día, el mes y el año, por ejemplo 14 3 2014.';
      }
    }
    if (nombre === 'adulto') {
      if (!valor('responsables[0][nombre]')) err['responsables[0][nombre]'] = 'Escribí el nombre y apellido.';
      const dni = digitos(valor('responsables[0][dni]'));
      if (dni.length < 7 || dni.length > 8) err['responsables[0][dni]'] = 'Escribí el DNI, con 7 u 8 números.';
    }
    if (nombre === 'contacto') {
      if (digitos(valor('responsables[0][telefono]')).length < 8) err['responsables[0][telefono]'] = 'Escribí el celular con código de área.';
      const mail = valor('responsables[0][email]');
      if (mail && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(mail)) err['responsables[0][email]'] = 'Revisá el correo: falta algo.';
    }
    return err;
  };

  // ---------- navegación ----------
  const mostrar = (nombre, { foco = true } = {}) => {
    actual = nombre;
    if (nombre === 'detalle') ajustarDetalle();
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
    guardar();
    if (foco) {
      window.scrollTo({ top: 0 });
      const h = paso(nombre).querySelector('h1');
      h.tabIndex = -1;
      h.focus({ preventScroll: true });
    }
  };

  const seguir = () => {
    const p = paso(actual);
    limpiarErrores(p);
    const err = validar(actual);
    const campos = Object.keys(err);
    if (campos.length) {
      campos.forEach((c) => marcarError(c, err[c]));
      p.querySelector('[aria-invalid="true"], .tiene-error input')?.focus();
      return;
    }
    const lista = orden();
    let siguiente = lista[lista.indexOf(actual) + 1];
    // Desde "Cambiar": se vuelve a Revisar, salvo que el cambio de año pida una pregunta nueva
    if (vengoDeRevisar && !(actual === 'anio' && pideDetalle())) siguiente = 'revisar';
    if (siguiente === 'revisar') vengoDeRevisar = false;
    historial.push(actual);
    mostrar(siguiente);
  };

  form.querySelectorAll('[data-seguir]').forEach((b) => b.addEventListener('click', seguir));
  form.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && e.target.matches('input:not([type="radio"])')) { e.preventDefault(); seguir(); }
  });
  volver.addEventListener('click', () => { if (historial.length) mostrar(historial.pop()); });
  form.addEventListener('change', (e) => {
    if (e.target.name === 'anio' || e.target.name === 'tipo') ajustarDetalle();
    const caja = e.target.closest('.tiene-error');
    if (caja && e.target.type === 'radio') limpiarErrores(caja);
  });

  // ---------- revisar ----------
  const armarResumen = () => {
    const dl = form.querySelector('[data-resumen]');
    let anio = textoOpcion('tipo');
    if (tipo() === 'pase') anio = `Pase a ${anioPase()}º año`;
    if (pideEspecialidad()) anio += ' · ' + textoOpcion('especialidad_id');
    const filas = [
      ['Año', anio, 'anio'],
      ['Estudiante', `${valor('aspirante_nombre')} ${valor('aspirante_apellido')}`, 'nombre'],
      ['DNI y nacimiento', `${digitos(valor('aspirante_dni'))} · ${fecha.dia.value.padStart(2, '0')}/${fecha.mes.value.padStart(2, '0')}/${fecha.anio.value}`, 'dni'],
      ['Adulto responsable', `${valor('responsables[0][nombre]')} · ${valor('responsables[0][vinculo]').toLowerCase()}`, 'adulto'],
      ['Contacto', [valor('responsables[0][telefono]'), valor('responsables[0][email]')].filter(Boolean).join(' · '), 'contacto'],
      ['Turno que prefiere', textoOpcion('turno_preferido'), 'turno'],
    ];
    if (pideDetalle() && valor('escuela_procedencia')) filas.splice(1, 0, ['Viene de', valor('escuela_procedencia'), 'detalle']);
    dl.replaceChildren(...filas.map(([k, v, destino]) => {
      const fila = document.createElement('div');
      const dt = document.createElement('dt'); dt.textContent = k;
      const dd = document.createElement('dd'); dd.textContent = v;
      const b = document.createElement('button');
      b.type = 'button'; b.className = 'link'; b.textContent = 'Cambiar';
      b.setAttribute('aria-label', `Cambiar ${k.toLowerCase()}`);
      b.addEventListener('click', () => { vengoDeRevisar = true; historial.push('revisar'); mostrar(destino); });
      fila.append(dt, dd, b);
      return fila;
    }));
  };

  // ---------- guardar en el navegador ----------
  const guardar = () => {
    const datos = {};
    new FormData(form).forEach((v, k) => { if (k !== '_csrf' && k !== 'sitio_web') datos[k] = v; });
    Object.entries(fecha).forEach(([k, i]) => { datos['fecha_' + k] = i.value; });
    try { localStorage.setItem(CLAVE, JSON.stringify({ paso: actual, datos })); } catch { /* sin espacio o bloqueado */ }
  };
  const restaurar = () => {
    let guardado;
    try { guardado = JSON.parse(localStorage.getItem(CLAVE) || 'null'); } catch { guardado = null; }
    if (!guardado) return null;
    Object.entries(guardado.datos || {}).forEach(([k, v]) => {
      if (k.startsWith('fecha_')) { const i = fecha[k.slice(6)]; if (i) i.value = v; return; }
      const el = form.elements[k];
      if (!el) return;
      if (el instanceof RadioNodeList) {
        [...el].forEach((r) => { r.checked = r.value === v && !r.disabled; });
      } else el.value = v;
    });
    return guardado.paso;
  };
  form.addEventListener('input', guardar);
  form.addEventListener('change', guardar);

  // ---------- enviar ----------
  const pasoDeCampo = (campo) => form.querySelector(`[data-campo="${CSS.escape(campo)}"]`)?.closest('[data-paso]')?.dataset.paso;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (actual !== 'revisar') { seguir(); return; }
    errorGeneral.hidden = true;
    const f = [fecha.anio.value, fecha.mes.value.padStart(2, '0'), fecha.dia.value.padStart(2, '0')].join('-');
    form.elements.aspirante_nacimiento.value = f;
    const datos = new FormData(form);
    datos.set('aspirante_dni', digitos(valor('aspirante_dni')));
    datos.set('responsables[0][dni]', digitos(valor('responsables[0][dni]')));
    if (!pideDetalle()) { datos.delete('anio'); datos.delete('especialidad_id'); datos.delete('escuela_procedencia'); }
    if (!pideEspecialidad()) datos.delete('especialidad_id');

    enviar.disabled = true;
    enviar.textContent = 'Enviando…';
    let r, cuerpo = {};
    try {
      r = await fetch(form.action, { method: 'POST', body: datos, headers: { Accept: 'application/json' } });
      cuerpo = await r.json().catch(() => ({}));
    } catch {
      r = null;
    }
    enviar.disabled = false;
    enviar.textContent = 'Enviar inscripción';

    if (r && r.ok && cuerpo.codigo) {
      try { localStorage.removeItem(CLAVE); } catch { /* nada */ }
      form.hidden = true;
      volver.hidden = true;
      progreso.hidden = true;
      ayuda.hidden = true;
      document.querySelector('.fi-barra__nota')?.setAttribute('hidden', '');
      listo.querySelector('[data-codigo]').textContent = cuerpo.codigo;
      listo.hidden = false;
      window.scrollTo({ top: 0 });
      listo.querySelector('h1').focus({ preventScroll: true });
      return;
    }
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

  // ---------- arranque ----------
  form.classList.add('js-pasos');
  if (!valor('turno_preferido')) form.querySelector('input[name="turno_preferido"][value="indistinto"]').checked = true;
  const guardadoEn = restaurar();
  ajustarDetalle();
  const lista = orden();
  // Retoma donde quedó, pero nunca más allá de la primera pregunta incompleta
  let inicio = 'anio';
  if (guardadoEn && lista.includes(guardadoEn)) {
    for (const n of lista) {
      inicio = n;
      if (n === guardadoEn || Object.keys(validar(n)).length) break;
    }
  }
  mostrar(inicio, { foco: false });
  if (inicio !== 'anio') historial.push(...lista.slice(0, lista.indexOf(inicio)));
  volver.hidden = historial.length === 0;
})();
