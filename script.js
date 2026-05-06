function toggleMenu() {
    document.querySelector('.sidebar').classList.toggle('active');
}

// auto close sa mobile
document.addEventListener("click", function(e) {
    const sidebar = document.querySelector(".sidebar");
    const btn = document.querySelector(".menu-btn");

    if (!sidebar || !btn) return;

    if (!sidebar.contains(e.target) && !btn.contains(e.target)) {
        sidebar.classList.remove("active");
    }
});