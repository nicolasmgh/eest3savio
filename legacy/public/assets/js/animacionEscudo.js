const el = document.querySelector("#hero .imagen");

const alto = el.clientHeight;
const ancho = el.clientWidth;

el.addEventListener("mousemove", (e) => {
    const { layerX, layerY } = e;

    const yRotacion = ((layerX - ancho / 2) / ancho) * 3 * 20;
    const xRotacion = ((layerY - alto / 2) / alto) * 3 * 20;

    const string = `perspective(500px) scale(1.15) rotateY(${yRotacion}deg) rotateX(${xRotacion}deg)`;

    el.style.transition = ".3s all";
    el.style.transform = string;
});

el.addEventListener("mouseout", (e) => {
    el.style.transition = ".6s all";
    el.style.transform = `perspective(500px) scale(1) rotateY(0) rotateX(0)`;
});
