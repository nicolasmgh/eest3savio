// Panel · Reinscripciones: textos de aviso con lo que respondió el backend y el bloque "Falta un papel" de la ficha.
(() => {
  const plural = (n, uno, varios) => `${n} ${n === 1 ? uno : varios}`;

  // panel.js lee data-ok después de este evento: acá se completa con los números
  document.addEventListener('panel:ok', (e) => {
    const form = e.target;
    const d = e.detail || {};
    if (form.matches('[data-rn-avisar]')) {
      const sin = d.sin_correo ? ` ${plural(d.sin_correo, 'no tiene', 'no tienen')} correo cargado.` : '';
      form.dataset.ok = d.avisados ? `Les mandamos el correo a ${plural(d.avisados, 'estudiante', 'estudiantes')}.${sin}` : `No había a quién avisar.${sin}`;
    }
    if (form.matches('[data-rn-juntas]')) {
      form.dataset.ok = d.confirmadas ? `Confirmamos ${plural(d.confirmadas, 'reinscripción', 'reinscripciones')}.` : 'No había ninguna sin cambios para confirmar.';
    }
  });

  // Ficha: "Falta un papel" abre el bloque para escribir qué falta
  document.querySelectorAll('[data-rn-falta-abrir]').forEach((b) => {
    const caja = document.querySelector('[data-rn-falta]');
    if (!caja) return;
    b.addEventListener('click', () => {
      caja.hidden = !caja.hidden;
      b.setAttribute('aria-expanded', String(!caja.hidden));
      if (!caja.hidden) caja.querySelector('textarea')?.focus();
    });
  });
})();
