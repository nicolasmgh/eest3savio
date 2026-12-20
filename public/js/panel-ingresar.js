// Panel · Ingresar: botón "Ver" de la contraseña.
(() => {
  const b = document.querySelector('[data-ver-pass]');
  const input = document.getElementById(b?.getAttribute('aria-controls') || '');
  if (!b || !input) return;
  b.addEventListener('click', () => {
    const ver = input.type === 'password';
    input.type = ver ? 'text' : 'password';
    b.textContent = ver ? 'Ocultar' : 'Ver';
    b.setAttribute('aria-pressed', String(ver));
    input.focus();
  });
})();
