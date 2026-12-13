/**
 * Selected Products: scroll-driven showcase.
 *
 * The section is made taller than its panel; the panel is position: sticky.
 * While pinned, vertical scroll progress picks the active product, and the
 * next product slides in from the right (CSS transitions, ~1.2s ease).
 * Buttons scroll the page to a product's zone, so keyboard users get the same result.
 * With prefers-reduced-motion the global CSS removes the transitions; products still change on scroll.
 */
const LEAD = 0.35;       // how early (in steps) the next product starts sliding in
const HOLD_AFTER = 0.4;  // extra pinned scroll after the last product, in steps

export default (count = 1) => ({
    count,
    active: 0,
    stickyTop: 0,
    step: 0,
    enabled: count > 1,
    frame: null,

    init() {
        if (!this.enabled) return;

        const measure = () => this.measure();
        this.onScroll = () => {
            if (this.frame) return;
            this.frame = requestAnimationFrame(() => {
                this.frame = null;
                this.update();
            });
        };

        new ResizeObserver(measure).observe(this.$refs.panel);
        window.addEventListener('resize', measure, { passive: true });
        window.addEventListener('scroll', this.onScroll, { passive: true });
        // No synchronous measure here: the ResizeObserver fires once after first layout,
        // which avoids forcing a layout while Alpine is still initialising the page.
    },

    measure() {
        const vh = window.innerHeight;
        const panelHeight = this.$refs.panel.offsetHeight;
        // Panels taller than the viewport pin by their bottom edge, so the cards stay in view.
        this.stickyTop = Math.min(0, vh - panelHeight);
        // Scroll distance per product while pinned.
        this.step = Math.max(vh * 0.55, 360);
        this.$el.style.height = `${panelHeight + this.extra}px`;
        this.update();
    },

    // Pinned distance: one step per product change, plus a short hold after the last one.
    get extra() {
        return (this.count - 1 + HOLD_AFTER) * this.step;
    },

    update() {
        const scrolled = Math.max(0, this.stickyTop - this.$el.getBoundingClientRect().top);
        // The next product starts sliding in after (1 - LEAD) of a step, so the first scroll already responds.
        this.active = Math.min(this.count - 1, Math.floor(scrolled / this.step + LEAD));
    },

    go(index) {
        const target = Math.max(0, Math.min(this.count - 1, index));
        if (!this.enabled) {
            this.active = target;
            return;
        }
        const sectionTop = window.scrollY + this.$el.getBoundingClientRect().top;
        // Middle of the target product's scroll zone.
        const top = sectionTop - this.stickyTop + Math.max(0, target - LEAD + 0.5) * this.step;
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({ top, behavior: reduce ? 'auto' : 'smooth' });
    },

    pad(n) {
        return String(n).padStart(2, '0');
    },
});
