/* Gyanman Interiors Admin — interactivity */
(function () {
    "use strict";

    // Sidebar toggle (mobile)
    const sidebar = document.getElementById("adminSidebar");
    const toggle = document.getElementById("sidebarToggle");
    const overlay = document.getElementById("sidebarOverlay");

    function closeSidebar() {
        if (sidebar) sidebar.classList.remove("open");
        if (overlay) overlay.classList.remove("open");
    }

    if (toggle && sidebar) {
        toggle.addEventListener("click", function () {
            sidebar.classList.toggle("open");
            if (overlay) overlay.classList.toggle("open", sidebar.classList.contains("open"));
        });
    }
    if (overlay) overlay.addEventListener("click", closeSidebar);

    // Color picker <-> hex input sync (theme editor)
    document.querySelectorAll(".color-row").forEach(function (row) {
        const color = row.querySelector('input[type="color"]');
        const text = row.querySelector('input[type="text"]');
        if (color && text) {
            color.addEventListener("input", function () { text.value = color.value; });
            text.addEventListener("input", function () {
                if (/^#[0-9A-Fa-f]{6}$/.test(text.value)) color.value = text.value;
            });
        }
    });

    // Confirm before delete
    document.querySelectorAll("form[data-confirm]").forEach(function (form) {
        form.addEventListener("submit", function (e) {
            if (!confirm(form.dataset.confirm)) e.preventDefault();
        });
    });

    // Auto-dismiss alerts after 5s
    document.querySelectorAll(".alert-admin").forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = "opacity 0.5s";
            alert.style.opacity = "0";
            setTimeout(function () { alert.remove(); }, 500);
        }, 5000);
    });
})();
