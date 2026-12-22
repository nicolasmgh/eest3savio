// Ayudanos a mejorar: envío por fetch, errores al lado de cada campo y el correo solo si no es anónima.
(() => {
  const form = document.querySelector('[data-sugerencia]');
  if (!form) return;
  const listo = document.querySelector('[data-listo]');
  const anonima = form.querySelector('#su-anonima');
  const email = form.querySelector('[data-su-email]');
  const errorGeneral = form.querySelector('[data-error-general]');
  const enviar = form.querySelector('button[type="submit"]');

  const avisoAnonima = form.querySelector('[data-su-aviso-anonima]');
  const ajustarEmail = () => { email.hidden = anonima.checked; if (avisoAnonima) avisoAnonima.hidden = !anonima.checked; };
  anonima.addEventListener('change', () => {
    ajustarEmail();
    if (!anonima.checked) email.querySelector('input').focus();
  });
  ajustarEmail();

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
    const lb = caja.querySelector('.lb');
    lb.after(p);
    caja.querySelector('input:not([type="hidden"]), textarea')?.setAttribute('aria-describedby', p.id);
    return true;
  };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    limpiar();
    const errores = {};
    if (form.texto.value.trim().length < 5) errores.texto = 'Contanos qué pasó (al menos unas palabras).';
    if (!anonima.checked && !form.email.value.trim()) errores.email = 'Dejanos un correo para responderte, o marcá "Enviar de forma anónima".';
    else if (!anonima.checked && !form.email.checkValidity()) errores.email = 'Revisá el correo: falta algo (por ejemplo, la @).';
    if (Object.keys(errores).length) {
      Object.entries(errores).forEach(([c, t]) => marcar(c, t));
      form.querySelector('.tiene-error input:not([type="hidden"]), .tiene-error textarea')?.focus();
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
      listo.querySelector('[data-listo-texto]').textContent = cuerpo.mensaje || 'Lo vamos a revisar.';
      listo.hidden = false;
      listo.focus();
      return;
    }
    if (r && r.status === 422 && cuerpo.errores) {
      const sueltos = Object.entries(cuerpo.errores).filter(([c, t]) => !marcar(c, t)).map(([, t]) => t);
      if (!sueltos.length) {
        form.querySelector('.tiene-error input:not([type="hidden"]), .tiene-error textarea')?.focus();
        return;
      }
      errorGeneral.textContent = sueltos.join(' ');
    } else {
      errorGeneral.textContent = cuerpo.error || 'No se pudo enviar. Revisá la conexión y probá de nuevo en un rato.';
    }
    errorGeneral.hidden = false;
  });

  listo.querySelector('[data-otra]').addEventListener('click', () => {
    form.reset();
    ajustarEmail();
    listo.hidden = true;
    form.hidden = false;
    form.texto.focus();
  });
})();
