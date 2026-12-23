import { createIcons, icons } from 'lucide';
import { initImageCompressor } from './image-compressor';
import { initAdminPhotoApi } from './admin-photos';

document.addEventListener('DOMContentLoaded', () => {
    // Render Lucide icons uniformly
    createIcons({
        icons,
        attrs: {
            'stroke-width': 1.5,
        },
    });

    // Enable progressive reveal with varied animations & stagger delays
    document.documentElement.classList.add('reveal-ready');

    const revealElements = document.querySelectorAll('[data-reveal]');
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (revealElements.length > 0 && 'IntersectionObserver' in window && !prefersReducedMotion) {
        revealElements.forEach((el) => {
            const delay = el.getAttribute('data-reveal-delay');
            if (delay) {
                el.style.setProperty('--reveal-delay', `${delay}ms`);
            }
        });

        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    } else if (entry.intersectionRatio === 0) {
                        entry.target.classList.remove('is-visible');
                    }
                });
            },
            {
                rootMargin: '0px 0px -40px 0px',
                threshold: 0.08,
            }
        );

        revealElements.forEach((el) => revealObserver.observe(el));
    } else {
        revealElements.forEach((el) => el.classList.add('is-visible'));
    }

    // Smooth section navigation + scroll-spy
    const sectionNavLinks = Array.from(document.querySelectorAll('[data-section-link]'));
    const spyNavLinks = Array.from(document.querySelectorAll('[data-spy-link]'));
    const sections = Array.from(document.querySelectorAll('section[data-cv-section]'));

    if (sections.length > 0) {
        const setActiveLink = (id) => {
            spyNavLinks.forEach((link) => {
                const isTarget = link.getAttribute('href') === `#${id}`;
                link.dataset.active = isTarget ? 'true' : 'false';

                // Scroll only the horizontal mobile nav container (never the vertical page)
                if (isTarget) {
                    const mobileNav = link.closest('[data-mobile-section-nav]');
                    if (mobileNav && mobileNav.offsetParent !== null) {
                        const targetLeft = link.offsetLeft - (mobileNav.clientWidth - link.clientWidth) / 2;
                        mobileNav.scrollTo({ left: Math.max(0, targetLeft), behavior: 'smooth' });
                    }
                }
            });
        };

        const spyObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        setActiveLink(entry.target.id);
                    }
                });
            },
            {
                rootMargin: '-28% 0px -58% 0px',
                threshold: 0,
            }
        );

        sections.forEach((sec) => spyObserver.observe(sec));

        sectionNavLinks.forEach((link) => {
            link.addEventListener('click', (e) => {
                const targetId = link.getAttribute('href')?.replace('#', '');
                const targetEl = targetId ? document.getElementById(targetId) : null;
                if (targetEl) {
                    e.preventDefault();
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    history.replaceState(null, '', `#${targetId}`);
                    setActiveLink(targetId);
                }
            });
        });
    }

    // Clean /unslop auto-advancing fade hero photo carousel (dots + mobile touch swipe)
    const carousel = document.querySelector('[data-hero-carousel]');
    if (carousel) {
        const slides = Array.from(carousel.querySelectorAll('[data-carousel-slide]'));
        const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
        const total = slides.length;
        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let current = 0;
        let autoTimer = null;

        const goToSlide = (index) => {
            if (total <= 1) return;
            current = (index + total) % total;

            slides.forEach((slide, idx) => {
                const active = idx === current;
                slide.classList.toggle('opacity-100', active);
                slide.classList.toggle('z-[1]', active);
                slide.classList.toggle('opacity-0', !active);
                slide.classList.toggle('z-0', !active);
                slide.classList.toggle('pointer-events-none', !active);
            });

            dots.forEach((dot, idx) => {
                const active = idx === current;
                dot.dataset.active = active ? 'true' : 'false';
                dot.classList.toggle('w-5', active);
                dot.classList.toggle('bg-white', active);
                dot.classList.toggle('w-2', !active);
                dot.classList.toggle('bg-white/40', !active);
            });
        };

        const startAuto = () => {
            if (prefersReducedMotion || total <= 1) return;
            stopAuto();
            autoTimer = window.setInterval(() => goToSlide(current + 1), 4500);
        };

        const stopAuto = () => {
            if (autoTimer !== null) {
                window.clearInterval(autoTimer);
                autoTimer = null;
            }
        };

        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => {
                goToSlide(idx);
                startAuto();
            });
        });

        carousel.addEventListener('mouseenter', stopAuto);
        carousel.addEventListener('mouseleave', startAuto);

        let touchStartX = 0;
        carousel.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0]?.clientX ?? 0;
            stopAuto();
        }, { passive: true });

        carousel.addEventListener('touchend', (e) => {
            const touchEndX = e.changedTouches[0]?.clientX ?? 0;
            const deltaX = touchEndX - touchStartX;
            if (Math.abs(deltaX) > 40) {
                goToSlide(deltaX < 0 ? current + 1 : current - 1);
            }
            startAuto();
        }, { passive: true });

        startAuto();
    }

    // Smooth FAQ / Adab accordion
    document.querySelectorAll('[data-accordion-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const panelId = trigger.getAttribute('aria-controls');
            const panel = panelId ? document.getElementById(panelId) : null;
            if (!panel) return;

            const isOpen = trigger.getAttribute('aria-expanded') === 'true';
            trigger.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
            panel.classList.toggle('hidden', isOpen);

            const icon = trigger.querySelector('[data-accordion-icon]');
            if (icon) {
                icon.classList.toggle('rotate-45', !isOpen);
            }
        });
    });

    // Safe CSP-compliant WhatsApp redirect trigger after inquiry submission
    const whatsappAutoOpen = document.querySelector('[data-auto-open-whatsapp]');
    if (whatsappAutoOpen instanceof HTMLAnchorElement && whatsappAutoOpen.href.startsWith('https://wa.me/')) {
        window.open(whatsappAutoOpen.href, '_blank', 'noopener,noreferrer');
    }

    // CSP-compliant confirmation prompt for destructive forms
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            const msg = form.getAttribute('data-confirm');
            if (msg && !window.confirm(msg)) {
                e.preventDefault();
            }
        });
    });

    // Admin mobile drawer toggle
    const drawerBtn = document.querySelector('[data-admin-drawer-toggle]');
    const drawerClose = document.querySelector('[data-admin-drawer-close]');
    const drawer = document.getElementById('admin-mobile-drawer');
    if (drawerBtn && drawer) {
        const toggleDrawer = (open) => {
            drawer.classList.toggle('hidden', !open);
        };
        drawerBtn.addEventListener('click', () => toggleDrawer(true));
        drawerClose?.addEventListener('click', () => toggleDrawer(false));
        drawer.addEventListener('click', (e) => {
            if (e.target === drawer) toggleDrawer(false);
        });
    }

    // Initialize client-side image compression and non-reloading gallery API on admin
    initImageCompressor();
    initAdminPhotoApi();
});
