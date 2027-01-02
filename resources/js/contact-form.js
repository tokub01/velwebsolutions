/**
 * Contact form: posts the fields as JSON to our own server (ContactController), which mails them to our mailbox.
 * No third-party script and no cookie; spam protection (honeypot, encrypted timestamp, rate limit) runs on the server.
 *
 * @param {{ action: string, tokenUrl: string, subject: string, prefill: boolean,
 *           packages: Record<string, string>, care: string }} config
 */
export function contactForm(config) {
    // The server refuses what arrives within three seconds of the timestamp.
    const minimumWait = 3500;

    return {
        form: { title: config.subject, name: '', email: '', message: '', website: '' },
        errors: {},
        loading: false,
        sent: false,
        toasts: [],
        preparing: null,
        fetchedAt: 0,

        /** The package buttons link here with the choice; it becomes the subject, which can still be changed. */
        init() {
            const query = new URLSearchParams(window.location.search);
            const chosen = query.get('paket');

            if (config.prefill && Object.hasOwn(config.packages, chosen)) {
                this.form.title = `Anfrage: ${config.packages[chosen]}${query.get('pflege') === '1' ? ` mit ${config.care}` : ''}`;
            }
        },

        /**
         * Pages from the edge cache carry no timestamp for the spam check, so it is fetched when the visitor starts on
         * the form. A page that is never cached already has one.
         */
        prepare() {
            if (this.$refs.startedAt.value) {
                return Promise.resolve();
            }

            this.preparing ??= fetch(config.tokenUrl, { headers: { Accept: 'application/json' }, cache: 'no-store' })
                .then((response) => (response.ok ? response.json() : {}))
                .then((body) => {
                    if (body.started_at) {
                        this.$refs.startedAt.value = body.started_at;
                        this.fetchedAt = Date.now();
                    }
                })
                .catch(() => {})
                .finally(() => {
                    this.preparing = null;
                });

            return this.preparing;
        },

        async submit() {
            if (this.loading) {
                return;
            }

            this.loading = true;
            this.errors = {};

            try {
                await this.prepare();

                // Someone with autofill can be faster than the spam check allows, so wait out the rest.
                const wait = this.fetchedAt + minimumWait - Date.now();

                if (wait > 0) {
                    await new Promise((resolve) => setTimeout(resolve, wait));
                }

                const response = await fetch(config.action, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                    body: JSON.stringify({ ...this.form, started_at: this.$refs.startedAt.value }),
                });
                const body = await response.json().catch(() => ({}));

                if (response.ok) {
                    this.sent = true;
                    this.form = { title: config.subject, name: '', email: '', message: '', website: '' };
                    this.addToast(body.message, 'success');
                    // The form disappears, so bring the confirmation into view and announce it. The two are swapped with
                    // `hidden`, not x-show: x-show changes the layout a frame later, after the focus would have run.
                    this.$nextTick(() => {
                        this.$refs.success.focus({ preventScroll: true });
                        this.$refs.success.scrollIntoView({ block: 'nearest' });
                    });

                    return;
                }

                if (response.status === 422) {
                    this.errors = body.errors ?? {};

                    // A refused timestamp is not used again; the next try fetches a new one.
                    if (this.errors.started_at) {
                        this.$refs.startedAt.value = '';
                    }

                    // WebKit's own focus scrolling leaves the label under the sticky header, scrollIntoView does not.
                    this.$nextTick(() => {
                        const field = this.$root.querySelector('[aria-invalid="true"]');
                        field?.focus({ preventScroll: true });
                        field?.scrollIntoView({ block: 'nearest' });
                    });
                    // Errors of the spam check belong to no visible field, so the toast has to name them.
                    const spam = this.errors.website ?? this.errors.started_at;
                    this.addToast(spam?.[0] ?? 'Bitte prüfen Sie die markierten Felder.');

                    return;
                }

                this.addToast(
                    response.status === 429
                        ? 'Zu viele Nachrichten in kurzer Zeit. Bitte versuchen Sie es in ein paar Minuten erneut.'
                        : (body.message ?? 'Die Nachricht konnte nicht gesendet werden.'),
                );
            } catch {
                this.addToast('Keine Verbindung. Bitte versuchen Sie es erneut oder schreiben Sie mir per E-Mail.');
            } finally {
                this.loading = false;
            }
        },

        addToast(message, type = 'error') {
            const id = Date.now();
            this.toasts.push({ id, message, type });
            setTimeout(() => {
                this.toasts = this.toasts.filter((toast) => toast.id !== id);
            }, 6000);
        },
    };
}
