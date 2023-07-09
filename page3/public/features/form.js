let textarea = document.querySelector("textarea");

textarea.addEventListener("input", (e) => {
    textarea.style.cssText = "height:auto;";

    let newHeight = textarea.scrollHeight;
    textarea.style.cssText = "height:" + newHeight + "px";
});
