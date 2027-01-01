import Alpine from 'alpinejs';
import { contactForm } from './contact-form';
import { ctaBar } from './cta-bar';
import { faq } from './faq';
import { mobileMenu } from './mobile-menu';
import { priceCalculator } from './price-calculator';
import { savingsCalculator } from './savings-calculator';
import { solutionsMenu } from './solutions-menu';

Alpine.data('contactForm', contactForm);
Alpine.data('faq', faq);
Alpine.data('priceCalculator', priceCalculator);
Alpine.data('savingsCalculator', savingsCalculator);

window.Alpine = Alpine;
Alpine.start();

mobileMenu(document.getElementById('mobile-menu'));
ctaBar(document.querySelector('[data-cta-bar]'));
solutionsMenu(document.getElementById('solutions-menu'));
