import Alpine from 'alpinejs';
import productsShowcase from './components/products-showcase';
import storySlider from './components/story-slider';
import starfield from './components/starfield';

// Let Vite fingerprint static images and fonts so Blade can use Vite::asset().
import.meta.glob(['../images/**', '../fonts/**/*.woff2'], { eager: false });

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('productsShowcase', productsShowcase);
    Alpine.data('storySlider', storySlider);
    Alpine.data('starfield', starfield);

    // Floating nav "More" menu and mobile menu share this pattern.
    Alpine.data('disclosure', (open = false) => ({
        open,
        toggle() {
            this.open = !this.open;
        },
        close(focusTrigger = false) {
            if (!this.open) return;
            this.open = false;
            if (focusTrigger) this.$refs.trigger?.focus();
        },
    }));

    // Floating nav: tucks away while the footer's base row is on screen so it never covers it.
    Alpine.data('floatingNav', () => ({
        open: false,
        tucked: false,
        toggle() {
            this.open = !this.open;
        },
        close(focusTrigger = false) {
            if (!this.open) return;
            this.open = false;
            if (focusTrigger) this.$refs.trigger?.focus();
        },
        init() {
            const target = document.getElementById('footer-base');
            if (!target || !('IntersectionObserver' in window)) return;
            new IntersectionObserver(([entry]) => {
                this.tucked = entry.isIntersecting;
                if (this.tucked) this.open = false;
            }).observe(target);
        },
    }));
});

Alpine.start();

/*
 * Scroll reveal: [data-reveal] elements and the children of [data-reveal-stagger] fade up once
 * when they enter the viewport. Skipped entirely under prefers-reduced-motion.
 */
if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.documentElement.classList.add('reveal-ready');
    const revealer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-revealed');
            revealer.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.1 });

    document.querySelectorAll('[data-reveal]').forEach((el) => revealer.observe(el));
    document.querySelectorAll('[data-reveal-stagger]').forEach((group) => {
        [...group.children].forEach((child, i) => {
            child.style.setProperty('--reveal-delay', `${Math.min(i, 5) * 90}ms`);
            revealer.observe(child);
        });
    });
}

/*
 * Sections marked .defer-render (content-visibility: auto) skip rendering during page load.
 * Their placeholder height is only an estimate, so in-page #links would land in the wrong place.
 * We render them for real: all at once when a #link is used or the URL has a hash (e.g. the
 * contact form's redirect to /#contact), otherwise one section at a time after load.
 */
const deferred = () => [...document.querySelectorAll('.defer-render')];
const renderAll = () => deferred().forEach((el) => el.classList.remove('defer-render'));

if (location.hash) renderAll();
document.addEventListener('click', (event) => {
    if (event.target.closest?.('a[href*="#"]')) renderAll();
}, { capture: true });

const renderGradually = () => {
    const next = deferred()[0];
    if (!next) return;
    next.classList.remove('defer-render');
    setTimeout(renderGradually, 120);
};

// Below-the-fold fonts: fetched after load so they never delay the hero (see css/fonts-deferred.css).
const afterLoad = () => {
    import('../css/fonts-deferred.css');
    // Arriving on /#section: heights above it (sticky showcase, deferred sections) settle after
    // the browser's own jump, so align once more.
    const target = location.hash.length > 1 && document.getElementById(decodeURIComponent(location.hash.slice(1)));
    if (target) requestAnimationFrame(() => target.scrollIntoView({ behavior: 'instant' }));
    setTimeout(renderGradually, 1500);
};
if (document.readyState === 'complete') afterLoad();
else window.addEventListener('load', afterLoad, { once: true });
