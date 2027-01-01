/**
 * Contact form: posts the fields as JSON to our own server (ContactController), which mails them to our mailbox.
 * No third-party script and no cookie; spam protection (honeypot, encrypted timestamp, rate limit) runs on the server.
 *
 * @param {{ action: string }} config
 */
export function contactForm(config) {
    return {
        form: { title: '', name: '', email: '', message: '', website: '' },
        errors: {},
        loading: false,
        sent: false,
        toasts: [],

        /** The price calculator links here with the chosen hours; they become the subject, which can still be changed. */
        init() {
            const hours = Number(new URLSearchParams(window.location.search).get('stunden'));

            if (Number.isInteger(hours) && hours > 0 && hours <= 1000) {
                this.form.title = `Anfrage über ${hours} Stunden`;
            }
        },

        async submit() {
            if (this.loading) {
                return;
            }

            this.loading = true;
            this.errors = {};

            try {
                const response = await fetch(config.action, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                    body: JSON.stringify({ ...this.form, started_at: this.$refs.startedAt.value }),
                });
                const body = await response.json().catch(() => ({}));

                if (response.ok) {
                    this.sent = true;
                    this.form = { title: '', name: '', email: '', message: '', website: '' };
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
