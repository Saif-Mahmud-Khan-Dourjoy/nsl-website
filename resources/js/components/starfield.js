/**
 * Hero stars: orbits. Stars travel along the two white outlines for as long as the page is open, like
 * planets on their orbits, and never leave the line. Now and then one of them flares up for a moment.
 *
 * Stars on the same outline share one speed, so they keep their spacing and never pass each other.
 * The outer outline turns clockwise and the inner one the other way, at about 60px a second.
 *
 * The outlines are responsive (width capped, height clamped), so positions are not stored as page
 * coordinates. Each star has a start point given as a share of its outline's perimeter (0 = left end
 * of the top edge, going clockwise), and at runtime the orbit is laid out on the outline as it is
 * actually drawn. It is re-measured whenever the hero resizes, without restarting the motion.
 *
 * The stars are decorative, so this script draws them. With prefers-reduced-motion they sit still at
 * their start points and never flare. Everything pauses while the hero is off-screen or the tab is hidden.
 */

// The outlines as drawn in the 1440 x 806 design: box left, top, width, height.
const DESIGN_RINGS = {
    outer: { x: 107, y: 109, w: 1226, h: 588 },
    inner: { x: 274, y: 177, w: 892, h: 460 },
};

// Speed along the line in px per second, and the direction (1 = clockwise, -1 = anticlockwise).
// The speed holds at every screen size, so a smaller outline gives a shorter lap (but never under MIN_LAP).
export const ORBITS = {
    outer: { speed: 62, direction: 1 },
    inner: { speed: 58, direction: -1 },
};
const MIN_LAP = 20000; // ms

const WHITE = '#EFF2F5', SKY = '#7FC4EE', LIME = '#8CC63F', BLUE = '#1B78BE';

// ring, start (share of the perimeter), colour, size in px. The first seven are the stars of the Figma frame.
export const STARS = [
    { ring: 'outer', start: 0.008, colour: WHITE, size: 5 },
    { ring: 'outer', start: 0.326, colour: WHITE, size: 5 },
    { ring: 'outer', start: 0.127, colour: SKY, size: 5 },
    { ring: 'inner', start: 0.268, colour: LIME, size: 6 },
    { ring: 'outer', start: 0.819, colour: LIME, size: 6 },
    { ring: 'inner', start: 0.662, colour: SKY, size: 5 },
    { ring: 'outer', start: 0.705, colour: BLUE, size: 5 },
    // Added so the orbits feel fuller; spaced unevenly so they read as stars, not a pattern.
    { ring: 'outer', start: 0.222, colour: BLUE, size: 4 },
    { ring: 'outer', start: 0.43, colour: SKY, size: 4 },
    { ring: 'outer', start: 0.528, colour: WHITE, size: 5 },
    { ring: 'outer', start: 0.618, colour: SKY, size: 4 },
    { ring: 'outer', start: 0.918, colour: LIME, size: 4 },
    { ring: 'inner', start: 0.052, colour: WHITE, size: 4 },
    { ring: 'inner', start: 0.405, colour: BLUE, size: 4 },
    { ring: 'inner', start: 0.523, colour: WHITE, size: 5 },
    { ring: 'inner', start: 0.835, colour: LIME, size: 4 },
];

// Flares: every 0.8 to 2.2s one star (sometimes two) lights up for FLARE_MS.
const FLARE_MS = 1400;
const FLARE_GAP = [800, 2200];

// Points per lap. The path between two points is straight, so this keeps it within 0.2px of the curve.
const STEPS = 240;

/**
 * A stadium (pill) outline: box x, y, w, h and corner radius r. The 1px border is drawn inside the box,
 * so the line's centre sits half a pixel in. The perimeter runs clockwise from the left end of the top edge.
 */
const stadium = ({ x, y, w, h, r = Math.min(w, h) / 2 }) => {
    const left = x + 0.5, top = y + 0.5, width = w - 1, height = h - 1;
    const rad = Math.max(0, Math.min(r - 0.5, width / 2, height / 2));
    const straightX = width - 2 * rad; // top and bottom edges
    const straightY = height - 2 * rad; // left and right edges (zero when fully rounded)
    const arc = (Math.PI / 2) * rad;
    // Segments in order: top, top-right arc, right, bottom-right arc, bottom, bottom-left arc, left, top-left arc.
    const segs = [straightX, arc, straightY, arc, straightX, arc, straightY, arc];
    const length = segs.reduce((a, b) => a + b, 0);
    const c = { l: left + rad, r: left + width - rad, t: top + rad, b: top + height - rad };

    const at = (share) => {
        let d = (((share % 1) + 1) % 1) * length;
        for (let i = 0; i < 8; i++) {
            if (d <= segs[i] || i === 7) {
                const f = segs[i] ? Math.min(d / segs[i], 1) : 0;
                const ang = (a0) => a0 + f * (Math.PI / 2);
                switch (i) {
                    case 0: return [c.l + d, top];
                    case 1: { const a = ang(-Math.PI / 2); return [c.r + rad * Math.cos(a), c.t + rad * Math.sin(a)]; }
                    case 2: return [left + width, c.t + d];
                    case 3: { const a = ang(0); return [c.r + rad * Math.cos(a), c.b + rad * Math.sin(a)]; }
                    case 4: return [c.r - d, top + height];
                    case 5: { const a = ang(Math.PI / 2); return [c.l + rad * Math.cos(a), c.b + rad * Math.sin(a)]; }
                    case 6: return [left, c.b - d];
                    default: { const a = ang(Math.PI); return [c.l + rad * Math.cos(a), c.t + rad * Math.sin(a)]; }
                }
            }
            d -= segs[i];
        }
        return [left, top];
    };

    // Share of the perimeter at the point of the line nearest to (px, py).
    const shareOf = (px, py) => {
        const N = 4000;
        let best = 0, bestD = Infinity;
        for (let i = 0; i < N; i++) {
            const [qx, qy] = at(i / N);
            const dd = (qx - px) ** 2 + (qy - py) ** 2;
            if (dd < bestD) { bestD = dd; best = i / N; }
        }
        return best;
    };

    return { at, shareOf, length };
};

const px = ([x, y]) => `translate(${x.toFixed(2)}px, ${y.toFixed(2)}px)`;

// One lap along the outline from the star's start point, at a steady speed.
const orbitKeyframes = (ring, start, direction) =>
    Array.from({ length: STEPS + 1 }, (_, k) => ({ transform: px(ring.at(start + (direction * k) / STEPS)) }));

export default () => ({
    animations: [],

    init() {
        const layer = this.$refs.stars;
        if (!layer) return;
        const stars = STARS.map(({ colour, size }, i) => {
            const star = document.createElement('span');
            star.dataset.star = '';
            star.className = 'hero-star';
            star.style.setProperty('--star', colour);
            star.style.setProperty('--star-size', `${size}px`);
            // Each star twinkles at its own pace so they never pulse together.
            star.style.setProperty('--twinkle', `${3.2 + (i % 4) * 0.8}s`);
            star.style.setProperty('--twinkle-delay', `-${((i * 0.7) % 4).toFixed(1)}s`);
            star.innerHTML = '<span class="star-dot"></span><span class="star-flare"></span>';
            layer.append(star);
            return star;
        });
        const rings = Object.fromEntries([...this.$el.querySelectorAll('[data-ring]')].map((el) => [el.dataset.ring, el]));
        const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches || !Element.prototype.animate;

        const place = () => {
            const box = layer.getBoundingClientRect();
            const live = {};
            for (const [name, el] of Object.entries(rings)) {
                const r = el.getBoundingClientRect();
                const radius = parseFloat(getComputedStyle(el).borderTopLeftRadius) || 0;
                live[name] = stadium({ x: r.left - box.left, y: r.top - box.top, w: r.width, h: r.height, r: Math.min(radius, r.width / 2, r.height / 2) });
            }
            stars.forEach((el, i) => {
                const { ring: name } = STARS[i];
                const ring = live[name];
                if (!ring) return;
                if (still) {
                    el.style.transform = px(ring.at(STARS[i].start));
                    return;
                }
                const { speed, direction } = ORBITS[name];
                const lap = Math.max(MIN_LAP, (ring.length / speed) * 1000);
                const frames = orbitKeyframes(ring, STARS[i].start, direction);
                const anim = this.animations[i];
                if (anim) {
                    // Keep the star at the same point of its lap when the outline changes size.
                    const old = anim.effect.getTiming().duration;
                    const progress = ((anim.currentTime ?? 0) % old) / old;
                    anim.effect.setKeyframes(frames);
                    if (Math.abs(old - lap) > 1) {
                        anim.effect.updateTiming({ duration: lap });
                        anim.currentTime = progress * lap;
                    }
                } else {
                    this.animations[i] = el.animate(frames, { duration: lap, iterations: Infinity, easing: 'linear' });
                }
            });
            layer.style.opacity = '1';
        };

        place();
        new ResizeObserver(() => place()).observe(this.$el);
        if (still) return;

        this.stars = stars;
        this.flareSoon();

        const io = new IntersectionObserver(([entry]) => (entry.isIntersecting ? this.play() : this.pause()));
        io.observe(this.$el);
        document.addEventListener('visibilitychange', () => (document.hidden ? this.pause() : this.play()));
    },

    paused: false,
    stars: [],
    recent: [],

    play() {
        if (document.hidden) return;
        this.paused = false;
        this.animations.forEach((a) => a.play());
    },

    pause() {
        this.paused = true;
        this.animations.forEach((a) => a.pause());
    },

    // Light up a random star (or two), never one of the last few, then plan the next flare.
    flareSoon() {
        const [min, max] = FLARE_GAP;
        setTimeout(() => {
            if (!this.paused) {
                this.flare();
                if (Math.random() < 0.3) setTimeout(() => this.flare(), 350);
            }
            this.flareSoon();
        }, min + Math.random() * (max - min));
    },

    flare() {
        const choices = this.stars.map((_, i) => i).filter((i) => !this.recent.includes(i));
        const i = choices[Math.floor(Math.random() * choices.length)];
        this.recent = [i, ...this.recent].slice(0, 4);
        const star = this.stars[i];
        star.classList.add('is-flaring');
        setTimeout(() => star.classList.remove('is-flaring'), FLARE_MS);
    },
});
