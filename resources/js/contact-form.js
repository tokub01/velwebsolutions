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
                    // The form disappears, so bring the confirmation into view and announce it.
                    this.$nextTick(() => this.$refs.success.focus());

                    return;
                }

                if (response.status === 422) {
                    this.errors = body.errors ?? {};
                    this.$nextTick(() => this.$root.querySelector('[aria-invalid="true"]')?.focus());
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
                this.addToast('Keine Verbindung. Bitte versuchen Sie es erneut oder schreiben Sie uns per E-Mail.');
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
