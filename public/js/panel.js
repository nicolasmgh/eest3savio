// Panel de gestión: los formularios con data-panel se mandan con fetch (el backend responde JSON).
// - Éxito: va a data-volver (si hay) o recarga, y muestra el aviso data-ok.
// - 422: marca cada campo con su error (busca [data-campo="nombre"] o el input con ese name).
// - Sesión vencida (419) o sin sesión (401): avisa sin tocar lo escrito (el token nuevo lo pone sesion.js).
// - data-confirmar="¿Seguro…?": pide confirmación antes de mandar (borrar). Vale en el form o en el botón.
(() => {
  const aviso = document.querySelector('.pn-aviso');
  const avisar = (texto, error = false) => {
    if (!aviso) return;
    aviso.textContent = texto;
    aviso.classList.toggle('pn-aviso--error', error);
    aviso.hidden = false;
    clearTimeout(avisar.t);
    avisar.t = setTimeout(() => { aviso.hidden = true; }, 4000);
  };
  // Aviso que quedó pendiente de la página anterior (después de guardar y volver)
  const pendiente = sessionStorage.getItem('pn-aviso');
  if (pendiente) { sessionStorage.removeItem('pn-aviso'); avisar(pendiente); }
  window.panelAvisar = avisar;

  const limpiar = (form) => {
    form.querySelectorAll('.tiene-error').forEach((c) => c.classList.remove('tiene-error'));
    form.querySelectorAll('[data-error-campo]').forEach((p) => p.remove());
  };
  const marcar = (form, campo, texto) => {
    const base = campo.replace(/\[.*$/, '');
    const caja = form.querySelector(`[data-campo="${campo}"], [data-campo="${base}"]`)
      || form.querySelector(`[name="${base}"], [name="${base}[]"]`)?.closest('.campo, div');
    if (!caja) return false;
    caja.classList.add('tiene-error');
    const p = document.createElement('p');
    p.className = 'error';
    p.dataset.errorCampo = '';
    p.textContent = texto;
    const lb = caja.querySelector('.lb');
    if (lb) lb.after(p); else caja.prepend(p);
    return true;
  };

  async function enviar(form, submitter) {
    const confirmar = submitter?.dataset.confirmar || form.dataset.confirmar;
    if (confirmar && !window.confirm(confirmar)) return;
    limpiar(form);
    const datos = new FormData(form, submitter);
    if (!datos.has('_csrf')) datos.append('_csrf', document.querySelector('[data-csrf]')?.dataset.csrf || '');
    const botones = form.querySelectorAll('button[type="submit"]');
    botones.forEach((b) => { b.disabled = true; });
    let r = null;
    let cuerpo = {};
    try {
      r = await fetch(submitter?.getAttribute('formaction') || form.action, { method: 'POST', body: datos, headers: { Accept: 'application/json' } });
      if (r.redirected && r.url.includes('/admin/ingresar')) { window.location.href = r.url; return; }
      cuerpo = await r.json().catch(() => ({}));
    } catch { r = null; }
    botones.forEach((b) => { b.disabled = false; });

    if (r && r.ok) {
      form.dispatchEvent(new CustomEvent('panel:ok', { detail: cuerpo, bubbles: true }));
      if (form.dataset.quedarse !== undefined) { avisar(form.dataset.ok || 'Listo.'); return; }
      sessionStorage.setItem('pn-aviso', submitter?.dataset.ok || form.dataset.ok || 'Guardado.');
      let volver = submitter?.dataset.volver || form.dataset.volver;
      if (volver) {
        if (cuerpo.id) volver = volver.replace('{id}', cuerpo.id);
        window.location.href = volver;
      } else {
        window.location.reload();
      }
      return;
    }
    if (r && r.status === 422 && cuerpo.errores) {
      const sueltos = Object.entries(cuerpo.errores).filter(([c, t]) => !marcar(form, c, t)).map(([, t]) => t);
      avisar(sueltos.length ? sueltos.join(' ') : 'Revisá los campos marcados.', true);
      form.querySelector('.tiene-error input:not([type="hidden"]), .tiene-error textarea, .tiene-error select')?.focus();
      return;
    }
    // 419: sesion.js ya cambió el token; 401: entró en otra pestaña. En los dos casos lo escrito queda.
    if (r && (r.status === 419 || r.status === 401)) { avisar(cuerpo.error || 'Volvé a tocar el botón para guardarlo: lo que escribiste sigue acá.', true); return; }
    if (r && r.status === 403) { avisar('No tenés permiso para esto.', true); return; }
    avisar(cuerpo.error || 'No se pudo guardar. Revisá la conexión y probá de nuevo.', true);
  }

  // Inputs de archivo que mandan su formulario apenas se elige (Reemplazar PDF)
  document.addEventListener('change', (e) => {
    if (e.target.matches('[data-enviar-al-elegir]') && e.target.files.length) e.target.form.requestSubmit();
  });
  // Selects que aplican apenas se elige (curso en Usuarios, área de un mensaje)
  document.addEventListener('change', (e) => {
    // (los formularios data-panel pasan por fetch, así que se piden con requestSubmit)
    if (e.target.matches('[data-enviar-al-cambiar]')) {
      const f = e.target.form;
      if (f.matches('[data-panel]')) f.requestSubmit(); else f.submit();
    }
  });
  // Nombre del PDF elegido
  document.addEventListener('change', (e) => {
    if (!e.target.matches('[data-pdf-input]') || !e.target.files.length) return;
    const n = e.target.closest('label').querySelector('[data-pdf-nombre]');
    if (n) n.textContent = e.target.files[0].name;
  });

  document.addEventListener('submit', (e) => {
    const form = e.target.closest('form[data-panel]');
    if (!form) return;
    e.preventDefault();
    enviar(form, e.submitter);
  });

})();
