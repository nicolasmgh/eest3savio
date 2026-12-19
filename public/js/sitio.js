// Comportamiento común del sitio.
(() => {
  // Nav transparente sobre el hero: al pasar el hero queda fija y blanca.
  const nav = document.querySelector('[data-nav].nav-wrap--sobre');
  if (nav) {
    const umbral = () => Math.max(120, (document.querySelector('.hero')?.offsetHeight || 0) - nav.offsetHeight);
    const actualizar = () => nav.classList.toggle('is-fija', window.scrollY > umbral());
    window.addEventListener('scroll', actualizar, { passive: true });
    actualizar();
  }
})();
