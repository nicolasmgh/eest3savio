// Expotécnica · La calle: elegir un puesto muestra su panel (siempre hay uno elegido).
(() => {
  const caja = document.querySelector('[data-puestos]');
  if (!caja) return;
  const botones = [...caja.querySelectorAll('button[aria-controls]')];
  botones.forEach((b) => b.addEventListener('click', () => {
    botones.forEach((o) => {
      const on = o === b;
      o.setAttribute('aria-pressed', String(on));
      document.getElementById(o.getAttribute('aria-controls')).hidden = !on;
    });
  }));
})();
