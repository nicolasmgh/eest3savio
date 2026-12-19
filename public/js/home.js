// Home: video de fondo y tira de fotos arrastrable.
(() => {
  const reducir = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Video de fondo: en loop, sin sonido, sin controles. Con "reducir movimiento" queda el póster.
  const video = document.querySelector('[data-video-fondo]');
  if (video && !reducir) {
    video.muted = true;
    const p = video.play();
    if (p && p.catch) p.catch(() => {});
  }

  // Tira de la galería
  const tira = document.querySelector('[data-tira]');
  if (!tira) return;
  const marco = tira.parentElement;
  const cursor = marco.querySelector('[data-cursor]');
  const prev = document.querySelector('[data-tira-prev]');
  const next = document.querySelector('[data-tira-next]');

  const estadoFlechas = () => {
    const max = tira.scrollWidth - tira.clientWidth - 4;
    prev.setAttribute('aria-disabled', String(tira.scrollLeft < 4));
    next.setAttribute('aria-disabled', String(tira.scrollLeft > max));
  };
  const mover = (dir) => tira.scrollBy({ left: dir * tira.clientWidth * 0.6, behavior: reducir ? 'auto' : 'smooth' });
  prev.addEventListener('click', () => mover(-1));
  next.addEventListener('click', () => mover(1));
  tira.addEventListener('scroll', estadoFlechas, { passive: true });
  window.addEventListener('resize', estadoFlechas);
  estadoFlechas();

  // Arrastre con el mouse
  let abajo = false, movio = false, x0 = 0, scroll0 = 0;
  tira.addEventListener('pointerdown', (e) => {
    if (e.pointerType !== 'mouse' || e.button !== 0) return;
    abajo = true; movio = false; x0 = e.clientX; scroll0 = tira.scrollLeft;
    cursor.classList.add('is-arrastrando');
  });
  window.addEventListener('pointermove', (e) => {
    if (!abajo) return;
    const dx = e.clientX - x0;
    if (Math.abs(dx) > 5) movio = true;
    tira.scrollLeft = scroll0 - dx;
  });
  window.addEventListener('pointerup', () => {
    if (!abajo) return;
    abajo = false;
    cursor.classList.remove('is-arrastrando');
  });
  // Si se arrastró, el soltar no abre el link.
  tira.addEventListener('click', (e) => {
    if (movio) { e.preventDefault(); e.stopPropagation(); movio = false; }
  }, true);
  tira.addEventListener('dragstart', (e) => e.preventDefault());

  // Círculo "Arrastrá" que sigue al mouse
  tira.addEventListener('pointermove', (e) => {
    if (e.pointerType !== 'mouse') return;
    const r = marco.getBoundingClientRect();
    cursor.style.left = (e.clientX - r.left) + 'px';
    cursor.style.top = (e.clientY - r.top) + 'px';
    cursor.classList.add('is-visible');
  });
  tira.addEventListener('pointerleave', () => cursor.classList.remove('is-visible'));
})();
