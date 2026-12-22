// Galería del panel: sube varias fotos y videos (uno por uno) al álbum elegido, con progreso.
(() => {
  const csrf = () => document.querySelector('[data-csrf]')?.dataset.csrf || '';
  const esVideo = (f) => f.type.startsWith('video/') || /\.(mp4|webm|mov)$/i.test(f.name);

  // XHR y no fetch: los videos pesan y conviene mostrar el porcentaje
  const enviar = (url, datos, alAvanzar) => new Promise((resolver) => {
    const x = new XMLHttpRequest();
    x.open('POST', url);
    x.setRequestHeader('Accept', 'application/json');
    x.upload.addEventListener('progress', (e) => { if (e.lengthComputable) alAvanzar(Math.round((e.loaded / e.total) * 100)); });
    x.addEventListener('load', () => {
      let cuerpo = {};
      try { cuerpo = JSON.parse(x.responseText); } catch { /* respuesta sin JSON (413 del servidor) */ }
      resolver({ ok: x.status >= 200 && x.status < 300, status: x.status, cuerpo, url: x.responseURL });
    });
    x.addEventListener('error', () => resolver({ ok: false, status: 0, cuerpo: {} }));
    x.send(datos);
  });

  document.querySelectorAll('[data-subir]').forEach((caja) => {
    const zona = caja.querySelector('[data-subir-zona]');
    const input = caja.querySelector('[data-subir-input]');
    const album = caja.querySelector('[data-subir-album]');
    const estado = caja.querySelector('[data-subir-estado]');

    async function subir(archivos) {
      const lista = [...archivos].filter((f) => f.type.startsWith('image/') || esVideo(f));
      if (!lista.length) { estado.textContent = 'Elegí fotos (JPG o PNG) o videos (MP4, WebM o MOV).'; return; }
      const nombreAlbum = album.selectedOptions ? album.selectedOptions[0].textContent : '';
      let ok = 0;
      const errores = [];
      for (const [i, f] of lista.entries()) {
        const que = esVideo(f) ? 'video' : 'foto';
        const paso = `Subiendo ${i + 1} de ${lista.length}`;
        estado.textContent = `${paso}…`;
        const datos = new FormData();
        datos.append('_csrf', csrf());
        datos.append('tipo', que);
        datos.append('archivo', f);
        datos.append('alt', '');
        const r = await enviar(`/admin/albumes/${album.value}/media`, datos, (pct) => {
          if (que === 'video') estado.textContent = `${paso} (video, ${pct}%)…`;
        });
        if (r.url && r.url.includes('/admin/ingresar')) { window.location.href = r.url; return; }
        // Sesión vencida: queda el token nuevo para el próximo intento (sesion.js no ve los XHR)
        if (r.status === 419 && r.cuerpo.csrf) document.querySelectorAll('[data-csrf]').forEach((el) => { el.dataset.csrf = r.cuerpo.csrf; });
        if (r.ok) { ok += 1; continue; }
        const motivo = r.cuerpo.errores ? Object.values(r.cuerpo.errores).join(' ')
          : r.status === 413 ? 'es demasiado pesado.'
          : r.status === 0 ? 'sin conexión.'
          : r.cuerpo.error || 'no se pudo subir.';
        errores.push(`${f.name}: ${motivo}`);
      }
      const resumen = `${ok} de ${lista.length} ${lista.length === 1 ? 'archivo subido' : 'archivos subidos'}${nombreAlbum ? ` a «${nombreAlbum}»` : ''}.`;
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
