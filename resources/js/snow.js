// Neige légère sur le site (thème climatisation). Code maison, canvas plein écran.
// - ne bloque aucun clic (pointer-events: none) ;
// - désactivable avec le bouton « Arrêter la neige » (choix mémorisé) ;
// - coupée par défaut si l'utilisateur préfère réduire les animations ;
// - se met en pause quand l'onglet est caché.
const KEY = 'atl-neige';

export function initSnow() {
    const canvas = document.getElementById('snow');
    const toggle = document.getElementById('snow-toggle');
    if (!canvas || !toggle) return;

    const ctx = canvas.getContext('2d');
    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const saved = localStorage.getItem(KEY);
    let enabled = saved ? saved === 'on' : !reduced;
    let flakes = [];
    let raf = null;
    let w = 0;
    let h = 0;
    const dpr = Math.min(window.devicePixelRatio || 1, 2);

    const resize = () => {
        w = window.innerWidth;
        h = window.innerHeight;
        canvas.width = w * dpr;
        canvas.height = h * dpr;
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        const count = Math.round(Math.min(110, (w * h) / 14000));
        flakes = Array.from({ length: count }, () => makeFlake(true));
    };

    const makeFlake = (anywhere) => ({
        x: Math.random() * w,
        y: anywhere ? Math.random() * h : -10,
        r: 0.8 + Math.random() * 2.2,
        speed: 0.25 + Math.random() * 0.8,
        sway: Math.random() * Math.PI * 2,
        swaySpeed: 0.004 + Math.random() * 0.01,
        alpha: 0.35 + Math.random() * 0.45,
    });

    const frame = () => {
        ctx.clearRect(0, 0, w, h);
        for (const f of flakes) {
            f.y += f.speed;
            f.sway += f.swaySpeed;
            f.x += Math.sin(f.sway) * 0.35;
            if (f.y > h + 10) Object.assign(f, makeFlake(false));
            if (f.x > w + 10) f.x = -10;
            if (f.x < -10) f.x = w + 10;
            ctx.beginPath();
            ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(120, 140, 255, ${f.alpha})`;
            ctx.fill();
        }
        raf = requestAnimationFrame(frame);
    };

    const start = () => { if (!raf) { canvas.hidden = false; raf = requestAnimationFrame(frame); } };
    const stop = () => { if (raf) cancelAnimationFrame(raf); raf = null; ctx.clearRect(0, 0, w, h); canvas.hidden = true; };

    const render = () => {
        toggle.querySelector('[data-label]').textContent = enabled ? 'Arrêter la neige' : 'Faire neiger';
        toggle.setAttribute('aria-label', enabled ? 'Arrêter la neige' : 'Faire neiger');
        toggle.setAttribute('aria-pressed', enabled ? 'true' : 'false');
        enabled && !document.hidden ? start() : stop();
    };

    toggle.addEventListener('click', () => {
        enabled = !enabled;
        localStorage.setItem(KEY, enabled ? 'on' : 'off');
        render();
    });
    document.addEventListener('visibilitychange', render);
    window.addEventListener('resize', resize);

    resize();
    render();
}
