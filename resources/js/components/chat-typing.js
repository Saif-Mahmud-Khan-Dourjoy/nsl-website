/**
 * Benefits > Collaborative development: the feedback thread plays like a live chat.
 *
 * One message at a time: the row (avatar, name, time) appears with a "typing" indicator, then the text
 * is typed out, then the next person replies. After the last message the thread rests, fades out and
 * starts again. It only runs while the card is on screen and the tab is visible.
 *
 * The server renders every message in full, which is what visitors without JS or with reduced motion
 * see. While typing, the rest of each text stays in place but invisible, so lines never re-wrap and the
 * card never changes height. Screen readers get each full message from a visually hidden copy.
 */
const TYPING_MS = 900; // "typing…" before each message
const CHAR_MS = 24; // per character
const AFTER_MS = 650; // pause after a message
const REST_MS = 3800; // pause once the whole thread is shown
const FADE_MS = 500;

export default () => ({
    rows: [],
    running: false,
    timer: null,

    init() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

        this.rows = [...this.$el.querySelectorAll('[data-message]')].map((row) => {
            const text = row.querySelector('[data-text]');
            const full = text.textContent.trim();
            const typed = document.createElement('span');
            const rest = document.createElement('span');
            const copy = document.createElement('span');
            typed.setAttribute('aria-hidden', 'true');
            rest.setAttribute('aria-hidden', 'true');
            rest.className = 'invisible';
            copy.className = 'sr-only';
            copy.textContent = full;
            text.replaceChildren(copy, typed, rest);
            return { row, full, typed, rest };
        });

        this.$el.classList.add('is-playing'); // rows now wait hidden until their turn (app.css)
        this.reset();
        new IntersectionObserver(([entry]) => (entry.isIntersecting ? this.start() : this.stop()), { threshold: 0.3 }).observe(this.$el);
        document.addEventListener('visibilitychange', () => (document.hidden ? this.stop() : this.start()));
    },

    // Hide every row at once, without their fade, before the thread fades back in. Otherwise the rows
    // would still be fading out while the list fades in, and the old thread flickers back for a moment.
    reset() {
        this.rows.forEach(({ row, full, typed, rest }) => {
            row.style.transition = 'none';
            row.classList.remove('is-shown', 'is-typing');
            typed.textContent = '';
            rest.textContent = full;
        });
        void this.$el.offsetHeight; // commit the hidden state before transitions come back
        this.rows.forEach(({ row }) => (row.style.transition = ''));
        this.$el.style.opacity = '1';
        this.next = 0;
        this.chars = 0;
    },

    start() {
        if (this.running || document.hidden) return;
        this.running = true;
        this.tick();
    },

    stop() {
        this.running = false;
        clearTimeout(this.timer);
    },

    later(fn, ms) {
        clearTimeout(this.timer);
        this.timer = setTimeout(() => this.running && fn(), ms);
    },

    // One step of the thread; each step schedules the next, so stop() can pause it anywhere.
    tick() {
        const message = this.rows[this.next];
        if (!message) {
            // Whole thread shown: rest, fade out, start again.
            this.later(() => {
                this.$el.style.opacity = '0';
                this.later(() => {
                    this.reset();
                    this.later(() => this.tick(), FADE_MS);
                }, FADE_MS);
            }, REST_MS);
            return;
        }

        const { row, full, typed, rest } = message;
        if (!row.classList.contains('is-shown')) {
            row.classList.add('is-shown', 'is-typing');
            this.later(() => {
                row.classList.remove('is-typing');
                this.tick();
            }, TYPING_MS);
            return;
        }

        if (this.chars < full.length) {
            row.classList.remove('is-typing'); // in case it was paused while "typing…"
            this.chars++;
            typed.textContent = full.slice(0, this.chars);
            rest.textContent = full.slice(this.chars);
            this.later(() => this.tick(), CHAR_MS);
            return;
        }

        this.next++;
        this.chars = 0;
        this.later(() => this.tick(), AFTER_MS);
    },
});
