// Panel: texto con formato (contenteditable), zona para soltar imágenes y vista previa de la nota.
(() => {
  // ---------- texto con formato
  document.querySelectorAll('[data-texto]').forEach((caja) => {
    const area = caja.querySelector('.pn-texto__area');
    const form = caja.closest('form');
    const vacio = () => area.classList.toggle('pn-texto__area--vacia', !area.textContent.trim() && !area.querySelector('img'));
    vacio();
    area.addEventListener('input', vacio);
    document.execCommand('defaultParagraphSeparator', false, 'p');

    caja.querySelector('.pn-texto__barra').addEventListener('click', (e) => {
      const b = e.target.closest('button[data-cmd]');
      if (!b) return;
      area.focus();
      const cmd = b.dataset.cmd;
      if (cmd === 'h3') {
        const actual = document.queryCommandValue('formatBlock').toLowerCase();
        document.execCommand('formatBlock', false, actual === 'h3' ? 'p' : 'h3');
      } else if (cmd === 'createLink') {
        const url = window.prompt('Pegá la dirección del enlace (https://…)');
        if (url && /^(https?:\/\/|\/|mailto:)/i.test(url.trim())) document.execCommand('createLink', false, url.trim());
      } else {
        document.execCommand(cmd);
      }
      vacio();
    });
    // Pegar siempre como texto (evita estilos de Word o de otras páginas)
    area.addEventListener('paste', (e) => {
      e.preventDefault();
      document.execCommand('insertText', false, e.clipboardData.getData('text/plain'));
    });
    form.addEventListener('formdata', (e) => {
      e.formData.set(caja.dataset.texto, area.textContent.trim() || area.querySelector('img') ? area.innerHTML : '');
    });
  });

  // ---------- soltar / elegir imagen
  document.querySelectorAll('[data-soltar]').forEach((zona) => {
    const input = zona.querySelector('input[type="file"]');
    const previa = zona.querySelector('[data-soltar-previa]');
    const mostrar = () => {
      const f = input.files[0];
      if (!f) return;
      previa.src = URL.createObjectURL(f);
      previa.hidden = false;
      zona.dispatchEvent(new CustomEvent('imagen', { detail: previa.src, bubbles: true }));
    };
    input.addEventListener('change', mostrar);
    zona.addEventListener('dragover', (e) => { e.preventDefault(); zona.classList.add('pn-soltar--encima'); });
    zona.addEventListener('dragleave', () => zona.classList.remove('pn-soltar--encima'));
    zona.addEventListener('drop', (e) => {
      e.preventDefault();
      zona.classList.remove('pn-soltar--encima');
      if (!e.dataTransfer.files.length) return;
      input.files = e.dataTransfer.files;
      mostrar();
    });
  });

  // ---------- "Así se va a ver" (tarjeta de la nota)
  const form = document.querySelector('[data-vista-previa]');
  if (!form) return;
  const titulo = form.querySelector('[data-previa-titulo]');
  const tituloTxt = form.querySelector('[data-previa-titulo-texto]');
  const cat = form.querySelector('[data-previa-categoria]');
  const imp = form.querySelector('[data-previa-importante]');
  const tag = form.querySelector('[data-previa-tag]');
  const img = form.querySelector('[data-previa-img]');
  const actualizar = () => {
    tituloTxt.textContent = titulo.value.trim() || 'Título de la noticia';
    const importante = imp.checked;
    tag.textContent = importante ? 'Importante' : cat.selectedOptions[0]?.textContent || '';
    tag.classList.toggle('tag--importante', importante);
  };
  [titulo, cat, imp].forEach((el) => el.addEventListener('input', actualizar));
  imp.addEventListener('change', actualizar);
  form.addEventListener('imagen', (e) => { img.src = e.detail; img.hidden = false; });
})();
