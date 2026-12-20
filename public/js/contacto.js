// Contacto: el motivo elegido cambia "Lo recibe"; envío por fetch con errores al lado de cada campo.
(() => {
  const form = document.querySelector('[data-contacto]');
  if (!form) return;
  const quien = document.querySelector('[data-recibe]');
  const que = document.querySelector('[data-recibe-que]');
  const listo = document.querySelector('[data-listo]');
  const errorGeneral = form.querySelector('[data-error-general]');
  const enviar = form.querySelector('button[type="submit"]');

  const motivo = () => {
    const r = form.querySelector('input[name="asunto"]:checked');
    if (!r) return;
    quien.textContent = r.dataset.quien;
    que.textContent = r.dataset.que;
  };
  form.addEventListener('change', (e) => { if (e.target.name === 'asunto') motivo(); });
  motivo();

  const limpiar = () => {
    form.querySelectorAll('.tiene-error').forEach((c) => c.classList.remove('tiene-error'));
    form.querySelectorAll('[data-error-campo]').forEach((p) => p.remove());
    errorGeneral.hidden = true;
  };
  const marcar = (campo, texto) => {
    const caja = form.querySelector(`[data-campo="${campo}"]`);
    if (!caja) return false;
    caja.classList.add('tiene-error');
    const p = document.createElement('p');
    p.className = 'error';
    p.dataset.errorCampo = '';
    p.id = `error-${campo}`;
    p.textContent = texto;
    caja.querySelector('.lb').after(p);
    caja.querySelector('input:not([type="hidden"]):not([type="radio"]), textarea')?.setAttribute('aria-describedby', p.id);
    return true;
  };
  const enfocarError = () => form.querySelector('.tiene-error input:not([type="hidden"]), .tiene-error textarea')?.focus();

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    limpiar();
    const errores = {};
    if (!form.nombre.value.trim()) errores.nombre = 'Decinos tu nombre.';
    if (!form.email.value.trim()) errores.email = 'Dejanos un correo para responderte.';
    else if (!form.email.checkValidity()) errores.email = 'Revisá el correo: falta algo (por ejemplo, la @).';
    if (form.mensaje.value.trim().length < 5) errores.mensaje = 'Contanos tu consulta (al menos unas palabras).';
    if (Object.keys(errores).length) {
      Object.entries(errores).forEach(([c, t]) => marcar(c, t));
      enfocarError();
      return;
    }

    enviar.disabled = true;
    let r = null;
    let cuerpo = {};
    try {
      r = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
      cuerpo = await r.json().catch(() => ({}));
    } catch { r = null; }
    enviar.disabled = false;

    if (r && r.ok) {
      form.hidden = true;
      listo.querySelector('[data-listo-texto]').textContent = cuerpo.mensaje || 'Recibimos tu consulta.';
      listo.hidden = false;
      listo.focus();
      return;
    }
    if (r && r.status === 422 && cuerpo.errores) {
      const sueltos = Object.entries(cuerpo.errores).filter(([c, t]) => !marcar(c, t)).map(([, t]) => t);
      if (!sueltos.length) { enfocarError(); return; }
      errorGeneral.textContent = sueltos.join(' ');
    } else {
      errorGeneral.textContent = cuerpo.error || 'No se pudo enviar. Revisá la conexión y probá de nuevo en un rato.';
    }
    errorGeneral.hidden = false;
  });

  listo.querySelector('[data-otra]').addEventListener('click', () => {
    form.mensaje.value = '';
    listo.hidden = true;
    form.hidden = false;
    form.mensaje.focus();
  });
})();
