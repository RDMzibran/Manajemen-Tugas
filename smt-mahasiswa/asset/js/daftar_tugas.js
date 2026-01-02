document.addEventListener("DOMContentLoaded", () => {

    /* ==========================
       1. DEADLINE CHECKER
    ========================== */
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    document.querySelectorAll("td.deadline").forEach(td => {
        const rawDate = td.textContent.trim();
        const deadline = new Date(rawDate);

        if (!isNaN(deadline) && deadline < today) {
            td.classList.add("late");
        }
    });

    /* ==========================
       2. SEARCH REALTIME
    ========================== */
    const searchInput = document.getElementById("search");
    const rows = document.querySelectorAll("tbody tr");

    if (searchInput) {
        searchInput.addEventListener("input", () => {
            const keyword = searchInput.value.toLowerCase();

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? "" : "none";

                if (text.includes(keyword) && keyword !== "") {
                    row.style.background = "#eef2ff";
                } else {
                    row.style.background = "";
                }
            });
        });
    }

    /* ==========================
       3. ROW ENTRY ANIMATION
    ========================== */
    rows.forEach((row, i) => {
        row.style.opacity = "0";
        row.style.transform = "translateY(20px)";

        setTimeout(() => {
            row.style.transition = "all .4s ease";
            row.style.opacity = "1";
            row.style.transform = "translateY(0)";
        }, i * 50);
    });

});
