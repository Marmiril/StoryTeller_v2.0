import { saveTaleDraft, clearTaleDraft } from "./taleStorage.js";

export function initTaleFormValidation() {

    document.addEventListener("DOMContentLoaded", () => {

        const titleInput    = document.getElementById        ("title");
        const keywordInput  = document.getElementById      ("keyword");
        const fragmentInput = document.getElementById     ("fragment");
        const steps         = document.getElementById        ("steps");
        const theme         = document.getElementById        ("theme");
        const form          = document.getElementById     ("taleForm");
        const cancelBtn     = document.getElementById("cancelPublish");
        


        // Error message elements.
        const titleError    = document.createElement("p");
        const keywordError  = document.createElement("p");
        const fragmentError = document.createElement("p");

        titleError   .className = "input-error";
        keywordError .className = "input-error";
        fragmentError.className = "input-error";

        // Insert error message after inputs.
        titleInput   .insertAdjacentElement   ("afterend", titleError);
        keywordInput .insertAdjacentElement ("afterend", keywordError);
        fragmentInput.insertAdjacentElement("afterend", fragmentError);


        // ============================
        // TITLE VALIDATION. 
        // ============================
        let previousTitle = titleInput.value.trim()
        titleInput.addEventListener("input", () => {
            sessionStorage.setItem("store_title", titleInput.value);
            const words = titleInput.value.trim().split(/\s+/).filter(Boolean);

            if (words.length >= 16) {
                titleError.textContent = "Title cannot exceed 15 words";
                //Cut extra words.
                titleInput.value = words.slice(0, 15).join(" ");
            } else {
                titleError.textContent = "";
            }
        });

        // AJAX - AVOID DUPLICATE TITLE.
        titleInput.addEventListener("blur", async () => {
            const title = titleInput.value.trim();
            if (title === "") return;

            try{
                const response = await fetch(
                    `/StoryTeller_v2.0/php/check_title.php?title=${encodeURIComponent(title)}`
                );
                const data = await response.json();

                if(!data.available) { titleError.textContent =" This title already exists" }
                else { titleError.textContent = ""; }
            } catch (err) { console.error("AJAX title check failed:", err); }
        });

        // ============================
        // KEYWORD VALIDATION.
        // ============================
        keywordInput.addEventListener("input", () => {
            sessionStorage.setItem("store_keyword", keywordInput.value);
            if (/\s+/.test(keywordInput.value)) {
                keywordError.textContent = "Only one word is allowed";
                // Remove spaces.
                keywordInput.value = keywordInput.value.replace(/\s+/g, "");
            } else {
                keywordError.textContent = ""
            }
        });


        // ============================
        // FRAGMENT VALIDATION. 
        // ============================
        fragmentInput.addEventListener("input", () => {
            sessionStorage.setItem("store_fragment", fragmentInput.value);
            const wordCount = fragmentInput.value.trim().split(/\s+/).filter(Boolean).length;
            if (wordCount < 150) {
                fragmentError.textContent = "Min 150 words/600 max";
            } else {
                fragmentError.textContent = "";
            }
        });

        // ============================
        // STEPS STORAGE
        // THEME STORAGE
        // ============================
        steps.addEventListener("change", () => { sessionStorage.setItem("store_steps", steps.value) });
        theme.addEventListener("change", () => { sessionStorage.setItem("store_theme", theme.value) });


        cancelBtn.addEventListener("click", () => {
            clearTaleDraft();
            window.location.href = '/StoryTeller_v2.0/views/tale-form.php';
        });

        // ============================
        // MODAL FUNCTIONS
        // ============================

        function openPublishAuthModal() {
            const modal = document.getElementById("publishAuthModal");
            modal.style.display = "flex";
        }

        function closePublishAuthModal() {
            const modal = document.getElementById("publishAuthModal");
            modal.style.display = "none";
        }


        form.addEventListener("submit", function (e) {
            e.preventDefault();
            if (titleError.textContent.trim() !== "") { console.log("Blocked: duplicated title"); return; }
            if (!userLogged) { saveTaleDraft(); openPublishAuthModal();  return; } 

           // form.submit(); EL ENVÍO DE ESTE SUBMIT ROMPE EL FLUJO CON AJAX DE submitFragment.js.
            clearTaleDraft(); //si taleFormValidation hace un submit tradicional → se pisa y nunca entra al fetch.
        });
        // MODAL BUTTONS.
        document.getElementById("modalLoginBtn").addEventListener("click", () => {
            window.location.href = "/StoryTeller_v2.0/views/login.php?return_to=tale-form";
        });

        document.getElementById("modalRegisterBtn").addEventListener("click", () => {
            window.location.href = "/StoryTeller_v2.0/views/register.php?return_to=tale-form";
        });

        document.getElementById("modalCancelBtn").addEventListener("click", () => {
            closePublishAuthModal();
        });
    });
}
