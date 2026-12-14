// The hero product demo: plays one enquiry through HizFlow, like the live product UI on close.com (HTML, not a video).
// The server renders the finished state; this script only replays it. Text only, no HTML strings. Reduced motion: nothing moves.
// It pauses when off screen or when the tab is hidden, so it never burns CPU in the background.

const root = document.querySelector('[data-hero-demo]');
const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (root && !reduce) {
    const time = root.querySelector('[data-hd-time]');
    const bar = root.querySelector('[data-hd-bar]');
    const call = root.querySelector('[data-hd-call]');
    const cursor = root.querySelector('.hd-cursor');
    const win = root.querySelector('.hd-win');
    const fmt = (s) => String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(Math.floor(s % 60)).padStart(2, '0');

    let timers = [];
    let raf = 0;
    let running = false;
    const at = (ms, fn) => timers.push(setTimeout(fn, ms));
    const stage = (n) => { root.dataset.s = String(n); };
    const stop = () => { timers.forEach(clearTimeout); timers = []; cancelAnimationFrame(raf); };

    // Run a clock from `from` to `to` (seconds of the real deadline) over `ms` of screen time.
    const clock = (from, to, total, ms, onTick, done) => {
        const t0 = performance.now();
        const tick = (now) => {
            const f = Math.min(1, (now - t0) / ms);
            const left = from + (to - from) * f;
            time.textContent = fmt(Math.abs(left));
            bar.style.transform = 'scaleX(' + Math.max(0, Math.min(1, left / total)).toFixed(3) + ')';
            if (onTick) onTick(left);
            if (f < 1) raf = requestAnimationFrame(tick); else if (done) done();
        };
        raf = requestAnimationFrame(tick);
    };

    const moveCursor = (el, dx = 0.5, dy = 0.6) => {
        const w = win.getBoundingClientRect();
        const r = el.getBoundingClientRect();
        cursor.style.transform = 'translate(' + (r.left - w.left + r.width * dx) + 'px,' + (r.top - w.top + r.height * dy) + 'px)';
    };
    const parkCursor = () => { const w = win.getBoundingClientRect(); cursor.style.transform = 'translate(' + (w.width * 0.62) + 'px,' + (w.height * 0.95) + 'px)'; };

    const finish = () => { stop(); call.classList.remove('is-press', 'is-busy'); running = false; stage(6); root.classList.remove('is-live'); time.textContent = '01:12'; bar.style.transform = 'scaleX(1)'; };

    const play = () => {
        stop();
        running = true;
        root.classList.add('is-live');
        delete root.dataset.due;
        call.classList.remove('is-press', 'is-busy');
        time.textContent = '05:00';
        bar.style.transform = 'scaleX(1)';
        parkCursor();
        stage(0);
        at(700, () => stage(1));                       // a new enquiry lands in the list
        at(1900, () => stage(2));                      // it is scored: hot, fast track
        at(3100, () => {                               // an owner and a 5-minute clock
            stage(3);
            clock(300, 0, 300, 4200, (left) => { if (left <= 60) root.dataset.due = ''; }, () => {
                stage(4);                              // missed: manager alerted, escalation
                delete root.dataset.due;
                clock(0, -6, 300, 1300, null, null);
                time.textContent = '00:00';
            });
        });
        at(9100, () => {                               // moved to the next owner, second 15-minute window
            cancelAnimationFrame(raf);
            stage(5);
            time.textContent = '15:00';
            bar.style.transform = 'scaleX(1)';
            clock(900, 828, 900, 2600, null, null);
            at(500, () => moveCursor(call));
        });
        at(11600, () => call.classList.add('is-press'));
        at(11850, () => { call.classList.remove('is-press'); call.classList.add('is-busy'); });
        at(13100, () => {                              // Ryan calls: first human contact stops the clock
            cancelAnimationFrame(raf);
            call.classList.remove('is-busy');
            stage(6);
            time.textContent = '01:12';
            bar.style.transform = 'scaleX(1)';
        });
        at(13900, parkCursor);
        at(17500, play);
    };

    // Only play while visible.
    const io = new IntersectionObserver(([e]) => {
        if (e.isIntersecting && !running && !document.hidden) play();
        if (!e.isIntersecting && running) finish();
    }, { threshold: 0.25 });
    io.observe(root);
    document.addEventListener('visibilitychange', () => {
        if (document.hidden && running) finish();
        else if (!document.hidden && !running && root.getBoundingClientRect().top < innerHeight) play();
    });
}
