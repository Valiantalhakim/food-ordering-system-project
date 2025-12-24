document.addEventListener('DOMContentLoaded', () => {
    initSlider();
    initFilter();
});

function initSlider() {
    const slider = document.querySelector('[data-slider]');
    if (!slider) return;

    const track = slider.querySelector('.slider-track');
    const slides = Array.from(slider.querySelectorAll('.slide'));
    const dots = Array.from(slider.querySelectorAll('.dot-btn'));

    let current = 0;
    let timer;

    const applyDotState = () => {
        dots.forEach((dot, i) => {
            const isActive = i === current;
            dot.classList.toggle('active', isActive);
            const activeClasses = ['ring-2', 'ring-offset-2', 'ring-primary/50', 'bg-gradient-to-r', 'from-primary', 'to-accent', 'scale-110', 'border-transparent'];
            const inactiveClasses = ['ring-0', 'bg-white/10', 'border-white/30', 'scale-100'];
            dot.classList.remove(...activeClasses, ...inactiveClasses);
            dot.classList.add(...(isActive ? activeClasses : inactiveClasses));
        });
    };

    const goTo = (index) => {
        current = (index + slides.length) % slides.length;
        track.style.transform = `translateX(-${current * 100}%)`;
        applyDotState();
    };

    const start = () => {
        timer = setInterval(() => goTo(current + 1), 4500);
    };

    const stop = () => timer && clearInterval(timer);

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            stop();
            goTo(i);
            start();
        });
    });

    goTo(0);
    start();
}

function initFilter() {
    const chips = Array.from(document.querySelectorAll('.chip'));
    const cards = Array.from(document.querySelectorAll('.menu-card'));
    if (!chips.length || !cards.length) return;

    const activeChipClasses = ['bg-gradient-to-r', 'from-primary/20', 'to-accent/30', 'border-accent/60', 'text-white', 'shadow', 'shadow-accent/30'];
    const inactiveChipClasses = ['bg-white/5', 'border-white/10', 'text-slate-100', 'shadow-none'];

    const setChipState = (chip, isActive) => {
        chip.classList.remove(...activeChipClasses, ...inactiveChipClasses, 'active');
        chip.classList.add(...(isActive ? activeChipClasses : inactiveChipClasses));
        if (isActive) chip.classList.add('active');
    };

   
    chips.forEach((chip, idx) => setChipState(chip, idx === 0));

    chips.forEach((chip) => {
        chip.addEventListener('click', () => {
            chips.forEach((c) => setChipState(c, c === chip));

            const target = chip.dataset.filter;
            cards.forEach((card) => {
                const match = target === 'all' || card.dataset.category === target;
                card.classList.toggle('hidden', !match);
                card.classList.toggle('flex', match);
            });
        });
    });
}
