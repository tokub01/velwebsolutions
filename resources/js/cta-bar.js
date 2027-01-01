/**
 * The bar at the bottom of small screens: shown unless another way to an enquiry is on screen (anything marked with
 * data-cta-cover: the buttons at the top, the form, the closing call to action, the footer).
 *
 * @param {HTMLElement | null} bar
 */
export function ctaBar(bar) {
    if (!bar) {
        return;
    }

    const targets = document.querySelectorAll('[data-cta-cover]');

    if (!('IntersectionObserver' in window) || targets.length === 0) {
        bar.toggleAttribute('data-show', true);

        return;
    }

    const visible = new Set();
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => (entry.isIntersecting ? visible.add(entry.target) : visible.delete(entry.target)));
        bar.toggleAttribute('data-show', visible.size === 0);
    });

    targets.forEach((target) => observer.observe(target));
}
