// Agenda del panel: arma inicio/fin (fecha + hora) y "todo el día" antes de mandar.
(() => {
  const form = document.querySelector('[data-agenda]');
  if (!form) return;
  const v = (sel) => form.querySelector(sel).value;
  form.addEventListener('formdata', (e) => {
    const fecha = v('[data-fecha]');
    const hora = v('[data-hora]');
    const finFecha = v('[data-fin-fecha]');
    const finHora = v('[data-fin-hora]');
    const todoElDia = !hora;
    e.formData.set('todo_el_dia', todoElDia ? '1' : '0');
    e.formData.set('inicio', fecha ? `${fecha}T${hora || '00:00'}` : '');
    if (finFecha || finHora) {
      e.formData.set('fin', `${finFecha || fecha}T${todoElDia ? '23:59' : finHora || hora}`);
    } else {
      e.formData.set('fin', '');
    }
  });
})();
