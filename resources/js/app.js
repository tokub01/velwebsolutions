import Alpine from 'alpinejs';
import { contactForm } from './contact-form';
import { ctaBar } from './cta-bar';
import { faq } from './faq';
import { mobileMenu } from './mobile-menu';
import { packageFinder } from './package-finder';

Alpine.data('contactForm', contactForm);
Alpine.data('faq', faq);
Alpine.data('packageFinder', packageFinder);

window.Alpine = Alpine;
Alpine.start();

mobileMenu(document.getElementById('mobile-menu'));
ctaBar(document.querySelector('[data-cta-bar]'));
