// Empresas: las vías eligen el motivo de la carta; el motivo cambia los textos de la carta; envío por fetch.
(() => {
  const form = document.querySelector('[data-carta]');
  if (!form) return;
  const motivos = JSON.parse(form.dataset.motivos);
  const listo = document.querySelector('[data-listo]');
  const error = form.querySelector('[data-error]');
  const enviar = form.querySelector('button[type="submit"]');

  const cambiar = () => {
    const [nexo, antes, detalle] = motivos[form.motivo.value];
    form.querySelector('[data-nexo]').textContent = nexo;
    form.querySelector('[data-antes]').textContent = antes;
    form.detalle.placeholder = detalle;
    form.detalle.setAttribute('aria-label', detalle);
  };
  form.motivo.addEventListener('change', cambiar);

  document.querySelectorAll('[data-motivo]').forEach((a) => a.addEventListener('click', () => {
    form.motivo.value = a.dataset.motivo;
    cambiar();
    listo.hidden = true;
    form.hidden = false;
    setTimeout(() => form.empresa.focus({ preventScroll: true }), 400);
  }));

  const mostrarError = (texto, campos) => {
    campos.forEach((c) => form[c]?.setAttribute('aria-invalid', 'true'));
    error.textContent = texto;
    error.hidden = false;
    (campos.length ? form[campos[0]] : null)?.focus();
  };
  form.addEventListener('input', (e) => e.target.removeAttribute('aria-invalid'));

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    form.querySelectorAll('[aria-invalid]').forEach((c) => c.removeAttribute('aria-invalid'));
    error.hidden = true;
    const vacios = ['empresa', 'localidad', 'rubro', 'nombre', 'email'].filter((c) => !form[c].value.trim());
    if (vacios.length) {
      mostrarError('Completá los espacios marcados para que podamos responderte.', vacios);
      return;
    }
    if (!form.email.checkValidity()) {
      mostrarError('Revisá el correo: falta algo (por ejemplo, la @).', ['email']);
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
      listo.hidden = false;
      listo.focus();
      return;
    }
    if (r && r.status === 422 && cuerpo.errores) {
      mostrarError(Object.values(cuerpo.errores).join(' '), Object.keys(cuerpo.errores));
    } else {
      mostrarError(cuerpo.error || 'No se pudo enviar. Revisá la conexión y probá de nuevo en un rato.', []);
    }
  });

  listo.querySelector('[data-otra]').addEventListener('click', () => {
    form.reset();
    cambiar();
    listo.hidden = true;
    form.hidden = false;
    form.empresa.focus();
  });
})();
