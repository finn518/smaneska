document.addEventListener("DOMContentLoaded", function () {
    const toggle = document.querySelector(".dropdown-toggle");
    const menu = document.querySelector(".dropdown");

    if (toggle && menu) {
        toggle.addEventListener("click", function (e) {
            e.preventDefault();
            menu.classList.toggle("open");
        });

        window.addEventListener("click", function (e) {
            if (!menu.contains(e.target)) {
                menu.classList.remove("open");
            }
        });
    }
});
