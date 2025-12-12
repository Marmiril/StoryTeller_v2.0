export function openRulesBox(openButtonSelector) {
    const openBtn = document.querySelector(openButtonSelector);
    const box = document.getElementById("rulesBox");

    if (!openBtn || !box) return;
    const closeBtn = box.querySelector(".btn-write-close");

    // Abrir el rulebox.
    openBtn.addEventListener("click", () => {
        box.classList.add("open");
    });

    // Cerrar el writebox.    
    closeBtn.addEventListener("click", () => {
        box.classList.remove("open");
    });
}