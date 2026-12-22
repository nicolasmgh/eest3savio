// ¿Cómo va mi inscripción?: consulta por fetch y arma la respuesta según el estado.
(() => {
  const app = document.querySelector('[data-estado-app]');
  if (!app) return;
  const form = app.querySelector('[data-consultar]');
  const buscar = app.querySelector('[data-buscar]');
  const resp = app.querySelector('[data-respuesta]');
  const mal = app.querySelector('[data-mal]');
  const horario = app.dataset.horario;
  const boton = form.querySelector('button[type="submit"]');
  const fecha = (f) => (f ? f.slice(8, 10) + '/' + f.slice(5, 7) : '');

  const textos = (r) => {
    const anio = `${r.anio}º año${r.especialidad ? ' · ' + r.especialidad : ''}`;
    const rein = r.tramite === 'reinscripcion';
    const T = {
      revision: { h: 'La estamos revisando', p: 'En revisión', d: 'Secretaría mira los datos. Cuando haya novedades te escribimos.', t: 'Por ahora, nada', n: 1,
        l: [['No hace falta que llames', 'Cuando haya novedades te escribimos al correo que dejaste.'], ['Podés volver a mirar acá', 'Si falta algo, esta página te dice qué es.']] },
      falta_papel: { h: 'Falta un papel', p: 'Te toca a vos', d: `La ${rein ? 'reinscripción' : 'inscripción'} sigue en pie.${r.falta_hasta ? ' Queda esperando hasta el ' + fecha(r.falta_hasta) + '.' : ''}`, t: 'Qué tenés que llevar', n: 1,
        l: [[r.falta_detalle || 'Lo que te pidió secretaría', ''], ['Dónde y cuándo', `En secretaría, ${horario}. No se manda por internet.`]] },
      confirmada: { h: rein ? 'Ya está confirmada' : 'Ya tenés tu lugar', p: 'Confirmada', d: `${rein ? 'Seguís' : 'Entrás'} en ${anio} en ${r.ciclo_lectivo}.`, t: 'Lo que sigue', n: 3,
        l: rein ? [['Los papeles', '[Lista y fecha límite: a definir con la escuela.]'], ['Curso y turno', 'Los ves en el Campus a partir del [DD/MM].']]
          : [['Llevá los papeles', '[Lista y fecha límite: a definir con la escuela.]'], ['Curso y turno', 'Los publicamos el [DD/MM].'], ['Tu legajo', 'Te lo da secretaría. Con ese número entrás al Campus.'], ['Primer día', '[DD/MM], a las [HH:MM].']] },
      sin_vacante: { h: 'No quedó lugar', p: 'Sin vacante', d: `Se anotaron más estudiantes que los lugares que hay en ${r.anio}º año.`, t: 'Qué podés hacer', n: 2,
        l: [['Lista de espera', '[Si la escuela arma una y cómo se entra: a definir.]'], ['Buscar otra escuela', '[A quién se le pregunta en el distrito: a definir con secretaría.]'], ['Hablar con secretaría', `${horario[0].toUpperCase() + horario.slice(1)}, o por la página de Contacto.`]] },
      no_sigue: { h: 'Anotamos que no seguís', p: 'No sigue', d: `Queda anotado que en ${r.ciclo_lectivo} no seguís en la escuela.`, t: 'Lo que sigue', n: 3,
        l: [['Para pedir el pase', `Vení a secretaría con un adulto responsable, ${horario}.`], ['¿Es un error?', 'Avisá en secretaría o volvé a hacer la reinscripción desde el Campus.']] },
    };
    const x = T[r.estado] || T.revision;
    x.pasos = ['Enviada', 'En revisión', r.estado === 'sin_vacante' ? 'Sin vacante' : (r.estado === 'no_sigue' ? 'No sigue' : 'Confirmada')];
    x.ficha = [['Número', r.codigo], ['Estudiante', r.estudiante], [rein ? 'Pasa a' : 'Se anota a', anio], ['Enviada', fecha(r.enviada)]];
    return x;
  };

  const mostrar = (r) => {
    const x = textos(r);
    ['h', 'p', 'd', 't'].forEach((k) => { resp.querySelector(`[data-r="${k}"]`).textContent = x[k]; });
    resp.querySelector('[data-r="l"]').replaceChildren(...x.l.map(([t, d]) => {
      const li = document.createElement('li');
      const s = document.createElement('strong'); s.textContent = t; li.append(s);
      if (d) { const sp = document.createElement('span'); sp.textContent = d; li.append(sp); }
      return li;
    }));
    resp.querySelector('[data-pasos]').replaceChildren(...x.pasos.map((t, i) => {
      const li = document.createElement('li');
      li.className = i < x.n ? 'is-hecha' : (i === x.n || (x.n === 3 && i === 2) ? 'is-actual' : '');
      const s = document.createElement('span'); li.append(s, t);
      return li;
    }));
    resp.querySelector('[data-ficha]').replaceChildren(...x.ficha.map(([k, v]) => {
      const d = document.createElement('div');
      const dt = document.createElement('dt'); dt.textContent = k;
      const dd = document.createElement('dd'); dd.textContent = v;
      d.append(dt, dd); return d;
    }));
    buscar.hidden = true;
    resp.hidden = false;
    window.scrollTo({ top: 0 });
    resp.querySelector('h1').focus({ preventScroll: true });
  };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    mal.hidden = true;
    form.querySelectorAll('.error').forEach((p) => p.remove());
    form.querySelectorAll('.tiene-error').forEach((c) => c.classList.remove('tiene-error'));
    const codigo = form.codigo.value.trim().toUpperCase();
    const dni = form.dni.value.replace(/\D/g, '');
    const err = {};
    if (codigo.length < 6) err.codigo = 'Escribí el número completo, con las letras y el guion.';
    if (dni.length < 7) err.dni = 'Escribí el DNI, con 7 u 8 números.';
    if (Object.keys(err).length) {
      Object.entries(err).forEach(([c, t]) => {
        const caja = form.querySelector(`[data-campo="${c}"]`);
        caja.classList.add('tiene-error');
        const p = document.createElement('p'); p.className = 'error'; p.textContent = t;
        caja.querySelector('.lb').after(p);
      });
      form.querySelector('.tiene-error input').focus();
      return;
    }
    const datos = new FormData(form);
    datos.set('codigo', codigo); datos.set('dni', dni);
    boton.disabled = true;
    let r, cuerpo = {};
    try {
      r = await fetch(form.action, { method: 'POST', body: datos, headers: { Accept: 'application/json' } });
      cuerpo = await r.json().catch(() => ({}));
    } catch { r = null; }
    boton.disabled = false;
    if (r && r.ok) { mostrar(cuerpo); return; }
    mal.replaceChildren();
    if (r && r.status === 404) {
      const s = document.createElement('strong'); s.textContent = 'No encontramos una inscripción con esos datos.';
      mal.append(s, ' Fijate que el número esté completo, con las letras y el guion, y que el DNI sea el del estudiante.');
    } else mal.textContent = cuerpo.error || 'No se pudo consultar. Revisá la conexión y probá de nuevo en un rato.';
    mal.hidden = false;
  });

  app.querySelector('[data-otra]').addEventListener('click', () => {
    resp.hidden = true; buscar.hidden = false; form.reset(); form.codigo.focus();
  });
})();
