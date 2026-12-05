/**
 * Cookie consent shared by the cookie banner, the footer link and the contact form.
 *
 * The value lives in the `user_consent` cookie ("granted" or "declined"), the same cookie the former
 * Nuxt site used, so returning visitors keep their choice. Nuxt stored strings JSON-encoded
 * (`%22granted%22`), which is why reading strips surrounding quotes.
 */
const COOKIE = 'user_consent';
const ONE_YEAR = 60 * 60 * 24 * 365;

export function readConsent() {
    const match = document.cookie.split('; ').find((row) => row.startsWith(`${COOKIE}=`));

    if (!match) {
        return null;
    }

    return decodeURIComponent(match.slice(COOKIE.length + 1)).replace(/^"|"$/g, '');
}

export function writeConsent(status) {
    document.cookie = `${COOKIE}=${status}; max-age=${ONE_YEAR}; path=/; samesite=lax`;
}

export function hasConsent() {
    return ['granted', 'accepted'].includes(readConsent());
}

/** Alpine store: controls the banner's visibility and locks page scrolling while it is open. */
export const consentStore = {
    visible: false,

    init() {
        if (readConsent() === null) {
            this.visible = true;
        }
    },

    open() {
        this.visible = true;
    },
};

/**
 * Alpine component for the banner itself. The optional services start switched off (a pre-ticked box is no
 * valid consent) and, when the banner is reopened from the footer, show the visitor's current choice.
 */
export function cookieBanner() {
    return {
        analyticsAccepted: hasConsent(),

        acceptAll() {
            this.analyticsAccepted = true;
            this.save('granted');
        },

        declineAll() {
            this.analyticsAccepted = false;
            this.save('declined');
        },

        saveSelection() {
            this.save(this.analyticsAccepted ? 'granted' : 'declined');
        },

        // Reloading makes third-party scripts (reCAPTCHA) start in the state that matches the choice.
        save(status) {
            writeConsent(status);
            this.$store.consent.visible = false;
            window.location.reload();
        },
    };
}
