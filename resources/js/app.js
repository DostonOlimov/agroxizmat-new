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

const SLIDE_INTERVAL = 5000;

document.querySelectorAll('[data-slider]').forEach((slider) => {
    const track = slider.querySelector('[data-track]');
    const toggle = slider.querySelector('[data-slide-toggle]');
    if (!toggle) return;

    const controls = slider.querySelector('[data-slide-controls]');
    const dots = [...slider.querySelector('[data-slide-dots]').children];
    track.addEventListener('scroll', () => {
        const current = Math.round(track.scrollLeft / track.clientWidth);
        dots.forEach((dot, index) => dot.toggleAttribute('data-active', index === current));
    }, { passive: true });

    const move = (step) => {
        const last = track.children.length - 1;
        const next = Math.round(track.scrollLeft / track.clientWidth) + step;
        track.scrollTo({ left: (next < 0 ? last : next > last ? 0 : next) * track.clientWidth });
    };

    const canHover = matchMedia('(hover: hover)').matches;
    const isBusy = () => document.hidden || (canHover && controls.matches(':hover')) || slider.querySelector(':focus-visible');
    let timer;
    const start = () => {
        clearInterval(timer);
        timer = setInterval(() => isBusy() || move(1), SLIDE_INTERVAL);
    };
    const setPlaying = (playing) => {
        toggle.toggleAttribute('data-stopped', !playing);
        const label = playing ? toggle.dataset.labelPause : toggle.dataset.labelPlay;
        toggle.setAttribute('aria-label', label);
        toggle.title = label;
        playing ? start() : clearInterval(timer);
    };
    const restart = () => toggle.hasAttribute('data-stopped') || start();

    slider.querySelectorAll('[data-slide-step]').forEach((button) => {
        button.hidden = false;
        button.addEventListener('click', () => {
            move(Number(button.dataset.slideStep));
            restart();
        });
    });
    // Barmoq bilan surilganda keyingi almashish vaqti qaytadan sanaladi.
    track.addEventListener('touchend', restart, { passive: true });
    toggle.addEventListener('click', () => setPlaying(toggle.hasAttribute('data-stopped')));
    toggle.hidden = false;
    // Tizimda harakatni kamaytirish yoqilgan bo'lsa, rasmlar o'zi almashmaydi.
    setPlaying(!matchMedia('(prefers-reduced-motion: reduce)').matches);
});

const nav = document.querySelector('[data-nav]');

if (nav) {
    const toggle = document.querySelector('[data-nav-toggle]');
    const setOpen = (open) => {
        nav.toggleAttribute('data-open', open);
        toggle.setAttribute('aria-expanded', open);
    };
    toggle.addEventListener('click', () => setOpen(!nav.hasAttribute('data-open')));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && nav.hasAttribute('data-open') && !document.querySelector('[data-menu][open]')) {
            setOpen(false);
            toggle.focus();
        }
    });
}

// O'ng chetga sig'magan ro'yxat chapga qarab ochiladi.
document.querySelectorAll('[data-nav] [data-menu]').forEach((menu) => menu.addEventListener('toggle', () => {
    menu.removeAttribute('data-flip');
    if (menu.open) {
        const { right } = menu.querySelector('summary + div').getBoundingClientRect();
        menu.toggleAttribute('data-flip', right > root.clientWidth);
    }
}));

document.addEventListener('click', (event) => {
    document.querySelectorAll('[data-menu][open]').forEach((menu) => {
        if (!menu.contains(event.target)) menu.open = false;
    });
});
document.addEventListener('keydown', (event) => {
    const menu = event.key === 'Escape' && document.querySelector('[data-menu][open]');
    if (menu) {
        menu.open = false;
        menu.querySelector('summary').focus();
    }
});

// Filiallar 4 tadan ko'rsatiladi; xaritada tanlangan hududning kartasi bor sahifa o'zi ochiladi.
const pager = document.querySelector('[data-pager]');
let showCard = () => {};

if (pager) {
    const size = Number(pager.dataset.pager);
    const list = pager.querySelector('[data-pager-list]');
    const cards = [...list.children];
    const range = pager.querySelector('[data-pager-range]');
    const pages = Math.ceil(cards.length / size);
    let current = 0;
    const show = (page) => {
        if (page === current) return;
        // Oxirgi sahifada karta kam bo'lsa ham, tugmalar joyidan siljimaydi.
        if ((current + 1) * size <= cards.length) list.style.setProperty('--list-height', `${list.offsetHeight}px`);
        current = page;
        const first = page * size;
        const last = Math.min(first + size, cards.length);
        cards.forEach((card, index) => card.toggleAttribute('data-shown', index >= first && index < last));
        range.textContent = last - first > 1 ? `${first + 1}–${last}` : last;
    };
    showCard = (card) => show(Math.floor(cards.indexOf(card) / size));
    pager.querySelectorAll('[data-pager-step]').forEach((button) => button.addEventListener('click', () => {
        show((current + Number(button.dataset.pagerStep) + pages) % pages);
    }));
}

// Ro'yxatdagi filial va xaritadagi hududi birga ajralib turadi, qaysi biriga borilishidan qat'i nazar.
const mapLabel = document.querySelector('[data-map-label]');
const mapLabelDefault = mapLabel?.textContent;

document.querySelectorAll('[data-branch]').forEach((link) => {
    const region = document.querySelector(`[data-region="${CSS.escape(link.dataset.branch)}"]`);
    if (!region) return;
    const pair = [link, region];
    const setActive = (active) => {
        if (active && pager?.contains(link)) showCard(link);
        pair.forEach((element) => element.toggleAttribute('data-active', active));
        if (mapLabel) mapLabel.textContent = active ? link.dataset.branchName : mapLabelDefault;
    };
    pair.forEach((element) => {
        ['mouseenter', 'focusin'].forEach((type) => element.addEventListener(type, () => setActive(true)));
        ['mouseleave', 'focusout'].forEach((type) => element.addEventListener(type, () => setActive(false)));
    });
});
