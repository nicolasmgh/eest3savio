// Panel: Categorías (agregar, borrar y vista del menú en vivo) y Configuración (vista del pie).
(() => {
  const cat = document.querySelector('[data-categorias]');
  if (cat) {
    const filas = cat.querySelector('[data-cat-filas]');
    const menu = document.querySelector('[data-cat-menu]');
    const dibujarMenu = () => {
      const nombres = [...filas.querySelectorAll('.pc-cat__fila')]
        .filter((f) => Number(f.dataset.publicadas) > 0)
        .map((f) => f.querySelector('input').value.trim()).filter(Boolean);
      menu.replaceChildren(...['Todas', 'Importantes', ...nombres].map((n) => {
        const li = document.createElement('li');
        li.className = 'd';
        li.textContent = n;
        return li;
      }));
    };
    cat.querySelector('[data-cat-agregar]').addEventListener('click', () => {
      const fila = cat.querySelector('[data-cat-nueva]').content.firstElementChild.cloneNode(true);
      filas.append(fila);
      fila.querySelector('input').focus();
    });
    cat.addEventListener('click', (e) => {
      const b = e.target.closest('[data-cat-borrar]');
      if (!b) return;
      const fila = b.closest('.pc-cat__fila');
      if (b.dataset.catBorrar) {
        const h = document.createElement('input');
        h.type = 'hidden';
        h.name = 'borrar[]';
        h.value = b.dataset.catBorrar;
        cat.append(h);
      }
      fila.remove();
      dibujarMenu();
      cat.querySelector('[data-cat-agregar]').focus();
    });
    cat.addEventListener('input', dibujarMenu);
  }

  const conf = document.querySelector('[data-configuracion]');
  if (conf) {
    const ver = (clave, vacio) => {
      const v = conf.querySelector(`[name="${clave}"]`).value.trim();
      return v || vacio;
    };
    const pie = document.querySelector('[data-pie]');
    const pintar = () => {
      pie.querySelector('[data-pie-tel]').textContent = ver('contacto_telefono', '[Teléfono]');
      pie.querySelector('[data-pie-mail]').textContent = ver('contacto_email', '[Correo]');
      pie.querySelector('[data-pie-hor]').textContent = ver('horario_atencion', '[Horario]');
      pie.querySelector('[data-pie-dir]').textContent = ver('direccion', '[Dirección]');
      const redes = [['instagram_url', 'Instagram'], ['facebook_url', 'Facebook'], ['youtube_url', 'YouTube']]
        .filter(([k]) => ver(k, '')).map(([, n]) => n).join(' · ');
      const r = pie.querySelector('[data-pie-redes]');
      r.textContent = redes;
      r.hidden = !redes;
    };
    conf.addEventListener('input', pintar);
    // Vista previa del video o la foto elegidos
    conf.addEventListener('change', (e) => {
      const input = e.target.closest('[data-medio]');
      if (!input || !input.files.length) return;
      const caja = input.closest('.pc-medio').querySelector('.pc-medio__vista');
      const url = URL.createObjectURL(input.files[0]);
      const el = document.createElement(input.dataset.medio === 'video' ? 'video' : 'img');
      el.src = url;
      if (el.tagName === 'VIDEO') { el.muted = true; el.autoplay = true; el.loop = true; el.playsInline = true; } else { el.alt = ''; }
      caja.replaceChildren(el);
    });
  }
})();

// Fechas y vacantes: "Sin lugar" al poner 0
document.addEventListener('input', (e) => {
  if (!e.target.matches('[data-vacante]')) return;
  e.target.value = e.target.value.replace(/[^0-9]/g, '').slice(0, 3);
  const t = e.target.parentElement.querySelector('[data-vacante-texto]');
  const cero = e.target.value === '0';
  t.textContent = cero ? 'Sin lugar' : t.dataset.vacanteTexto;
  t.classList.toggle('sin-lugar', cero);
});
