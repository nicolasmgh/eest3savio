// Botón "Imprimir o guardar PDF" de las hojas para imprimir.
document.querySelectorAll('[data-imprimir]').forEach((b) => b.addEventListener('click', () => window.print()));
