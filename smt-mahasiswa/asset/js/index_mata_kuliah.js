const filterInput = document.getElementById("filter");
const rows = document.querySelectorAll("#mkTable tbody tr");

filterInput.addEventListener("keyup", () => {
    const keyword = filterInput.value.toLowerCase();

    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(keyword) ? "" : "none";
    });
});
s