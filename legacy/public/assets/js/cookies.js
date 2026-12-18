const input = document.querySelector("button#cookies");

document.addEventListener(
    "DOMContentLoaded",
    () =>
        (input.parentElement.parentElement.parentElement.style.visibility =
            "visible")
);

input.addEventListener("click", () => {
    document.cookie = "cookies=aceptadas";
    input.parentElement.parentElement.parentElement.style.filter = "opacity(0)";

    setTimeout(() => {
        input.parentElement.parentElement.parentElement.remove();
    }, 1000);
});
