## Round 8: retest of qa-fixes 292ed81 (17 Dec 2026, local copy, nothing pushed)

Built 292ed81 (139 files changed, about 8,400 lines added), rebuilt assets, ran migrations.

- php artisan test: 1598 of 1598 pass.
- Estonian, German, French, Spanish, Hindi, Arabic, Urdu on 35 app pages (owner): English-looking lines went from 85 (Estonian) and 37 (others) to 9 (Estonian) and 7 (others). Of those 7, 6 are made-up sample enquiry messages (left English on purpose) and 1 is "# a signed enquiry, from any tool" on /integrations (a code comment in an example). Estonian also still shows "Add to calendar" (Meetings) and "What each role can do" (Team).
- Broken text: no unfilled :placeholders, no {{ }}, no raw translation keys, no "undefined" in any of 7 languages on 30 pages.
- Marketing pages (9 key pages): English-looking lines de 1, fr 1, es 1, hi 2, ar 2, ur 2 of about 800 each. Estonian 9 of 847: the Home "how it works" steps are still English ("A visitor fills in your form", "It lands in your list", "Put a form on your website", "Add one by hand", "Ads and other tools", "One address for every source", "Try it with a test lead") and "Covers this postcode and is on call". Resources article titles are now translated. /integrations descriptions are translated in all languages.
- Sideways scroll, marketing: 8 languages x 16 pages x 320, 390, 768px: none.
- Sideways scroll, app at 320px (owner, 30 pages): Estonian, Hindi, Arabic, Urdu none. German: every page is 2.6px too wide because the phone tab-bar label "Einstellungen" does not fit; /inbox is 55px too wide, /calls 8px. Spanish /inbox 21px, French /inbox 9px and /calls 3px. The inbox tab row ("Nicht zugeordnet 0", "Sin asociar 0", "Non associés 0") is a nowrap row with overflow visible: make it scroll sideways or wrap. English: none.
- English crawl of 25 pages x member and viewer x 320, 1024, 1920px: 0 server errors, 0 sideways scroll.

Not checked: live site (still a753da6), real email, Stripe, WhatsApp, Google Calendar.
