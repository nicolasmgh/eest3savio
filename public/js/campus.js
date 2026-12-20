// Campus · Cambiar contraseña: "Ver" y las reglas que se tildan mientras escribís.
(() => {
  const ver = document.querySelector('[data-ver-pass]');
  const input = document.getElementById(ver?.getAttribute('aria-controls') || '');
  if (ver && input) {
    ver.addEventListener('click', () => {
      const mostrar = input.type === 'password';
      input.type = mostrar ? 'text' : 'password';
      ver.textContent = mostrar ? 'Ocultar' : 'Ver';
      ver.setAttribute('aria-pressed', String(mostrar));
      input.focus();
    });
  }
  const reglas = document.querySelector('.cc-reglas');
  if (!input || !reglas) return;
  const min = Number(input.getAttribute('minlength')) || 8;
  const marcar = () => {
    const v = input.value;
    const letra = /\p{L}/u.test(v);
    const ok = { largo: [...v].length >= min, mezcla: letra && /\d/.test(v), dni: letra }; // el DNI son solo números
    reglas.querySelectorAll('[data-regla]').forEach((li) => li.classList.toggle('cc-ok', ok[li.dataset.regla]));
  };
  input.addEventListener('input', marcar);
  marcar();
})();
