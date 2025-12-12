export function openTaleForm(openButtonSelector) {
    const openBtn = document.querySelector(openButtonSelector);
    const box = document.getElementById("taleForm");

    if (!openBtn || !box) return;
    const btnCancel = box.querySelector(".btn-tale-close");

    // Desplegar taleform.
    openBtn.addEventListener("click", () => {
        box.classList.add("open");
    });

    // Cancelar taleform.
    btnCancel.addEventListener("click", () => {
        box.classList.remove("open");
    });
}
