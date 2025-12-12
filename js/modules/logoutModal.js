import { clearTaleDraft } from "../taleStorage.js"; 

export function initLogoutModal(logoutLinkSelector) {
    const logoutLink = document.querySelector(logoutLinkSelector);
    const modal = document.getElementById("logoutModal");

    if (!logoutLink || !modal) return;

    const btnConfirm = modal.querySelector("#logoutConfirmBtn");
    const btnCancel = modal.querySelector("#logoutCancelBtn");

    // Abrir modal.
    logoutLink.addEventListener("click", (e) => {
        e.preventDefault();
        modal.classList.add("open");
    });

    // Cancelar logout.
    btnCancel.addEventListener("click", () => {
        modal.classList.remove("open");
    });

    // Confirmar logout.
    btnConfirm.addEventListener("click", () => {
        clearTaleDraft();
        window.location.href = "/StoryTeller_v2.0/php/logout.php";
    });
}