import '@fontsource-variable/geist';
import '@fontsource-variable/geist-mono';
// The CSP build: the page policy forbids unsafe-eval, so every expression below is a plain property or method.
import Alpine from '@alpinejs/csp';
// Sentences built in the browser are looked up in window.hzT (written by the page in the person's language); anything missing stays English.
const t = (s, v) => { let r = (window.hzT && window.hzT[s]) || s; if (v) { for (const k in v) { r = r.split(':' + k).join(String(v[k])); } } return r; };

// Timers run on the server's clock: the page says what time the server thinks it is, and the browser only counts from there.
const SKEW = (() => {
    const m = document.querySelector('meta[name="rw-now"]');
    const server = m ? Number(m.content) : NaN;
    return Number.isFinite(server) ? server - Date.now() : 0;
})();
const nowMs = () => Date.now() + SKEW;

const fmt = (zone, opts) => new Intl.DateTimeFormat('en', { timeZone: zone, ...opts });

/** Theme and direction switches (the sidebar footer). */
Alpine.data('shell', () => ({
    dark: document.documentElement.classList.contains('dark'),
    get themeLabel() { const b = document.querySelector('[data-label-light]'); return this.dark ? (b?.dataset.labelLight || 'Light mode') : (b?.dataset.labelDark || 'Dark mode'); },
    toggleDark() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        try { localStorage.setItem('rw-theme', this.dark ? 'dark' : 'light'); } catch (e) {}
    },
    // The left menu can be hidden; the choice is remembered on this device.
    toggleNav() {
        const closed = document.documentElement.classList.toggle('nav-closed');
        try { localStorage.setItem('rw-nav', closed ? 'closed' : 'open'); } catch (e) {}
    },
    toggleRtl() { document.documentElement.dir = document.documentElement.dir === 'rtl' ? 'ltr' : 'rtl'; },
}));

/** The workspace's own time in the header. */
Alpine.data('workspaceClock', () => ({
    now: nowMs(),
    zone: undefined,
    timer: null,
    init() {
        this.zone = this.$el.dataset.zone || undefined;
        this.timer = setInterval(() => (this.now = nowMs()), 1000);
    },
    destroy() { clearInterval(this.timer); },
    get text() { try { return fmt(this.zone, { hour: 'numeric', minute: '2-digit' }).format(this.now); } catch (e) { return fmt(undefined, { hour: 'numeric', minute: '2-digit' }).format(this.now); } },
}));

// "5h 28m" for an hour or more, "12m 30s" below an hour: units are spelled out so nobody has to guess what 5:28:58 means.
const clockText = (due, now, withSeconds = false) => {
    const s = Math.floor(Math.abs(due - now) / 1000);
    const h = Math.floor(s / 3600), m = Math.floor((s % 3600) / 60), sec = s % 60;
    if (h >= 24) return `${Math.floor(h / 24)}d ${h % 24}h`;
    if (h) return withSeconds ? `${h}h ${String(m).padStart(2, '0')}m ${String(sec).padStart(2, '0')}s` : `${h}h ${m}m`;
    return `${m}m ${String(sec).padStart(2, '0')}s`;
};

/** The Today screen: the selected lead and the side panel. Rows come from the server as JSON on the root element. */
Alpine.data('today', () => ({
    rows: [],
    sel: null,
    now: nowMs(),
    timer: null,
    poll: null,
    failed: false,
    notice: '',
    announce: '',
    init() {
        this.rows = JSON.parse(this.$el.dataset.rows || '[]');
        let saved = null;
        try { saved = sessionStorage.getItem('rw-today-sel'); } catch (e) {}
        const found = this.rows.some((r) => r.id === saved);
        this.sel = found ? saved : (this.rows.length ? this.rows[0].id : null);
        // Coming back from a refresh: say what changed, and keep the list where the person was reading.
        const carry = window.__todayCarry;
        window.__todayCarry = null;
        if (carry) {
            if (carry.leftName && !found) this.notice = carry.leftName + ' is no longer waiting for a first reply. Someone replied, or the lead moved.';
            this.announce = carry.announce || '';
            const list = this.$el.querySelector('[data-today-list]');
            if (list) list.scrollTop = carry.scroll || 0;
        }
        this.timer = setInterval(() => (this.now = nowMs()), 1000);
        // The list keeps itself current: an answered, reassigned or removed lead leaves, a new one arrives.
        this.poll = setInterval(() => this.refresh(), 20000);
    },
    destroy() { clearInterval(this.timer); clearInterval(this.poll); },
    dismissNotice() { this.notice = ''; },
    get hasNotice() { return this.notice !== ''; },
    async refresh() {
        if (document.hidden) return;
        const active = document.activeElement;
        if (active && ['INPUT', 'SELECT', 'TEXTAREA'].includes(active.tagName)) return;
        const list = this.$el.querySelector('[data-today-list]');
        // Never move a row while the pointer is on the list.
        if (list && list.matches(':hover')) return;
        try {
            const res = await fetch(location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
            if (res.redirected && res.url.includes('/login')) { location.reload(); return; }
            if (!res.ok) throw new Error('bad status');
            const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
            const fresh = doc.querySelector('[data-today-root]');
            if (!fresh) throw new Error('no root');
            const mine = [...document.querySelectorAll('[data-nav-badge]')];
            const theirs = [...doc.querySelectorAll('[data-nav-badge]')];
            if (theirs.length > mine.length) { location.reload(); return; }
            mine.forEach((el, i) => { if (theirs[i]) el.textContent = theirs[i].textContent; else el.remove(); });

            const nextRows = JSON.parse(fresh.dataset.rows || '[]');
            const before = new Set(this.rows.map((r) => r.id));
            const after = new Set(nextRows.map((r) => r.id));
            const arrived = nextRows.filter((r) => !before.has(r.id)).length;
            const left = this.rows.filter((r) => !after.has(r.id)).length;
            const bits = [];
            if (arrived) bits.push(arrived + (arrived === 1 ? ' new lead needs' : ' new leads need') + ' a first reply');
            if (left) bits.push(left + (left === 1 ? ' lead was' : ' leads were') + ' answered or moved');
            const gone = this.rows.find((r) => r.id === this.sel && !after.has(r.id));
            window.__todayCarry = { scroll: list ? list.scrollTop : 0, announce: bits.join('. '), leftName: gone ? gone.name : '' };
            this.$el.replaceWith(fresh);
        } catch (e) { this.failed = true; }
    },
    pick(event) {
        this.sel = event.currentTarget.dataset.id;
        try { sessionStorage.setItem('rw-today-sel', this.sel); } catch (e) {}
    },
    get cur() { return this.rows.find((r) => r.id === this.sel) || null; },
    get has() { return this.cur !== null; },
    get curLate() { return this.cur ? this.now > this.cur.due : false; },
    get curClock() { return this.cur ? clockText(this.cur.due, this.now, true) : ''; },
    get curDue() { return this.cur ? t(this.curLate ? 'Reply was due :time' : 'Reply is due :time', { time: this.cur.dueAt }) : ''; },
    get curClockLabel() { return this.curLate ? t('Reply is overdue by') : t('Time left to reply'); },
    get curBox() { return 'mx-6 mt-5 border-y border-line py-4'; },
    get curBoxLabel() { return 'text-[12px] font-medium ' + (this.curLate ? 'text-late' : 'text-ink-3'); },
    get curBoxClock() { return 'tick mt-1 text-[30px] font-medium leading-none ' + (this.curLate ? 'text-late' : 'text-ink'); },
    get curOwner() { return this.cur && this.cur.owner ? this.cur.owner : t('Not assigned'); },
    get curOwnerClass() { return this.cur && this.cur.owner ? '' : 'text-late'; },
    get curAction() { return this.cur ? (this.cur.action === 'Open' ? t('Open this lead') : t(':action now', { action: t(this.cur.action) })) : ''; },
    get curSub() { return this.cur ? this.cur.company || this.cur.source : ''; },
    get curAvatar() { return 'av av-' + (this.cur ? this.cur.hue : 0) + ' grid size-12 place-items-center rounded-full text-[15px] font-semibold'; },
    get curHasEvents() { return !!(this.cur && this.cur.events && this.cur.events.length); },
    get curHasPhone() { return !!(this.cur && this.cur.phone); },
}));

/** The local demo account buttons on the sign-in page fill the form; the password is the seeded demo one. */
Alpine.data('loginFill', () => ({
    lock() { const b = this.$el.querySelector('button[type=submit]'); if (b) b.textContent = t('Signing in…'); },
    fill(event) {
        document.getElementById('email').value = event.currentTarget.dataset.fill;
        document.getElementById('password').value = 'password';
        document.getElementById('password').focus();
    },
}));

/** The filter row folds away behind a button on phones; on wide screens it is always shown. */
Alpine.data('filterBox', () => ({
    open: false,
    init() { this.open = this.$el.dataset.open === '1'; },
    toggle() { this.open = !this.open; },
    get boxClass() { return this.open ? 'flex' : 'hidden md:flex'; },
    get buttonLabel() { return this.open ? t('Hide filters') : t('Filters'); },
}));

/** Search-as-you-type picker (see components/ui/lookup): 250 ms after typing stops it asks the server for at most 20 matches. */
Alpine.data('lookup', () => ({
    url: '', options: [], isOpen: false, message: '', announce: '', active: -1, timer: null, controller: null, hasValue: false, activeId: '',
    init() {
        this.url = this.$el.dataset.url;
        const text = this.$el.dataset.text || '';
        this.hasValue = !!this.$el.dataset.value;
        if (this.hasValue) this.$refs.input.value = text;
    },
    get hasMessage() { return this.message !== ''; },
    focused() { if (this.options.length) this.isOpen = true; },
    blurred() { setTimeout(() => { this.isOpen = false; }, 120); },
    typed() {
        // Typing again means the old choice no longer applies.
        this.$refs.field.value = '';
        if (this.$refs.label) this.$refs.label.value = '';
        this.hasValue = false;
        clearTimeout(this.timer);
        const q = this.$refs.input.value.trim();
        if (q.length < 2) { this.options = []; this.message = q.length ? t('Type at least 2 letters.') : ''; this.isOpen = q.length > 0; return; }
        this.timer = setTimeout(() => this.search(q), 250);
    },
    async search(q) {
        if (this.controller) this.controller.abort();
        this.controller = new AbortController();
        this.message = t('Searching…');
        this.isOpen = true;
        try {
            const res = await fetch(this.url + '?q=' + encodeURIComponent(q), { headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' }, credentials: 'same-origin', signal: this.controller.signal });
            if (!res.ok) throw new Error('bad');
            const data = await res.json();
            this.options = data.options.map((o, i) => ({ ...o, domId: this.$refs.input.id + '-o' + i, selected: 'false', cls: 'cursor-pointer rounded-lg px-3 py-2 hover:bg-surface-3' }));
            this.active = -1; this.activeId = '';
            this.message = data.options.length ? (data.more ? t('More than 20 match. Type more to narrow them.') : '') : t('Nothing matches ":q".', { q });
            this.announce = data.options.length ? t(':n results', { n: data.options.length + (data.more ? '+' : '') }) : t('No results');
        } catch (e) {
            if (e.name !== 'AbortError') { this.options = []; this.message = t('Could not search. Try again.'); this.announce = t('Could not search'); }
        }
    },
    mark(i) {
        this.active = i;
        this.options = this.options.map((o, n) => ({ ...o, selected: n === i ? 'true' : 'false', cls: 'cursor-pointer rounded-lg px-3 py-2 ' + (n === i ? 'bg-surface-3' : 'hover:bg-surface-3') }));
        this.activeId = i >= 0 ? this.options[i].domId : '';
    },
    choose(o) {
        this.$refs.field.value = o.value;
        if (this.$refs.label) this.$refs.label.value = o.label;
        this.$refs.input.value = o.label;
        this.hasValue = true; this.isOpen = false; this.options = [];
        this.announce = o.label + ' chosen';
    },
    pick(event) {
        const v = event.currentTarget.dataset.value;
        const o = this.options.find((x) => x.value === v);
        if (o) this.choose(o);
    },
    clear() { this.$refs.field.value = ''; if (this.$refs.label) this.$refs.label.value = ''; this.$refs.input.value = ''; this.hasValue = false; this.options = []; this.message = ''; this.isOpen = false; this.$refs.input.focus(); },
    keys(e) {
        if (e.key === 'ArrowDown') { e.preventDefault(); if (this.options.length) { this.isOpen = true; this.mark(Math.min(this.active + 1, this.options.length - 1)); } }
        else if (e.key === 'ArrowUp') { e.preventDefault(); if (this.options.length) this.mark(Math.max(this.active - 1, 0)); }
        else if (e.key === 'Enter') { if (this.isOpen && this.active >= 0) { e.preventDefault(); this.choose(this.options[this.active]); } }
        else if (e.key === 'Escape') { if (this.isOpen) { e.preventDefault(); this.isOpen = false; } }
    },
}));

/** The message that says what just happened. Errors stay until closed; the rest leave after a few seconds. */
Alpine.data('flash', () => ({
    shown: true,
    init() {
        // "Not saved. Email is required." is dropped when the form already says the same under its own field: one message, in one place.
        // A page whose fields are not marked invalid (older forms) still prints the same sentence under the field: that counts too.
        const saidBelow = (el) => {
            const text = el.textContent.trim().replace(new RegExp('^' + t('Not saved.').replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '\\s*'), '').replace(/\s+/g, ' ');
            return [...document.querySelectorAll('main p, main span, main div')].some((n) => !this.$el.contains(n) && n.children.length === 0 && n.textContent.trim().replace(/\s+/g, ' ') === text);
        };
        const marked = document.querySelector('[aria-invalid="true"]');
        this.$el.querySelectorAll('[data-validation="1"]').forEach((el) => { if (marked || saidBelow(el)) el.remove(); });
        if (!this.$el.querySelector('[role]')) { this.shown = false; return; }
        const ms = Number(this.$el.dataset.ms);
        if (ms > 0) setTimeout(() => this.hide(), ms);
        // A success dialog takes the focus, so Enter or Escape closes it, and gives it back to the page afterwards.
        if (this.$refs.ok) { this.back = document.activeElement; this.$nextTick(() => this.$refs.ok.focus()); }
    },
    hide() {
        if (!this.shown) return;
        this.shown = false;
        if (this.$refs.ok && this.back && this.back.focus) this.back.focus();
    },
}));

/** A filter dropdown in our own style (see components/ui/pick). Native popups cannot be styled, so the list is ours. */
Alpine.data('pick', () => ({
    isOpen: false,
    text: '',
    init() { this.text = this.$refs.button.querySelector('span').textContent.trim(); },
    toggle() { this.isOpen = !this.isOpen; if (this.isOpen) this.$nextTick(() => this.focusSelected()); },
    close() { this.isOpen = false; },
    focusSelected() {
        const items = [...this.$refs.list.querySelectorAll('[role=option]')];
        if (this.$refs.find) { this.$refs.find.value = ''; this.find(); this.$refs.find.focus(); return; }
        (items.find((li) => li.getAttribute('aria-selected') === 'true') || items[0])?.focus();
    },
    // A long list (many owners) can be narrowed by typing.
    find() {
        const q = this.$refs.find.value.trim().toLowerCase();
        this.$refs.list.querySelectorAll('[role=option]').forEach((li) => { li.hidden = q !== '' && !li.textContent.toLowerCase().includes(q); });
    },
    choose(event) {
        const li = event.currentTarget;
        this.$refs.field.value = li.dataset.value;
        this.text = li.querySelector('span').textContent.trim();
        this.isOpen = false;
        this.$refs.field.closest('form').requestSubmit();
    },
    keys(event) {
        const items = [...this.$refs.list.querySelectorAll('[role=option]')].filter((li) => !li.hidden);
        const i = items.indexOf(document.activeElement);
        if (event.key === 'Escape' && this.isOpen) { event.preventDefault(); this.close(); this.$refs.button.focus(); return; }
        if (!this.isOpen && (event.key === 'ArrowDown' || event.key === 'ArrowUp') && document.activeElement === this.$refs.button) { event.preventDefault(); this.toggle(); return; }
        if (!this.isOpen) return;
        if (event.key === 'ArrowDown') { event.preventDefault(); items[Math.min(i + 1, items.length - 1)]?.focus(); }
        else if (event.key === 'ArrowUp') { event.preventDefault(); items[Math.max(i - 1, 0)]?.focus(); }
        else if (event.key === 'Home') { event.preventDefault(); items[0]?.focus(); }
        else if (event.key === 'End') { event.preventDefault(); items[items.length - 1]?.focus(); }
        else if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); if (document.activeElement.getAttribute('role') === 'option') document.activeElement.click(); }
        else if (event.key === 'Tab') { this.close(); }
    },
}));

/** A form that can only be sent once: the first submit turns its button into "Working…" so a double click cannot repeat it. */
/** A time zone box that starts on the zone of the person's own device (only when they have not already chosen one). */
Alpine.data('zoneGuess', () => ({
    init() {
        try {
            // Some devices still report an old name for a zone; these are the same places under their current names.
            const aliases = { 'Asia/Calcutta': 'Asia/Kolkata', 'Asia/Katmandu': 'Asia/Kathmandu', 'Asia/Saigon': 'Asia/Ho_Chi_Minh', 'Asia/Rangoon': 'Asia/Yangon', 'Europe/Kiev': 'Europe/Kyiv', 'America/Buenos_Aires': 'America/Argentina/Buenos_Aires', 'Asia/Dacca': 'Asia/Dhaka', 'Atlantic/Faeroe': 'Atlantic/Faroe' };
            const raw = Intl.DateTimeFormat().resolvedOptions().timeZone;
            const guess = aliases[raw] || raw;
            const el = this.$el;
            if (guess && el.dataset.chosen !== '1' && [...el.options].some((o) => o.value === guess)) el.value = guess;
            // Choosing the country moves the time zone to that country's main zone, until the person picks a zone themselves.
            let touched = el.dataset.chosen === '1';
            el.addEventListener('change', () => { touched = true; });
            const country = el.form?.querySelector('select[name="country"]');
            country?.addEventListener('change', () => {
                const tz = country.selectedOptions[0]?.dataset.tz;
                if (!touched && tz && [...el.options].some((o) => o.value === tz)) el.value = tz;
            });
        } catch (e) { /* the saved default stays */ }
    },
}));

/** "Keep it" in a delete or cancel question: closes the little question again without doing anything. */
Alpine.data('closer', () => ({
    // Closing puts the keyboard back on the button that opened the question, so Escape or "Keep it" never loses the place.
    close() {
        const summary = this.$el.querySelector('summary');
        this.$el.removeAttribute('open');
        if (summary) summary.focus();
    },
}));

Alpine.data('busyForm', () => ({
    start(event) {
        const btn = this.$el.querySelector('button[type=submit]');
        if (!btn) return;
        if (btn.dataset.sent) { event.preventDefault(); return; }
        btn.dataset.sent = '1';
        btn.dataset.label = btn.textContent;
        btn.textContent = this.$el.dataset.busy || t('Working…');
        btn.classList.add('opacity-60', 'cursor-wait');
    },
}));

/** Copy button: data-target is the id of the element whose text is copied. Falls back to selecting the text. */
Alpine.data('copyBtn', () => ({
    done: false,
    failed: false,
    async copy() {
        const el = document.getElementById(this.$el.dataset.target);
        if (!el) return;
        try {
            await navigator.clipboard.writeText(el.textContent.trim());
            this.done = true;
            setTimeout(() => (this.done = false), 1600);
        } catch {
            const range = document.createRange();
            range.selectNodeContents(el);
            const sel = window.getSelection();
            sel.removeAllRanges();
            sel.addRange(range);
            this.failed = true;
            setTimeout(() => (this.failed = false), 2600);
        }
    },
    get label() { return this.done ? t('Copied') : (this.failed ? t('Press Ctrl+C') : t('Copy')); },
}));

/** "Try a lead" on the scoring page: sends the fields, shows the score and each rule that fired. Nothing is stored. */
Alpine.data('simulator', () => ({
    busy: false,
    failed: false,
    ready: false,
    score: 0,
    tier: '',
    note: '',
    lines: [],
    timer: null,
    seq: 0,
    init() { this.run(); },
    soon() { clearTimeout(this.timer); this.timer = setTimeout(() => this.run(), 350); },
    async run() {
        const form = this.$refs.form;
        const mine = ++this.seq;
        this.busy = true;
        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': form.querySelector('input[name=_token]').value },
                body: JSON.stringify(Object.fromEntries(new FormData(form).entries())),
            });
            if (mine !== this.seq) return;   // a newer request is already on its way
            if (!res.ok) throw new Error('bad response');
            const d = await res.json();
            this.score = d.score;
            this.tier = d.tier;
            this.note = d.spam ? t('Spam is never routed to anyone.') : t('Goes to the :segment segment. :reason', { segment: d.segment, reason: d.route_reason });
            this.lines = d.breakdown.map((b) => ({ key: b.key, label: b.label, detail: b.detail, text: (b.points > 0 ? '+' : '') + b.points, cls: 'clock text-[14px] font-semibold ' + (b.points >= 0 ? 'text-ok' : 'text-late') }));
            this.failed = false;
            this.ready = true;
        } catch {
            if (mine === this.seq) this.failed = true;
        }
        if (mine === this.seq) this.busy = false;
    },
    get showResult() { return this.ready && !this.failed; },
    get waiting() { return !this.ready && !this.failed; },
    get empty() { return this.ready && !this.failed && this.lines.length === 0; },
    get tierClass() {
        const t = { hot: 'bg-late-soft text-late', warm: 'bg-warn-soft text-warn', spam: 'bg-surface-3 text-ink-2' };
        return 'rounded-full px-2.5 py-1 text-[12.5px] font-medium capitalize ' + (t[this.tier] || 'bg-ok-soft text-ok');
    },
    get panelClass() { return 'transition-opacity ' + (this.busy ? 'opacity-60' : 'opacity-100'); },
}));

/** A dropdown made of tick boxes ("Also email these people"): the button says how many are ticked; Escape or a click outside closes it. */
Alpine.data('peoplePicker', () => ({
    open: false,
    count: 0,
    names: [],
    init() { this.recount(); },
    toggle() { this.open = !this.open; },
    close() { this.open = false; },
    // Escape closes the list and puts the keyboard back on the button, so the person keeps their place.
    escape() {
        if (!this.open) return;
        this.open = false;
        this.$el.querySelector('button')?.focus();
    },
    recount() {
        const ticked = [...this.$el.querySelectorAll('input[type=checkbox]:checked')];
        this.count = ticked.length;
        this.names = ticked.map((box) => box.dataset.name || '');
    },
    get label() {
        if (this.count === 0) return t('Choose people');
        if (this.count <= 2) return this.names.join(', ');
        return this.names[0] + ' and ' + (this.count - 1) + ' more';
    },
}));

/** A form that remembers it was touched, so the page can say "You have unsaved changes". */
Alpine.data('dirtyForm', () => ({
    dirty: false,
    mark() { this.dirty = true; },
}));

/** A form that asks "are you sure?" first; the question is in data-confirm. */
Alpine.data('confirmForm', () => ({
    ask(event) {
        if (!window.confirm(this.$el.dataset.confirm || t('Are you sure?'))) event.preventDefault();
    },
}));

/** Moving a deal from the board: a deal that is closed (won or lost) is confirmed first, and a double change sends only once. */
Alpine.data('stageMove', () => ({
    move(event) {
        const select = event.target;
        const chosen = select.selectedOptions[0];
        const kind = chosen ? chosen.dataset.kind : '';
        if ((kind === 'won' || kind === 'lost') && !window.confirm(t('Move this deal to ":name"? This closes the deal.', { name: chosen.dataset.name }))) {
            select.value = select.dataset.current;
            return;
        }
        if (this.$el.dataset.sent) return;
        this.$el.dataset.sent = '1';
        // Show the card in its new column straight away; the page part is refreshed from the server after saving, and a refused move puts it back.
        const card = select.closest('[data-deal]');
        const column = document.querySelector('[data-stage="' + select.value + '"]');
        if (card && column && card.parentElement !== column) {
            const from = card.parentElement, next = card.nextSibling;
            column.prepend(card);
            select.form.hzUndo = () => { from.insertBefore(card, next); select.value = select.dataset.current; delete this.$el.dataset.sent; };
        }
        select.form.requestSubmit();
    },
}));

/**
 * The deals board as a drag-and-drop board. A card dropped on a column does exactly what choosing that stage in the card's own menu does
 * (including the question before a deal is closed as won or lost), so there is one way a deal moves and the menu stays for keyboards and phones.
 */
Alpine.data('dealBoard', () => ({
    card: null,
    zone(event) { return event.target.closest ? event.target.closest('[data-stage]') : null; },
    clear() { this.$el.querySelectorAll('[data-stage]').forEach((z) => z.classList.remove('ring-2', 'ring-accent')); },
    start(event) {
        const card = event.target.closest ? event.target.closest('[data-deal]') : null;
        if (!card) return;
        this.card = card;
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', card.dataset.deal);
        card.classList.add('opacity-50');
    },
    end() {
        if (this.card) this.card.classList.remove('opacity-50');
        this.card = null;
        this.clear();
    },
    over(event) {
        const zone = this.zone(event);
        if (!this.card || !zone) return;
        event.preventDefault();   // without this the browser refuses the drop
        event.dataTransfer.dropEffect = 'move';
        if (!zone.classList.contains('ring-2')) { this.clear(); zone.classList.add('ring-2', 'ring-accent'); }
    },
    leave(event) {
        const zone = this.zone(event);
        if (zone && !zone.contains(event.relatedTarget)) zone.classList.remove('ring-2', 'ring-accent');
    },
    drop(event) {
        const zone = this.zone(event);
        if (!this.card || !zone) return;
        event.preventDefault();
        const select = this.card.querySelector('select[name=stage_id]');
        const target = zone.dataset.stage;
        this.end();
        if (!select || select.value === target) return;
        select.value = target;
        select.dispatchEvent(new Event('change', { bubbles: true }));
    },
}));

/** A link that opens a closed section further down the page (a <details>), brings it into view and puts the cursor in it. */
Alpine.data('openTarget', () => ({
    go() {
        const el = document.getElementById(this.$el.dataset.target);
        if (!el) return;
        el.open = true;
        el.scrollIntoView({ block: 'center' });
        const first = el.querySelector('select, input:not([type=hidden]), textarea');   // not the hidden security field, which cannot take the cursor
        if (first) first.focus({ preventScroll: true });
    },
}));

/** A select that sends its form the moment it changes (move a deal, filter by owner). No inline script needed. */
Alpine.data('autoSubmit', () => ({
    timer: null,
    init() {
        // After a typed search has reloaded the list, put the cursor back at the end of the box so the person can keep typing.
        try {
            const name = sessionStorage.getItem('rw-refocus');
            if (name) {
                sessionStorage.removeItem('rw-refocus');
                const el = this.$el.querySelector('[name="' + name + '"]');
                if (el) { el.focus(); const v = el.value; el.value = ''; el.value = v; }
            }
        } catch (e) { /* storage may be off: the list still works, the cursor just is not restored */ }
    },
    submit(event) { event.target.form.requestSubmit(); },
    // A search box applies itself a moment after the last key, and when it is emptied: nobody has to press Enter.
    type(event) {
        const el = event.target;
        clearTimeout(this.timer);
        this.timer = setTimeout(() => {
            try { sessionStorage.setItem('rw-refocus', el.name); } catch (e) { /* see init */ }
            el.form.requestSubmit();
        }, 450);
    },
}));

/** The big clock on the lead page: the deadline is a data attribute, the browser only counts. */
Alpine.data('focusClock', () => ({
    due: 0,
    now: nowMs(),
    timer: null,
    init() {
        this.due = Number(this.$el.dataset.due);
        this.timer = setInterval(() => (this.now = nowMs()), 1000);
    },
    destroy() { clearInterval(this.timer); },
    get late() { return this.now > this.due; },
    get label() { return clockText(this.due, this.now, true); },
    get caption() { return this.late ? t('Reply is overdue by') : t('Time left to reply'); },
    get captionClass() { return 'text-[12px] font-medium ' + (this.late ? 'text-late' : 'text-ink-3'); },
    get clockClass() { return 'tick text-[32px] md:text-[36px] font-medium leading-none ' + (this.late ? 'text-late' : 'text-ink'); },
    get barClass() { return 'tick text-[18px] font-medium leading-6 ' + (this.late ? 'text-late' : 'text-ink'); },
}));

/** One queue row. Deadline and zone are data attributes; the browser only counts. */
Alpine.data('leadRow', () => ({
    due: 0,
    zone: '',
    now: nowMs(),
    timer: null,
    init() {
        this.due = Number(this.$el.dataset.due);
        this.zone = this.$el.dataset.zone || '';
        this.timer = setInterval(() => (this.now = nowMs()), 1000);
    },
    destroy() { clearInterval(this.timer); },
    get selected() { return this.$data.sel === this.$el.dataset.id; },
    get rowClass() { return this.selected ? 'bg-surface-2' : 'hover:bg-surface-2'; },
    get left() { return this.due - this.now; },
    get late() { return this.left < 0; },
    get state() { return this.left < 0 ? 'late' : this.left < 300000 ? 'soon' : 'ok'; },
    get clock() { return clockText(this.due, this.now); },
    get clockClass() { return 'tick text-[19px] font-medium leading-6 ' + (this.state === 'late' ? 'text-late' : this.state === 'soon' ? 'text-warn' : 'text-ink'); },
    // Every clock says what it measures: time left to reply, or how long the reply is overdue.
    get clockCaption() { return this.state === 'late' ? t('overdue') : this.state === 'soon' ? t('left, due soon') : t('left to reply'); },
    get captionClass() { return 'text-[11px] font-medium ' + (this.state === 'late' ? 'text-late' : this.state === 'soon' ? 'text-warn' : 'text-ink-3'); },
    get railClass() { return 'absolute inset-y-0 start-0 w-[3px] ' + (this.state === 'late' ? 'bg-late' : this.state === 'soon' ? 'bg-warn' : 'bg-transparent'); },
    get hasZone() { return this.zone !== ''; },
    get localText() { try { return fmt(this.zone, { hour: 'numeric', minute: '2-digit' }).format(this.now); } catch (e) { return ''; } },
    get dotClass() {
        let h = 12;
        try { h = Number(fmt(this.zone, { hour: 'numeric', hourCycle: 'h23' }).format(this.now)); } catch (e) {}
        return 'size-1.5 rounded-full ' + (h >= 8 && h < 20 ? 'bg-ok' : h >= 7 && h < 22 ? 'bg-warn' : 'bg-ink-3');
    },
}));

window.Alpine = Alpine;
/** A short message at the bottom of the screen for an action that did not reload the page. Errors stay a little longer. */
function toast(text, isError) {
    if (!text) return;
    let box = document.getElementById('hz-toast');
    if (!box) {
        box = document.createElement('div');
        box.id = 'hz-toast';
        box.className = 'pointer-events-none fixed inset-x-0 bottom-20 z-50 grid justify-items-center px-4 md:bottom-6';
        document.body.appendChild(box);
    }
    const item = document.createElement('div');
    item.setAttribute('role', isError ? 'alert' : 'status');
    item.className = 'pointer-events-auto max-w-sm rounded-xl px-4 py-2.5 text-[13.5px] font-medium shadow-lg ' + (isError ? 'bg-late-soft text-late' : 'bg-ok-soft text-ok');
    item.textContent = text;
    box.replaceChildren(item);
    setTimeout(() => { if (item.isConnected) item.remove(); }, isError ? 7000 : 3000);
}

/** A stable name for an element, so its scroll position or open state can be found again after the page part is replaced. */
function keyOf(el) {
    if (el.id) return '#' + el.id;
    if (el.dataset.stage) return 's' + el.dataset.stage;
    const path = [];
    for (let n = el; n && n.id !== 'page-body' && n.parentElement; n = n.parentElement) path.unshift(n.tagName + ':' + [...n.parentElement.children].indexOf(n));
    return path.join('/');
}

/** Copy the page's own translated sentences for the browser (window.hzT) out of a page that was fetched in the background. */
function takeStrings(doc) {
    const js = [...doc.querySelectorAll('script')].map((x) => x.textContent).find((x) => x.includes('window.hzT ='));
    if (!js) return;
    try { window.hzT = JSON.parse(js.slice(js.indexOf('=') + 1).trim().replace(/;\s*$/, '')); } catch (e) { /* keep the old strings */ }
}

/** After a background swap: bring a refused field into view, as a full page load would. */
function showBad() {
    if (location.hash) return;
    const bad = document.querySelector('#main [aria-invalid="true"], #main input.border-late, #main select.border-late, #main textarea.border-late');
    if (!bad) return;
    bad.scrollIntoView({ block: 'center' });
    try { bad.focus({ preventScroll: true }); } catch (e) { /* in view is enough */ }
}

/** Put a fetched app page in place without a reload: the page itself, the menu (which item is current) and the title. */
function render(doc, url, { push = true, keep = false } = {}) {
    const main = document.getElementById('main');
    const fresh = doc.getElementById('main');
    if (!main || !fresh || !doc.getElementById('page-body')) return false;
    const body = document.getElementById('page-body');
    const scrolled = keep && body ? [document.scrollingElement, ...body.querySelectorAll('*')].filter((el) => el.scrollTop || el.scrollLeft).map((el) => [el === document.scrollingElement ? 'doc' : keyOf(el), el.scrollTop, el.scrollLeft]) : [];
    const mainTop = main.scrollTop;
    const open = keep && body ? [...body.querySelectorAll('details[open]')].map(keyOf) : [];
    const focusId = keep && document.activeElement && document.activeElement.id;
    takeStrings(doc);
    document.title = doc.title;
    document.querySelectorAll('[data-soft]').forEach((el) => {
        const twin = doc.querySelector('[data-soft="' + el.dataset.soft + '"]');
        if (twin) el.replaceChildren(...[...twin.childNodes].map((n) => document.importNode(n, true)));
    });
    main.replaceChildren(...[...fresh.childNodes].map((n) => document.importNode(n, true)));
    const u = new URL(url, location.href);
    if (push) history.pushState({ hz: 1 }, '', u.pathname + u.search + u.hash);
    else if (u.href !== location.href) history.replaceState({ hz: 1 }, '', u.pathname + u.search + u.hash);
    if (keep) {
        const nb = document.getElementById('page-body');
        open.forEach((k) => { const d = [...nb.querySelectorAll('details')].find((el) => keyOf(el) === k); if (d) d.open = true; });
        const all = [...nb.querySelectorAll('*')];
        scrolled.forEach(([k, top, left]) => { const el = k === 'doc' ? document.scrollingElement : all.find((n) => keyOf(n) === k); if (el) { el.scrollTop = top; el.scrollLeft = left; } });
        main.scrollTop = mainTop;
        if (focusId) { const f = document.getElementById(focusId); if (f) f.focus({ preventScroll: true }); }
    } else {
        main.scrollTop = 0;
        window.scrollTo(0, 0);
        if (u.hash) { const h = document.getElementById(decodeURIComponent(u.hash.slice(1))); if (h) h.scrollIntoView(); }
    }
    showBad();
    return true;
}

/** A file the server sent back (an export): saved like a normal download, the page stays. */
async function download(res) {
    const name = (/filename\*?=(?:UTF-8'')?"?([^";]+)"?/i.exec(res.headers.get('content-disposition') || '') || [])[1] || 'download';
    const a = document.createElement('a');
    a.href = URL.createObjectURL(await res.blob());
    a.download = decodeURIComponent(name);
    document.body.appendChild(a); a.click(); a.remove();
    setTimeout(() => URL.revokeObjectURL(a.href), 10000);
}

let visiting = 0;
/** Open an app address without reloading the page. Anything that is not an app page (the website, a file, another site) opens normally. */
async function visit(url, push = true) {
    const n = ++visiting;
    document.documentElement.classList.add('hz-loading');
    try {
        const res = await fetch(url, { credentials: 'same-origin', headers: { Accept: 'text/html' } });
        if (n !== visiting) return;
        const type = res.headers.get('content-type') || '';
        if (/attachment/i.test(res.headers.get('content-disposition') || '')) { await download(res); return; }
        if (!type.includes('text/html')) { location.assign(res.url); return; }
        const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
        if (!render(doc, res.url, { push })) location.assign(res.url);
    } catch (e) {
        location.assign(url);
    } finally {
        if (n === visiting) document.documentElement.classList.remove('hz-loading');
    }
}

// Links inside the app open in place. Ctrl/Cmd-click, new tabs, downloads, other sites and links marked data-full keep the browser's own behaviour.
document.addEventListener('click', (event) => {
    const a = event.target.closest && event.target.closest('a[href]');
    if (!a || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    if (!document.getElementById('page-body') || a.target || a.hasAttribute('download') || a.closest('[data-full]')) return;
    const u = new URL(a.href, location.href);
    if (u.origin !== location.origin || !/^https?:$/.test(u.protocol)) return;
    if (u.pathname === location.pathname && u.search === location.search && u.hash) return;   // a jump inside this page
    if (/^\/(logout|login|register|locale|sw\.js|build\/|docs|api\/)/.test(u.pathname) || u.searchParams.has('site') || u.pathname === '/') return;
    event.preventDefault();
    visit(u.href);
});
window.addEventListener('popstate', () => { if (document.getElementById('page-body')) visit(location.href, false); });

/**
 * Every form on an app page is sent in the background, so no step reloads the page. The answer is the page the server would have shown:
 * on the same page, scroll, open sections and the cursor are kept; a redirect to another page opens that page in place; a file is downloaded.
 * Small actions (forms marked data-quiet) only swap the page part and say what happened in a short message instead of the "Done" dialog.
 * Without JavaScript all of these are ordinary forms. data-full opts a form out (language, sign-out, anything that must reload).
 */
document.addEventListener('submit', async (event) => {
    const form = event.target;
    if (event.defaultPrevented || !form.closest('#main, [data-soft]') || form.closest('[data-full]') || form.target || !document.getElementById('page-body')) return;
    const method = (form.getAttribute('method') || 'get').toLowerCase();
    let action;
    try { action = new URL(form.action, location.href); } catch (e) { return; }
    // Sign out and the language switch must reload the whole page (new session, new language and direction).
    if (action.origin !== location.origin || /^\/(logout|login|locale)\b/.test(action.pathname)) return;
    event.preventDefault();
    const data = new FormData(form);
    if (event.submitter && event.submitter.name) data.append(event.submitter.name, event.submitter.value);
    if (method === 'get') {
        action.search = new URLSearchParams([...data].filter(([, v]) => typeof v === 'string')).toString();
        visit(action.href);
        return;
    }
    if (form.dataset.hzSending) return;
    form.dataset.hzSending = '1';
    document.documentElement.classList.add('hz-loading');
    let res;
    try {
        res = await fetch(action.href, { method: 'POST', body: data, credentials: 'same-origin', headers: { Accept: 'text/html' } });
    } catch (e) {
        delete form.dataset.hzSending;
        document.documentElement.classList.remove('hz-loading');
        if (form.hzUndo) form.hzUndo();
        form.querySelectorAll('button[data-sent]').forEach((b) => { delete b.dataset.sent; if (b.dataset.label) b.textContent = b.dataset.label; b.classList.remove('opacity-60', 'cursor-wait'); });
        toast(t('Not saved. Check your connection and try again.'), true);
        return;
    }
    document.documentElement.classList.remove('hz-loading');
    delete form.dataset.hzSending;
    if (/attachment/i.test(res.headers.get('content-disposition') || '')) { await download(res); return; }
    const type = res.headers.get('content-type') || '';
    if (!type.includes('text/html')) { location.assign(res.url); return; }
    const to = new URL(res.url, location.href);
    const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
    const same = to.pathname === location.pathname;
    if (!doc.getElementById('page-body')) { location.assign(res.url); return; }
    if (same && form.matches('[data-quiet]')) {
        // Only the page part: no "Done" dialog for a one-click action, a short message instead.
        const body = document.getElementById('page-body');
        const fresh = doc.getElementById('page-body');
        const flash = [...doc.querySelectorAll('#main [x-data="flash"]')];
        const err = flash.map((f) => f.querySelector('[role=alert]')).find(Boolean);
        const ok = flash.map((f) => f.querySelector('p[role=status]')).find(Boolean);
        const keepTitle = document.title;
        // Swap only #page-body, keeping the rest of #main (any message already open) as it is.
        const main = document.getElementById('main');
        const scrollBack = [document.scrollingElement, ...body.querySelectorAll('*')].filter((el) => el.scrollTop || el.scrollLeft).map((el) => [el === document.scrollingElement ? 'doc' : keyOf(el), el.scrollTop, el.scrollLeft]);
        const mainTop = main.scrollTop;
        const open = [...body.querySelectorAll('details[open]')].map(keyOf);
        const focusId = document.activeElement && document.activeElement.id;
        const tabs = [...body.querySelectorAll('input[type=radio][name=rec-tab]:checked')].map((r) => r.id);
        body.replaceChildren(...[...fresh.childNodes].map((n) => document.importNode(n, true)));
        tabs.forEach((id) => { const r = document.getElementById(id); if (r) r.checked = true; });
        open.forEach((k) => { const d = [...body.querySelectorAll('details')].find((el) => keyOf(el) === k); if (d) d.open = true; });
        const all = [...body.querySelectorAll('*')];
        scrollBack.forEach(([k, top, left]) => { const el = k === 'doc' ? document.scrollingElement : all.find((n) => keyOf(n) === k); if (el) { el.scrollTop = top; el.scrollLeft = left; } });
        main.scrollTop = mainTop;
        if (focusId) { const f = document.getElementById(focusId); if (f) f.focus({ preventScroll: true }); }
        document.querySelectorAll('[data-soft]').forEach((el) => { const twin = doc.querySelector('[data-soft="' + el.dataset.soft + '"]'); if (twin) el.replaceChildren(...[...twin.childNodes].map((n) => document.importNode(n, true))); });
        document.title = doc.title || keepTitle;
        if (to.search !== location.search) history.replaceState({ hz: 1 }, '', to.pathname + to.search + to.hash);
        if (err) toast(err.textContent.trim().replace(/\s+/g, ' '), true);
        else if (ok) toast(ok.textContent.trim().replace(/\s+/g, ' '), false);
        return;
    }
    render(doc, res.url, { push: !same, keep: same });
});

// A menu (<details data-menu>) closes when the person clicks anywhere else or presses Escape.
document.addEventListener('click', (event) => {
    document.querySelectorAll('details[data-menu][open]').forEach((d) => { if (!d.contains(event.target)) d.removeAttribute('open'); });
});
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') document.querySelectorAll('details[data-menu][open]').forEach((d) => d.removeAttribute('open'));
});

Alpine.start();

// A form that was refused reloads the page from the top. When the form is far down (a follow-up under a long lead page), the person would
// not see what is wrong, so the first field with a problem is brought into view and given the cursor.
document.addEventListener('DOMContentLoaded', () => {
    if (location.hash) return;   // someone followed a link to a part of the page: leave them there
    const bad = document.querySelector('[aria-invalid="true"], input.border-late, select.border-late, textarea.border-late');
    if (!bad) return;
    bad.scrollIntoView({ block: 'center' });
    try { bad.focus({ preventScroll: true }); } catch (e) { /* not focusable: it is in view, that is enough */ }
});

// The installed app. The service worker only shows an "offline" page when there is no connection (it stores no lead data), so it is safe to
// register everywhere. It needs a secure address (https, or localhost while developing).
if ('serviceWorker' in navigator && (location.protocol === 'https:' || location.hostname === 'localhost' || location.hostname === '127.0.0.1')) {
    window.addEventListener('load', () => { navigator.serviceWorker.register('/sw.js', { scope: '/' }).catch(() => { /* an old browser or a blocked worker: the site works the same without it */ }); });
}

// "Install" button on Settings > Phone app. Browsers that can install the app offer it through this event; the others (iPhone) show the written steps.
let installOffer = null;
window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    installOffer = e;
    document.querySelectorAll('[data-install-button]').forEach((b) => { b.hidden = false; });
});
window.addEventListener('appinstalled', () => {
    installOffer = null;
    document.querySelectorAll('[data-install-button]').forEach((b) => { b.hidden = true; });
    document.querySelectorAll('[data-install-done]').forEach((b) => { b.hidden = false; });
});
document.addEventListener('click', (e) => {
    const b = e.target.closest('[data-install-button]');
    if (!b || !installOffer) return;
    installOffer.prompt();
    installOffer = null;
    b.hidden = true;
});
if (window.matchMedia && matchMedia('(display-mode: standalone)').matches) {
    document.addEventListener('DOMContentLoaded', () => document.querySelectorAll('[data-install-done]').forEach((b) => { b.hidden = false; }));
}

// Ctrl K (or Cmd K, or "/" outside a text field) jumps to the search box in the side menu.
document.addEventListener('keydown', (e) => {
    const typing = /^(INPUT|TEXTAREA|SELECT)$/.test(e.target.tagName) || e.target.isContentEditable;
    if (((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') || (e.key === '/' && !typing)) {
        const box = document.getElementById('search-side');
        if (box && box.offsetParent !== null) { e.preventDefault(); box.focus(); box.select(); }
    }
});

// Every password or secret field gets an eye button that shows or hides what was typed. Built here so it covers each form, including ones added later.
const EYE = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path class="e-open" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle class="e-open" cx="12" cy="12" r="3"/><path class="e-shut" d="M3 3l18 18M10.6 5.1A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-3.2 4.1M6.6 6.6C3.7 8.4 2 12 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>';
const addEye = (input) => {
    if (input.dataset.eye) return;
    input.dataset.eye = '1';
    const wrap = document.createElement('span');
    wrap.className = 'pw-wrap';
    input.parentNode.insertBefore(wrap, input);
    wrap.appendChild(input);
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'pw-eye';
    btn.innerHTML = EYE;
    const label = () => { const shown = input.type === 'text'; btn.setAttribute('aria-label', shown ? t('Hide password') : t('Show password')); btn.setAttribute('aria-pressed', shown ? 'true' : 'false'); btn.title = btn.getAttribute('aria-label'); };
    btn.addEventListener('click', () => { input.type = input.type === 'password' ? 'text' : 'password'; label(); input.focus(); });
    wrap.appendChild(btn);
    label();
    // A form that is sent never leaves the value visible on screen.
    input.form?.addEventListener('submit', () => { input.type = 'password'; label(); });
};
const eyeAll = (root) => root.querySelectorAll?.('input[type="password"]').forEach(addEye);
document.addEventListener('DOMContentLoaded', () => {
    eyeAll(document);
    new MutationObserver((list) => list.forEach((m) => m.addedNodes.forEach((n) => { if (n.nodeType === 1) { if (n.matches('input[type="password"]')) addEye(n); else eyeAll(n); } }))).observe(document.body, { childList: true, subtree: true });
});

// Text fields with a length limit: near the limit a small counter appears under the field, and a paste that is too long says it was cut,
// instead of the browser cutting it without a word.
const counted = (el) => el.matches?.('input[maxlength]:not([type=search]):not([type=email]):not([type=tel]):not([type=password]):not([type=url]):not([type=number]), textarea[maxlength]') && el.maxLength >= 20;
const counter = (el, cut) => {
    const max = el.maxLength;
    let note = el.nextElementSibling?.classList?.contains('len-note') ? el.nextElementSibling : null;
    const show = cut || el.value.length >= Math.floor(max * 0.8);
    if (!show) { note?.remove(); return; }
    if (!note) { note = document.createElement('p'); note.className = 'len-note'; note.setAttribute('aria-live', 'polite'); el.after(note); }
    note.textContent = cut ? t('Only the first :max characters were kept.', { max: max.toLocaleString() }) : t(':count of :max characters', { count: el.value.length.toLocaleString(), max: max.toLocaleString() });
    note.classList.toggle('len-full', cut || el.value.length >= max);
};
document.addEventListener('input', (e) => { if (counted(e.target)) counter(e.target, false); });
document.addEventListener('paste', (e) => {
    const el = e.target;
    if (!counted(el)) return;
    const pasted = (e.clipboardData || window.clipboardData)?.getData('text') || '';
    const room = el.maxLength - (el.value.length - ((el.selectionEnd ?? 0) - (el.selectionStart ?? 0)));
    if (pasted.length > room) setTimeout(() => counter(el, true), 0);
});

// Deal form: the "Reason for losing" box shows only while a Lost stage is chosen.
document.addEventListener('change', (e) => {
    const sel = e.target.closest?.('select[name="stage_id"]');
    const box = sel?.form?.querySelector('[data-lost-box]');
    if (box) box.hidden = sel.selectedOptions[0]?.dataset.kind !== 'lost';
});
