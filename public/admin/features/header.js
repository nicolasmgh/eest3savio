document.addEventListener("DOMContentLoaded", () => {
    const li = document.querySelectorAll("nav>ul>li");

    li.forEach((m) => {
        m.addEventListener("mouseover", () => {
            m.classList.add("sub-menu-open");
            if (m.children[1]) {
                const megamenu = m.children[1];
                megamenu.style.display = "block";
                setTimeout(() => {
                    megamenu.style.filter = "opacity(1)";
                }, 100);
            }
        });

        m.addEventListener("mouseleave", () => {
            if (m.children[1]) {
                m.classList.remove("sub-menu-open");
                const megamenu = m.children[1];
                megamenu.style.filter = "opacity(0)";

                setTimeout(() => {
                    megamenu.style.display = "none";
                }, 100);
            }
        });
    });

    const liCuenta = document.querySelector("li#cuenta");

    if (liCuenta != null) {
        liCuenta.addEventListener("mouseover", () => {
            liCuenta.classList.add("sub-menu-open");
            const megamenu = liCuenta.children[1];

            megamenu.style.display = "block";

            setTimeout(() => {
                megamenu.style.filter = "opacity(1)";
            }, 0);
            // debugger;
        });

        liCuenta.addEventListener("mouseleave", () => {
            liCuenta.classList.remove("sub-menu-open");
            const megamenu = liCuenta.children[1];

            megamenu.style.filter = "opacity(0)";

            setTimeout(() => {
                megamenu.style.display = "none";
            }, 100);
        });
    }
});
