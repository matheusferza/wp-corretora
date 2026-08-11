/**
 * Corretora Val — main.js v1.0.0
 * Scripts principais do tema.
 */

(function () {
    'use strict';

    // ── Header scroll effect ───────────────────────────────
    const header = document.getElementById('cv-header');

    if (header) {
        const onScroll = () => {
            header.classList.toggle('scrolled', window.scrollY > 20);
        };

        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll(); // estado inicial
    }

    // ── Mobile burger menu ─────────────────────────────────
    const burger  = document.getElementById('cv-burger');
    const mobileNav = document.getElementById('cv-nav-mobile');

    if (burger && mobileNav) {
        burger.addEventListener('click', () => {
            const isOpen = burger.getAttribute('aria-expanded') === 'true';

            burger.setAttribute('aria-expanded', String(!isOpen));
            mobileNav.hidden = isOpen;
        });

        // Fecha ao pressionar Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && burger.getAttribute('aria-expanded') === 'true') {
                burger.setAttribute('aria-expanded', 'false');
                mobileNav.hidden = true;
                burger.focus();
            }
        });
    }

    // ── Smooth scroll para âncoras ──────────────────────────
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const target = document.querySelector(anchor.getAttribute('href'));
            if (!target) return;

            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // ── Intersection Observer: fade-in por seção ───────────
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (!prefersReducedMotion) {
        const fadeEls = document.querySelectorAll('[data-cv-fade]');

        if (fadeEls.length > 0) {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('cv-fade-in');
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { threshold: 0.1, rootMargin: '0px 0px -50px 0px' }
            );

            fadeEls.forEach((el) => observer.observe(el));
        }
    }

})();
