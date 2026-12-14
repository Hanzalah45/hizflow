// Small animated product views on the home page (overdue enquiries, reply-time rules, pipeline), like the hero demo but simpler.
// Each one steps through data-m 0..steps-1 while it is on screen, holds the last state, then loops. The server renders the last
// state, so the view reads without JavaScript; with reduced motion nothing moves. Text only, no HTML strings.

const views = document.querySelectorAll('[data-mini]');
const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const STEP_MS = 1500;
const HOLD_MS = 3500;
// [data-at="n"] shows from step n on; [data-on="a,b"] is highlighted at those steps; [data-v="x,y,z"] shows the value for the step.

views.forEach((el) => {
    const steps = Number(el.dataset.steps || 4);
    const counters = el.querySelectorAll('[data-v]');
    const appear = el.querySelectorAll('[data-at]');
    const focus = el.querySelectorAll('[data-on]');
    let timer = 0;
    let running = false;

    const show = (m) => {
        el.dataset.m = String(m);
        counters.forEach((c) => { const v = c.dataset.v.split(','); c.textContent = v[Math.min(m, v.length - 1)]; });
        appear.forEach((a) => a.classList.toggle('is-off', m < Number(a.dataset.at)));
        focus.forEach((f) => f.classList.toggle('is-on', f.dataset.on.split(',').includes(String(m))));
    };

    const run = (m) => {
        show(m);
        timer = setTimeout(() => run(m + 1 >= steps ? 0 : m + 1), m === steps - 1 ? HOLD_MS : STEP_MS);
    };

    const stop = () => { clearTimeout(timer); running = false; show(steps - 1); };

    if (reduce) return;
    new IntersectionObserver(([e]) => {
        if (e.isIntersecting && !running) { running = true; el.classList.add('is-live'); run(0); }
        else if (!e.isIntersecting && running) stop();
    }, { threshold: 0.35 }).observe(el);
    document.addEventListener('visibilitychange', () => {
        if (document.hidden && running) stop();
        else if (!document.hidden && !running) { const r = el.getBoundingClientRect(); if (r.top < innerHeight && r.bottom > 0) { running = true; run(0); } }
    });
});
