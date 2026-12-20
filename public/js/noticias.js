// Noticias: "Cargar más notas" suma la página siguiente a la lista sin recargar (sin JS, el link va a esa página).
(() => {
  const lista = document.querySelector('[data-notas]');
  document.addEventListener('click', async (e) => {
    const mas = e.target.closest('[data-mas]');
    if (!mas || !lista) return;
    e.preventDefault();
    mas.setAttribute('aria-busy', 'true');
    try {
      const r = await fetch(mas.href);
      const doc = new DOMParser().parseFromString(await r.text(), 'text/html');
      const nuevas = [...doc.querySelectorAll('[data-notas] > li')];
      const primera = nuevas[0]?.querySelector('a');
      lista.append(...nuevas);
      const otro = doc.querySelector('[data-mas]');
      if (otro) { mas.href = otro.href; mas.removeAttribute('aria-busy'); } else { mas.parentElement.remove(); }
      primera?.focus();
    } catch {
      window.location.href = mas.href;
    }
  });
})();
