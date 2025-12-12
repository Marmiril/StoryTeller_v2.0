// /js/modules/submitFragment.js
import { openSuccessModal } from "./successRedModal2.js";

export function initSubmitFragment() {

    const form = document.getElementById("taleForm");

    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const fd = new FormData(form);

        try {
            const response = await fetch("/StoryTeller_v2.0/php/begin_tale.php", {
                method: "POST",
                body: fd
            });

            const data = await response.json();
            console.log("DATA FROM PHP:", data);

            if (!data.success) {
                console.error(data.error);
                return;
            }

            openSuccessModal();

        } catch (err) {
            console.error("Fetch error:", err);
        }
    });
}
