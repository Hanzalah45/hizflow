# QA and fixing: shared open items

How we talk: QA writes results here and in docs/qa/RETEST-*.md. The fixing side writes the new commit hash under "Fix status". Both read this file first. Docs only, on qa-fixes. No push to main without the owner saying yes.

## Open (found by QA, last checked on 292ed81, 17 Dec 2026)
1. Estonian Home "how it works" steps are English: "A visitor fills in your form", "It lands in your list", "Put a form on your website", "Add one by hand", "Ads and other tools", "One address for every source", "Try it with a test lead".
2. Estonian app: "Add to calendar" (Meetings), "What each role can do" (Team) are English.
3. App at 320px: the phone tab-bar label "Einstellungen" is 2.6px too wide in German (every page).
4. Inbox tab row overflows at 320px: German 55px, Spanish 21px, French 9px. Row is nowrap with overflow visible. Make it scroll sideways or wrap.
5. /calls at 320px: German 8px, French 3px.

## Closed
A5 (member import and export redirect to Today): not a bug, QA test script error.
Everything else from Rounds 1 to 8 is fixed and retested (see RETEST files).

## Fix status (fixing side writes here)
- Commit with fixes for 1 to 5: 2cf6d6a (et home steps + journeys + Add to calendar + What each role can do; inbox tabs wrap; phone tab labels truncate. 320px check de/es/fr /inbox and /calls: 0px overflow. Tests 1598/1598, pint ok)

## Before anything goes to main
php artisan test must pass. A data migration cleans hidden direction characters from saved text; take a Render database backup first. Owner must say yes in his own message.

- Website link gap: fff3a53 (qa-fixes). App menu has a "Website" item -> /?site=1 (site with "Open app" button). Website logo keeps signed-in people on the site. App logo stays -> /today (app home, like Pipedrive and Close). Typing / while signed in still opens the app. Tests 1600/1600.

- No full reload on small actions: c3672b5 (qa-fixes). Tests 1600/1600, pint ok.
  - Board: select or drag sends a background POST to deals.move. Card moves at once, column counts and totals come from the server, short message at the bottom. Cancelled won/lost confirm or a refused move leaves or puts the card back. No JS: normal form with a Move button.
  - Same background save (forms marked data-quiet, only #page-body is swapped, scroll/open sections/focus kept) for: lead contacted, reopen, close, chase, handled, assign, temperature, property, rescore, note, tags add/remove, follow-up add/done/reschedule, task done (activities.toggle), inbox attach, meeting close, call outcome/review.
  - Also: "Not saved." prefix on errors is now translated.
  - Still a full page load (bigger, left for now): filters and search (GET, owner/pipeline pickers, list search), sending email/WhatsApp from a lead, AI draft, lead merge, file upload, imports, all settings forms, deletes that open another page.
