{{-- Hero product demo: the HizFlow app drawn in HTML and played by resources/js/hero-demo.js (like the live UI on close.com, not a video).
     The server renders the finished state (data-s="6"), so it reads fully without JavaScript and with reduced motion.
     Names and times are sample data. Every state shown exists in the product: owner, reason, reply clock, missed deadline,
     reassignment with the second window, manager alert, first human contact. --}}
<div class="hd" data-hero-demo data-s="6" data-scene="1">
    <div class="hd-win" role="img" aria-label="{{ __('An animated example of HizFlow: a new enquiry from Tom Becker about a leaking sink arrives, is scored hot, is given to Jo Harris with a five-minute reply deadline, misses it, moves to Ryan Patel with the manager alerted, and Ryan calls Tom back. Ryan then replies on WhatsApp using a suggested draft that he sends himself and books a visit, the deal moves to Proposal in the pipeline, and the weekly speed-to-lead report shows the miss was saved.') }}">
        <div class="hd-bar"><i></i><i></i><i></i><span>{{ config('site.app_domain') }}/leads</span></div>
        <div class="hd-app">
            <nav class="hd-side">
                <b class="hd-logo">h<span>.</span></b>
                <span class="hd-ico i1"><svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h10"/></svg></span>
                <span class="hd-ico i2"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.5"/><path d="M3 20c.8-3.5 3.2-5.5 6-5.5s5.2 2 6 5.5M16 4.5a3.5 3.5 0 0 1 0 7M21 20c-.5-2.4-1.8-4.1-3.5-5"/></svg></span>
                <span class="hd-ico i3"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="5" height="16" rx="1"/><rect x="10" y="4" width="5" height="11" rx="1"/><rect x="17" y="4" width="4" height="7" rx="1"/></svg></span>
                <span class="hd-ico i4"><svg viewBox="0 0 24 24"><path d="M4 19V9M10 19V5M16 19v-7M22 19H2"/></svg></span>
                <span class="hd-ico"><svg viewBox="0 0 24 24"><circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 2M9 2h6"/></svg></span>
            </nav>

            <div class="hd-stage">
            <div class="hd-scene sc1">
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

            {{-- Scene 2: the reply. Suggested wording, sent on WhatsApp, logged; a follow-up task lands in the calendar. --}}
            <div class="hd-scene sc2">
                <section class="hd-rec">
                    <div class="hd-who"><span class="hd-av big">TB</span><div><b>Tom Becker <em class="hd-pill p-ok">Answered</em></b><small>Owner: Ryan Patel · Hot · 82</small></div></div>
                    <div class="hd-tabs-in"><span class="is-on">Activity</span><span>Deals</span><span>Tasks</span><span>Notes</span></div>
                    <ol class="hd-tl">
                        <li class="t1"><span class="ic c">✆</span><div><b>Call by Ryan Patel · 2 min 10 s</b><span>Leak under the kitchen sink. Can visit at 14:00 today.</span></div><time>10:08</time></li>
                        <li class="t2"><span class="ic w">W</span><div><b>WhatsApp reply logged · Ryan</b><span>Hi Tom, this is Ryan. I can be with you at 2pm today. Is that OK?</span></div><time>10:10</time></li>
                        <li class="t3"><span class="ic w">W</span><div><b>WhatsApp from Tom</b><span>Yes perfect, thank you!</span></div><time>10:11</time></li>
                        <li class="t4"><span class="ic k">✓</span><div><b>Task: Visit Tom Becker</b><span>Today 14:00 · Ryan Patel · added to calendar</span></div><time>10:11</time></li>
                    </ol>
                </section>
                <section class="hd-wa">
                    <header><span class="hd-av sm">TB</span><b>Tom Becker</b><small>WhatsApp</small></header>
                    <div class="hd-msgs">
                        <p class="in">Hi, water is leaking under the kitchen sink. Can someone come today?<time>10:02</time></p>
                        <p class="out m1">Hi Tom, this is Ryan. I can be with you at 2pm today. Is that OK?<time>10:10 ✓✓</time></p>
                        <p class="in m2">Yes perfect, thank you!<time>10:11</time></p>
                    </div>
                    <div class="hd-compose">
                        <small class="hd-suggest">Suggested draft · you send it</small>
                        <div class="hd-draft"><span data-hd-type>Hi Tom, this is Ryan. I can be with you at 2pm today. Is that OK?</span><i class="caret"></i></div>
                        <span class="hd-send" data-hd-send>Open in WhatsApp</span>
                    </div>
                    <div class="hd-task"><b>Follow-up task created</b><span>Visit Tom Becker · Today 14:00</span><em class="hd-pill p-ok">Added to calendar</em></div>
                </section>
            </div>

            {{-- Scene 3: the pipeline. Tom's deal moves from New to Proposal. --}}
            <div class="hd-scene sc3">
                <section class="hd-board">
                    <header class="hd-head"><div><b>Pipeline</b><small>Open deals, by stage</small></div><span class="hd-btn">+ New deal</span></header>
                    <div class="hd-cols4">
                        <div class="hd-col"><h5>New <span data-hd-n1>3</span></h5><small data-hd-v1>£1,240</small>
                            <div class="hd-card is-tom"><b>Tom Becker · sink leak</b><span>£180 estimated</span><small><span class="hd-av sm a4">RP</span>Ryan Patel</small></div>
                            <div class="hd-card"><b>Mark Doyle · outdoor lights</b><span>£420 estimated</span><small><span class="hd-av sm">JH</span>Jo Harris</small></div>
                            <div class="hd-card"><b>Priya Shah · bathroom tap</b><span>£640 estimated</span><small><span class="hd-av sm a2">MC</span>Mia Clarke</small></div>
                        </div>
                        <div class="hd-col"><h5>Qualified <span>2</span></h5><small>£2,900</small>
                            <div class="hd-card"><b>Rachel Lewis · boiler service</b><span>£2,400 estimated</span><small><span class="hd-av sm a2">MC</span>Mia Clarke</small></div>
                            <div class="hd-card"><b>Owen Hart · radiator</b><span>£500 estimated</span><small><span class="hd-av sm">JH</span>Jo Harris</small></div>
                        </div>
                        <div class="hd-col"><h5>Proposal <span data-hd-n3>1</span></h5><small data-hd-v3>£3,100</small>
                            <div class="hd-card is-tom-to"><b>Tom Becker · sink leak</b><span>£180 estimated</span><small><span class="hd-av sm a4">RP</span>Ryan Patel</small></div>
                            <div class="hd-card"><b>Jack Reed · roof repair</b><span>£3,100 estimated</span><small><span class="hd-av sm a4">RP</span>Ryan Patel</small></div>
                        </div>
                        <div class="hd-col"><h5>Won <span>2</span></h5><small>£1,350</small>
                            <div class="hd-card won"><b>Sara Ali · fuse box</b><span>£850</span><small><span class="hd-av sm">JH</span>Jo Harris</small></div>
                            <div class="hd-card won"><b>Ben Ford · shower</b><span>£500</span><small><span class="hd-av sm a2">MC</span>Mia Clarke</small></div>
                        </div>
                    </div>
                    <div class="hd-menu"><span>Move to stage</span><span>Qualified</span><span class="pick">Proposal</span><span>Won</span></div>
                </section>
            </div>

            {{-- Scene 4: the missed-lead report. --}}
            <div class="hd-scene sc4">
                <section class="hd-report">
                    <header class="hd-head"><div><b>Speed to lead</b><small>This week · every enquiry, every miss</small></div><span class="hd-btn ghost">This week</span></header>
                    <div class="hd-tiles">
                        <div><small>Median first contact</small><b>4m 12s</b></div>
                        <div><small>Within the deadline</small><b>92%</b></div>
                        <div class="late"><small>Deadlines missed</small><b>3</b></div>
                        <div class="ok"><small>Missed, then saved</small><b>3 of 3</b></div>
                    </div>
                    <div class="hd-chart">
                        <div class="bars"><i style="--h:62%"><em style="--m:10%"></em></i><i style="--h:78%"></i><i style="--h:54%"><em style="--m:14%"></em></i><i style="--h:88%"></i><i style="--h:70%"><em style="--m:9%"></em></i><i style="--h:36%"></i><i style="--h:24%"></i></div>
                        <div class="days"><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span></div>
                        <div class="key"><span><i></i>Answered in time</span><span><i class="m"></i>Missed</span></div>
                    </div>
                    <ul class="hd-missed">
                        <li><b>Tom Becker</b><span>Missed by Jo Harris · moved to Ryan Patel · answered 1m 12s later</span><em class="hd-pill p-ok">Saved</em></li>
                        <li><b>Owen Hart</b><span>Missed by Mia Clarke · moved to Jo Harris · answered 4m later</span><em class="hd-pill p-ok">Saved</em></li>
                    </ul>
                </section>
            </div>
            </div>
        </div>
        <div class="hd-toast"><i></i><span><b>Escalated to Ryan Patel</b>Jo missed the 5-minute deadline. Manager alerted.</span></div>
        <div class="hd-cursor"><svg viewBox="0 0 24 24"><path d="M5 3l14 8-6 1.5L10 19z"/></svg></div>
    </div>
    <div class="hd-scenes" role="group" aria-label="{{ __('Demo scenes') }}">
        <button type="button" data-hd-go="1" aria-pressed="true"><i></i>{{ __('Owner and deadline') }}</button>
        <button type="button" data-hd-go="2" aria-pressed="false"><i></i>{{ __('Reply and follow-up') }}</button>
        <button type="button" data-hd-go="3" aria-pressed="false"><i></i>{{ __('Pipeline') }}</button>
        <button type="button" data-hd-go="4" aria-pressed="false"><i></i>{{ __('Missed-lead report') }}</button>
        <button type="button" class="hd-pause" data-hd-pause aria-label="{{ __('Pause the demo') }}"><svg class="i-pause" viewBox="0 0 24 24"><path d="M8 5v14M16 5v14"/></svg><svg class="i-play" viewBox="0 0 24 24"><path d="M7 5l12 7-12 7z"/></svg></button>
        <span class="hd-sample">{{ __('Example data') }}</span>
    </div>
</div>
