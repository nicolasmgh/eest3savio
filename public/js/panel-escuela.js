// Panel · Escuela: materias en lote, años de la especialidad, fotos y el horario del curso.
(() => {
  // Materias: agregar y quitar (las que existen se borran al guardar con borrar[])
  const contar = (anio) => {
    const n = anio.querySelectorAll('[data-filas] > .es-materia').length;
    anio.querySelector('[data-cant]').textContent = n === 1 ? '1 materia' : `${n} materias`;
    anio.querySelector('[data-vacio]').hidden = n > 0;
  };
  document.addEventListener('click', (e) => {
    const mas = e.target.closest('[data-agregar-materia]');
    if (mas) {
      const anio = mas.closest('.es-anio');
      const fila = anio.querySelector('template').content.firstElementChild.cloneNode(true);
      anio.querySelector('[data-filas]').append(fila);
      fila.querySelector('input').focus();
      contar(anio);
      return;
    }
    const quitar = e.target.closest('[data-quitar-materia]');
    if (quitar) {
      const anio = quitar.closest('.es-anio');
      const form = quitar.closest('form');
      if (quitar.dataset.quitarMateria) {
        const h = document.createElement('input');
        h.type = 'hidden';
        h.name = 'borrar[]';
        h.value = quitar.dataset.quitarMateria;
        form.append(h);
      }
      const fila = quitar.closest('.es-materia');
      const sig = fila.nextElementSibling || fila.previousElementSibling;
      fila.remove();
      (sig?.querySelector('input') || anio.querySelector('[data-agregar-materia]')).focus();
      contar(anio);
    }
  });

  // Año por año: pestañas 4º a 7º
  const tabs = [...document.querySelectorAll('[data-tab]')];
  const elegir = (t) => {
    tabs.forEach((o) => {
      const on = o === t;
      o.setAttribute('aria-selected', on);
      o.tabIndex = on ? 0 : -1;
      document.getElementById(o.getAttribute('aria-controls')).hidden = !on;
    });
    t.focus();
  };
  tabs.forEach((t, i) => {
    t.addEventListener('click', () => elegir(t));
    t.addEventListener('keydown', (e) => {
      const d = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
      if (d) { e.preventDefault(); elegir(tabs[(i + d + tabs.length) % tabs.length]); }
    });
  });

  // Foto elegida: se ve en el lugar antes de guardar
  document.addEventListener('change', (e) => {
    const inp = e.target.closest('[data-foto-previa]');
    if (!inp || !inp.files[0]) return;
    const vista = inp.closest('.es-foto')?.querySelector('.es-foto__vista') || inp.closest('.es-proy__foto');
    vista.style.backgroundImage = `url(${URL.createObjectURL(inp.files[0])})`;
    if (vista.matches('.es-foto__vista')) vista.textContent = '';
    else vista.querySelector('span').textContent = 'Cambiar foto';
  });

  // Curso nuevo: de 1º a 3º no hay especialidad
  const anio = document.querySelector('select[data-curso-anio]');
  const esp = document.querySelector('[data-curso-esp]');
  anio?.addEventListener('change', () => {
    const cb = anio.value !== '' && Number(anio.value) <= 3;
    esp.disabled = cb;
    if (cb) esp.value = '';
    esp.options[0].textContent = cb ? 'Ciclo Básico' : 'Elegí';
  });

  // Horario: tocar una hora la carga en el formulario de al lado
  const form = document.querySelector('[data-hora-form]');
  if (!form) return;
  const borrar = document.getElementById('hr-borrar');
  const cargar = (h, boton) => {
    document.querySelectorAll('.es-hora--editando').forEach((b) => b.classList.remove('es-hora--editando'));
    boton?.classList.add('es-hora--editando');
    form.action = h.id ? `/admin/horarios/${h.id}` : '/admin/horarios';
    borrar.action = h.id ? `/admin/horarios/${h.id}/borrar` : '';
    form.materia.value = h.materia;
    form.dia.value = h.dia;
    form.inicio.value = h.inicio;
    form.fin.value = h.fin;
    form.querySelector('[data-hora-taller]').checked = h.taller;
    form.querySelector('[data-hora-tipo]').value = h.taller ? 'taller' : 'clase';
    form.querySelector('[data-hora-titulo]').textContent = h.id ? 'Editar hora' : 'Nueva hora';
    form.querySelector('[data-hora-boton]').textContent = h.id ? 'Guardar' : 'Agregar al horario';
    form.querySelector('[data-hora-acciones]').hidden = !h.id;
    form.querySelectorAll('.tiene-error').forEach((c) => c.classList.remove('tiene-error'));
    form.querySelectorAll('[data-error-campo]').forEach((c) => c.remove());
  };
  document.addEventListener('click', (e) => {
    const b = e.target.closest('[data-hora]');
    if (b) { cargar(JSON.parse(b.dataset.hora), b); form.materia.focus(); }
    if (e.target.closest('[data-hora-nueva]')) {
      cargar({ id: null, materia: '', dia: form.dia.value, inicio: form.fin.value, fin: '', taller: false });
      form.materia.focus();
    }
  });
  form.querySelector('[data-hora-taller]').addEventListener('change', (e) => {
    form.querySelector('[data-hora-tipo]').value = e.target.checked ? 'taller' : 'clase';
  });
})();
