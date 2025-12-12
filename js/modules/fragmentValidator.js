export function initFragmentValidator(textareaSelector, counterSelector, submitSelector) {
    const textarea  = document.querySelector(textareaSelector);
    const counter   = document.querySelector(counterSelector);
    const submitBtn = document.querySelector(submitSelector);

    if (!textarea || !counter || !submitBtn) return;

    submitBtn.disabled = true; // Disable before 150 words.

        const textLengthError = document.createElement("p");
        textLengthError.className = "input-error";
        textarea.insertAdjacentElement("afterend", textLengthError);

    textarea.addEventListener("input", () => {

        // Countwords.
        let words = textarea.value.trim().split(/\s+/).filter(Boolean);
        let wordCount = words.length;

        // Update counter.
        counter.textContent = `Words: ${wordCount}`;

        // Limit to 600 words.
        if (wordCount > 600) {
            textarea.value = words.slice(0, 600).join(" ");
            words = textarea.value.split(/\s+/).filter(Boolean);
            wordCount = words.length;
            counter.textContent = `Words: ${wordCount}`;
            textLengthError.textContent = "Text cannot be longer than 600 words.";
        } else {
            textLengthError.textContent = "";
        }


        // Style rules.
        if (wordCount >= 585) {
            counter.style.color = "red";
            counter.style.fontSize = "1rem";
            counter.style.fontWeight = "bold";        
        } else {
            counter.style.color = "#333";
            counter.style.fontSize = "0,85rem";
            counter.style.fontWeight = "normal";
        }

        // Enable/Disable submit.
        if (wordCount >= 150) {submitBtn.disabled = false; }
        else {submitBtn.disabled = true; }


    });


}