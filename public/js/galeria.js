// Galería: "Cargar más" suma la página siguiente al mosaico; en un álbum, el visor muestra las fotos grandes.
// Sin JS, "Cargar más" va a la página siguiente y cada foto abre el archivo.
(() => {
  const mosaico = document.querySelector('[data-mosaico]');
  document.addEventListener('click', async (e) => {
    const mas = e.target.closest('[data-mas]');
    if (!mas || !mosaico) return;
    e.preventDefault();
    mas.setAttribute('aria-busy', 'true');
    try {
      const r = await fetch(mas.href);
      const doc = new DOMParser().parseFromString(await r.text(), 'text/html');
      const nuevos = [...doc.querySelectorAll('[data-mosaico] > li')];
      const primero = nuevos[0]?.querySelector('a');
      mosaico.append(...nuevos);
      const otro = doc.querySelector('[data-mas]');
      if (otro) { mas.href = otro.href; mas.removeAttribute('aria-busy'); } else { mas.parentElement.remove(); }
      primero?.focus();
    } catch {
      window.location.href = mas.href;
    }
  });

  const visor = document.querySelector('.visor');
  if (!visor || typeof visor.showModal !== 'function') return;
  const links = [...document.querySelectorAll('[data-visor]')];
  const img = visor.querySelector('[data-visor-img]');
  const alt = visor.querySelector('[data-visor-alt]');
  const n = visor.querySelector('[data-visor-n]');
  let actual = 0;
  let origen = null;

  const mostrar = (i) => {
    actual = (i + links.length) % links.length;
    const foto = links[actual].querySelector('img');
    img.src = links[actual].href;
    img.alt = foto.alt;
    alt.textContent = foto.alt;
    n.textContent = `${actual + 1} de ${links.length}`;
  };

  links.forEach((a, i) => a.addEventListener('click', (e) => {
    e.preventDefault();
    origen = a;
    mostrar(i);
    visor.showModal();
  }));
  visor.querySelector('[data-visor-ant]').addEventListener('click', () => mostrar(actual - 1));
  visor.querySelector('[data-visor-sig]').addEventListener('click', () => mostrar(actual + 1));
  visor.querySelector('[data-visor-cerrar]').addEventListener('click', () => visor.close());
  visor.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') mostrar(actual - 1);
    if (e.key === 'ArrowRight') mostrar(actual + 1);
  });
  visor.addEventListener('close', () => origen?.focus());
  if (links.length < 2) visor.querySelectorAll('[data-visor-ant], [data-visor-sig]').forEach((b) => { b.hidden = true; });
})();
