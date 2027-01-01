/**
 * The panel of solutions is a popover and needs no script. Two gaps are filled: browsers without popovers (before
 * Safari 17) go to the overview instead, and a page restored by the back button must not show the panel still open.
 *
 * @param {HTMLElement | null} menu
 */
export function solutionsMenu(menu) {
    if (!menu) {
        return;
    }

    if (!('popover' in HTMLElement.prototype)) {
        document.querySelectorAll(`[popovertarget="${menu.id}"]`).forEach((button) => {
            button.addEventListener('click', () => window.location.assign('/leistungen'));
        });

        return;
    }

    window.addEventListener('pageshow', (event) => {
        if (event.persisted && menu.matches(':popover-open')) {
            menu.hidePopover();
        }
    });
}
