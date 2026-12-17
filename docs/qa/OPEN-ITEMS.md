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

- No reload anywhere in the app: 87d6b23 (qa-fixes). Tests 1600/1600, pint ok.
  - Every link inside the app, every GET form (filters, pickers, list search) and every POST form in the page loads in place (#main swapped, menu current item and title updated, back/forward work, thin loading bar at top).
  - Same page after saving: scroll, open sections and cursor kept; validation errors show under fields. Redirect to another page: that page opens in place with the usual "Done" dialog. Exports download without leaving the page.
  - data-quiet small actions (from c3672b5) keep the short bottom message instead of the dialog.
  - Still a real page load on purpose: language switch and sign out (language changes the whole page direction and strings), links to the website, and pages outside the app (login, docs).
  - Please retest: board move, lead actions, filters/search on Leads, a settings save with an error and without, delete with confirm (cancel and OK), export, back button, offline (network off -> "Not saved" message, nothing lost).

- Search in place: 0a3ca2a (qa-fixes). Side menu search, mobile top search and the /search page form load in place; results open in place; back works. Sign out and language switch stay full loads. Tests 1600/1600.

- Record page redesign: d4d2d32 (qa-fixes). Tests 1600/1600, pint ok. Checked in the browser at 320, 768, 1440, 1920: no sideways overflow on lead focus, contact, company, deal.
  - Lead focus: left = About, Details, Where it came from, Why score. Middle (wide) = notices, customer message, composer tabs (Note, Email, WhatsApp, Follow-up, Record contact), Activity. Right = Next steps, chase, Tags, People, Files. Merge, Do not contact and Close are in one "More" menu in the header.
  - Header: actions on one line with one button style; progress steps on one line (scrolls sideways on a phone instead of wrapping).
  - One card style and 16px spacing for every section; selects and file inputs are styled like the other controls.
  - Columns follow the content width (container queries): 3 columns from about 1350px window, 2 columns on tablets, 1 column on phones (order: middle, right, left).
  - Contact, company and deal pages use the same grid and cards. Company has two columns (no planned-work column).
  - Not changed: inbox conversation keeps its two-pane message layout (it is a chat view, not a record page). WhatsApp tab links to the conversation on the full lead page; the email form is inside the Email tab.
  - Tests updated for the new layout: LeadWriteHereTest, one line each in LeadFocusTest and UiRealUseTest.
