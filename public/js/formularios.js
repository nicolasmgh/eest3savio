// Formularios y anexos: filtro por grupo. Sin JS se ven todos (los botones quedan ocultos).
(() => {
  const filtros = document.querySelector('[data-filtros]');
  if (!filtros) return;
  const grupos = [...document.querySelectorAll('[data-grupo-id]')];
  filtros.hidden = false;
  filtros.addEventListener('click', (e) => {
    const b = e.target.closest('[data-grupo]');
    if (!b) return;
    filtros.querySelectorAll('[data-grupo]').forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
    grupos.forEach((g) => { g.hidden = b.dataset.grupo !== '' && g.dataset.grupoId !== b.dataset.grupo; });
  });
})();
