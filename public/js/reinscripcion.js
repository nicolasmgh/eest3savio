// Reinscripción: de a una pregunta, como la Inscripción online. Envía por fetch a POST /reinscripcion
// y recarga: la página muestra el comprobante (o "Le avisamos a secretaría" si no sigue).
(() => {
  document.querySelectorAll('[data-imprimir]').forEach((b) => b.addEventListener('click', () => window.print()));
  const form = document.querySelector('[data-reinscripcion]');
  if (!form) return;

  const pasos = [...form.querySelectorAll('[data-paso]')];
  const paso = (n) => pasos.find((p) => p.dataset.paso === n);
  const progreso = document.querySelector('[data-progreso]');
  const volver = document.querySelector('[data-volver]');
  const ayuda = document.querySelector('[data-ayuda]');
  const hecha = document.querySelector('[data-hecha]');
  const errorGeneral = form.querySelector('[data-error-general]');
  const enviar = form.querySelector('[data-enviar]');
  const primera = form.dataset.primera === '1';
  const cuarto = form.dataset.cuarto === '1';
  const ciclo = form.dataset.ciclo;

  let actual = 'sigue';
  let vengoDeRevisar = false;
  const historial = [];

  const valor = (name) => {
    const el = form.elements[name];
    if (!el) return '';
    if (el instanceof RadioNodeList) return el.value;
    return el.value.trim();
  };
  const textoOpcion = (name) => form.querySelector(`input[name="${CSS.escape(name)}"]:checked`)?.closest('.op')?.querySelector('strong')?.textContent ?? '';
  const sigue = () => valor('sigue') !== '0';
  const cambia = (que) => primera || valor('igual_' + que) === '0';
  const campos = (que) => [...form.querySelectorAll(`[data-editar="${que}"] input, [data-editar="${que}"] select`)];
  const cambio = (que) => campos(que).some((i) => (i.tagName === 'SELECT' ? i.value !== ([...i.options].find((o) => o.defaultSelected) || i.options[0]).value : i.value.trim() !== i.defaultValue.trim()));

  // "¿Siguen igual?": muestra los campos para corregir, o vuelve a lo que tenía la escuela
  const ajustar = (que) => {
    const ed = form.querySelector(`[data-editar="${que}"]`);
    const ver = form.querySelector(`[data-ver="${que}"]`);
    if (!ver) return;
    ed.hidden = !cambia(que);
    ver.hidden = cambia(que);
    if (!cambia(que)) campos(que).forEach((i) => { if (i.tagName === 'SELECT') [...i.options].forEach((o) => { o.selected = o.defaultSelected; }); else i.value = i.defaultValue; });
  };

  const orden = () => ['sigue', 'datos', 'adulto', ...(cuarto ? ['especialidad'] : []), 'revisar'];

  const limpiarErrores = (c) => {
    c.querySelectorAll('.error').forEach((e) => e.remove());
    c.querySelectorAll('.tiene-error').forEach((e) => e.classList.remove('tiene-error'));
    c.querySelectorAll('[aria-invalid]').forEach((e) => e.removeAttribute('aria-invalid'));
  };
  const marcarError = (campo, mensaje) => {
    const caja = form.querySelector(`[data-campo="${CSS.escape(campo)}"]`);
    if (!caja) return false;
    const ed = caja.closest('[data-editar]');
    if (ed && ed.hidden) {
      const no = form.querySelector(`input[name="igual_${ed.dataset.editar}"][value="0"]`);
      if (no) no.checked = true;
      ajustar(ed.dataset.editar);
    }
    caja.classList.add('tiene-error');
    const p = document.createElement('p');
    p.className = 'error';
    p.id = 'error-' + campo.replace(/\W+/g, '-');
    p.textContent = mensaje;
    const ref = caja.querySelector('.lb');
    if (ref && ref.tagName !== 'LEGEND') ref.after(p); else caja.prepend(p);
    caja.querySelectorAll('input, select').forEach((i) => { i.setAttribute('aria-invalid', 'true'); i.setAttribute('aria-describedby', p.id); });
    return true;
  };

  const digitos = (s) => s.replace(/\D/g, '');
  const mailOk = (m) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(m);
  const validar = (n) => {
    const err = {};
    if (n === 'datos') {
      if (!valor('domicilio')) err.domicilio = 'Escribí la calle y el número.';
      if (!valor('localidad')) err.localidad = 'Escribí la localidad.';
      if (digitos(valor('telefono')).length < 8) err.telefono = 'Escribí el celular con código de área.';
      if (!mailOk(valor('email'))) err.email = 'Escribí tu correo: ahí te mandamos el comprobante.';
    }
    if (n === 'adulto') {
      if (!valor('responsable[nombre]')) err.responsable_nombre = 'Escribí el nombre y apellido.';
      const dni = digitos(valor('responsable[dni]'));
      if (dni.length < 7 || dni.length > 8) err.responsable_dni = 'Escribí el DNI, con 7 u 8 números.';
      if (digitos(valor('responsable[telefono]')).length < 8) err.responsable_telefono = 'Escribí el celular con código de área.';
      const m = valor('responsable[email]');
      if (m && !mailOk(m)) err.responsable_email = 'Revisá el correo: falta algo.';
      if (form.elements.conformidad && !form.elements.conformidad.checked) err.conformidad = 'Hace falta que tu adulto responsable esté de acuerdo.';
    }
    if (n === 'especialidad') {
      if (!valor('especialidad_id')) err.especialidad_id = 'Elegí la especialidad.';
      else if (valor('especialidad2_id') && valor('especialidad2_id') === valor('especialidad_id')) err.especialidad2_id = 'La segunda tiene que ser otra.';
    }
    return err;
  };

  const mostrar = (n, { foco = true } = {}) => {
    actual = n;
    if (n === 'revisar') armarResumen();
    pasos.forEach((p) => p.classList.toggle('is-actual', p.dataset.paso === n));
    const parte = Number(paso(n).dataset.parte);
    if (progreso) {
      progreso.hidden = false;
      progreso.querySelectorAll('li').forEach((li) => {
        const x = Number(li.dataset.parte);
        li.classList.toggle('is-hecha', x < parte);
        li.classList.toggle('is-actual', x === parte);
        if (x === parte) li.setAttribute('aria-current', 'step'); else li.removeAttribute('aria-current');
      });
    }
    volver.hidden = historial.length === 0;
    if (foco) {
      window.scrollTo({ top: 0 });
      const h = paso(n).querySelector('h1');
      h.tabIndex = -1;
      h.focus({ preventScroll: true });
    }
  };

  const seguir = () => {
    const p = paso(actual);
    limpiarErrores(p);
    if (actual === 'sigue' && !sigue()) { form.requestSubmit(); return; }
    const err = validar(actual);
    const c = Object.keys(err);
    if (c.length) {
      c.forEach((k) => marcarError(k, err[k]));
      p.querySelector('[aria-invalid="true"], .tiene-error input')?.focus();
      return;
    }
    const lista = orden();
    let sig = lista[lista.indexOf(actual) + 1];
    if (vengoDeRevisar) { sig = 'revisar'; vengoDeRevisar = false; }
    historial.push(actual);
    mostrar(sig);
  };

  form.querySelectorAll('[data-seguir]').forEach((b) => b.addEventListener('click', seguir));
  form.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && e.target.matches('input:not([type="radio"]):not([type="checkbox"])')) { e.preventDefault(); seguir(); }
  });
  volver.addEventListener('click', () => { if (historial.length) mostrar(historial.pop()); });
  form.addEventListener('change', (e) => {
    if (e.target.name === 'igual_datos') ajustar('datos');
    if (e.target.name === 'igual_adulto') ajustar('adulto');
    const caja = e.target.closest('.tiene-error');
    if (caja && (e.target.type === 'radio' || e.target.type === 'checkbox')) limpiarErrores(caja);
  });

  const armarResumen = () => {
    const dl = form.querySelector('[data-resumen]');
    const esp = textoOpcion('especialidad_id');
    const seg = form.elements.especialidad2_id?.selectedOptions[0];
    const filas = [
      [`En ${ciclo}`, document.querySelector('.re-hoy div:last-child strong').textContent, 'sigue', false],
      ...(cuarto ? [['Especialidad', esp + (seg && seg.value ? `\nSi no hay lugar: ${seg.textContent}` : ''), 'especialidad', false]] : []),
      ['Tus datos', `${valor('domicilio')}, ${valor('localidad')}\n${valor('telefono')}\n${valor('email')}`, 'datos', !primera && cambio('datos')],
      ['Adulto responsable', `${valor('responsable[nombre]')} · ${valor('responsable[vinculo]')}\n${valor('responsable[telefono]')}`, 'adulto', !primera && cambio('adulto')],
    ];
    dl.replaceChildren(...filas.map(([k, v, destino, cambiado]) => {
      const fila = document.createElement('div');
      const dt = document.createElement('dt'); dt.textContent = k;
      const dd = document.createElement('dd'); dd.className = 're-resumen__valor'; dd.textContent = v;
      if (cambiado) { const s = document.createElement('span'); s.className = 're-cambio'; s.textContent = 'Lo cambiaste'; dd.append(s); }
      const b = document.createElement('button');
      b.type = 'button'; b.className = 'link'; b.textContent = 'Cambiar';
      b.setAttribute('aria-label', `Cambiar ${k.toLowerCase()}`);
      b.addEventListener('click', () => { vengoDeRevisar = true; historial.push('revisar'); mostrar(destino); });
      fila.append(dt, dd, b);
      return fila;
    }));
  };

  const pasoDeCampo = (c) => form.querySelector(`[data-campo="${CSS.escape(c)}"]`)?.closest('[data-paso]')?.dataset.paso;

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (actual !== 'revisar' && sigue()) { seguir(); return; }
    errorGeneral.hidden = true;
    const datos = new FormData(form);
    datos.delete('igual_datos'); datos.delete('igual_adulto');
    if (!sigue()) {
      [...datos.keys()].filter((k) => !['_csrf', 'sigue'].includes(k)).forEach((k) => datos.delete(k));
    } else {
      datos.set('responsable[dni]', digitos(valor('responsable[dni]')));
      if (!datos.get('especialidad2_id')) datos.delete('especialidad2_id');
    }
    enviar.disabled = true;
    enviar.textContent = 'Enviando…';
    let r, cuerpo = {};
    try {
      r = await fetch(form.action, { method: 'POST', body: datos, headers: { Accept: 'application/json' } });
      cuerpo = await r.json().catch(() => ({}));
    } catch { r = null; }
    if (r && r.ok) { window.location.reload(); return; }
    enviar.disabled = false;
    enviar.textContent = 'Confirmar reinscripción';
    if (r && r.status === 422 && cuerpo.errores) {
      limpiarErrores(form);
      const c = Object.keys(cuerpo.errores);
      const destino = c.map(pasoDeCampo).find(Boolean);
      if (destino) {
        c.forEach((k) => marcarError(k, cuerpo.errores[k]));
        if (destino !== 'sigue') { vengoDeRevisar = true; historial.push('revisar'); }
        mostrar(destino);
        return;
      }
      errorGeneral.textContent = Object.values(cuerpo.errores).join(' ');
    } else {
      errorGeneral.textContent = cuerpo.error || 'No se pudo enviar. Revisá la conexión y probá de nuevo en un rato.';
    }
    if (actual !== 'revisar') mostrar('revisar');
    errorGeneral.className = 'error fi-error-general';
    errorGeneral.hidden = false;
  });

  // Ya la mandó: "Cambiar algo" vuelve a abrir el formulario desde el principio
  document.querySelectorAll('[data-rehacer]').forEach((b) => b.addEventListener('click', () => {
    hecha.hidden = true;
    form.hidden = false;
    if (ayuda) ayuda.hidden = false;
    document.querySelector('.fi-cuerpo').classList.remove('re-cuerpo--ancho');
    if (b.closest('[data-hecha]').querySelector('.re-ok') === null) form.querySelector('input[name="sigue"][value="1"]').checked = true;
    mostrar('sigue');
  }));

  form.classList.add('js-pasos');
  ajustar('datos');
  ajustar('adulto');
  if (form.hidden) { volver.hidden = true; return; }
  mostrar('sigue', { foco: false });
})();
