import { animate } from 'motion/mini';

const easing = [0.16, 1, 0.3, 1];
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

/**
 * Prepares the entry motion for the hero column and the scroll-reveal
 * animations for the rest of the page sections marked with data attributes.
 */
export function initLandingMotion() {
    const root = document.querySelector('[data-motion-page]');

    if (!root || root.dataset.motionReady === 'true') {
        return;
    }

    root.dataset.motionReady = 'true';

    initHeaderScroll(root);

    if (reducedMotion.matches) {
        return;
    }

    animateHero(root);
    observeReveals(root);
}

/**
 * Animates a list of elements with a fade-up and a small stagger.
 */
function reveal(items, { distance = 18, duration = 0.6, step = 0.08, startDelay = 0 } = {}) {
    items.forEach((item, index) => {
        try {
            animate(
                item,
                { opacity: [0, 1], y: [distance, 0] },
                { duration, delay: startDelay + index * step, ease: easing },
            );
        } catch {
            item.style.opacity = '';
        }
    });
}

/**
 * Keeps the header state and scroll progress bar in sync with the page.
 */
function initHeaderScroll(root) {
    const header = root.querySelector('[data-landing-header]');
    const progress = root.querySelector('[data-scroll-progress]');
    let frame = null;

    const update = () => {
        frame = null;

        const scrollY = window.scrollY;

        if (header) {
            header.classList.toggle('is-scrolled', scrollY > 8);
        }

        if (progress) {
            const max = document.documentElement.scrollHeight - window.innerHeight;
            const ratio = max > 0 ? Math.min(scrollY / max, 1) : 0;
            progress.style.transform = `scaleX(${ratio})`;
        }
    };

    const requestUpdate = () => {
        if (frame === null) {
            frame = requestAnimationFrame(update);
        }
    };

    window.addEventListener('scroll', requestUpdate, { passive: true });
    window.addEventListener('resize', requestUpdate);
    window.addEventListener('livewire:navigated', requestUpdate);

    update();
}

/**
 * Fades and lifts the hero content in on first paint.
 */
function animateHero(root) {
    const hero = root.querySelector('[data-hero]');

    if (!hero) {
        return;
    }

    reveal([...hero.children], { distance: 22, duration: 0.75, step: 0.1, startDelay: 0.05 });
}

/**
 * Reveals marked blocks once they scroll into view, staggering grouped children.
 */
function observeReveals(root) {
    const targets = [...root.querySelectorAll('[data-reveal], [data-reveal-group]')];

    if (!targets.length) {
        return;
    }

    const itemsFor = (element) =>
        element.hasAttribute('data-reveal-group') ? [...element.children] : [element];

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                reveal(itemsFor(entry.target));
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -6% 0px' },
    );

    targets.forEach((element) => {
        const { top } = element.getBoundingClientRect();

        if (top < window.innerHeight * 0.9) {
            return;
        }

        itemsFor(element).forEach((item) => {
            item.style.opacity = '0';
        });

        observer.observe(element);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLandingMotion, { once: true });
} else {
    initLandingMotion();
}

document.addEventListener('livewire:navigated', initLandingMotion);
