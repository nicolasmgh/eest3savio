// Nav transparente sobre el hero: pasa a blanco al scrollear.
(() => {
  const nav = document.querySelector('[data-nav].site-nav--overlay');
  if (!nav) return;
  const update = () => nav.classList.toggle('is-solid', window.scrollY > 40);
  update();
  window.addEventListener('scroll', update, { passive: true });
})();

// Botón de pausa del video de fondo (accesibilidad).
(() => {
  const video = document.querySelector('[data-hero-video]');
  const btn = document.querySelector('[data-hero-pause]');
  if (!video || !btn) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) video.pause();
  const sync = () => {
    const paused = video.paused;
    btn.textContent = paused ? '▶' : '❚❚';
    btn.setAttribute('aria-label', paused ? 'Reproducir video de fondo' : 'Pausar video de fondo');
  };
  btn.addEventListener('click', () => { video.paused ? video.play() : video.pause(); });
  video.addEventListener('play', sync);
  video.addEventListener('pause', sync);
  sync();
})();
