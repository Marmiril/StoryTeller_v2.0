// ============================
// STORAGE
// ============================
export function saveTaleDraft() {
    const title    = document.getElementById("title")?.value    || "";
    const keyword  = document.getElementById("keyword")?.value  || "";
    const fragment = document.getElementById("fragment")?.value || "";
    const steps    = document.getElementById("steps")?.value    || "";
    const theme    = document.getElementById("theme")?.value    || "";
    const counter  = document.getElementById("wordCounter");

    // wordCount lo sacamos del counter
    let wordCount = "";
    if (counter) {
        wordCount = counter.textContent.replace(/[^\d]/g, ""); // extrae solo números
    }

    title     && sessionStorage.setItem("store_title",        title);
    keyword   && sessionStorage.setItem("store_keyword",    keyword);
    fragment  && sessionStorage.setItem("store_fragment",  fragment);
    steps     && sessionStorage.setItem("store_steps",        steps);
    theme     && sessionStorage.setItem("store_theme",         theme);
    wordCount && sessionStorage.setItem("store_wordCount", wordCount);
}



// ============================
// RESTORE
// ============================
export function restoreTaleDraft() {
    const storedTitle     = sessionStorage.getItem   ("store_title");
    const storedKeyword   = sessionStorage.getItem ("store_keyword");
    const storedFragment  = sessionStorage.getItem("store_fragment");
    const storedSteps     = sessionStorage.getItem   ("store_steps");
    const storedTheme     = sessionStorage.getItem   ("store_theme");

    storedTitle    && (document.getElementById   ("title").value =    storedTitle);
    storedKeyword  && (document.getElementById ("keyword").value =  storedKeyword);
    storedFragment && (document.getElementById("fragment").value = storedFragment);
    storedSteps    && (document.getElementById   ("steps").value =    storedSteps);
    storedTheme    && (document.getElementById   ("theme").value =    storedTheme);

    // IMPORTANTE:
    // NO tocamos wordCounter.
    // Dejar que fragmentValidator.js lo calcule.
    // Así se evita completamente el error de "null".
    
    // Forzar recalcular el contador:
    const fragmentElem = document.getElementById("fragment");
    if (fragmentElem) {
        fragmentElem.dispatchEvent(new Event("input"));
    }
}



// ============================
// CLEAR
// ============================
export function clearTaleDraft() {
    const keys = [
        "store_title",
        "store_keyword",
        "store_fragment",
        "store_steps",
        "store_theme",
        "store_wordCount"
    ];

    keys.forEach(key => sessionStorage.removeItem(key));
}
