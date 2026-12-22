// Componentes de las páginas internas: pestañas, paso a paso y carrusel de proyectos.
(() => {
  // ---------- pestañas (patrón ARIA tabs; flechas para moverse) ----------
  document.querySelectorAll('[role="tablist"]').forEach((lista) => {
    const tabs = [...lista.querySelectorAll('[role="tab"]')];
    const elegir = (tab, foco) => {
      tabs.forEach((t) => {
        const sel = t === tab;
        t.setAttribute('aria-selected', String(sel));
        t.tabIndex = sel ? 0 : -1;
        document.getElementById(t.getAttribute('aria-controls')).hidden = !sel;
      });
      if (foco) tab.focus();
    };
    tabs.forEach((tab, i) => {
      tab.addEventListener('click', () => elegir(tab, false));
      tab.addEventListener('keydown', (e) => {
        const salto = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
        if (salto) { e.preventDefault(); elegir(tabs[(i + salto + tabs.length) % tabs.length], true); }
        if (e.key === 'Home') { e.preventDefault(); elegir(tabs[0], true); }
        if (e.key === 'End') { e.preventDefault(); elegir(tabs[tabs.length - 1], true); }
      });
    });
    // Un link con #panel (ej. /inscripciones#camino-primero) abre esa pestaña.
    const pedido = decodeURIComponent(location.hash.slice(1));
    const delHash = pedido && tabs.find((t) => t.getAttribute('aria-controls') === pedido || t.id === pedido);
    if (delHash) {
      elegir(delHash, false);
      lista.scrollIntoView({ block: 'start' });
    }
  });

  // ---------- acordeón de a una (data-acordeon): abrir una fila cierra la otra ----------
  document.querySelectorAll('[data-acordeon]').forEach((lista) => {
    const botones = [...lista.querySelectorAll('[aria-controls]')];
    const poner = (b, abierto) => {
      b.setAttribute('aria-expanded', String(abierto));
      document.getElementById(b.getAttribute('aria-controls')).hidden = !abierto;
      b.parentElement.classList.toggle('is-abierta', abierto);
    };
    botones.forEach((b) => b.addEventListener('click', () => {
      const abrir = b.getAttribute('aria-expanded') !== 'true';
      botones.forEach((o) => poner(o, o === b && abrir));
    }));
  });

  // ---------- paso a paso desplegable ----------
  document.querySelectorAll('[data-pasos]').forEach((caja) => {
    const botones = [...caja.querySelectorAll('.paso__boton')];
    const todos = caja.querySelector('[data-pasos-todos]');
    const poner = (b, abierto) => {
      b.setAttribute('aria-expanded', String(abierto));
      document.getElementById(b.getAttribute('aria-controls')).hidden = !abierto;
      b.querySelector('i').textContent = abierto ? 'Ocultar' : 'Ver más';
    };
    const actualizarTodos = () => {
      if (!todos) return;
      const abiertos = botones.every((b) => b.getAttribute('aria-expanded') === 'true');
      todos.textContent = abiertos ? 'Ocultar todos los pasos' : 'Ver todos los pasos';
    };
    botones.forEach((b) => b.addEventListener('click', () => {
      poner(b, b.getAttribute('aria-expanded') !== 'true');
      actualizarTodos();
    }));
    todos?.addEventListener('click', () => {
      const abrir = !botones.every((b) => b.getAttribute('aria-expanded') === 'true');
      botones.forEach((b) => poner(b, abrir));
      actualizarTodos();
    });
  });

  // Un link a un paso cerrado (#q2, #como...) no necesita nada: son secciones.

  // ---------- carrusel de proyectos (la vitrina) ----------
  document.querySelectorAll('[data-carrusel]').forEach((c) => {
    const items = [...c.querySelectorAll('[data-carrusel-item]')];
    const cuenta = c.querySelector('[data-carrusel-cuenta]');
    let i = 0;
    const mostrar = (n) => {
      i = (n + items.length) % items.length;
      items.forEach((it, k) => { it.hidden = k !== i; });
      if (cuenta) cuenta.textContent = `${i + 1} de ${items.length}`;
    };
    c.querySelector('[data-carrusel-prev]')?.addEventListener('click', () => mostrar(i - 1));
    c.querySelector('[data-carrusel-next]')?.addEventListener('click', () => mostrar(i + 1));
  });
})();
