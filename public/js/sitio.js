// Comportamiento común del sitio.
(() => {
  const nav = document.querySelector('[data-nav]');
  if (!nav) return;

  // Nav transparente sobre el hero: al pasar el hero queda fija y blanca.
  if (nav.classList.contains('nav-wrap--sobre')) {
    const umbral = () => Math.max(120, (document.querySelector('.hero')?.offsetHeight || 0) - nav.offsetHeight);
    const actualizar = () => nav.classList.toggle('is-fija', window.scrollY > umbral());
    window.addEventListener('scroll', actualizar, { passive: true });
    actualizar();
  }

  // Mega menús: se abren con el mouse encima o al llegar con Tab; el link de la
  // sección sigue navegando al hacer clic. Escape cierra.
  const items = [...nav.querySelectorAll('[data-mega-item]')].filter((li) => li.querySelector('[data-mega]'));
  let abierto = null;
  let timer = null;
  let sinReabrir = false; // tras Escape, el foco vuelve al link sin reabrir

  const abrir = (li) => {
    clearTimeout(timer);
    if (abierto === li) return;
    if (abierto) {
      // Cambio directo entre mega menús: sin transición por un cuadro
      nav.classList.add('is-cambiando');
      cerrar(abierto);
      requestAnimationFrame(() => requestAnimationFrame(() => nav.classList.remove('is-cambiando')));
    }
    abierto = li;
    li.classList.add('is-abierto');
    li.querySelector('[aria-controls]').setAttribute('aria-expanded', 'true');
    nav.classList.add('is-mega');
  };
  const cerrar = (li) => {
    li.classList.remove('is-abierto');
    li.querySelector('[aria-controls]').setAttribute('aria-expanded', 'false');
    if (abierto === li) { abierto = null; nav.classList.remove('is-mega'); }
  };
  // Margen para cruzar del link al panel sin que se cierre.
  const cerrarLuego = (li) => { clearTimeout(timer); timer = setTimeout(() => cerrar(li), 150); };

  items.forEach((li) => {
    li.addEventListener('pointerenter', (e) => { if (e.pointerType === 'mouse') abrir(li); });
    li.addEventListener('pointerleave', (e) => { if (e.pointerType === 'mouse') cerrarLuego(li); });
    li.addEventListener('focusin', () => { if (!sinReabrir) abrir(li); });
    li.addEventListener('focusout', (e) => { if (!li.contains(e.relatedTarget)) cerrar(li); });
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && abierto) {
      const link = abierto.querySelector('[aria-controls]');
      cerrar(abierto);
      sinReabrir = true;
      link.focus({ preventScroll: true });
      sinReabrir = false;
    }
  });
})();
