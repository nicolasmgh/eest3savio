// Sesión vencida sin perder lo escrito (sitio, Campus y panel).
// Si un envío por fetch vuelve con 419 {codigo: "sesion_vencida", csrf}, se cambia el token en toda la
// página (input[name=_csrf] y [data-csrf]) y cada formulario muestra el error que trae, sin recargar
// ni vaciar nada: alcanza con volver a tocar el botón. El 401 (sin sesión) también deja todo como está.
(() => {
  const original = window.fetch.bind(window);
  window.fetch = async (...args) => {
    const r = await original(...args);
    if (r.status === 419) {
      const cuerpo = await r.clone().json().catch(() => ({}));
      if (cuerpo.csrf) {
        document.querySelectorAll('input[name="_csrf"]').forEach((i) => { i.value = cuerpo.csrf; });
        document.querySelectorAll('[data-csrf]').forEach((el) => { el.dataset.csrf = cuerpo.csrf; });
      }
    }
    return r;
  };
})();
