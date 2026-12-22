// Panel: listas que se editan en el lugar (pasos, qué llevar, PDF de un trámite, grupos).
// [data-lista] tiene [data-filas] con filas [data-fila], un <template> para agregar y botones
// [data-agregar], [data-subir], [data-bajar] y [data-quitar].
(() => {
  const numerar = (lista) => {
    const filas = [...lista.querySelectorAll(':scope [data-filas] > [data-fila]')];
    filas.forEach((f, i) => {
      const n = f.querySelector('[data-num]');
      if (n) n.textContent = i + 1;
      const s = f.querySelector('[data-subir]');
      const b = f.querySelector('[data-bajar]');
      if (s) s.disabled = i === 0;
      if (b) b.disabled = i === filas.length - 1;
    });
  };
  document.querySelectorAll('[data-lista]').forEach(numerar);
  window.panelNumerar = numerar;

  document.addEventListener('click', (e) => {
    const b = e.target.closest('[data-agregar], [data-subir], [data-bajar], [data-quitar]');
    if (!b) return;
    const lista = b.closest('[data-lista], [data-pdfs]');
    if (!lista) return;
    const fila = b.closest('[data-fila]');
    if (b.matches('[data-agregar]')) {
      const nueva = lista.querySelector(':scope > template').content.firstElementChild.cloneNode(true);
      lista.querySelector('[data-filas]').append(nueva);
      nueva.querySelector('input, textarea')?.focus();
    } else if (b.matches('[data-subir]') && fila.previousElementSibling) {
      fila.previousElementSibling.before(fila);
      b.focus();
    } else if (b.matches('[data-bajar]') && fila.nextElementSibling) {
      fila.nextElementSibling.after(fila);
      b.focus();
    } else if (b.matches('[data-quitar]')) {
      const id = fila.querySelector('input[name="archivos[]"]')?.value;
      if (id) lista.querySelector(`[data-pdf-sumar] option[value="${id}"]`)?.removeAttribute('hidden');
      const sig = fila.nextElementSibling || fila.previousElementSibling;
      fila.remove();
      (sig?.querySelector('input') || lista.querySelector('[data-agregar], select'))?.focus();
    }
    if (lista.matches('[data-lista]')) numerar(lista);
  });

  // Trámite: sumar un PDF de Formularios
  document.addEventListener('change', (e) => {
    const sel = e.target.closest('[data-pdf-sumar]');
    if (!sel || !sel.value) return;
    const op = sel.selectedOptions[0];
    const fila = document.createElement('div');
    fila.className = 'pt-pdf';
    fila.dataset.fila = '';
    const pdf = document.createElement('span');
    pdf.className = 'd pn-pdf';
    pdf.textContent = 'PDF';
    const nombre = document.createElement('strong');
    nombre.textContent = op.textContent;
    const h = document.createElement('input');
    h.type = 'hidden';
    h.name = 'archivos[]';
    h.value = sel.value;
    const q = document.createElement('button');
    q.type = 'button';
    q.className = 'pt-flecha';
    q.dataset.quitar = '';
    q.setAttribute('aria-label', 'Quitar ' + op.textContent);
    q.textContent = '✕';
    fila.append(pdf, nombre, h, q);
    sel.closest('[data-pdfs]').querySelector('[data-pdf-lista]').append(fila);
    op.hidden = true;
    sel.value = '';
  });
})();

// Mostrar / ocultar un formulario ([data-abrir]="id"): editar una pregunta, nueva pregunta, nuevo tema
document.addEventListener('click', (e) => {
  const b = e.target.closest('[data-abrir]');
  if (!b) return;
  const f = document.getElementById(b.dataset.abrir);
  if (!f) return;
  f.hidden = !f.hidden;
  document.querySelectorAll(`[data-abrir="${b.dataset.abrir}"][aria-expanded]`).forEach((x) => x.setAttribute('aria-expanded', String(!f.hidden)));
  if (!f.hidden) f.querySelector('input:not([type="hidden"]), textarea')?.focus();
});

// Grupos de formularios: nuevo grupo (arriba de todo) y borrar con confirmación en el botón
(() => {
  const form = document.querySelector('form[data-lista="grupos"]');
  if (!form) return;
  let n = 0;
  document.querySelector('[data-grupo-nuevo]')?.addEventListener('click', () => {
    const html = form.querySelector('[data-grupo-plantilla]').innerHTML.replaceAll('__N__', String(n++));
    const caja = document.createElement('div');
    caja.innerHTML = html;
    const g = caja.firstElementChild;
    form.querySelector('[data-filas]').prepend(g);
    g.querySelector('input:not([type="hidden"])').focus();
    window.panelNumerar?.(form);
  });
  form.addEventListener('click', (e) => {
    const b = e.target.closest('[data-grupo-borrar]');
    if (!b) return;
    if (b.dataset.seguro !== '1') {
      b.dataset.seguro = '1';
      b.textContent = '¿Seguro? Sí, borrar';
      b.classList.add('pn-accion--rojo');
      return;
    }
    const g = b.closest('[data-fila]');
    if (b.dataset.id) {
      const h = document.createElement('input');
      h.type = 'hidden';
      h.name = 'borrar[]';
      h.value = b.dataset.id;
      form.append(h);
      // Sus PDF quedan sin grupo
      g.querySelectorAll('select').forEach((s) => { s.value = ''; form.append(s); s.hidden = true; });
    }
    g.remove();
    window.panelNumerar?.(form);
    window.panelAvisar?.('Se borra al guardar.');
  });
})();
