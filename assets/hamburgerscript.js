console.log("Hamburger JS loaded");

document.addEventListener("turbo:load", () => {
    const hamburger = document.getElementById("navbar-hamburger");
    const mobileMenu = document.getElementById("mobile-menu");

    console.log("Hamburger:", hamburger, "MobileMenu:", mobileMenu);

    if (hamburger && mobileMenu) {
        hamburger.addEventListener("click", () => {
            mobileMenu.classList.toggle("hidden");
        });

        // Hide menu when clicking links
        mobileMenu.querySelectorAll("a").forEach((link) => {
            link.addEventListener("click", () => {
                mobileMenu.classList.add("hidden");
                hamburger.classList.remove("open");
                console.log("Menu closed after link click");
            });
        });
    }

    // hide menu when the focus is on the document
    // document.addEventListener("focusout", () => {
    //     mobileMenu.classList.add("hidden");
    //     hamburger.classList.remove("open");
    // });
});

// document.addEventListener("DOMContentLoaded", function () {
//     const toggleBtn = document.getElementById("menu-toggle");
//     const hamburger = document.querySelector(".hamburger-menu");
//     const sidebar = document.getElementById("sidebar");

//     if (toggleBtn && hamburger && sidebar) {
//         toggleBtn.addEventListener("click", () => {
//             hamburger.classList.toggle("open");
//             sidebar.classList.toggle("open");
//         });

//         // Optional: auto-close sidebar on mobile when a link is clicked
//         const sidebarLinks = sidebar.querySelectorAll("a");
//         sidebarLinks.forEach(link => {
//             link.addEventListener("click", () => {
//                 if (window.innerWidth <= 768) {
//                     hamburger.classList.remove("open");
//                     sidebar.classList.remove("open");
//                 }
//             });
//         });
//     }
// });
