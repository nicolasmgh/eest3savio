// Panel · A mesas: botones que abren la fila de abajo (poner fecha, ver anotados), avisos con números
// y "elegir todas" en Para revisar (el selector de mesas lo maneja panel.js).
(() => {
  document.querySelectorAll('.pm-tabla button[aria-controls]').forEach((b) => b.addEventListener('click', () => {
    const fila = document.getElementById(b.getAttribute('aria-controls'));
    const abrir = fila.hidden;
    fila.hidden = !abrir;
    b.setAttribute('aria-expanded', String(abrir));
    if (b.dataset.textoAbierto) {
      b.dataset.textoCerrado ??= b.textContent;
      b.textContent = abrir ? b.dataset.textoAbierto : b.dataset.textoCerrado;
    }
    if (abrir) fila.querySelector('input')?.focus();
  }));

  // Cambio de fecha: cuántos se enteraron por correo (panel.js lee data-ok después de este evento)
  document.addEventListener('panel:ok', (e) => {
    const f = e.target;
    if (f.matches('[data-pm-fecha]') && e.detail?.avisados) {
      f.dataset.ok = `Fecha guardada. Avisamos a ${e.detail.avisados} ${e.detail.avisados === 1 ? 'persona' : 'personas'}.`;
    }
    if (f.matches('[data-pm-revisar]') && 'cambiadas' in (e.detail || {})) {
      const n = e.detail.cambiadas;
      const que = f.dataset.accion === 'borrar' ? 'Borramos' : 'Confirmamos';
      f.dataset.ok = n ? `${que} ${n} ${n === 1 ? 'inscripción' : 'inscripciones'}.` : 'No elegiste ninguna.';
    }
  });

  // Para revisar: qué botón se tocó (para el aviso) y elegir todas
  document.querySelector('[data-pm-revisar]')?.addEventListener('submit', (e) => {
    e.currentTarget.dataset.accion = e.submitter?.value || '';
  }, true);
  const todas = document.querySelector('[data-pm-todas]');
  todas?.addEventListener('change', () => {
    todas.closest('form').querySelectorAll('input[name="ids[]"]').forEach((c) => { c.checked = todas.checked; });
  });
})();
