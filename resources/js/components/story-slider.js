/**
 * Client stories: native horizontal scroll-snap with prev/next buttons and a video modal (<dialog>).
 */
export default () => ({
    atStart: true,
    atEnd: false,
    index: 0,
    video: null,
    videoTitle: '',

    init() {
        this.$nextTick(() => this.sync());
        window.addEventListener('resize', () => this.sync(), { passive: true });
    },

    sync() {
        const t = this.$refs.track;
        this.atStart = t.scrollLeft <= 4;
        this.atEnd = t.scrollLeft + t.clientWidth >= t.scrollWidth - 4;
        // Active card: the last one whose start has reached the track's left padding.
        const pad = parseFloat(getComputedStyle(t).scrollPaddingLeft) || 0;
        const left = t.getBoundingClientRect().left + pad + 8;
        const cards = [...t.children];
        this.index = this.atEnd ? cards.length - 1 : Math.max(0, cards.filter((c) => c.getBoundingClientRect().left <= left).length - 1);
    },

    stepSize() {
        const t = this.$refs.track;
        const first = t.children[0];
        const gap = parseFloat(getComputedStyle(t).columnGap) || 0;
        return first ? first.getBoundingClientRect().width + gap : t.clientWidth;
    },

    scrollByCards(direction) {
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        this.$refs.track.scrollBy({ left: direction * this.stepSize(), behavior: reduce ? 'auto' : 'smooth' });
    },

    prev() {
        this.scrollByCards(-1);
    },

    next() {
        this.scrollByCards(1);
    },

    play(url, name) {
        this.video = url;
        this.videoTitle = `Video story from ${name}`;
        this.$refs.dialog.showModal();
    },

    stop() {
        this.video = null; // removes the iframe, which stops playback
    },
});
