// Prácticas: el calendario de 200 horas se rearma al elegir cuántas horas por día.
(() => {
  const caja = document.querySelector('[data-horas]');
  if (!caja) return;
  const total = Number(caja.dataset.horas);
  const colores = ['var(--sobre-oscuro)', 'var(--sobre-oscuro-2)', 'var(--azul)', 'var(--navy)'];
  const sem = caja.querySelector('[data-sem]');
  const cal = caja.querySelector('[data-cal]');
  const botones = [...caja.querySelectorAll('[data-hora]')];

  const dibujar = (h) => {
    const dias = Math.ceil(total / h);
    const semanas = Math.ceil(dias / 5);
    sem.replaceChildren(...Array.from({ length: dias }, (_, i) => {
      const c = document.createElement('span');
      c.style.background = colores[Math.min(3, Math.floor((i * h) / 50))];
      return c;
    }));
    caja.querySelector('[data-h]').textContent = h;
    caja.querySelector('[data-semanas]').textContent = semanas + ' semanas';
    cal.setAttribute('aria-label', `${dias} días de práctica de ${h} horas, repartidos en ${semanas} semanas`);
    botones.forEach((b) => b.setAttribute('aria-pressed', String(Number(b.dataset.hora) === h)));
  };
  botones.forEach((b) => b.addEventListener('click', () => dibujar(Number(b.dataset.hora))));
})();
