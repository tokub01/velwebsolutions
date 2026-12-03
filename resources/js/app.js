import Alpine from 'alpinejs';
import { consentStore, cookieBanner } from './consent';
import { contactForm } from './contact-form';
import { faq } from './faq';

Alpine.store('consent', consentStore);
Alpine.data('cookieBanner', cookieBanner);
Alpine.data('contactForm', contactForm);
Alpine.data('faq', faq);

window.Alpine = Alpine;
Alpine.start();
