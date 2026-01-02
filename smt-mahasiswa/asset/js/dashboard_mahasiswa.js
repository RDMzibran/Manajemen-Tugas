// ============================
// COUNTER ANIMATION
// ============================
document.querySelectorAll('.counter').forEach(counter => {
    const target = +counter.dataset.value;
    let current = 0;
    const speed = 20;

    const update = () => {
        const increment = Math.ceil(target / 50);
        current += increment;

        if (current >= target) {
            counter.innerText = target;
        } else {
            counter.innerText = current;
            setTimeout(update, speed);
        }
    };

    update();
});

// ============================
// CARD STAGGER ANIMATION
// ============================
const cards = document.querySelectorAll('.card');

cards.forEach((card, index) => {
    card.style.animationDelay = `${index * 0.15}s`;
});
