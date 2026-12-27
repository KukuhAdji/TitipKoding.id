// Interactive 3-layer starfield with strong scroll parallax, velocity warp streaks,
// desktop constellation lines, and hero shooting stars. Respects reduced motion and manual pause.

export function initStarfield() {
    const canvas = document.getElementById('starfield-canvas');
    if (!canvas) return null;

    const ctx = canvas.getContext('2d');
    if (!ctx) return null;

    const motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const pointerFineQuery = window.matchMedia('(pointer: fine)');

    let width = window.innerWidth;
    let height = window.innerHeight;
    let dpr = Math.min(window.devicePixelRatio || 1, 2);
    let stars = [];
    let shootingStar = null;
    let nextShootAt = 0;
    let rafId = null;
    let userPaused = false;
    let isRunning = false;
    let pointer = { x: -9999, y: -9999, active: false };

    let scrollY = window.scrollY || 0;
    let smoothScrollY = scrollY;
    let scrollVelocity = 0;

    function createRng(seed) {
        let s = seed >>> 0;
        return () => {
            s = (s + 0x6d2b79f5) >>> 0;
            let t = Math.imul(s ^ (s >>> 15), 1 | s);
            t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
            return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
        };
    }

    function pickStarRgb(r) {
        if (r < 0.78) return [245, 248, 255]; // star (#F5F8FF)
        if (r < 0.91) return [131, 178, 255]; // koding-soft (#83B2FF)
        return [10, 177, 209];                // cyan (#0AB1D1)
    }

    function buildStars() {
        const isMobile = width < 640;
        const rng = createRng(20261227);
        // Stronger parallax speeds so scroll-driven depth is clearly visible across layers
        const layers = [
            { count: isMobile ? 95 : 220, rMin: 0.45, rMax: 0.85, aMin: 0.25, aMax: 0.52, parallax: 0.14, driftX: 0.015 },
            { count: isMobile ? 45 : 95,  rMin: 0.85, rMax: 1.45, aMin: 0.42, aMax: 0.82, parallax: 0.36, driftX: -0.035 },
            { count: isMobile ? 14 : 30,  rMin: 1.45, rMax: 2.30, aMin: 0.72, aMax: 1.00, parallax: 0.78, driftX: 0.06 },
        ];

        stars = [];
        for (const layer of layers) {
            for (let i = 0; i < layer.count; i++) {
                const rgb = pickStarRgb(rng());
                const twinkles = rng() < 0.32;
                stars.push({
                    x: rng() * width,
                    y: rng() * height,
                    r: layer.rMin + rng() * (layer.rMax - layer.rMin),
                    baseAlpha: layer.aMin + rng() * (layer.aMax - layer.aMin),
                    parallax: layer.parallax,
                    driftX: layer.driftX,
                    rgb,
                    twinkles,
                    period: 2000 + rng() * 4000,
                    phase: rng() * Math.PI * 2,
                });
            }
        }
    }

    function resize() {
        width = window.innerWidth;
        height = window.innerHeight;
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        canvas.style.width = `${width}px`;
        canvas.style.height = `${height}px`;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        buildStars();
        drawFrame(performance.now(), true);
    }

    function spawnShootingStar(now) {
        const startX = width * (0.45 + Math.random() * 0.45);
        const startY = height * (0.06 + Math.random() * 0.24);
        const angle = (Math.PI * 0.74) + (Math.random() - 0.5) * 0.18;
        const speed = 760 + Math.random() * 280;
        shootingStar = {
            x: startX,
            y: startY,
            vx: Math.cos(angle) * speed,
            vy: Math.sin(angle) * speed,
            born: now,
            life: 720,
            length: 110 + Math.random() * 55,
        };
    }

    function scheduleNextShoot(now) {
        nextShootAt = now + 8000 + Math.random() * 6000;
    }

    function drawFrame(now, isStatic = false) {
        ctx.clearRect(0, 0, width, height);

        const reduce = motionQuery.matches || userPaused || isStatic;
        if (!reduce) {
            const delta = scrollY - smoothScrollY;
            smoothScrollY += delta * 0.20;
            const cappedDelta = Math.max(-120, Math.min(120, delta));
            scrollVelocity = scrollVelocity * 0.80 + cappedDelta * 0.22;
        } else {
            smoothScrollY = scrollY;
            scrollVelocity = 0;
        }

        const offsetY = reduce ? 0 : smoothScrollY;
        const pointerShiftX = !reduce && pointer.active && pointerFineQuery.matches
            ? (pointer.x / width - 0.5) * 28
            : 0;
        const clampedVel = Math.max(-42, Math.min(42, scrollVelocity));
        const rendered = [];

        for (let i = 0; i < stars.length; i++) {
            const s = stars[i];
            let sy = s.y - offsetY * s.parallax;
            sy = ((sy % height) + height) % height;

            let sx = s.x + offsetY * s.driftX - pointerShiftX * s.parallax;
            sx = ((sx % width) + width) % width;

            let alpha = s.baseAlpha;
            if (!reduce && s.twinkles) {
                const wave = 0.5 + 0.5 * Math.sin((now / s.period) * Math.PI * 2 + s.phase);
                alpha = s.baseAlpha * (0.45 + 0.55 * wave);
            }

            // Subtle scroll-velocity streak on mid & near stars so scroll momentum feels physical
            const streak = !reduce && s.parallax >= 0.30 ? clampedVel * s.parallax * 0.55 : 0;
            if (Math.abs(streak) > 1.2) {
                const grad = ctx.createLinearGradient(sx, sy, sx, sy + streak);
                grad.addColorStop(0, `rgba(${s.rgb[0]}, ${s.rgb[1]}, ${s.rgb[2]}, ${alpha.toFixed(3)})`);
                grad.addColorStop(1, `rgba(${s.rgb[0]}, ${s.rgb[1]}, ${s.rgb[2]}, 0)`);
                ctx.strokeStyle = grad;
                ctx.lineWidth = Math.max(1, s.r * 1.1);
                ctx.beginPath();
                ctx.moveTo(sx, sy);
                ctx.lineTo(sx, sy + streak);
                ctx.stroke();
            }

            ctx.fillStyle = `rgba(${s.rgb[0]}, ${s.rgb[1]}, ${s.rgb[2]}, ${alpha.toFixed(3)})`;
            ctx.beginPath();
            ctx.arc(sx, sy, s.r, 0, Math.PI * 2);
            ctx.fill();

            if (!reduce && pointer.active && pointerFineQuery.matches) {
                const dx = sx - pointer.x;
                const dy = sy - pointer.y;
                const distSq = dx * dx + dy * dy;
                if (distSq <= 19600) {
                    rendered.push({ x: sx, y: sy, dist: Math.sqrt(distSq) });
                }
            }
        }

        // Interactive cyan constellation lines within 140px of pointer on desktop
        if (rendered.length > 0) {
            ctx.lineWidth = 0.85;
            for (let i = 0; i < rendered.length; i++) {
                const p = rendered[i];
                const alpha = (1 - p.dist / 140) * 0.35;
                ctx.strokeStyle = `rgba(10, 177, 209, ${alpha.toFixed(3)})`;
                ctx.beginPath();
                ctx.moveTo(pointer.x, pointer.y);
                ctx.lineTo(p.x, p.y);
                ctx.stroke();

                for (let j = i + 1; j < rendered.length; j++) {
                    const q = rendered[j];
                    const pairDist = Math.hypot(p.x - q.x, p.y - q.y);
                    if (pairDist < 110) {
                        const pairAlpha = (1 - pairDist / 110) * 0.22;
                        ctx.strokeStyle = `rgba(131, 178, 255, ${pairAlpha.toFixed(3)})`;
                        ctx.beginPath();
                        ctx.moveTo(p.x, p.y);
                        ctx.lineTo(q.x, q.y);
                        ctx.stroke();
                    }
                }
            }
        }

        // Shooting star limited to the Hero viewport area
        if (!reduce && scrollY < height * 0.85) {
            if (!shootingStar && now >= nextShootAt) {
                spawnShootingStar(now);
            }
            if (shootingStar) {
                const elapsed = now - shootingStar.born;
                const progress = elapsed / shootingStar.life;
                if (progress >= 1) {
                    shootingStar = null;
                    scheduleNextShoot(now);
                } else {
                    const sec = elapsed / 1000;
                    const hx = shootingStar.x + shootingStar.vx * sec;
                    const hy = shootingStar.y + shootingStar.vy * sec;
                    const norm = Math.hypot(shootingStar.vx, shootingStar.vy) || 1;
                    const tx = hx - (shootingStar.vx / norm) * shootingStar.length;
                    const ty = hy - (shootingStar.vy / norm) * shootingStar.length;
                    const fade = Math.sin(progress * Math.PI);

                    const grad = ctx.createLinearGradient(hx, hy, tx, ty);
                    grad.addColorStop(0, `rgba(245, 248, 255, ${(0.92 * fade).toFixed(3)})`);
                    grad.addColorStop(0.35, `rgba(10, 177, 209, ${(0.55 * fade).toFixed(3)})`);
                    grad.addColorStop(1, 'rgba(10, 177, 209, 0)');

                    ctx.strokeStyle = grad;
                    ctx.lineWidth = 1.6;
                    ctx.beginPath();
                    ctx.moveTo(hx, hy);
                    ctx.lineTo(tx, ty);
                    ctx.stroke();
                }
            }
        }
    }

    function tick(now) {
        if (!isRunning) return;
        drawFrame(now, false);
        rafId = window.requestAnimationFrame(tick);
    }

    function start() {
        if (motionQuery.matches || userPaused || document.hidden) {
            drawFrame(performance.now(), true);
            return;
        }
        if (isRunning) return;
        isRunning = true;
        scheduleNextShoot(performance.now());
        rafId = window.requestAnimationFrame(tick);
    }

    function stop() {
        isRunning = false;
        if (rafId !== null) {
            window.cancelAnimationFrame(rafId);
            rafId = null;
        }
        shootingStar = null;
    }

    let resizeTimer = null;
    window.addEventListener('resize', () => {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(resize, 150);
    }, { passive: true });

    window.addEventListener('scroll', () => {
        scrollY = window.scrollY || 0;
    }, { passive: true });

    if (pointerFineQuery.matches) {
        window.addEventListener('pointermove', (e) => {
            pointer.x = e.clientX;
            pointer.y = e.clientY;
            pointer.active = true;
        }, { passive: true });

        window.addEventListener('pointerleave', () => {
            pointer.active = false;
        });
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            stop();
        } else {
            start();
        }
    });

    motionQuery.addEventListener('change', () => {
        if (motionQuery.matches) {
            stop();
            drawFrame(performance.now(), true);
        } else if (!userPaused) {
            start();
        }
    });

    resize();
    start();

    const api = {
        isPaused: () => userPaused || motionQuery.matches,
        isSystemReduced: () => motionQuery.matches,
        getScrollOffset: () => smoothScrollY,
        toggle() {
            if (motionQuery.matches) return true;
            userPaused = !userPaused;
            if (userPaused) {
                stop();
                drawFrame(performance.now(), true);
            } else {
                start();
            }
            return userPaused;
        },
    };

    window.TitipKodingStarfield = api;
    return api;
}
