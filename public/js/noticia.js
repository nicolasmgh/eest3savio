// Nota: "Copiar enlace".
(() => {
  document.querySelectorAll('[data-copiar]').forEach((b) => {
    b.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(b.dataset.copiar);
        b.textContent = 'Enlace copiado';
      } catch {
        window.prompt('Copiá el enlace:', b.dataset.copiar);
      }
    });
  });
})();
