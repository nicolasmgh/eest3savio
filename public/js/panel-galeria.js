// Galería del panel: sube varias fotos (una por una) al álbum elegido, con progreso.
(() => {
  const csrf = document.querySelector('[data-csrf]')?.dataset.csrf || '';
  document.querySelectorAll('[data-subir]').forEach((caja) => {
    const zona = caja.querySelector('[data-subir-zona]');
    const input = caja.querySelector('[data-subir-input]');
    const album = caja.querySelector('[data-subir-album]');
    const estado = caja.querySelector('[data-subir-estado]');

    async function subir(archivos) {
      const lista = [...archivos].filter((f) => f.type.startsWith('image/'));
      if (!lista.length) { estado.textContent = 'Elegí fotos JPG o PNG.'; return; }
      const nombreAlbum = album.selectedOptions ? album.selectedOptions[0].textContent : '';
      let ok = 0;
      const errores = [];
      for (const [i, f] of lista.entries()) {
        estado.textContent = `Subiendo ${i + 1} de ${lista.length}…`;
        const datos = new FormData();
        datos.append('_csrf', csrf);
        datos.append('tipo', 'foto');
        datos.append('archivo', f);
        datos.append('alt', '');
        try {
          const r = await fetch(`/admin/albumes/${album.value}/media`, { method: 'POST', body: datos, headers: { Accept: 'application/json' } });
          if (r.ok) { ok += 1; continue; }
          const c = await r.json().catch(() => ({}));
          errores.push(`${f.name}: ${c.errores ? Object.values(c.errores).join(' ') : c.error || 'no se pudo subir'}`);
        } catch { errores.push(`${f.name}: sin conexión`); }
      }
      const resumen = `${ok} de ${lista.length} ${lista.length === 1 ? 'foto subida' : 'fotos subidas'}${nombreAlbum ? ` a «${nombreAlbum}»` : ''}.`;
      estado.textContent = errores.length ? `${resumen} ${errores.join(' · ')}` : resumen;
      if (ok && !errores.length) {
        sessionStorage.setItem('pn-aviso', resumen);
        window.location.reload();
      }
    }

    input.addEventListener('change', () => { subir(input.files); input.value = ''; });
    zona.addEventListener('dragover', (e) => { e.preventDefault(); zona.classList.add('ga-subir__zona--encima'); });
    zona.addEventListener('dragleave', () => zona.classList.remove('ga-subir__zona--encima'));
    zona.addEventListener('drop', (e) => { e.preventDefault(); zona.classList.remove('ga-subir__zona--encima'); subir(e.dataTransfer.files); });
  });
})();
