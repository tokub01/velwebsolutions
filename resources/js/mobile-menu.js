/**
 * Mobile menu: the Popover API does the work. Two gaps are filled here: browsers without it (before
 * Safari 17) get a class toggle, and a page restored by the back button must not show the menu still open.
 *
 * @param {HTMLElement | null} menu
 */
export function mobileMenu(menu) {
    if (!menu) {
        return;
    }

    if (!('popover' in HTMLElement.prototype)) {
        document.querySelectorAll(`[popovertarget="${menu.id}"]`).forEach((button) => {
            button.addEventListener('click', () => {
                if (button.getAttribute('popovertargetaction') === 'hide') {
                    menu.classList.remove('is-open');
                } else {
                    menu.classList.toggle('is-open');
                }
            });
        });

        return;
    }

    window.addEventListener('pageshow', (event) => {
        if (event.persisted && menu.matches(':popover-open')) {
            menu.hidePopover();
        }
    });
}
