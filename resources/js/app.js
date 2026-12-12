import * as bootstrap from 'bootstrap';
import AOS from 'aos';
import GLightbox from 'glightbox';
import { initUi } from './ui';
import { initConfirmDelete } from './confirm-delete';
import { initCharts } from './charts';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (document.querySelector('[data-aos]')) {
        AOS.init({
            duration: prefersReducedMotion ? 0 : 600,
            once: true,
            disable: prefersReducedMotion,
        });
    }

    if (document.querySelector('.glightbox')) {
        GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
        });
    }

    initUi(prefersReducedMotion);
    initConfirmDelete();
    initCharts();
});
