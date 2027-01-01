import Alpine from 'alpinejs';
import { contactForm } from './contact-form';
import { faq } from './faq';
import { mobileMenu } from './mobile-menu';
import { priceCalculator } from './price-calculator';

Alpine.data('contactForm', contactForm);
Alpine.data('faq', faq);
Alpine.data('priceCalculator', priceCalculator);

window.Alpine = Alpine;
Alpine.start();

mobileMenu(document.getElementById('mobile-menu'));
