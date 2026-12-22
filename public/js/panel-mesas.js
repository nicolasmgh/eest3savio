// Panel · A mesas: botones que abren la fila de abajo (poner fecha, ver anotados) (el selector de mesas lo maneja panel.js).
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
})();
