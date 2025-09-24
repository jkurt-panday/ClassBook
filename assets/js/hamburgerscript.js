document.addEventListener("DOMContentLoaded", function () {
    const toggleBtn = document.getElementById("menu-toggle");
    const hamburger = document.querySelector(".hamburger-menu");
    const sidebar = document.getElementById("sidebar");

    if (toggleBtn && hamburger && sidebar) {
        toggleBtn.addEventListener("click", () => {
            hamburger.classList.toggle("open");
            sidebar.classList.toggle("open");
        });

        // Optional: auto-close sidebar on mobile when a link is clicked
        const sidebarLinks = sidebar.querySelectorAll("a");
        sidebarLinks.forEach(link => {
            link.addEventListener("click", () => {
                if (window.innerWidth <= 768) {
                    hamburger.classList.remove("open");
                    sidebar.classList.remove("open");
                }
            });
        });
    }
});
