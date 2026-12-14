{{-- Hero product demo: the HizFlow app drawn in HTML and played by resources/js/hero-demo.js (like the live UI on close.com, not a video).
     The server renders the finished state (data-s="6"), so it reads fully without JavaScript and with reduced motion.
     Names and times are sample data. Every state shown exists in the product: owner, reason, reply clock, missed deadline,
     reassignment with the second window, manager alert, first human contact. --}}
<div class="hd" data-hero-demo data-s="6" role="img" aria-label="{{ __('An animated example of HizFlow: a new enquiry from Tom Becker about a leaking sink arrives, is scored hot, is given to Jo Harris with a five-minute reply deadline, misses it, moves to Ryan Patel with the manager alerted, and Ryan calls Tom back.') }}">
    <div class="hd-win" aria-hidden="true">
        <div class="hd-bar"><i></i><i></i><i></i><span>{{ config('site.app_domain') }}/leads</span></div>
        <div class="hd-app">
            <nav class="hd-side">
                <b class="hd-logo">h<span>.</span></b>
                <span class="hd-ico is-on"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h10"/></svg></span>
                <span class="hd-ico"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M3 20c.8-3.5 3.2-5.5 6-5.5s5.2 2 6 5.5M16 4.5a3.5 3.5 0 0 1 0 7M21 20c-.5-2.4-1.8-4.1-3.5-5"/></svg></span>
                <span class="hd-ico"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="5" height="16" rx="1"/><rect x="10" y="4" width="5" height="11" rx="1"/><rect x="17" y="4" width="4" height="7" rx="1"/></svg></span>
                <span class="hd-ico"><svg viewBox="0 0 24 24"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg></span>
                <span class="hd-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 2M9 2h6"/></svg></span>
            </nav>

            <section class="hd-list">
                <header class="hd-head"><div><b>Leads</b><small><span class="hd-count">37</span> in total</small></div><span class="hd-btn">+ Add lead</span></header>
                <div class="hd-cols"><span>Lead and message</span><span>Temp.</span><span>Received</span></div>
                <div class="hd-row is-new">
                    <span class="hd-av">TB</span>
                    <div><b>Tom Becker <em class="hd-pill p-new">New</em><em class="hd-pill p-due">Reply due in 1 min</em><em class="hd-pill p-late">Missed deadline</em><em class="hd-pill p-ok">Answered</em></b><span>Water leaking under the sink, can someone come today?</span><small>Owner: <span class="o1">Jo Harris</span><span class="o2">Ryan Patel</span> · Website form</small></div>
                    <span class="hd-temp"><i></i>Hot</span><span class="hd-when">now</span>
                </div>
                <div class="hd-row"><span class="hd-av a2">RL</span><div><b>Rachel Lewis <em class="hd-pill p-ok s">Answered</em></b><span>Boiler service quote for a 3-bed semi</span><small>Owner: Mia Clarke · Meta lead ad</small></div><span class="hd-temp w"><i></i>Warm</span><span class="hd-when">18m</span></div>
                <div class="hd-row"><span class="hd-av a3">MD</span><div><b>Mark Doyle <em class="hd-pill p-due s">Reply due in 9 min</em></b><span>Two outdoor lights fitted, how much?</span><small>Owner: Jo Harris · WhatsApp</small></div><span class="hd-temp w"><i></i>Warm</span><span class="hd-when">31m</span></div>
                <div class="hd-row"><span class="hd-av a4">JR</span><div><b>Jack Reed <em class="hd-pill p-ok s">Answered</em></b><span>Roof tile came off, can you look tomorrow?</span><small>Owner: Ryan Patel · Website form</small></div><span class="hd-temp c"><i></i>Cold</span><span class="hd-when">1h</span></div>
            </section>

            <section class="hd-detail">
                <div class="hd-who">
                    <span class="hd-av big">TB</span>
                    <div><b>Tom Becker</b><small>Website contact form · 10:02</small></div>
                </div>
                <div class="hd-chips"><em class="hd-pill p-hot">Hot · 82</em><em class="hd-pill">Urgent: “today”</em><em class="hd-pill">Phone given</em><em class="hd-pill p-fast">Fast track</em></div>

                <div class="hd-owner">
                    <span class="hd-av sm o1">JH</span><span class="hd-av sm a4 o2">RP</span>
                    <div><small>Owner</small><b><span class="o1">Jo Harris</span><span class="o2">Ryan Patel</span></b><span class="hd-why"><span class="o1">Covers this postcode and is on call</span><span class="o2">Next owner with room today</span></span></div>
                </div>

                <div class="hd-clock">
                    <small class="hd-cl-label"><span class="l-run">Reply due in</span><span class="l-late">Reply is overdue</span><span class="l-ok">First contact made in</span></small>
                    <b class="hd-time" data-hd-time>01:12</b>
                    <small class="hd-rule"><span class="r1">Your rule for hot leads: 5 min</span><span class="r2">Second window after a miss: 15 min</span><span class="r3">The clock stops at the first human contact</span></small>
                    <div class="hd-track"><i data-hd-bar></i></div>
                </div>

                <div class="hd-actions"><span class="hd-call" data-hd-call><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><span class="c-idle">Call now</span><span class="c-busy">Calling Tom…</span></span><span class="hd-link">Email</span><span class="hd-link">WhatsApp</span></div>

                <ol class="hd-log">
                    <li class="g1"><time>10:02</time>Received and scored hot</li>
                    <li class="g2"><time>10:02</time>Given to Jo Harris, 5 min to reply</li>
                    <li class="g3 late"><time>10:07</time>Deadline missed. Manager alerted</li>
                    <li class="g4"><time>10:07</time>Moved to Ryan Patel, 15 min to reply</li>
                    <li class="g5 ok"><time>10:08</time>Ryan called Tom. First contact</li>
                </ol>
            </section>
        </div>
        <div class="hd-toast"><i></i><span><b>Escalated to Ryan Patel</b>Jo missed the 5-minute deadline. Manager alerted.</span></div>
        <div class="hd-cursor"><svg viewBox="0 0 24 24"><path d="M5 3l14 8-6 1.5L10 19z"/></svg></div>
    </div>
</div>
