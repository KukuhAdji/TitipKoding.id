// Deterministic Astra-inspired celestial starfield engine for TitipKoding.id posters.
// Uses only brand-derived midnight navy (#040814), cobalt blue (#245FE6), cyan (#0AB2D1), and starlight white.

(function () {
  function createRng(seed) {
    let s = seed >>> 0;
    return function next() {
      s = (s + 0x6d2b79f5) >>> 0;
      let t = Math.imul(s ^ (s >>> 15), 1 | s);
      t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
      return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
    };
  }

  function gaussian(rng) {
    const u1 = Math.max(1e-7, rng());
    const u2 = rng();
    return Math.sqrt(-2.0 * Math.log(u1)) * Math.cos(2.0 * Math.PI * u2);
  }

  function evalCubic(p0, p1, p2, p3, t) {
    const u = 1 - t;
    const tt = t * t;
    const uu = u * u;
    const uuu = uu * u;
    const ttt = tt * t;
    const x = uuu * p0[0] + 3 * uu * t * p1[0] + 3 * u * tt * p2[0] + ttt * p3[0];
    const y = uuu * p0[1] + 3 * uu * t * p1[1] + 3 * u * tt * p2[1] + ttt * p3[1];
    const dx =
      3 * uu * (p1[0] - p0[0]) +
      6 * u * t * (p2[0] - p1[0]) +
      3 * tt * (p3[0] - p2[0]);
    const dy =
      3 * uu * (p1[1] - p0[1]) +
      6 * u * t * (p2[1] - p1[1]) +
      3 * tt * (p3[1] - p2[1]);
    const len = Math.hypot(dx, dy) || 1;
    return { x, y, nx: -dy / len, ny: dx / len };
  }

  function smoothstep(edge0, edge1, x) {
    const t = Math.max(0, Math.min(1, (x - edge0) / (edge1 - edge0)));
    return t * t * (3 - 2 * t);
  }

  function drawPinpointStar(ctx, x, y, r, coreRgba, alpha, haloScale, haloRgba) {
    // Tight optical point-spread halo only on bright stars (crisp starlight, never blurry bokeh)
    if (haloScale > 0) {
      const hr = r * haloScale;
      const g = ctx.createRadialGradient(x, y, 0, x, y, hr);
      g.addColorStop(0, haloRgba.replace('ALPHA', (alpha * 0.42).toFixed(3)));
      g.addColorStop(0.28, haloRgba.replace('ALPHA', (alpha * 0.12).toFixed(3)));
      g.addColorStop(1, haloRgba.replace('ALPHA', '0'));
      ctx.fillStyle = g;
      ctx.beginPath();
      ctx.arc(x, y, hr, 0, Math.PI * 2);
      ctx.fill();
    }

    // Razor-crisp bright pinpoint core
    ctx.fillStyle = coreRgba.replace('ALPHA', alpha.toFixed(3));
    ctx.beginPath();
    ctx.arc(x, y, r, 0, Math.PI * 2);
    ctx.fill();
  }

  function drawDiffractionStar(ctx, x, y, coreR, rayLen, tintRgb, alpha) {
    // Tight optical blue-cyan bloom
    const glowR = rayLen * 0.72;
    const glow = ctx.createRadialGradient(x, y, 0, x, y, glowR);
    glow.addColorStop(0, `rgba(${tintRgb}, ${(alpha * 0.34).toFixed(3)})`);
    glow.addColorStop(0.32, `rgba(${tintRgb}, ${(alpha * 0.10).toFixed(3)})`);
    glow.addColorStop(1, `rgba(${tintRgb}, 0)`);
    ctx.fillStyle = glow;
    ctx.beginPath();
    ctx.arc(x, y, glowR, 0, Math.PI * 2);
    ctx.fill();

    // Ultra-fine astrophotography diffraction crosshairs
    ctx.save();
    ctx.translate(x, y);
    const drawRay = (len, thickness, rot) => {
      ctx.save();
      ctx.rotate(rot);
      const grad = ctx.createLinearGradient(-len, 0, len, 0);
      grad.addColorStop(0, `rgba(${tintRgb}, 0)`);
      grad.addColorStop(0.43, `rgba(${tintRgb}, ${(alpha * 0.24).toFixed(3)})`);
      grad.addColorStop(0.5, `rgba(255, 255, 255, ${(alpha * 0.96).toFixed(3)})`);
      grad.addColorStop(0.57, `rgba(${tintRgb}, ${(alpha * 0.24).toFixed(3)})`);
      grad.addColorStop(1, `rgba(${tintRgb}, 0)`);
      ctx.fillStyle = grad;
      ctx.beginPath();
      ctx.moveTo(-len, 0);
      ctx.quadraticCurveTo(0, -thickness, len, 0);
      ctx.quadraticCurveTo(0, thickness, -len, 0);
      ctx.closePath();
      ctx.fill();
      ctx.restore();
    };
    drawRay(rayLen, Math.max(0.5, coreR * 0.32), 0);
    drawRay(rayLen * 0.85, Math.max(0.5, coreR * 0.30), Math.PI / 2);
    ctx.restore();

    // Crisp hot-white star core
    const core = ctx.createRadialGradient(x, y, 0, x, y, coreR * 1.9);
    core.addColorStop(0, `rgba(255, 255, 255, ${alpha.toFixed(3)})`);
    core.addColorStop(0.5, `rgba(232, 244, 255, ${(alpha * 0.88).toFixed(3)})`);
    core.addColorStop(1, `rgba(${tintRgb}, 0)`);
    ctx.fillStyle = core;
    ctx.beginPath();
    ctx.arc(x, y, coreR * 1.9, 0, Math.PI * 2);
    ctx.fill();
  }

  window.renderAstraStarfield = function renderAstraStarfield(canvas, config) {
    const dpr = 2;
    const w = config.width;
    const h = config.height;
    canvas.width = w * dpr;
    canvas.height = h * dpr;
    canvas.style.width = `${w}px`;
    canvas.style.height = `${h}px`;

    const ctx = canvas.getContext('2d');
    ctx.scale(dpr, dpr);

    const rng = createRng(config.seed || 20261227);

    // 1. Deep midnight navy sky base (harmonized with logo #10182B)
    const baseGrad = ctx.createLinearGradient(0, 0, w * 0.25, h);
    baseGrad.addColorStop(0, '#040814');
    baseGrad.addColorStop(0.5, '#060D1E');
    baseGrad.addColorStop(1, '#03060F');
    ctx.fillStyle = baseGrad;
    ctx.fillRect(0, 0, w, h);

    // 2. Silky continuous Astra stellar arc glow (96 smooth steps -> zero lumpiness)
    const arc = config.arc;
    const steps = 96;
    for (let i = 0; i <= steps; i++) {
      const t = i / steps;
      const pt = evalCubic(arc.p0, arc.p1, arc.p2, arc.p3, t);
      const envelope = Math.pow(Math.sin(Math.PI * t), 0.85);
      const radius = arc.glowRadius * (0.64 + 0.44 * envelope);
      const g = ctx.createRadialGradient(pt.x, pt.y, 0, pt.x, pt.y, radius);
      const blueAlpha = (arc.glowIntensity * (0.4 + 0.6 * envelope)) / 28;
      const cyanMix = 0.22 + 0.30 * Math.sin(Math.PI * Math.min(1, Math.max(0, (t - 0.15) / 0.7)));
      g.addColorStop(0, `rgba(36, 95, 230, ${blueAlpha.toFixed(4)})`);
      g.addColorStop(0.38, `rgba(10, 178, 209, ${(blueAlpha * cyanMix).toFixed(4)})`);
      g.addColorStop(1, 'rgba(4, 8, 20, 0)');
      ctx.fillStyle = g;
      ctx.beginPath();
      ctx.arc(pt.x, pt.y, radius, 0, Math.PI * 2);
      ctx.fill();
    }

    // Subtle narrow inner starlight ribbon right along the arc spine
    for (let i = 0; i <= steps; i++) {
      const t = i / steps;
      const pt = evalCubic(arc.p0, arc.p1, arc.p2, arc.p3, t);
      const envelope = Math.sin(Math.PI * t);
      const coreRadius = arc.glowRadius * 0.28 * (0.7 + 0.35 * envelope);
      const g = ctx.createRadialGradient(pt.x, pt.y, 0, pt.x, pt.y, coreRadius);
      const a = (arc.glowIntensity * 0.32 * envelope) / 22;
      g.addColorStop(0, `rgba(140, 205, 255, ${a.toFixed(4)})`);
      g.addColorStop(0.5, `rgba(36, 95, 230, ${(a * 0.45).toFixed(4)})`);
      g.addColorStop(1, 'rgba(4, 8, 20, 0)');
      ctx.fillStyle = g;
      ctx.beginPath();
      ctx.arc(pt.x, pt.y, coreRadius, 0, Math.PI * 2);
      ctx.fill();
    }

    if (config.secondaryGlow) {
      const sg = config.secondaryGlow;
      const g2 = ctx.createRadialGradient(sg.x, sg.y, 0, sg.x, sg.y, sg.r);
      g2.addColorStop(0, `rgba(36, 95, 230, ${sg.alpha})`);
      g2.addColorStop(0.5, `rgba(10, 178, 209, ${(sg.alpha * 0.24).toFixed(4)})`);
      g2.addColorStop(1, 'rgba(4, 8, 20, 0)');
      ctx.fillStyle = g2;
      ctx.beginPath();
      ctx.arc(sg.x, sg.y, sg.r, 0, Math.PI * 2);
      ctx.fill();
    }

    // Authentic hot star temperatures harmonized to white, sapphire blue, and cyan
    const starColors = [
      { core: 'rgba(250, 252, 255, ALPHA)', halo: 'rgba(195, 222, 255, ALPHA)' },
      { core: 'rgba(218, 235, 255, ALPHA)', halo: 'rgba(106, 162, 255, ALPHA)' },
      { core: 'rgba(156, 198, 255, ALPHA)', halo: 'rgba(36, 95, 230, ALPHA)' },
      { core: 'rgba(156, 238, 252, ALPHA)', halo: 'rgba(10, 178, 209, ALPHA)' },
    ];

    const pickColor = () => {
      const r = rng();
      if (r < 0.58) return starColors[0];
      if (r < 0.82) return starColors[1];
      if (r < 0.93) return starColors[2];
      return starColors[3];
    };

    // Smooth feathered reading-zone mask so stars never clutter or collide with text
    const readingZoneFactor = (x, y) => {
      if (!config.quietZone) return 1.0;
      const q = config.quietZone;
      const f = q.feather || 70;
      const inX = smoothstep(q.x0 - f, q.x0 + f, x) * (1 - smoothstep(q.x1 - f, q.x1 + f, x));
      const inY = smoothstep(q.y0 - f, q.y0 + f, y) * (1 - smoothstep(q.y1 - f, q.y1 + f, y));
      const inside = inX * inY;
      return 1 - inside * (1 - q.factor);
    };

    // 3. Crisp deep-field background micro-stars
    const bgCount = config.bgStars || 520;
    for (let i = 0; i < bgCount; i++) {
      const x = rng() * w;
      const y = rng() * h;
      const zf = readingZoneFactor(x, y);
      if (zf < 0.25 && rng() > 0.22) continue; // Keep text plane truly clean
      const mag = Math.pow(rng(), 3.2);
      const r = 0.36 + mag * 0.95;
      const alpha = (0.14 + mag * 0.62) * zf;
      const col = pickColor();
      const halo = mag > 0.72 ? 2.6 : 0;
      drawPinpointStar(ctx, x, y, r, col.core, alpha, halo, col.halo);
    }

    // 4. Dense crystalline star stream along the Astra arc
    const arcCount = config.arcStars || 520;
    for (let i = 0; i < arcCount; i++) {
      const t = Math.min(0.996, Math.max(0.004, rng()));
      const pt = evalCubic(arc.p0, arc.p1, arc.p2, arc.p3, t);
      const envelope = Math.sin(Math.PI * t);
      // Mix of tight core stream + delicate wider scatter
      const isCoreStream = rng() < 0.58;
      const spread = arc.bandSpread * (isCoreStream ? 0.38 : 1.0) * (0.55 + 0.55 * envelope);
      const offset = gaussian(rng) * spread;
      const x = pt.x + pt.nx * offset;
      const y = pt.y + pt.ny * offset;

      if (x < -10 || x > w + 10 || y < -10 || y > h + 10) continue;

      const zf = readingZoneFactor(x, y);
      if (zf < 0.25 && rng() > 0.2) continue;

      const distNorm = Math.min(1, Math.abs(offset) / (arc.bandSpread * 1.9));
      const mag = Math.pow(rng(), 2.6);
      const r = 0.4 + mag * 1.25 * (1 - distNorm * 0.3);
      const alpha =
        (0.24 + mag * 0.74) *
        (0.38 + 0.62 * envelope) *
        (1 - distNorm * 0.42) *
        zf;
      const col = pickColor();
      const halo = mag > 0.52 ? 2.8 + mag * 1.8 : 0;
      drawPinpointStar(ctx, x, y, r, col.core, Math.min(0.98, alpha), halo, col.halo);
    }

    // 5. Curated bright optical stars positioned along the Astra arc
    (config.heroStars || []).forEach((hs) => {
      drawDiffractionStar(ctx, hs.x, hs.y, hs.r, hs.ray, hs.rgb, hs.alpha);
    });

    // 6. Soft perimeter vignette for optical print framing
    const vig = ctx.createRadialGradient(
      w * 0.5,
      h * 0.46,
      Math.min(w, h) * 0.36,
      w * 0.5,
      h * 0.5,
      Math.hypot(w, h) * 0.62
    );
    vig.addColorStop(0, 'rgba(4, 8, 20, 0)');
    vig.addColorStop(1, 'rgba(2, 5, 13, 0.44)');
    ctx.fillStyle = vig;
    ctx.fillRect(0, 0, w, h);

    // 7. Subtle photographic grain (prevents dark banding after Instagram JPEG compression)
    const grainCanvas = document.createElement('canvas');
    grainCanvas.width = 256;
    grainCanvas.height = 256;
    const gctx = grainCanvas.getContext('2d');
    const imgData = gctx.createImageData(256, 256);
    const data = imgData.data;
    for (let i = 0; i < data.length; i += 4) {
      const v = Math.floor(rng() * 255);
      data[i] = v;
      data[i + 1] = v;
      data[i + 2] = v;
      data[i + 3] = 5;
    }
    gctx.putImageData(imgData, 0, 0);
    ctx.fillStyle = ctx.createPattern(grainCanvas, 'repeat');
    ctx.fillRect(0, 0, w, h);
  };
})();
