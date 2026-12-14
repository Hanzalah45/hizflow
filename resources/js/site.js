// Marketing site behaviour. Every page still works without this file; it only adds the menu, dropdown, form feedback and the home page motion.
import './home.js';

const $$ = (selector, root = document) => Array.from(root.querySelectorAll(selector));

// Mobile menu
const toggle = document.querySelector('[data-nav-toggle]');
const nav = document.getElementById('site-nav');
if (toggle && nav) {
    toggle.addEventListener('click', () => {
        const open = nav.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', String(open));
    });
}

// Light or dark theme. The choice is kept in this browser only; with no choice the page follows the system setting (see the head of the layout).
const themeButton = document.querySelector('[data-theme-toggle]');
if (themeButton) {
    const current = () => document.documentElement.getAttribute('data-theme') || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    const label = () => themeButton.setAttribute('aria-label', current() === 'dark' ? 'Switch to the light theme' : 'Switch to the dark theme');
    label();
    themeButton.addEventListener('click', () => {
        const next = current() === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        try { localStorage.setItem('hz-theme', next); } catch (e) { /* private window: the choice lasts until the page closes */ }
        label();
    });
}

// Product dropdown: a button that discloses a list of links
const dropdowns = $$('[data-dropdown]');
const closeDropdowns = (except = null) => dropdowns.forEach((btn) => {
    if (btn === except) return;
    btn.setAttribute('aria-expanded', 'false');
    document.getElementById(btn.getAttribute('aria-controls'))?.classList.remove('is-open');
});
dropdowns.forEach((btn) => btn.addEventListener('click', (e) => {
    e.stopPropagation();
    const open = btn.getAttribute('aria-expanded') !== 'true';
    closeDropdowns(btn);
    btn.setAttribute('aria-expanded', String(open));
    document.getElementById(btn.getAttribute('aria-controls'))?.classList.toggle('is-open', open);
}));
document.addEventListener('click', () => closeDropdowns());
// Keyboard: tabbing out of the open menu closes it, so it never hangs over the page while focus is elsewhere.
dropdowns.forEach((btn) => btn.closest('li')?.addEventListener('focusout', (e) => {
    if (e.relatedTarget && !btn.closest('li').contains(e.relatedTarget)) closeDropdowns();
}));
document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    const openBtn = dropdowns.find((b) => b.getAttribute('aria-expanded') === 'true');
    closeDropdowns();
    if (openBtn) openBtn.focus();
    else if (nav?.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        toggle?.setAttribute('aria-expanded', 'false');
        toggle?.focus();
    }
});

// Forms: show that something is happening, and stop double submits
$$('form[data-loading]').forEach((form) => form.addEventListener('submit', () => {
    const button = form.querySelector('button[type=submit]');
    if (!button || button.disabled) return;
    button.classList.add('is-loading');
    button.setAttribute('aria-busy', 'true');
    const label = button.querySelector('.label-text');
    if (label && button.dataset.loadingText) label.textContent = button.dataset.loadingText;
    // Disable after the browser has collected the form values.
    setTimeout(() => { button.disabled = true; }, 0);
}));

// Errors: move focus to the summary so keyboard and screen-reader users land on them
document.querySelector('[data-error-summary]')?.focus();

// Inner pages: the sticky jump bar marks the section in view. Plain links still work without this.
(() => {
    const links = [...document.querySelectorAll('.subnav a[href^="#"]')];
    if (!links.length || !('IntersectionObserver' in window)) return;
    const byId = new Map(links.map((a) => [a.getAttribute('href').slice(1), a]));
    const io = new IntersectionObserver((entries) => {
        entries.forEach((e) => {
            if (!e.isIntersecting) return;
            links.forEach((a) => a.removeAttribute('aria-current'));
            const a = byId.get(e.target.id);
            if (a) { a.setAttribute('aria-current', 'true'); const bar = a.closest('ul'); if (bar) bar.scrollLeft = a.offsetLeft - bar.clientWidth / 2 + a.offsetWidth / 2; }
        });
    }, { rootMargin: '-45% 0px -50% 0px' });
    byId.forEach((a, id) => { const el = document.getElementById(id); if (el) io.observe(el); });
})();

// Success modal (contact form): focus moves into it; the close button, Escape or a click on the backdrop closes it.
(() => {
    const modal = document.querySelector('[data-modal]');
    if (!modal) return;
    const back = document.activeElement;
    const close = () => { modal.hidden = true; document.body.style.overflow = ''; (back && back.focus) ? back.focus() : null; };
    document.body.style.overflow = 'hidden';
    modal.querySelector('[data-modal-close]')?.focus();
    modal.querySelector('[data-modal-close]')?.addEventListener('click', close);
    modal.addEventListener('click', (e) => { if (e.target === modal) close(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) close(); });
})();

// Scroll reveal for inner pages (the home page has its own in home.js): a 12 px rise and fade, once. Without the observer or with
// reduced motion everything is simply shown.
(() => {
    const items = [...document.querySelectorAll('.pv-reveal:not(.in)')];
    if (!items.length) return;
    const show = (el) => el.classList.add('in');
    if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) { items.forEach(show); return; }
    const io = new IntersectionObserver((entries) => entries.forEach((e) => { if (e.isIntersecting) { show(e.target); io.unobserve(e.target); } }), { rootMargin: '0px 0px -8% 0px' });
    items.forEach((el) => io.observe(el));
})();
