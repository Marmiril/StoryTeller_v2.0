import { openSuccessModal } from "./successRedModal.js";

export function initSubmitFragment() {

    const form = document.getElementById("taleForm");

    form.addEventListener("submit", async (e) => {
        e.preventDefault();

        const formData = new FormData(form);

        // Autodetection
        const mode = formData.get("mode");
        const endpoint = mode === "new"
            ? "/StoryTeller_v2.0/php/begin_tale.php"
            : "/StoryTeller_v2.0/php/add_fragment.php";

        try {
            const response = await fetch(endpoint, {
                method: "POST",
                body: formData
            });

            const data = await response.json();

            if (!data.success) { console.error("Server error", data.error); return; }

            if (mode === "new" && data.tale_id) {
                const hidden = document.createElement("input");
                hidden.type = "hidden";
                hidden.name = "tale_id";
                hidden.value = data.tale_id;
                form.appendChild(hidden);
            }
            openSuccessModal();
            
        } catch (err) {
            console.error("Fetch error:", err);
        }
    });
}
