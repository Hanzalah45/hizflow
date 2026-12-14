// The hero product demo: four scenes of HizFlow drawn in HTML and played here, like the live product UI on close.com (not a video).
// 1 Owner and deadline, 2 Reply and follow-up, 3 Pipeline, 4 Missed-lead report. About 43 seconds, then it loops.
// The server renders each scene in its finished state, so it reads without JavaScript. Text only, no HTML strings.
// Reduced motion: no autoplay; the scene buttons still switch scenes. Off screen or in a hidden tab it stops.

const root = document.querySelector('[data-hero-demo]');

if (root) {
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const $ = (s) => root.querySelector(s);
    const win = $('.hd-win');
    const cursor = $('.hd-cursor');
    const time = $('[data-hd-time]');
    const bar = $('[data-hd-bar]');
    const call = $('[data-hd-call]');
    const typed = $('[data-hd-type]');
    const send = $('[data-hd-send]');
    const fullDraft = typed.textContent;
    const buttons = Array.from(root.querySelectorAll('[data-hd-go]'));
    const fmt = (s) => String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(Math.floor(s % 60)).padStart(2, '0');
    const LENGTH = { 1: 14500, 2: 11500, 3: 8500, 4: 8500 };

    let timers = [];
    let raf = 0;
    let running = false;
    let current = 1;
    let sceneStart = 0;
    const at = (ms, fn) => timers.push(setTimeout(fn, ms));
    const stop = () => { timers.forEach(clearTimeout); timers = []; cancelAnimationFrame(raf); };

    const counts = (n1, v1, n3, v3) => { $('[data-hd-n1]').textContent = n1; $('[data-hd-v1]').textContent = v1; $('[data-hd-n3]').textContent = n3; $('[data-hd-v3]').textContent = v3; };

    // the finished state of every scene (what the server renders)
    const settle = () => {
        root.dataset.s = '6';
        ['r', 'p', 'g', 'due'].forEach((k) => delete root.dataset[k]);
        call.classList.remove('is-press', 'is-busy');
        send.classList.remove('is-press');
        time.textContent = '01:12';
        bar.style.transform = 'scaleX(1)';
        typed.textContent = fullDraft;
        counts('3', '£1,240', '1', '£3,100');
    };

    const showScene = (n) => {
        current = n;
        root.dataset.scene = String(n);
        buttons.forEach((b) => { b.setAttribute('aria-pressed', String(Number(b.dataset.hdGo) === n)); b.style.setProperty('--p', '0%'); });
    };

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

    const point = (el, dx = 0.5, dy = 0.6) => {
        const w = win.getBoundingClientRect();
        const r = el.getBoundingClientRect();
        cursor.style.transform = 'translate(' + (r.left - w.left + r.width * dx) + 'px,' + (r.top - w.top + r.height * dy) + 'px)';
    };
    const park = () => { const w = win.getBoundingClientRect(); cursor.style.transform = 'translate(' + (w.width * 0.6) + 'px,' + (w.height * 0.96) + 'px)'; };

    const scenes = {
        1() {
            root.dataset.s = '0';
            time.textContent = '05:00';
            at(700, () => { root.dataset.s = '1'; });
            at(1900, () => { root.dataset.s = '2'; });
            at(3100, () => {
                root.dataset.s = '3';
                clock(300, 0, 300, 4200, (left) => { if (left <= 60) root.dataset.due = ''; }, () => {
                    root.dataset.s = '4';
                    delete root.dataset.due;
                    clock(0, -6, 300, 1300);
                });
            });
            at(9100, () => {
                cancelAnimationFrame(raf);
                root.dataset.s = '5';
                time.textContent = '15:00';
                bar.style.transform = 'scaleX(1)';
                clock(900, 828, 900, 2600);
                at(500, () => point(call));
            });
            at(11600, () => call.classList.add('is-press'));
            at(11850, () => { call.classList.remove('is-press'); call.classList.add('is-busy'); });
            at(13100, () => { cancelAnimationFrame(raf); call.classList.remove('is-busy'); root.dataset.s = '6'; time.textContent = '01:12'; bar.style.transform = 'scaleX(1)'; });
            at(13600, park);
        },
        2() {
            root.dataset.r = '0';
            typed.textContent = '';
            at(900, () => { root.dataset.r = '1'; });
            const chars = Array.from(fullDraft);               // the suggested reply types itself
            chars.forEach((c, i) => at(1200 + i * 38, () => { typed.textContent += c; }));
            const end = 1200 + chars.length * 38;
            at(end + 200, () => point(send));
            at(end + 1500, () => send.classList.add('is-press'));
            at(end + 1750, () => { send.classList.remove('is-press'); root.dataset.r = '2'; });
            at(end + 3000, () => { root.dataset.r = '3'; park(); });
            at(end + 4200, () => { root.dataset.r = '4'; });
        },
        3() {
            root.dataset.p = '0';
            at(1200, () => point($('.hd-card.is-tom'), 0.75, 0.5));
            at(2600, () => { root.dataset.p = '1'; });
            at(3200, () => point($('.hd-menu .pick'), 0.4, 0.6));
            at(4700, () => { root.dataset.p = '2'; counts('2', '£1,060', '2', '£3,280'); });
            at(5600, park);
        },
        4() {
            root.dataset.g = '0';
            at(600, () => { root.dataset.g = '1'; });
            at(2400, () => { root.dataset.g = '2'; });
        },
    };

    const progress = () => {
        if (!running) return;
        const b = buttons.find((x) => Number(x.dataset.hdGo) === current);
        if (b) b.style.setProperty('--p', Math.min(100, ((performance.now() - sceneStart) / LENGTH[current]) * 100).toFixed(1) + '%');
        requestAnimationFrame(progress);
    };

    const play = (n = 1) => {
        stop();
        settle();
        const wasRunning = running;
        running = true;
        root.classList.add('is-live');
        showScene(n);
        park();
        sceneStart = performance.now();
        scenes[n]();
        at(LENGTH[n], () => play(n === 4 ? 1 : n + 1));
        if (!wasRunning) requestAnimationFrame(progress);
    };

    const halt = () => { stop(); running = false; root.classList.remove('is-live'); settle(); buttons.forEach((b) => b.style.setProperty('--p', '0%')); };

    const pauseBtn = root.querySelector('[data-hd-pause]');
    let paused = false;
    const setPaused = (on) => {
        paused = on;
        root.classList.toggle('is-paused', on);
        pauseBtn.setAttribute('aria-label', on ? 'Play the demo' : 'Pause the demo');
    };
    pauseBtn.addEventListener('click', () => {
        if (paused) { setPaused(false); play(current); } else { halt(); setPaused(true); }
    });

    buttons.forEach((b) => b.addEventListener('click', () => {
        const n = Number(b.dataset.hdGo);
        if (reduce || paused) showScene(n); else play(n);
    }));

    if (!reduce) {
        const io = new IntersectionObserver(([e]) => {
            if (e.isIntersecting && !running && !paused && !document.hidden) play(current);
            if (!e.isIntersecting && running) halt();
        }, { threshold: 0.25 });
        io.observe(root);
        document.addEventListener('visibilitychange', () => {
            if (document.hidden && running) halt();
            else if (!document.hidden && !running && !paused && root.getBoundingClientRect().top < innerHeight) play(current);
        });
    }
}
