/* Floating network behind the hero, like the group site */
(function () {
    const hero = document.querySelector('.hero-section');
    if (!hero) return;

    const canvas = document.createElement('canvas');
    canvas.className = 'hero-network';
    canvas.setAttribute('aria-hidden', 'true');
    hero.prepend(canvas);

    const ctx = canvas.getContext('2d');
    const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let dots = [], w = 0, h = 0;

    function resize() {
        w = canvas.width = hero.clientWidth;
        h = canvas.height = hero.clientHeight;
        dots = Array.from({ length: Math.min(70, Math.round(w / 20)) }, () => ({
            x: Math.random() * w, y: Math.random() * h,
            vx: (Math.random() - 0.5) * 0.35, vy: (Math.random() - 0.5) * 0.35
        }));
        draw();
    }

    function draw() {
        ctx.clearRect(0, 0, w, h);
        dots.forEach((a, i) => {
            ctx.fillStyle = 'rgba(22,128,255,.4)';
            ctx.beginPath();
            ctx.arc(a.x, a.y, 2.2, 0, Math.PI * 2);
            ctx.fill();
            dots.slice(i + 1).forEach(b => {
                const d = Math.hypot(a.x - b.x, a.y - b.y);
                if (d < 130) {
                    ctx.strokeStyle = 'rgba(22,128,255,' + (0.18 * (1 - d / 130)) + ')';
                    ctx.beginPath();
                    ctx.moveTo(a.x, a.y);
                    ctx.lineTo(b.x, b.y);
                    ctx.stroke();
                }
            });
        });
    }

    function tick() {
        dots.forEach(d => {
            d.x += d.vx; d.y += d.vy;
            if (d.x < 0 || d.x > w) d.vx *= -1;
            if (d.y < 0 || d.y > h) d.vy *= -1;
        });
        draw();
        requestAnimationFrame(tick);
    }

    window.addEventListener('resize', resize);
    resize();
    if (!still) requestAnimationFrame(tick);
})();
