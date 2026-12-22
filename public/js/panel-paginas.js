// Panel · Editar una página: listas (agregar, ordenar, quitar, fotos), zonas con cambios sin guardar,
// y "Publicar" / "Vista previa" que antes guardan como borrador lo que quedó sin guardar.
(() => {
  const zonas = [...document.querySelectorAll('form[data-zona]')];
  if (!zonas.length) return;
  const pendientes = document.querySelector('[data-pendientes]');

  // ---------- estado de cada zona
  const marcarSucia = (form) => {
    form.dataset.sucia = '';
    form.querySelector('[data-zona-estado]').textContent = 'Sin guardar';
  };
  const contar = () => {
    const n = zonas.filter((z) => z.classList.contains('pg-zona--editada')).length;
    if (pendientes) pendientes.textContent = n ? `${n} ${n === 1 ? 'zona con cambios sin publicar' : 'zonas con cambios sin publicar'}` : 'Todo publicado';
  };
  zonas.forEach((form) => {
    form.addEventListener('input', () => marcarSucia(form));
    form.addEventListener('change', () => marcarSucia(form));
    form.addEventListener('panel:ok', (e) => {
      delete form.dataset.sucia;
      form.classList.add('pg-zona--editada');
      form.querySelector('[data-zona-estado]').textContent = 'Sin publicar';
      document.querySelector(`[data-indice="${form.id}"]`)?.classList.add('pg-indice--editada');
      contar();
      // Listas con fotos: lo subido pasa a ser la foto actual de cada fila
      const valor = e.detail?.valor;
      const filas = form.querySelectorAll('[data-fila]');
      if (Array.isArray(valor) && form.querySelector('[data-lista]')) {
        let i = 0;
        filas.forEach((fila) => {
          if (fila.dataset.vacia !== undefined) return;
          fila.querySelectorAll('[data-col-actual]').forEach((h) => { h.value = valor[i]?.[h.dataset.colActual] ?? h.value; });
          fila.querySelectorAll('input[type="file"]').forEach((f) => { f.value = ''; });
          i += 1;
        });
      }
    });
  });
  window.addEventListener('beforeunload', (e) => {
    if (zonas.some((z) => z.dataset.sucia !== undefined) && !window.pgSaliendo) e.preventDefault();
  });

  // ---------- listas
  document.querySelectorAll('[data-lista]').forEach((lista) => {
    const filas = lista.querySelector('[data-filas]');
    const plantilla = lista.querySelector('[data-plantilla]');
    const form = lista.closest('form');

    lista.querySelector('[data-agregar]').addEventListener('click', () => {
      filas.append(plantilla.content.cloneNode(true));
      filas.lastElementChild.querySelector('input:not([type="hidden"]):not([type="file"])')?.focus();
      marcarSucia(form);
    });
    lista.addEventListener('click', (e) => {
      const b = e.target.closest('[data-mover], [data-quitar]');
      if (!b) return;
      const fila = b.closest('[data-fila]');
      if (b.dataset.quitar !== undefined) {
        const siguiente = fila.nextElementSibling || fila.previousElementSibling;
        fila.remove();
        (siguiente?.querySelector('[data-quitar]') || lista.querySelector('[data-agregar]')).focus();
      } else if (b.dataset.mover === '-1' && fila.previousElementSibling) {
        fila.previousElementSibling.before(fila);
        b.focus();
      } else if (b.dataset.mover === '1' && fila.nextElementSibling) {
        fila.nextElementSibling.after(fila);
        b.focus();
      }
      marcarSucia(form);
    });
    // Foto elegida: vista previa en la fila
    lista.addEventListener('change', (e) => {
      if (!e.target.matches('input[type="file"]') || !e.target.files.length) return;
      const caja = e.target.closest('.pg-foto');
      const img = caja.querySelector('[data-foto-previa]');
      img.src = URL.createObjectURL(e.target.files[0]);
      img.hidden = false;
      caja.querySelector('[data-foto-vacia]').hidden = true;
      caja.querySelector('.pg-foto__boton').textContent = 'Cambiar foto';
    });
    // Al mandar: la lista viaja como JSON en "valor"; cada foto nueva, como archivo_{fila}_{columna}
    form.addEventListener('formdata', (e) => {
      const items = [];
      filas.querySelectorAll('[data-fila]').forEach((fila) => {
        const item = {};
        const fotos = [];
        let vacia = true;
        fila.querySelectorAll('[data-col]').forEach((c) => {
          const k = c.dataset.col;
          if (c.type === 'file') {
            const actual = fila.querySelector(`[data-col-actual="${k}"]`).value;
            item[k] = actual;
            if (c.files.length) fotos.push([k, c.files[0]]);
            if (actual || c.files.length) vacia = false;
          } else {
            const v = c.value.trim();
            item[k] = k === 'anio' && /^\d{1,4}$/.test(v) ? Number(v) : v;
            if (v) vacia = false;
          }
        });
        if (vacia) { fila.dataset.vacia = ''; return; }
        delete fila.dataset.vacia;
        fotos.forEach(([k, f]) => e.formData.append(`archivo_${items.length}_${k}`, f));
        items.push(item);
      });
      e.formData.set('valor', JSON.stringify(items));
    });
  });

  // ---------- guardar lo que quedó sin guardar (antes de publicar o de la vista previa)
  async function guardarSucias() {
    const csrf = document.querySelector('[data-csrf]')?.dataset.csrf || '';
    for (const form of zonas.filter((z) => z.dataset.sucia !== undefined)) {
      if (!form.reportValidity()) return false;
      const datos = new FormData(form);
      datos.set('_csrf', csrf);
      const r = await fetch(form.action, { method: 'POST', body: datos, headers: { Accept: 'application/json' } }).catch(() => null);
      if (!r || !r.ok) {
        // Se manda de nuevo por el camino normal para que marque los errores en la zona
        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
        form.requestSubmit();
        return false;
      }
      form.dispatchEvent(new CustomEvent('panel:ok', { detail: await r.json().catch(() => ({})) }));
    }
    return true;
  }

  const publicar = document.querySelector('form[data-publicar]');
  document.addEventListener('submit', async (e) => {
    if (e.target !== publicar || !zonas.some((z) => z.dataset.sucia !== undefined)) return;
    e.preventDefault();
    e.stopImmediatePropagation();
    if (await guardarSucias()) publicar.requestSubmit();
  }, true);
  publicar?.addEventListener('submit', () => { window.pgSaliendo = true; });

  document.querySelector('[data-previa]')?.addEventListener('click', async (e) => {
    if (!zonas.some((z) => z.dataset.sucia !== undefined)) return;
    e.preventDefault();
    const ventana = window.open('', '_blank');
    if (await guardarSucias()) {
      if (ventana) ventana.location.href = e.currentTarget?.href || document.querySelector('[data-previa]').href;
      else window.location.href = document.querySelector('[data-previa]').href;
    } else {
      ventana?.close();
    }
  });
})();
