export function openSuccessModal() {
    const modal = document.getElementById("successModal");    
    if(!modal) { console.error = "Error opening success modal."; return; }
    modal.style.display = "flex";        
}

export function closeSuccessModal() { 
    const modal = document.getElementById("successModal");
    if (!modal) { console.error = "Modal #successModal not found"; return; }
    modal.style.display = "none";
}

export function initSuccessRedButtons() {
    const homeBtn = document.getElementById("homeBtn");
    const profileBtn = document.getElementById("profileBtn");

    if(homeBtn) { homeBtn.addEventListener("click", () => {
        closeSuccessModal();
        window.location.href = "/StoryTeller_v2.0/index.php" });          
    }
    if(profileBtn) {profileBtn.addEventListener("click", () => {
        closeSuccessModal();
        window.location.href = "/StoryTeller_v2.0/views/profile.php"});        
    }
}