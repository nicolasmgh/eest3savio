document.addEventListener("DOMContentLoaded", () => {
    const div = document.querySelector(".page-loader");
    setTimeout(() => {
        div.style.opacity = 0;
    }, 450);

    setTimeout(() => {
        div.remove();
    }, 1000);
});
