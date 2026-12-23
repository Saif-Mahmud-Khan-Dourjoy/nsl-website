/*
 * "Schedule a Call" opens Calendly inside the site (see components/calendly-modal.blade.php).
 * Calendly's own widget script is fetched only the first time someone opens the modal, and the
 * step tracker follows the widget's postMessage events.
 * Embed API: https://calendly.com/help/advanced-calendly-embed-for-developers
 */
const WIDGET_JS = 'https://assets.calendly.com/assets/external/widget.js';

// Calendly embed event -> booking step shown in the modal.
const STEPS = {
    'calendly.event_type_viewed': 1,
    'calendly.date_and_time_selected': 2,
    'calendly.event_scheduled': 3,
};

let widgetLoading;
const loadWidget = () => {
    widgetLoading ??= new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = WIDGET_JS;
        script.async = true;
        script.onload = () => (window.Calendly ? resolve(window.Calendly) : reject(new Error('Calendly missing')));
        script.onerror = () => {
            widgetLoading = undefined; // allow a retry on the next click
            reject(new Error('Calendly failed to load'));
        };
        document.head.append(script);
    });
    return widgetLoading;
};

const withoutHash = (href) => href.split('#')[0].replace(/\/$/, '');

export default function initCalendly() {
    const dialog = document.getElementById('calendly-modal');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const url = dialog.dataset.url;
    const embed = dialog.querySelector('[data-calendly-embed]');
    const status = dialog.querySelector('[data-calendly-status]');
    const stepItems = [...dialog.querySelectorAll('[data-step-item]')];
    const stepLabel = dialog.querySelector('[data-step-label]');
    const stepCurrent = dialog.querySelector('[data-step-current]');

    const setStep = (step) => {
        const finished = step === stepItems.length;
        dialog.dataset.step = step;
        dialog.style.setProperty('--calendly-step', step);
        stepCurrent.textContent = step;
        stepLabel.textContent = stepItems[step - 1].querySelector('[data-step-text]').textContent.trim();
        stepItems.forEach((item, i) => {
            const n = i + 1;
            item.classList.toggle('is-done', n < step || finished);
            if (n === step) item.setAttribute('aria-current', 'step');
            else item.removeAttribute('aria-current');
        });
    };

    const open = async (trigger) => {
        setStep(1);
        status.hidden = false;
        dialog.showModal();
        try {
            const Calendly = await loadWidget();
            if (!dialog.open || embed.childElementCount) return;
            // Desktop shows the event details in the brand panel, so Calendly can go straight to the calendar.
            const src = new URL(url);
            if (matchMedia('(min-width: 1024px)').matches) src.searchParams.set('hide_event_type_details', '1');
            Calendly.initInlineWidget({ url: src.toString(), parentElement: embed });
            // Calendly paints its own spinner; hide our skeleton once the iframe has loaded.
            const frame = embed.querySelector('iframe');
            if (frame) frame.addEventListener('load', () => (status.hidden = true), { once: true });
            else status.hidden = true;
        } catch {
            // Blocked by an extension or offline: fall back to Calendly's own page.
            dialog.close();
            window.open(trigger.href, '_blank', 'noopener');
        }
    };

    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        const link = event.target.closest?.('a[href]');
        if (!link || withoutHash(link.href) !== withoutHash(url)) return;
        event.preventDefault();
        open(link);
    });

    window.addEventListener('message', (event) => {
        if (event.origin !== 'https://calendly.com' || !dialog.open) return;
        const step = STEPS[event.data?.event];
        if (step) setStep(step);
    });

    dialog.querySelector('[data-calendly-close]').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) dialog.close();
    });
    // Start fresh next time (a finished booking shouldn't greet the next visit).
    dialog.addEventListener('close', () => embed.replaceChildren());

    setStep(1);
}
