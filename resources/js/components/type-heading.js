/**
 * Typewriter heading (Benefits: "Unmatched benefits for your success").
 *
 * The heading is typed out letter by letter. It types each time the heading scrolls into view, and while it
 * stays on screen it is erased and typed again every REPEAT_MS. Letters keep their space while hidden, so the
 * heading never reflows.
 *
 * With `part` (a selector inside the heading) only that part is typed. The rest of the heading comes in
 * first, word by word (.intro-word, animated in app.css), and typing starts `after` ms later. Used by the
 * Tech heading: "We serve every tech stack," wipes in, then "matched to the work" is typed.
 *
 * The server renders the plain heading, which is what visitors without JS or with reduced motion see.
 * Screen readers get the whole heading from aria-label rather than letter by letter.
 */
const TYPE_MS = 55; // per letter
const ERASE_MS = 22;
const SPACE_MS = 110; // extra pause at word gaps
const REPEAT_MS = 12000; // pause before retyping while still on screen

export default ({ part = null, after = 0 } = {}) => ({
    letters: [],
    timer: null,
    visible: false,

    init() {
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        const el = this.$el;
        el.setAttribute('aria-label', el.textContent.replace(/\s+/g, ' ').trim());

        const root = part ? el.querySelector(part) : el;
        this.intro = Boolean(part);
        if (this.intro) this.splitIntro(el, root);

        // Split every text node into letter spans, keeping the <em> wrappers (and so their colour and font).
        const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
        const nodes = [];
        while (walker.nextNode()) nodes.push(walker.currentNode);
        nodes.forEach((node) => {
            const frag = document.createDocumentFragment();
            for (const ch of node.textContent) {
                if (/\s/.test(ch)) {
                    frag.append(' ');
                    if (this.letters.length) this.letters[this.letters.length - 1].gap = true;
                    continue;
                }
                const span = document.createElement('span');
                span.className = 'type-letter';
                span.setAttribute('aria-hidden', 'true');
                span.textContent = ch;
                frag.append(span);
                this.letters.push(span);
            }
            node.replaceWith(frag);
        });

        el.classList.add('is-typewriter');
        this.clear();

        new IntersectionObserver(([entry]) => {
            this.visible = entry.isIntersecting;
            if (!this.visible) {
                el.classList.remove('is-intro');
                this.halt();
            } else if (this.intro) {
                el.classList.add('is-intro');
                clearTimeout(this.timer);
                this.timer = setTimeout(() => this.type(0), after);
            } else {
                this.type(0);
            }
        }, { threshold: 0.6 }).observe(el);
    },

    // Wrap each word outside the typed part in a span that the intro animation reveals in turn.
    splitIntro(el, root) {
        const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
        const nodes = [];
        while (walker.nextNode()) if (!root.contains(walker.currentNode)) nodes.push(walker.currentNode);
        let n = 0;
        nodes.forEach((node) => {
            const frag = document.createDocumentFragment();
            node.textContent.split(/(\s+)/).forEach((piece) => {
                if (!piece) return;
                if (/^\s+$/.test(piece)) return frag.append(' ');
                const word = document.createElement('span');
                word.className = 'intro-word';
                word.setAttribute('aria-hidden', 'true');
                word.style.setProperty('--wi', n++);
                word.textContent = piece;
                frag.append(word);
            });
            node.replaceWith(frag);
        });
    },

    halt() {
        clearTimeout(this.timer);
        this.clear();
    },

    clear() {
        this.letters.forEach((l) => l.classList.remove('is-on'));
    },

    type(i) {
        clearTimeout(this.timer);
        if (!this.visible) return;
        if (i >= this.letters.length) {
            this.timer = setTimeout(() => this.erase(this.letters.length - 1), REPEAT_MS);
            return;
        }
        const letter = this.letters[i];
        letter.classList.add('is-on');
        this.timer = setTimeout(() => this.type(i + 1), TYPE_MS + (letter.gap ? SPACE_MS : 0));
    },

    erase(i) {
        clearTimeout(this.timer);
        if (!this.visible) return;
        if (i < 0) {
            this.timer = setTimeout(() => this.type(0), 500);
            return;
        }
        this.letters[i].classList.remove('is-on');
        this.timer = setTimeout(() => this.erase(i - 1), ERASE_MS);
    },
});
