export function openSuccessModal() {
    document.getElementById("successModal").style.display = "flex";
}

export function initSuccessRedButtons() {
    const homeBtn    = document.getElementById   ("homeBtn");
    const profileBtn = document.getElementById("profileBtn");

    if (homeBtn) {
        homeBtn.addEventListener("click", () => {
            window.location.href = "/StoryTeller_v2.0/index.php";
        });
    }

    if (profileBtn) {
        profileBtn.addEventListener("click", () => {
            window.location.href = "/StoryTeller_v2.0/views/profile.php";
        });
    }
}
