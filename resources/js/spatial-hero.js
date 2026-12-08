/**
 * Spatial Depth Hero (adaptasi dari 21st.dev SpatialDepthHero ke Vanilla JS).
 * Mengelola animasi scroll-spread 3D, mouse tilt parallax, dan efek fokus hover kartu.
 */
export function initSpatialDepthHero() {
    const wrap = document.getElementById('hero-spatial');
    const scene = document.getElementById('spatial-scene');
    const typography = document.getElementById('spatial-typography');
    const scrollHint = document.getElementById('spatial-scroll-hint');
    const cards = Array.from(document.querySelectorAll('[data-spatial-card]'));

    if (!wrap || !scene || !typography || cards.length === 0) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const fiveCardCoordinates = [
        { x: -28, y: -18, z: 220 },
        { x: 30, y: -20, z: 140 },
        { x: -30, y: 20, z: 60 },
        { x: 28, y: 18, z: -60 },
        { x: 0, y: -28, z: -180 },
    ];

    const eightCardCoordinates = [
        { x: -28, y: -18, z: 250 },
        { x: 30, y: -22, z: 150 },
        { x: -32, y: 20, z: 80 },
        { x: 28, y: 18, z: -50 },
        { x: -16, y: 28, z: -150 },
        { x: 18, y: -32, z: -250 },
        { x: -12, y: -30, z: -350 },
        { x: 12, y: 32, z: -450 },
    ];

    const spatialCoordinates = cards.length <= 5 ? fiveCardCoordinates : eightCardCoordinates;
    const midIndex = (cards.length - 1) / 2;

    const cardConfigs = cards.map((el, i) => {
        const coords = spatialCoordinates[i % spatialCoordinates.length];
        return {
            el,
            inner: el.querySelector('[data-spatial-card-inner]'),
            stacked: {
                x: 0,
                y: 0,
                z: i * 2,
                rotateZ: (i - midIndex) * 4,
                rotateY: 0,
                rotateX: 0,
            },
            spatial: {
                x: coords.x,
                y: coords.y,
                z: coords.z,
                rotateZ: (i - midIndex) * 1.5,
                rotateY: coords.x * -0.5,
                rotateX: coords.y * 0.5,
            },
        };
    });

    const clamp = (val, min, max) => Math.min(max, Math.max(min, val));
    const lerp = (a, b, t) => a + (b - a) * t;

    function mapRange(value, inMin, inMax, outMin, outMax) {
        const clamped = clamp((value - inMin) / (inMax - inMin), 0, 1);
        return lerp(outMin, outMax, clamped);
    }

    // Jika prefers-reduced-motion aktif, tampilkan posisi tersebar statis yang aman.
    if (reduceMotion) {
        wrap.classList.remove('h-[400vh]');
        wrap.classList.add('min-h-[85svh]');
        const isMobile = window.innerWidth < 768;
        const xScale = isMobile ? 0.52 : 1;
        const yScale = isMobile ? 0.68 : 1;

        cardConfigs.forEach((cfg) => {
            const tx = cfg.spatial.x * xScale;
            const ty = cfg.spatial.y * yScale;
            cfg.el.style.opacity = '0.45';
            cfg.el.style.zIndex = String(cfg.stacked.z);
            cfg.el.style.transform = `translate3d(calc(-50% + ${tx}vw), calc(-50% + ${ty}vh), ${cfg.spatial.z}px) rotateX(${cfg.spatial.rotateX}deg) rotateY(${cfg.spatial.rotateY}deg) rotateZ(${cfg.spatial.rotateZ}deg) scale(0.75)`;
        });

        typography.style.opacity = '1';
        typography.style.transform = 'translateZ(20px) scale(1)';
        if (scrollHint) scrollHint.style.opacity = '0';
        return;
    }

    let targetScroll = 0;
    let currentScroll = 0;
    let targetTiltX = 0;
    let targetTiltY = 0;
    let currentTiltX = 0;
    let currentTiltY = 0;
    let hoveredIndex = null;
    let isSpreadActive = false;

    function updateTargetScroll() {
        const rect = wrap.getBoundingClientRect();
        const scrollable = wrap.offsetHeight - window.innerHeight;
        if (scrollable <= 0) {
            targetScroll = 0;
            return;
        }
        targetScroll = clamp(-rect.top / scrollable, 0, 1);
    }

    function applyHoverVisuals() {
        cardConfigs.forEach((cfg, idx) => {
            if (!cfg.inner) return;
            const isDimmed = hoveredIndex !== null && hoveredIndex !== idx;
            const isHovered = isSpreadActive && hoveredIndex === idx;

            cfg.inner.style.opacity = isDimmed ? '0.3' : '1';
            cfg.inner.style.filter = isDimmed
                ? 'blur(6px) brightness(0.5)'
                : 'blur(0px) brightness(1)';

            if (isHovered) {
                cfg.inner.style.transform = 'scale(1.1)';
                cfg.el.dataset.hovered = 'true';
            } else {
                cfg.inner.style.transform = 'scale(1)';
                cfg.el.dataset.hovered = 'false';
            }
        });
    }

    cardConfigs.forEach((cfg, idx) => {
        if (!cfg.inner) return;

        cfg.inner.addEventListener('mouseenter', () => {
            if (!isSpreadActive) return;
            hoveredIndex = idx;
            applyHoverVisuals();
        });

        cfg.inner.addEventListener('mouseleave', () => {
            if (!isSpreadActive) return;
            hoveredIndex = null;
            applyHoverVisuals();
        });

        cfg.inner.addEventListener('focus', () => {
            if (!isSpreadActive) return;
            hoveredIndex = idx;
            applyHoverVisuals();
        });

        cfg.inner.addEventListener('blur', () => {
            if (!isSpreadActive) return;
            hoveredIndex = null;
            applyHoverVisuals();
        });
    });

    window.addEventListener(
        'pointermove',
        (e) => {
            if (!isSpreadActive) {
                targetTiltX = 0;
                targetTiltY = 0;
                return;
            }
            targetTiltX = (e.clientY / window.innerHeight - 0.5) * -15;
            targetTiltY = (e.clientX / window.innerWidth - 0.5) * 15;
        },
        { passive: true }
    );

    window.addEventListener('scroll', updateTargetScroll, { passive: true });
    window.addEventListener('resize', updateTargetScroll, { passive: true });
    updateTargetScroll();

    function renderFrame() {
        currentScroll = lerp(currentScroll, targetScroll, 0.12);
        if (Math.abs(targetScroll - currentScroll) < 0.0005) {
            currentScroll = targetScroll;
        }

        const progress = mapRange(currentScroll, 0.1, 0.8, 0, 1);
        const nextSpread = progress > 0.8;

        if (nextSpread !== isSpreadActive) {
            isSpreadActive = nextSpread;
            if (!isSpreadActive) {
                hoveredIndex = null;
                targetTiltX = 0;
                targetTiltY = 0;
                applyHoverVisuals();
            }
        }

        currentTiltX = lerp(currentTiltX, targetTiltX, 0.08);
        currentTiltY = lerp(currentTiltY, targetTiltY, 0.08);

        scene.style.transform = `rotateX(${currentTiltX.toFixed(3)}deg) rotateY(${currentTiltY.toFixed(3)}deg)`;

        const isMobile = window.innerWidth < 768;
        const xSpreadFactor = isMobile ? 0.55 : 1;
        const ySpreadFactor = isMobile ? 0.72 : 1;

        cardConfigs.forEach((cfg, idx) => {
            const tx = lerp(cfg.stacked.x, cfg.spatial.x * xSpreadFactor, progress);
            const ty = lerp(cfg.stacked.y, cfg.spatial.y * ySpreadFactor, progress);
            const tz = lerp(cfg.stacked.z, cfg.spatial.z, progress);
            const rz = lerp(cfg.stacked.rotateZ, cfg.spatial.rotateZ, progress);
            const isHovered = isSpreadActive && hoveredIndex === idx;
            const ry = isHovered ? 0 : lerp(cfg.stacked.rotateY, cfg.spatial.rotateY, progress);
            const rx = isHovered ? 0 : lerp(cfg.stacked.rotateX, cfg.spatial.rotateX, progress);

            const scale =
                progress <= 0.1
                    ? mapRange(progress, 0, 0.1, 0, 0.65)
                    : mapRange(progress, 0.1, 1, 0.65, 0.8);
            const baseOpacity = progress <= 0.1 ? mapRange(progress, 0, 0.1, 0, 1) : 1;

            cfg.el.style.zIndex = String(isHovered ? 50 : cfg.stacked.z);
            cfg.el.style.opacity = baseOpacity.toFixed(3);
            cfg.el.style.transform = `translate3d(calc(-50% + ${tx.toFixed(2)}vw), calc(-50% + ${ty.toFixed(2)}vh), ${tz.toFixed(1)}px) rotateX(${rx.toFixed(2)}deg) rotateY(${ry.toFixed(2)}deg) rotateZ(${rz.toFixed(2)}deg) scale(${scale.toFixed(3)})`;
        });

        const textBlurPx = progress <= 0.2 ? 0 : mapRange(progress, 0.2, 1, 0, 12);
        const textOpacity = progress <= 0.2 ? 1 : mapRange(progress, 0.2, 1, 1, 0.2);
        const textScale = mapRange(progress, 0, 1, 1, 0.8);

        typography.style.opacity = textOpacity.toFixed(3);
        typography.style.filter = `blur(${textBlurPx.toFixed(2)}px)`;
        typography.style.transform = `translateZ(0px) scale(${textScale.toFixed(3)})`;
        typography.style.pointerEvents = progress < 0.28 ? 'auto' : 'none';

        if (scrollHint) {
            const hintOpacity = progress <= 0.15 ? mapRange(progress, 0, 0.15, 1, 0) : 0;
            scrollHint.style.opacity = hintOpacity.toFixed(3);
        }

        requestAnimationFrame(renderFrame);
    }

    requestAnimationFrame(renderFrame);
}
