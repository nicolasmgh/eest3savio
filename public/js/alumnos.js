// Alumnos: "Mi horario". Año y división eligen un curso (cada curso tiene su turno).
(() => {
  const caja = document.querySelector('[data-horario]');
  const fuente = document.getElementById('cursos-datos');
  if (!caja || !fuente) return;
  const cursos = JSON.parse(fuente.textContent);
  const anios = caja.querySelector('[data-anios]');
  const divisiones = caja.querySelector('[data-divisiones]');
  const panel = document.querySelector('.al-horario');
  const pdf = panel.querySelector('[data-c-pdf]');
  const sinPdf = panel.querySelector('[data-c-sinpdf]');
  let anio = cursos[0].anio;
  let division = cursos[0].division;

  const pintarDivisiones = () => {
    const delAnio = cursos.filter((c) => c.anio === anio);
    if (!delAnio.some((c) => c.division === division)) division = delAnio[0].division;
    divisiones.replaceChildren(...delAnio.map((c) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'chip';
      b.dataset.division = c.division;
      b.textContent = c.division;
      b.setAttribute('aria-pressed', String(c.division === division));
      return b;
    }));
  };

  const mostrar = () => {
    const c = cursos.find((x) => x.anio === anio && x.division === division);
    if (!c) return;
    anios.querySelectorAll('.chip').forEach((b) => b.setAttribute('aria-pressed', String(Number(b.dataset.anio) === anio)));
    divisiones.querySelectorAll('.chip').forEach((b) => b.setAttribute('aria-pressed', String(Number(b.dataset.division) === division)));
    panel.querySelectorAll('[data-c]').forEach((el) => { el.textContent = c[el.dataset.c]; });
    pdf.hidden = !c.pdf;
    sinPdf.hidden = Boolean(c.pdf);
    if (c.pdf) pdf.href = c.pdf;
  };

  anios.addEventListener('click', (e) => {
    const b = e.target.closest('.chip');
    if (!b) return;
    anio = Number(b.dataset.anio);
    pintarDivisiones();
    mostrar();
  });
  divisiones.addEventListener('click', (e) => {
    const b = e.target.closest('.chip');
    if (!b) return;
    division = Number(b.dataset.division);
    mostrar();
  });
})();
