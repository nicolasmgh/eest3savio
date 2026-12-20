// Preguntas frecuentes: el buscador filtra mientras escribís. Sin JS se ven todas.
(() => {
  const form = document.querySelector('[data-faq-buscar]');
  if (!form) return;
  const input = form.querySelector('input');
  const grupos = [...document.querySelectorAll('[data-faq-grupo]')];
  const nada = document.querySelector('[data-faq-nada]');
  const normal = (s) => s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');

  const filtrar = () => {
    const palabras = normal(input.value.trim()).split(/\s+/).filter(Boolean);
    let hay = 0;
    grupos.forEach((g) => {
      let visibles = 0;
      g.querySelectorAll('details').forEach((d) => {
        const texto = normal(d.textContent);
        const ok = palabras.every((p) => texto.includes(p));
        d.hidden = !ok;
        if (ok) visibles++;
        if (palabras.length && ok) d.open = true;
      });
      g.hidden = visibles === 0;
      hay += visibles;
    });
    if (nada) nada.hidden = hay > 0 || grupos.length === 0;
  };

  input.addEventListener('input', filtrar);
  form.addEventListener('submit', (e) => { e.preventDefault(); filtrar(); });
  if (input.value) filtrar();
})();
