// 🔍 Live search (judul + mata kuliah)
const search = document.getElementById("search");
const rows = document.querySelectorAll(".table-dark tr:not(:first-child)");

search?.addEventListener("keyup", e => {
  const term = e.target.value.toLowerCase();

  rows.forEach(r => {
    const text = r.innerText.toLowerCase();
    r.style.display = text.includes(term) ? "" : "none";
  });
});

// ✨ subtle hover delay
rows.forEach(r => {
  r.addEventListener("mouseenter", () => r.classList.add("hover"));
  r.addEventListener("mouseleave", () => r.classList.remove("hover"));
});
