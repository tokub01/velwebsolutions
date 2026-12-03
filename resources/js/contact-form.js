import emailjs from '@emailjs/browser';
import { hasConsent, writeConsent } from './consent';

const COOLDOWN_KEY = 'contactCooldown';
const COOLDOWN_MS = 5 * 60 * 1000;
const RECAPTCHA_SRC = 'https://www.google.com/recaptcha/api.js?render=explicit';

/**
 * Contact form: invisible reCAPTCHA, then EmailJS sends the message straight from the browser.
 *
 * reCAPTCHA is only loaded after cookie consent, as the privacy policy states. After a successful
 * send, a five-minute cooldown (kept in localStorage) blocks the form against repeated submissions.
 *
 * @param {{ serviceId: string, templateId: string, publicKey: string, recaptchaSiteKey: string }} config
 */
export function contactForm(config) {
    let recaptchaId = null;
    let timer = null;

    return {
        consent: hasConsent(),
        form: { name: '', title: '', email: '', message: '' },
        loading: false,
        cooldownEnd: 0,
        cooldownActive: false,
        cooldownDisplay: '',
        toasts: [],

        init() {
            const stored = localStorage.getItem(COOLDOWN_KEY);
            if (stored) {
                this.cooldownEnd = parseInt(stored, 10);
            }

            this.updateCooldown();
            timer = setInterval(() => this.updateCooldown(), 1000);

            if (this.consent) {
                this.loadRecaptcha();
            }
        },

        destroy() {
            clearInterval(timer);
        },

        activateServices() {
            writeConsent('granted');
            this.consent = true;
            this.loadRecaptcha();
        },

        loadRecaptcha() {
            if (window.grecaptcha) {
                this.$nextTick(() => this.initRecaptcha());

                return;
            }

            const script = document.createElement('script');
            script.src = RECAPTCHA_SRC;
            script.async = true;
            script.defer = true;
            script.onload = () => window.grecaptcha.ready(() => this.initRecaptcha());
            document.head.appendChild(script);
        },

        initRecaptcha() {
            if (!window.grecaptcha?.render || recaptchaId !== null || !this.$refs.recaptcha) {
                return;
            }

            try {
                recaptchaId = window.grecaptcha.render(this.$refs.recaptcha, {
                    sitekey: config.recaptchaSiteKey,
                    size: 'invisible',
                    callback: (token) => this.send(token),
                    'error-callback': () => {
                        this.loading = false;
                        this.addToast('Sicherheits-Check fehlgeschlagen.');
                    },
                });
            } catch (error) {
                console.warn('reCAPTCHA Init Warning:', error);
            }
        },

        submit() {
            if (this.loading || this.cooldownActive) {
                return;
            }

            this.loading = true;
            this.initRecaptcha();

            if (recaptchaId === null) {
                this.loading = false;
                this.addToast('System bereitstellen... Bitte erneut klicken.');

                return;
            }

            window.grecaptcha.execute(recaptchaId);
        },

        async send(token) {
            try {
                await emailjs.send(
                    config.serviceId,
                    config.templateId,
                    {
                        from_name: String(this.form.name),
                        from_email: String(this.form.email),
                        subject: String(this.form.title),
                        message: String(this.form.message),
                        'g-recaptcha-response': token,
                    },
                    config.publicKey,
                );

                this.addToast('✅ Nachricht gesendet!', 'success');
                this.form = { name: '', title: '', email: '', message: '' };
                this.cooldownEnd = Date.now() + COOLDOWN_MS;
                localStorage.setItem(COOLDOWN_KEY, String(this.cooldownEnd));
                this.updateCooldown();
            } catch (error) {
                console.error('EmailJS Error:', error);
                this.addToast('Fehler beim Senden via EmailJS.');
            } finally {
                if (window.grecaptcha && recaptchaId !== null) {
                    window.grecaptcha.reset(recaptchaId);
                }
                this.loading = false;
            }
        },

        updateCooldown() {
            const remaining = Math.max(0, this.cooldownEnd - Date.now());

            if (remaining <= 0) {
                if (this.cooldownActive) {
                    this.$nextTick(() => this.initRecaptcha());
                }
                this.cooldownActive = false;
                this.cooldownDisplay = '0:00';
                localStorage.removeItem(COOLDOWN_KEY);

                return;
            }

            this.cooldownActive = true;
            const minutes = Math.floor(remaining / 60000);
            const seconds = Math.floor((remaining % 60000) / 1000);
            this.cooldownDisplay = `${minutes}:${String(seconds).padStart(2, '0')}`;
        },

        addToast(message, type = 'error') {
            const id = Date.now();
            this.toasts.push({ id, message, type });
            setTimeout(() => {
                this.toasts = this.toasts.filter((toast) => toast.id !== id);
            }, 4000);
        },
    };
}
