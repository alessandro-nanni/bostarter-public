// Fade-in all’ingresso
window.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".fade").forEach(el => {
        el.classList.add("loaded");
    });
});

// Fade-out ai click sui link interni
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("a").forEach(link => {
        link.addEventListener("click", e => {
            if (link.hostname === window.location.hostname) { // solo link interni
                e.preventDefault();

                // aggiungo fade-out a tutti i main con classe .fade
                document.querySelectorAll(".fade").forEach(el => {
                    el.classList.add("fade-out");
                });

                // quando la transizione finisce sul primo main, cambio pagina
                const first = document.querySelector(".fade");
                if (first) {
                    first.addEventListener("transitionend", () => {
                        window.location = link.href;
                    }, {once: true});
                } else {
                    // se non c’è .fade, fallback immediato
                    window.location = link.href;
                }
            }
        });
    });
});
