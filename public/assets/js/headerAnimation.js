const header = document.querySelector("header");
const logo = document.querySelector(".logo a img");
const menu = document.querySelector(".menu path");

document.addEventListener("DOMContentLoaded", () => {
    document.addEventListener("scroll", animacionHeader);
});

function animacionHeader() {
    const scrollY = window.scrollY;

    if (scrollY > 5) {
        header.classList.remove("headerTransparente");
        header.classList.add("headerClaro");
        logo.src = "../assets/images/dibujo2Negro.png";
        menu.style.fill = "#252525";
    } else {
        header.classList.remove("headerClaro");
        header.classList.add("headerTransparente");
        logo.src = "../assets/images/dibujo2.png";
        menu.style.fill = "#FFFFFF";
    }
}

function removerAnimacion() {
    document.removeEventListener("scroll", animacionHeader);

    header.classList.remove("headerTransparente");
    header.classList.add("headerClaro");
    logo.src =
        "//localhost:8080/eest3savio/page3/assets/images/dibujo2Negro.png";
}
