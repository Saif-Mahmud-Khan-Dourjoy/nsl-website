/**
 * Benefits > Flexible engagement plans: billing-period tabs.
 *
 * A dark pill sits behind the selected tab and slides to the new one on change. It is placed from the
 * tab's own offset, so it follows the real button size (fonts, wrapping) and is re-placed whenever the
 * tab row resizes, including the first time the section is rendered (it uses content-visibility).
 * `changes` counts tab changes so the card illustration can play a short nudge on each one.
 * The panels' fade and the bullets' stagger are in the markup (x-transition) and app.css.
 */
export default (first) => ({
    tab: first,
    changes: 0,
    pill: { opacity: 0 },

    init() {
        const place = () => this.place();
        new ResizeObserver(place).observe(this.$refs.tabs);
        document.fonts?.ready.then(place);
    },

    select(key, button) {
        if (this.tab === key) return;
        this.tab = key;
        this.changes++;
        this.place(button);
    },

    place(button = this.$refs.tabs.querySelector(`[data-tab="${this.tab}"]`)) {
        if (!button || !button.offsetWidth) return; // not rendered yet
        this.pill = {
            opacity: 1,
            width: `${button.offsetWidth}px`,
            height: `${button.offsetHeight}px`,
            transform: `translate(${button.offsetLeft}px, ${button.offsetTop}px)`,
        };
    },
});
