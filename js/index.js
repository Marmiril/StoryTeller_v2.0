// CAJA DE ESCRITURA / RULES BOX
import { openRulesBox } from "./modules/openRulesBox.js";

document.addEventListener("DOMContentLoaded", () => {
    const btn = document.querySelector(".btn-begin-tale");
    if (btn) {
        openRulesBox(".btn-begin-tale");
    }
});

// MODAL DE LOGOUT
import { initLogoutModal } from "./modules/logoutModal.js";

document.addEventListener("DOMContentLoaded", () => {
    const logoutLink = document.querySelector("#logoutLink");
    if (logoutLink) {
        initLogoutModal("#logoutLink");
    }
});
