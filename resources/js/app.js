import Alpine from 'alpinejs';
import { contactForm } from './contact-form';
import { faq } from './faq';

Alpine.data('contactForm', contactForm);
Alpine.data('faq', faq);

window.Alpine = Alpine;
Alpine.start();
