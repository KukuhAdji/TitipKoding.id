// GSAP + ScrollTrigger choreography for TitipKoding.id.
// Animates transform and opacity only; falls back cleanly under prefers-reduced-motion.

import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const ORBIT_EASE = 'power3.out';

export function initMotion() {
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia('(pointer: fine)').matches;

    initAnalytics();
    initNavActiveObserver();

    if (reduced) {
        return;
    }

    initNebulaDrift();
    initHeroOpening(finePointer);
    initTextReveals();
    initAdvantageReveals(finePointer);
    initServiceReveals();
    initPortfolioScroll();
    initTeamReveals(finePointer);
    initContactAndStepsReveals();
    initFooterReveal();
    initMagneticButtons(finePointer);

    if (document.fonts && document.fonts.ready) {
        document.fonts.ready.then(() => ScrollTrigger.refresh());
    }
}

function splitWordsForReveal(el) {
    if (!el || el.dataset.wordsSplit === 'true') return [];
    const text = (el.textContent || '').trim();
    if (!text) return [];

    // Preserve screen-reader continuity while masking each word for kinetic baseline rise
    el.setAttribute('aria-label', text);
    el.dataset.wordsSplit = 'true';

    const words = text.split(/\s+/);
    el.textContent = '';

    const inners = [];
    words.forEach((word, idx) => {
        const mask = document.createElement('span');
        mask.className = 'reveal-word-mask';
        mask.setAttribute('aria-hidden', 'true');

        const inner = document.createElement('span');
        inner.className = 'reveal-word-inner';
        inner.textContent = word;

        mask.appendChild(inner);
        el.appendChild(mask);

        if (idx < words.length - 1) {
            el.appendChild(document.createTextNode(' '));
        }

        inners.push(inner);
    });

    return inners;
}

function initNebulaDrift() {
    const nebula = document.querySelector('.cosmos-nebula');
    if (!nebula) return;

    gsap.to(nebula, {
        yPercent: -12,
        scale: 1.06,
        ease: 'none',
        scrollTrigger: {
            trigger: document.body,
            start: 'top top',
            end: 'bottom bottom',
            scrub: 0.8,
        },
    });
}

function initHeroOpening(finePointer) {
    const hero = document.getElementById('hero');
    if (!hero) return;

    const canvas = document.getElementById('starfield-canvas');
    const leftBracket = hero.querySelector('[data-hero-bracket="left"]');
    const rightBracket = hero.querySelector('[data-hero-bracket="right"]');
    const titleLines = Array.from(hero.querySelectorAll('[data-hero-line]'));
    const carets = hero.querySelectorAll('[data-hero-caret]');
    const subItems = hero.querySelectorAll('[data-hero-sub]');
    const isDesktop = window.innerWidth >= 640;

    // Split each hero line into masked words so the headline rolls cleanly word-by-word
    const heroWords = titleLines.flatMap((line) => splitWordsForReveal(line));

    const tl = gsap.timeline({ defaults: { ease: ORBIT_EASE } });

    if (canvas) {
        tl.fromTo(canvas, { opacity: 0 }, { opacity: 1, duration: 0.4 }, 0);
    }

    if (leftBracket && rightBracket) {
        const inwardShift = isDesktop ? 64 : 18;
        tl.fromTo(leftBracket, { x: inwardShift, opacity: 0 }, { x: 0, opacity: 1, duration: 0.72 }, 0.18);
        tl.fromTo(rightBracket, { x: -inwardShift, opacity: 0 }, { x: 0, opacity: 1, duration: 0.72 }, 0.18);
    }

    if (heroWords.length > 0) {
        tl.fromTo(
            heroWords,
            { yPercent: 118, opacity: 0, rotate: 2.5 },
            { yPercent: 0, opacity: 1, rotate: 0, duration: 0.72, stagger: 0.085, ease: 'power4.out' },
            0.42
        );
    }

    if (carets.length > 0) {
        tl.fromTo(
            carets,
            { y: -28, opacity: 0, scale: 0.82 },
            { y: 0, opacity: 1, scale: 1, duration: 0.48, ease: 'back.out(2.2)' },
            0.85
        );
    }

    if (subItems.length > 0) {
        tl.fromTo(
            subItems,
            { y: 20, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.55, stagger: 0.09 },
            1.02
        );
    }

    // Hero brackets widen outward as visitor scrolls past Hero
    if (leftBracket && rightBracket) {
        const bracketMm = gsap.matchMedia();
        bracketMm.add('(min-width: 640px)', () => {
            gsap.fromTo(
                leftBracket,
                { x: 0, opacity: 1 },
                {
                    x: -140,
                    opacity: 0.15,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: hero,
                        start: 'top top',
                        end: 'bottom top',
                        scrub: true,
                        invalidateOnRefresh: true,
                    },
                }
            );
            gsap.fromTo(
                rightBracket,
                { x: 0, opacity: 1 },
                {
                    x: 140,
                    opacity: 0.15,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: hero,
                        start: 'top top',
                        end: 'bottom top',
                        scrub: true,
                        invalidateOnRefresh: true,
                    },
                }
            );
        });
    }

    if (finePointer && isDesktop) {
        const bracketField = hero.querySelector('[data-hero-brackets]');
        if (bracketField) {
            const moveX = gsap.quickTo(bracketField, 'x', { duration: 0.55, ease: ORBIT_EASE });
            const moveY = gsap.quickTo(bracketField, 'y', { duration: 0.55, ease: ORBIT_EASE });

            hero.addEventListener('pointermove', (e) => {
                const rect = hero.getBoundingClientRect();
                const nx = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
                const ny = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
                moveX(nx * 12);
                moveY(ny * 8);
            }, { passive: true });

            hero.addEventListener('pointerleave', () => {
                moveX(0);
                moveY(0);
            });
        }
    }
}

function initTextReveals() {
    document.querySelectorAll('[data-reveal-heading]').forEach((heading) => {
        const words = splitWordsForReveal(heading);
        if (words.length === 0) return;

        gsap.fromTo(
            words,
            { yPercent: 115, opacity: 0 },
            {
                yPercent: 0,
                opacity: 1,
                duration: 0.68,
                stagger: 0.048,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: heading,
                    start: 'top 90%',
                    toggleActions: 'play none none reverse',
                },
            }
        );
    });

    document.querySelectorAll('[data-reveal-copy]').forEach((copy) => {
        gsap.fromTo(
            copy,
            { y: 22, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.62,
                delay: 0.12,
                ease: ORBIT_EASE,
                scrollTrigger: {
                    trigger: copy,
                    start: 'top 90%',
                    toggleActions: 'play none none reverse',
                },
            }
        );
    });
}

function initAdvantageReveals(finePointer) {
    const priceCard = document.querySelector('[data-reveal-card="price"]');
    if (priceCard) {
        const rule = priceCard.querySelector('[data-reveal-rule]');
        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: priceCard,
                start: 'top 88%',
                toggleActions: 'play none none reverse',
            },
        });
        tl.fromTo(
            priceCard,
            { y: 46, scale: 0.96, opacity: 0 },
            { y: 0, scale: 1, opacity: 1, duration: 0.72, ease: ORBIT_EASE }
        );
        if (rule) {
            tl.fromTo(
                rule,
                { scaleX: 0 },
                { scaleX: 1, duration: 0.55, ease: ORBIT_EASE, transformOrigin: 'left center' },
                0.28
            );
        }
    }

    const stackCards = gsap.utils.toArray('[data-reveal-card="stack"]');
    if (stackCards.length > 0) {
        gsap.fromTo(
            stackCards,
            { x: 38, y: 18, opacity: 0 },
            {
                x: 0,
                y: 0,
                opacity: 1,
                duration: 0.68,
                stagger: 0.11,
                ease: ORBIT_EASE,
                scrollTrigger: {
                    trigger: stackCards[0],
                    start: 'top 88%',
                    toggleActions: 'play none none reverse',
                },
            }
        );
    }

    // Price counter animates smoothly from Rp0 to Rp25.000 when visible
    const priceEl = document.querySelector('[data-price-counter]');
    if (priceEl) {
        const target = parseInt(priceEl.dataset.target || '25000', 10);
        if (!Number.isNaN(target) && target > 0) {
            const formatter = new Intl.NumberFormat('id-ID');
            const state = { val: 0 };

            ScrollTrigger.create({
                trigger: priceEl,
                start: 'top 88%',
                once: true,
                onEnter: () => {
                    gsap.to(state, {
                        val: target,
                        duration: 1.15,
                        ease: ORBIT_EASE,
                        onUpdate: () => {
                            const rounded = Math.round(state.val / 500) * 500;
                            priceEl.textContent = `Rp${formatter.format(Math.min(rounded, target))}`;
                        },
                        onComplete: () => {
                            priceEl.textContent = `Rp${formatter.format(target)}`;
                        },
                    });
                },
            });
        }
    }

    if (finePointer) {
        document.querySelectorAll('.advantage-card').forEach((card) => {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                card.style.setProperty('--spot-x', `${e.clientX - rect.left}px`);
                card.style.setProperty('--spot-y', `${e.clientY - rect.top}px`);
            }, { passive: true });
        });
    }
}

function initServiceReveals() {
    const rows = gsap.utils.toArray('[data-reveal-service]');
    if (rows.length === 0) return;

    rows.forEach((row, index) => {
        gsap.fromTo(
            row,
            { y: 32, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.66,
                delay: index * 0.06,
                ease: ORBIT_EASE,
                scrollTrigger: {
                    trigger: row,
                    start: 'top 90%',
                    toggleActions: 'play none none reverse',
                },
            }
        );
    });
}

function initPortfolioScroll() {
    const rows = gsap.utils.toArray('[data-project]');
    if (rows.length === 0) return;

    const mm = gsap.matchMedia();

    // Desktop: sticky showcase scrubbed across 200vh row height with staggered frame + copy entrances
    mm.add('(min-width: 1024px)', () => {
        rows.forEach((row) => {
            const frame = row.querySelector('[data-frame]');
            const frameCard = row.querySelector('[data-reveal-frame]');
            const shot = row.querySelector('[data-shot]');
            const copy = row.querySelector('[data-project-copy]');

            if (frameCard) {
                gsap.fromTo(
                    frameCard,
                    { y: 52, scale: 0.95, opacity: 0 },
                    {
                        y: 0,
                        scale: 1,
                        opacity: 1,
                        duration: 0.78,
                        ease: ORBIT_EASE,
                        scrollTrigger: {
                            trigger: row,
                            start: 'top 86%',
                            toggleActions: 'play none none reverse',
                        },
                    }
                );
            }

            if (frame && shot) {
                gsap.fromTo(
                    shot,
                    { y: 0 },
                    {
                        y: () => -Math.max(0, shot.offsetHeight - frame.offsetHeight),
                        ease: 'none',
                        scrollTrigger: {
                            trigger: row,
                            start: 'top 96px',
                            end: 'bottom bottom',
                            scrub: true,
                            invalidateOnRefresh: true,
                        },
                    }
                );
            }

            if (copy) {
                const items = copy.querySelectorAll('[data-project-stagger]');
                gsap.fromTo(
                    items.length > 0 ? items : copy,
                    { x: 34, opacity: 0 },
                    {
                        x: 0,
                        opacity: 1,
                        duration: 0.68,
                        stagger: 0.07,
                        ease: ORBIT_EASE,
                        scrollTrigger: {
                            trigger: row,
                            start: 'top 82%',
                            toggleActions: 'play none none reverse',
                        },
                    }
                );
            }
        });
    });

    // Mobile & tablet: staggered card entrance + gentle screenshot scroll travel
    mm.add('(max-width: 1023px)', () => {
        rows.forEach((row) => {
            const frame = row.querySelector('[data-frame]');
            const frameCard = row.querySelector('[data-reveal-frame]');
            const shot = row.querySelector('[data-shot]');
            const copy = row.querySelector('[data-project-copy]');

            if (frameCard) {
                gsap.fromTo(
                    frameCard,
                    { y: 36, scale: 0.97, opacity: 0 },
                    {
                        y: 0,
                        scale: 1,
                        opacity: 1,
                        duration: 0.68,
                        ease: ORBIT_EASE,
                        scrollTrigger: {
                            trigger: frameCard,
                            start: 'top 90%',
                            toggleActions: 'play none none reverse',
                        },
                    }
                );
            }

            if (copy) {
                const items = copy.querySelectorAll('[data-project-stagger]');
                gsap.fromTo(
                    items.length > 0 ? items : copy,
                    { y: 20, opacity: 0 },
                    {
                        y: 0,
                        opacity: 1,
                        duration: 0.58,
                        stagger: 0.06,
                        ease: ORBIT_EASE,
                        scrollTrigger: {
                            trigger: copy,
                            start: 'top 90%',
                            toggleActions: 'play none none reverse',
                        },
                    }
                );
            }

            if (frame && shot) {
                gsap.to(shot, {
                    y: () => -Math.min(Math.max(0, shot.offsetHeight - frame.offsetHeight), frame.offsetHeight * 1.4),
                    ease: 'none',
                    scrollTrigger: {
                        trigger: frame,
                        start: 'top 80%',
                        end: 'bottom 20%',
                        scrub: 0.6,
                        invalidateOnRefresh: true,
                    },
                });
            }
        });
    });

    // Refresh ScrollTrigger heights once lazy portfolio screenshots finish decoding
    document.querySelectorAll('[data-shot]').forEach((img) => {
        if (img.complete) {
            ScrollTrigger.refresh();
        } else {
            img.addEventListener('load', () => ScrollTrigger.refresh(), { once: true });
        }
    });
}

function initTeamReveals(finePointer) {
    document.querySelectorAll('[data-team-card]').forEach((card) => {
        const photo = card.querySelector('[data-team-photo]');
        const items = card.querySelectorAll('[data-team-stagger]');

        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: card,
                start: 'top 88%',
                toggleActions: 'play none none reverse',
            },
        });

        tl.fromTo(
            card,
            { y: 48, scale: 0.95, opacity: 0 },
            { y: 0, scale: 1, opacity: 1, duration: 0.76, ease: ORBIT_EASE }
        );

        if (photo) {
            tl.fromTo(
                photo,
                { scale: 1.08 },
                { scale: 1, duration: 0.85, ease: ORBIT_EASE },
                0.08
            );
        }

        if (items.length > 0) {
            tl.fromTo(
                items,
                { y: 18, opacity: 0 },
                { y: 0, opacity: 1, duration: 0.55, stagger: 0.075, ease: ORBIT_EASE },
                0.22
            );
        }

        if (finePointer) {
            card.addEventListener('pointermove', (e) => {
                const rect = card.getBoundingClientRect();
                const px = (e.clientX - rect.left) / rect.width - 0.5;
                const py = (e.clientY - rect.top) / rect.height - 0.5;
                gsap.to(card, {
                    transformPerspective: 900,
                    rotateY: px * 8,
                    rotateX: -py * 8,
                    duration: 0.35,
                    ease: ORBIT_EASE,
                    overwrite: 'auto',
                });
            }, { passive: true });

            card.addEventListener('pointerleave', () => {
                gsap.to(card, {
                    rotateY: 0,
                    rotateX: 0,
                    duration: 0.45,
                    ease: ORBIT_EASE,
                    overwrite: 'auto',
                });
            });
        }
    });
}

function initContactAndStepsReveals() {
    const panel = document.querySelector('[data-reveal-contact]');
    if (panel) {
        const cols = panel.querySelectorAll('[data-contact-stagger]');
        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: panel,
                start: 'top 88%',
                toggleActions: 'play none none reverse',
            },
        });

        tl.fromTo(
            panel,
            { y: 44, scale: 0.96, opacity: 0 },
            { y: 0, scale: 1, opacity: 1, duration: 0.74, ease: ORBIT_EASE }
        );

        if (cols.length > 0) {
            tl.fromTo(
                cols,
                { y: 20, opacity: 0 },
                { y: 0, opacity: 1, duration: 0.58, stagger: 0.12, ease: ORBIT_EASE },
                0.18
            );
        }
    }

    const container = document.querySelector('[data-steps-container]');
    const track = document.querySelector('[data-steps-progress]');
    const steps = gsap.utils.toArray('[data-reveal-step]');

    if (steps.length > 0 && container) {
        gsap.fromTo(
            steps,
            { y: 34, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.64,
                stagger: 0.12,
                ease: ORBIT_EASE,
                scrollTrigger: {
                    trigger: container,
                    start: 'top 86%',
                    toggleActions: 'play none none reverse',
                },
            }
        );
    }

    if (track && container) {
        gsap.fromTo(
            track,
            { scaleX: 0 },
            {
                scaleX: 1,
                ease: 'none',
                scrollTrigger: {
                    trigger: container,
                    start: 'top 82%',
                    end: 'bottom 68%',
                    scrub: 0.4,
                },
            }
        );
    }
}

function initFooterReveal() {
    const footer = document.querySelector('[data-reveal-footer]');
    if (!footer) return;

    gsap.fromTo(
        footer,
        { y: 24, opacity: 0 },
        {
            y: 0,
            opacity: 1,
            duration: 0.64,
            ease: ORBIT_EASE,
            scrollTrigger: {
                trigger: footer,
                start: 'top 95%',
                toggleActions: 'play none none reverse',
            },
        }
    );
}

function initNavActiveObserver() {
    const navLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
    const caret = document.querySelector('[data-nav-caret]');
    if (navLinks.length === 0) return;

    const sections = navLinks
        .map((link) => link.getAttribute('href'))
        .filter((href) => href && href.startsWith('#'))
        .map((href) => document.getElementById(href.slice(1)))
        .filter(Boolean);

    function setActive(activeId) {
        let activeEl = null;
        navLinks.forEach((link) => {
            const isCurrent = activeId !== '' && link.getAttribute('href') === `#${activeId}`;
            link.setAttribute('aria-current', isCurrent ? 'true' : 'false');
            link.dataset.active = isCurrent ? 'true' : 'false';
            if (isCurrent) activeEl = link;
        });

        if (caret) {
            if (activeEl) {
                const parentRect = caret.parentElement.getBoundingClientRect();
                const linkRect = activeEl.getBoundingClientRect();
                const centerX = linkRect.left - parentRect.left + linkRect.width / 2 - 5;
                caret.style.transform = `translateX(${Math.round(centerX)}px)`;
                caret.style.opacity = '1';
            } else {
                caret.style.opacity = '0';
            }
        }
    }

    function syncFromScroll() {
        const probeY = window.scrollY + Math.min(260, window.innerHeight * 0.32);
        let current = '';
        for (let i = 0; i < sections.length; i++) {
            const sec = sections[i];
            if (probeY >= sec.offsetTop) {
                current = sec.id;
            }
        }
        setActive(current);
    }

    window.addEventListener('scroll', syncFromScroll, { passive: true });
    window.addEventListener('resize', syncFromScroll, { passive: true });
    syncFromScroll();
}

function initMagneticButtons(finePointer) {
    if (!finePointer) return;
    document.querySelectorAll('[data-magnetic]').forEach((btn) => {
        const moveX = gsap.quickTo(btn, 'x', { duration: 0.35, ease: ORBIT_EASE });
        const moveY = gsap.quickTo(btn, 'y', { duration: 0.35, ease: ORBIT_EASE });

        btn.addEventListener('pointermove', (e) => {
            const rect = btn.getBoundingClientRect();
            const dx = ((e.clientX - rect.left) / rect.width - 0.5) * 12;
            const dy = ((e.clientY - rect.top) / rect.height - 0.5) * 12;
            moveX(dx);
            moveY(dy);
        }, { passive: true });

        btn.addEventListener('pointerleave', () => {
            moveX(0);
            moveY(0);
        });
    });
}

function initAnalytics() {
    document.addEventListener('click', (e) => {
        const target = e.target.closest('[data-track-event]');
        if (!target) return;

        const eventName = target.dataset.trackEvent;
        const payload = {
            position: target.dataset.trackPosition || undefined,
            label: target.dataset.trackLabel || undefined,
        };

        window.dispatchEvent(new CustomEvent('titipkoding:track', { detail: { event: eventName, ...payload } }));

        if (typeof window.plausible === 'function') {
            window.plausible(eventName, { props: payload });
        }
        if (window.umami && typeof window.umami.track === 'function') {
            window.umami.track(eventName, payload);
        }
        if (typeof window.gtag === 'function') {
            window.gtag('event', eventName, payload);
        }
    });
}
