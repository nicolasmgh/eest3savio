// Suscripción por correo: envío por fetch y respuesta en el mismo lugar.
// Si el bloque tiene [data-sus-antes] / [data-sus-despues] (diseño Suscripcion-Avisos), al enviar
// cambia a "Revisá tu correo"; "probá con otro correo" vuelve al formulario.
(() => {
  document.querySelectorAll('[data-suscripcion]').forEach((form) => {
    const msj = form.querySelector('[data-suscripcion-msj]');
    const boton = form.querySelector('button[type="submit"]');
    const bloque = form.closest('[data-sus-bloque]');
    const decir = (texto, error) => {
      msj.textContent = texto;
      msj.classList.toggle('suscribir__msj--error', Boolean(error));
      msj.hidden = false;
    };
    const mostrar = (despues) => {
      bloque.querySelectorAll('[data-sus-antes]').forEach((el) => { el.hidden = despues; });
      bloque.querySelectorAll('[data-sus-despues]').forEach((el) => { el.hidden = !despues; });
    };
    if (bloque) {
      bloque.querySelector('[data-sus-otro]')?.addEventListener('click', () => {
        mostrar(false);
        msj.hidden = true;
        form.email.focus();
      });
    }
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!form.email.checkValidity()) {
        decir('Revisá el correo: falta algo (por ejemplo, la @).', true);
        form.email.focus();
        return;
      }
      boton.disabled = true;
      let r = null;
      let cuerpo = {};
      try {
        r = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        cuerpo = await r.json().catch(() => ({}));
      } catch { r = null; }
      boton.disabled = false;
      if (r && r.ok) {
        if (bloque) {
          bloque.querySelectorAll('[data-sus-correo]').forEach((el) => { el.textContent = form.email.value.trim(); });
          msj.hidden = true;
          mostrar(true);
          bloque.querySelector('.sus-revisa')?.focus();
        } else {
          decir(cuerpo.mensaje || 'Te mandamos un mail para confirmar la suscripción.', false);
        }
        form.email.value = '';
        return;
      }
      const errores = cuerpo.errores ? Object.values(cuerpo.errores).join(' ') : '';
      decir(errores || cuerpo.error || 'No se pudo enviar. Probá de nuevo en un rato.', true);
    });
  });
})();
