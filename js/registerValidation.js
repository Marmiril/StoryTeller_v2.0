document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("form");

    const usernameInput = document.getElementById("username");
    const usernameError = usernameInput.parentElement.querySelector(".error-msg");

    const emailInput = document.getElementById("email");
    const emailError = emailInput.parentElement.querySelector(".error-msg");

    // AJAX - AVOID DUPLICATE USERNAME.
    usernameInput.addEventListener("blur", async () => {
        const username = usernameInput.value.trim();
        if (!username) return;

        try {
            const response = await fetch(`/StoryTeller_v2.0/php/check_user.php?username=${encodeURIComponent(username)}`);
            const data = await response.json();

            if (data.exists) { usernameError.textContent = "Username already exists."; }
            else { usernameError.textContent = ""; }
        } catch (error) { console.error("AJAX error:", error); }
    });


    // AVOID NAME > 3 WORDS.
    usernameInput.addEventListener("keydown", (e) => {

        const value = usernameInput.value.trim();
        const words = value.split(/\s+/).filter(Boolean);

        // Allow deleting
        if (e.key === "Backspace" || e.key === "Delete") { return; }

        if (e.key === " " && words.length >= 3) {
            e.preventDefault();
            usernameError.textContent = "Name cannot be longer";
            return;
        }

        // If already 3 words, freeze any extra input


        const cursorPos = usernameInput.selectionStart;
        const beforeCursor = usernameInput.value.slice(0, cursorPos);
        const beforeWords = beforeCursor.trim().split(/\s+/).filter(Boolean);

        // If cursor is after the 3rd word → block all typing
        if (beforeWords.length >= 3 && e.key !== " ") { return; }
        if (beforeWords.length >= 3) { e.preventDefault();
            user
        }

    });


    usernameInput.addEventListener("input", () => {

        // Avoid multiple spaces.
        usernameInput.value = usernameInput.value.replace(/\s+/g, " ");
        // Avpod leading space.
        usernameInput.value = usernameInput.value.replace(/^\s+/, "");

        usernameError.textContent = "";
    });


    // AJAX - AVOID DUPLICATE EMAIL.
    emailInput.addEventListener("blur", async () => {
        const email = emailInput.value.trim();
        if (!email) return;

        try {
            const response = await fetch(`/StoryTeller_v2.0/php/check_user.php?email=${encodeURIComponent(email)}`)
            const data = await response.json();

            if (data.exists) { emailError.textContent = "Email already exists."; }
            else { emailError.textContent = "" };
        } catch (error) { console.error("AJAX error:", error); }

    });

    const passwordInput = document.getElementById("password");
    const passwordError = passwordInput.parentElement.querySelector(".error-msg");

    form.addEventListener("submit", (e) => {

        let valid = true;

        usernameError.textContent = "";

        const nameValue = usernameInput.value.trim();

        // 1 - NOMBRE 
        // 1.1 NOMBRE VACÍO
        if (nameValue === "") { usernameError.textContent = "Name cannot be empty."; valid = false; }

        // 1.2  NOMBRE SÓLO NÚMEROS
        if (/^\d+$/.test(nameValue)) { usernameError.textContent = "Name cannot be only numbers."; valid = false; }

        // 1.3 NOMBRE LONGITUD MÍNIMA
        if (nameValue.length < 3) { usernameError.textContent = "Name must be at least 3 characters long."; valid = false; }

        // 2 - EMAIL
        emailError.textContent = "";

        const emailValue = emailInput.value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        // 2.1 EMAIL VACÍO
        if (emailValue === "") { emailError.textContent = "Email cannot be emptyu."; valid = false; }

        // 2.2 EMAIL FORMATO
        if (!emailPattern.test(emailValue)) { emailError.textContent = "Email format is not valid."; valid = false; }

        // 3 - PASSWORD
        passwordError.textContent = "";
        const passwordValue = passwordInput.value.trim();

        // 3.1 PASSWORD VACÍO
        if (passwordValue === "") { passwordError.textContent = "Password cannot be empty."; valid = false; }

        // 3.2 PASSWORD FORMATO
        if (passwordValue.length < 4 || passwordValue.length > 12) { passwordError.textContent = "Password must be between 4 and 12 characters long."; valid = false; }

        if (usernameError.textContent !== "" || emailError.textContent !== "" || !valid) { e.preventDefault(); }
    });


});