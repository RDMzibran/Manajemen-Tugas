const box = document.querySelector('.login-box');

box.addEventListener('mousemove', e => {
    const x = e.offsetX;
    const y = e.offsetY;
    box.style.boxShadow = `${x/20}px ${y/20}px 40px rgba(34,211,238,.35)`;
});

box.addEventListener('mouseleave', () => {
    box.style.boxShadow = `0 0 40px rgba(34,211,238,.25)`;
});
