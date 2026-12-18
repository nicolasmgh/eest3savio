document.addEventListener("DOMContentLoaded", animacion);

function animacion() {
    function cloneList() {
        const targetList = document.querySelector(".empresas .logos ul");
        // Duplicate ul element for the first time
        const duplicateFirst = targetList.cloneNode(true);
        // Duplicate ul element for the second time
        const duplicateSecond = targetList.cloneNode(true);

        // Paste first duplicated ul element into a parent div
        targetList.parentElement.appendChild(duplicateFirst);
        // Paste second duplicated ul element into a parent div
        targetList.parentElement.appendChild(duplicateSecond);
    }

    // Get parent div of three ul elements
    const listContainer = document.querySelector(".empresas .logos");
    const targetList = listContainer.firstElementChild;

    // Get width of the parent div
    const listContainerWidth = targetList.clientWidth;

    // Set translateX value to be minus the width of the parent div
    const listContainerOffset = listContainerWidth * -1;
    listContainer.style.transform =
        "translateX(" + listContainerOffset + "px" + ")";

    cloneList();
    imageSetMotion();

    // Turn on translate animation of the image set. Starts from the left offscreen
    function imageSetMotion() {
        var x = 0;

        setInterval(function () {
            listContainer.style.transform =
                "translateX(" + (listContainerOffset + x) + "px" + ")";
            x++;
            if (x > listContainerWidth) {
                listContainer.style.transform =
                    "translateX(" + listContainerOffset + "px" + ")";
                x = 0;
                listContainer.style.transform =
                    "translateX(" + (listContainerOffset + x) + "px" + ")";
                x++;
            }
        }, 30);
    }
}
