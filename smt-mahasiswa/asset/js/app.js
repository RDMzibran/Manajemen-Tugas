// sidebar collapse
const sidebar = document.getElementById("sidebar");
document.getElementById("toggleSidebar").onclick = () => {
    sidebar.classList.toggle("collapsed");
};

// dark / light mode
const themeBtn = document.getElementById("toggleTheme");
const body = document.body;

// load saved mode
if (localStorage.getItem("theme") === "dark") {
    body.classList.add("dark");
    themeBtn.textContent = "☀️";
}

themeBtn.onclick = () => {
    body.classList.toggle("dark");
    const mode = body.classList.contains("dark") ? "dark" : "light";
    localStorage.setItem("theme", mode);
    themeBtn.textContent = mode === "dark" ? "☀️" : "🌙";
};
