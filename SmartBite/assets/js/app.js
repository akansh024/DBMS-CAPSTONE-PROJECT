document.addEventListener("DOMContentLoaded", () => {
    const themeToggle = document.getElementById("themeToggle");
    if (themeToggle) {
        themeToggle.addEventListener("click", () => {
            const root = document.documentElement;
            const nextTheme = root.getAttribute("data-theme") === "dark" ? "light" : "dark";
            root.setAttribute("data-theme", nextTheme);
            document.cookie = `smartbite_theme=${nextTheme};path=/;max-age=31536000`;
        });
    }

    document.querySelectorAll("[data-quantity-target]").forEach((input) => {
        input.addEventListener("change", () => {
            input.form?.submit();
        });
    });
});
