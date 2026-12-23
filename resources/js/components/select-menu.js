/**
 * Contact form dropdowns ("How did you hear about us?", "Service Required").
 *
 * Replaces the browser's native option list with a styled listbox. The native <select> stays in the
 * form, visually hidden, and holds the value: it is what gets submitted, it carries old() input and
 * aria-invalid after a failed submit, and without JS it is shown instead (the custom button is x-cloak).
 * Keyboard: Enter / Space / Arrow keys open; Up/Down/Home/End move; Enter selects; Esc / Tab close;
 * typing a letter jumps to the next option starting with it.
 */
export default () => ({
    open: false,
    active: -1,
    value: '',
    options: [],

    init() {
        const select = this.$refs.select;
        this.options = [...select.options].filter((o) => o.value !== '').map((o) => ({ value: o.value, label: o.text }));
        this.value = select.value;
        select.classList.add('sr-only');
        select.tabIndex = -1;
        select.setAttribute('aria-hidden', 'true');
    },

    get label() {
        return this.options.find((o) => o.value === this.value)?.label ?? '';
    },

    show() {
        if (this.open) return;
        this.open = true;
        this.active = Math.max(0, this.options.findIndex((o) => o.value === this.value));
        this.$nextTick(() => this.scrollToActive());
    },

    hide(focusButton = true) {
        if (!this.open) return;
        this.open = false;
        if (focusButton) this.$refs.button.focus();
    },

    toggle() {
        this.open ? this.hide() : this.show();
    },

    choose(index) {
        const option = this.options[index];
        if (!option) return;
        this.value = option.value;
        const select = this.$refs.select;
        select.value = option.value;
        select.dispatchEvent(new Event('change', { bubbles: true }));
        this.hide();
    },

    move(step) {
        if (!this.open) return this.show();
        const last = this.options.length - 1;
        this.active = step === 'first' ? 0 : step === 'last' ? last : Math.min(last, Math.max(0, this.active + step));
        this.scrollToActive();
    },

    typeahead(event) {
        if (event.key.length !== 1 || event.ctrlKey || event.metaKey || event.altKey || event.key === ' ') return;
        const key = event.key.toLowerCase();
        const start = this.active + 1;
        const order = [...this.options.slice(start), ...this.options.slice(0, start)];
        const hit = order.find((o) => o.label.toLowerCase().startsWith(key));
        if (!hit) return;
        if (!this.open) this.show();
        this.active = this.options.indexOf(hit);
        this.scrollToActive();
    },

    scrollToActive() {
        this.$refs.list?.children[this.active]?.scrollIntoView({ block: 'nearest' });
    },
});
