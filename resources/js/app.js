import './bootstrap';
import gsap from 'gsap';

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!prefersReducedMotion) {
    /* Satu momen masuk yang tenang: teks hero lalu form pencarian */
    const heroItems = gsap.utils.toArray('.js-hero-item');
    if (heroItems.length) {
        gsap.from(heroItems, {
            y: 14,
            autoAlpha: 0,
            duration: 0.7,
            stagger: 0.07,
            ease: 'power3.out',
            clearProps: 'all',
        });
    }

    /* Halaman masuk/daftar */
    const authCard = document.querySelector('.js-auth-card');
    if (authCard) {
        gsap.from(authCard, {
            y: 14,
            autoAlpha: 0,
            duration: 0.6,
            ease: 'power3.out',
            clearProps: 'all',
        });
    }
}
