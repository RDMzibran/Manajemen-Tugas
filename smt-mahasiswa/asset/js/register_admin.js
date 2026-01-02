document.addEventListener("DOMContentLoaded", () => {

    /* =========================
       AUTO FOCUS FIELD PERTAMA
    ========================= */
    const firstInput = document.querySelector("input");
    if (firstInput) firstInput.focus();

    /* =========================
       SHOW / HIDE PASSWORD
    ========================= */
    const password = document.querySelector('input[name="password"]');

    if (password) {
        const toggle = document.createElement("span");
        toggle.innerHTML = "👁️";
        toggle.style.cursor = "pointer";
        toggle.style.position = "absolute";
        toggle.style.right = "14px";
        toggle.style.top = "38px";
        toggle.style.userSelect = "none";
        toggle.style.opacity = ".7";

        password.parentElement.style.position = "relative";
        password.parentElement.appendChild(toggle);

        toggle.addEventListener("click", () => {
            password.type =
                password.type === "password" ? "text" : "password";
            toggle.innerHTML =
                password.type === "password" ? "👁️" : "🙈";
        });
    }

    /* =========================
       BUTTON LOADING STATE
    ========================= */
    const form = document.querySelector("form");
    const button = form.querySelector("button");

    form.addEventListener("submit", () => {
        button.innerHTML = "⏳ Memproses...";
        button.disabled = true;
    });

});
