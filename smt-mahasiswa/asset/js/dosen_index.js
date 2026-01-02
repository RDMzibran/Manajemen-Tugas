document.addEventListener("DOMContentLoaded", () => {

    // animasi delay per row
    document.querySelectorAll(".row-animate").forEach((row, i) => {
        row.style.animationDelay = `${i * 0.05}s`;
    });

    // deadline merah kalau lewat
    const today = new Date().toISOString().split("T")[0];

    document.querySelectorAll(".deadline").forEach(td => {
        if (td.textContent < today) {
            td.classList.add("late");
        }
    });

});
