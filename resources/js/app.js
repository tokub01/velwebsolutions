import Alpine from 'alpinejs';
import { contactForm } from './contact-form';
import { faq } from './faq';
import { mobileMenu } from './mobile-menu';

Alpine.data('contactForm', contactForm);
Alpine.data('faq', faq);

window.Alpine = Alpine;
Alpine.start();

mobileMenu(document.getElementById('mobile-menu'));
