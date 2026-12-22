const root = document.documentElement;
const save = (key, value) => {
    try {
        localStorage.setItem(key, value);
    } catch {
        // Xotira yopiq bo'lsa, tanlov faqat shu sahifada amal qiladi.
    }
};

const panel = document.querySelector('[data-accessibility]');

if (panel) {
    const contrast = panel.querySelector('[data-contrast]');
    contrast.setAttribute('aria-pressed', root.classList.contains('contrast'));
    contrast.addEventListener('click', () => {
        const on = root.classList.toggle('contrast');
        contrast.setAttribute('aria-pressed', on);
        save('contrast', on ? '1' : '0');
    });

    panel.querySelectorAll('[data-text-step]').forEach((button) => button.addEventListener('click', () => {
        const size = Math.min(3, Math.max(0, Number(root.dataset.text || 0) + Number(button.dataset.textStep)));
        root.dataset.text = size;
        save('text', size);
    }));
    panel.hidden = false;
}

document.querySelectorAll('[data-slider]').forEach((slider) => {
    const track = slider.querySelector('[data-track]');

    slider.querySelectorAll('[data-slide-step]').forEach((button) => {
        button.hidden = false;
        button.addEventListener('click', () => {
            const last = track.children.length - 1;
            const next = Math.round(track.scrollLeft / track.clientWidth) + Number(button.dataset.slideStep);
            track.scrollTo({ left: (next < 0 ? last : next > last ? 0 : next) * track.clientWidth });
        });
    });
});
