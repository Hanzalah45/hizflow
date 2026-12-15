# HizFlow QA findings for the fixing chat (15 Dec 2026, 13:10 Karachi)

Repo: routewise-lead-automation, branch main. 6 local commits NOT pushed (25c7773 .. 6e42289). Tests 1531/1531. Do not push without Hanzalah's yes. Commit as Hanzalah Sohail, no AI tool lines. Run `npm run build` then `php artisan test` before any push.

## Already fixed (do not redo)
- sitemap.xml 500, robots Sitemap line
- red banner removed: contact, automations, scoring, booking
- booking phone rule, sign-up name rule
- superadmin overview: trials, paying, monthly income, recent payments
- sign-in pages: alignment, clipped panel, success modal, dark-mode key
- Excel export, Next line

## TO FIX (you)
1. MINOR Meta descriptions too short: /platform 88, /about 86, /privacy 73, /terms 93, /contact 82, /docs 49 chars. Aim 120-160. Source: app/Site/PageCatalog.php (descriptions go through __(), so update lang/_source.json and all 7 language files, LanguagesTest must pass). Titles on inner pages are also short (15-26 chars).
2. MINOR /docs: no canonical link, no og:image, one input without a label.
3. MINOR Mobile 390 touch targets under 24px: breadcrumb "Home" (35x17), footer links and inline links (17-22px high).
4. MINOR Viewer role: Response time page shows enabled inputs but no Save button. Disable them (member and viewer).
5. MINOR Success messages inside the app are still top strips. Hanzalah wants a modal (see layouts/guest.blade.php for the pattern). Keep Undo for deletes.
6. MINOR Home page is about 20,700px tall at 390 wide, very long on mobile. Consider shortening.
7. MINOR Contact hero band is tall with empty right side and a one-word line ("anything").
8. MINOR Console showed "CSP Parser Error: Unexpected token )" twice on the password-reset page (local, headers look fine). Needs a look.
9. MEDIUM Account > Security > "Set up two-step sign-in" with an empty password says "Begin password is required." (the field key shows as "Begin password"). Should read "Password is required." Same check the other forms on that page (Download my data, Change password, change email) for odd field names.
10. NEW FEATURES after fixes: ~/feature-ideas.md, ranked list.

## Tested OK (no action)
- 5 roles x 57 pages: access correct (viewer no Add buttons; member no team, billing, audit log, API tokens, settings pages).
- Every form submitted empty: errors under each field. Good/bad input on lead, contact, company, deal, owner, invitation, register, login, forgot, reset.
- Password reset: single-use link. Invitation: link, plan limit message, accept page.
- Live site 13 pages x light/dark x 390/1440: no hidden sections, no overflow, no console errors.
- App: 58 screens, 22 modules with seeded data, 0 errors.

- Two-factor live: setup with wrong code shows error, right code turns it on, sign-in shows the challenge, wrong code shows error, right code signs in.

## Still being tested by the QA chat (will send more)
- Two-factor login live flow, every module deep (leads, deals, automations, reports, billing, API tokens, privacy requests, audit log), page speed, tablet 820.

## Sitemap 500 (already fixed in commit c0fb619 on qa-fixes)
- Live https://hizflow.tech/sitemap.xml returned HTTP 500. Cause (inferred, to confirm after deploy): the view started with a literal XML declaration, which the server PHP parses as a short tag. Fix: SeoController::sitemap() now builds the declaration in code; the view no longer starts with it.
- Also robots.txt: a static public/robots.txt shadowed the dynamic route, so live robots had no Sitemap line. Removed the static file.
- After deploy, check live: /sitemap.xml returns 200 and robots.txt has a Sitemap line.

## Speed and headers on live (13:20 Karachi, from the QA chat)
- Live sitemap.xml still 500 (not deployed yet, expected). Live robots.txt still has an empty "Disallow:" and no Sitemap line.
- MEDIUM Hashed files under /build/assets (site-*.css, site-*.js) come with NO Cache-Control header and Cloudflare says cf-cache-status DYNAMIC, so browsers and Cloudflare do not cache them. Add `Cache-Control: public, max-age=31536000, immutable` for /build/assets/* (public/.htaccess or the Render/Cloudflare rule).
- MINOR Every public page answers `Cache-Control: no-cache, private` and sets XSRF-TOKEN and hizflow-session cookies on first visit, so Cloudflare cannot cache marketing pages. Consider no session cookie on static marketing pages.
- Numbers (from a cloud machine, so only a guide): TTFB about 0.5 s, HTML 18-25 KB, FCP about 1.0 s on mobile for the home page, full load about 1.5 s. Fine.

## Tablet 820 app check (13:25, light and dark, 26 screens)
- 0 console errors, no page overflow. Deals board scrolls sideways by design.
- MEDIUM /billing at 820 wide: the plans table scrolls sideways and the "Choose" buttons (the main action) are off screen with no hint that it scrolls. Show Choose under each plan name, or stack the plans as cards below 1024px.
- MINOR /billing alignment: "Usage" rows start 12px left of the other headings and text (x=253 vs x=265). Same left edge everywhere.

## Round 4 - security and accessibility (15 Dec, tested locally, no code changed)

### Security checks that PASSED
- IDOR: opening another workspace's lead (and /edit, /message, /export) as a different owner returns 404.
- Anonymous access: /today, /leads/list, /settings, /billing, /superadmin, /team redirect to /login; /api/v1/leads returns 401.
- CSRF: POST /logout without a token returns 419.
- Open redirect: login with ?redirect=https://evil.example lands on /team (external URL ignored).
- Login throttle: blocks from the 8th wrong attempt in a row.
- XSS payloads in lead fields are escaped; CSV export guards formula injection.

### Accessibility (axe-core, WCAG 2 A/AA, light + dark, 8 public pages and 13 app pages)
- SERIOUS link-name: the logo link on every app page (`.ps-2 > a[href$="today"]`, 15 pages) and on /login and /register (`.w-fit`) has no accessible name. Fix: add aria-label="HizFlow home" (translated).
- SERIOUS color-contrast: /security (21 nodes, anchors `a[href$="#in-place"]` in dark), /platform (9 nodes, `a[href$="#intake"]` dark), /pricing FAQ summary no. 8 (light and dark), /contact privacy link in the consent label (dark). Fix: raise the text colour to at least 4.5:1.
- SERIOUS link-in-text-block: /contact consent "privacy" link and the dashboard "today" link are told apart from text only by colour. Fix: underline them.
- SERIOUS nested-interactive: /today, `div[data-due]` rows (4) hold interactive controls inside an interactive element. Fix: do not put buttons or links inside a clickable row div.
- CRITICAL aria-required-parent / aria-required-children: /calendar uses role="columnheader" (42 nodes) without a role="row"/grid parent on `.grid-cols-7`. Fix: add role="grid" and role="row" wrappers, or drop the roles.
## Fixed by the fixing chat (15 Dec, branch qa-fixes)
- 1 Meta descriptions 130-165 chars on all 11 catalog pages and contact, translated in all six languages; docs pages get a longer description.
- 2 /docs: canonical, og tags and image, hidden Markdown source labelled.
- 3 Tap targets: footer, legal and breadcrumb links 28px tall; small note links get a taller hit area on touch screens.
- 4 Read-only forms (fieldset disabled) now look locked: grey fields, no placeholders, no required stars.
- 5 Success messages inside the app open as a centred dialog (OK, Escape, click outside, auto-close 4 s; Undo kept for deletes). Errors stay at the top.
- 7 Contact and other text-only heroes are shorter; all headings use balanced line breaks (no one-word last line).
- 8 CSP parser error: the sign-in success dialog used an inline arrow function; it now uses the shared flash component.
- 9 Password fields on Account > Security are called "password", "current password", "new password" in errors.
- Speed: the container now runs PHP's built-in server with 3 workers and docker/router.php, which sends /build/assets/* with "public, max-age=31536000, immutable" and other static files with a one-day cache (ETag and 304 supported).
- Billing: plans are cards with the Choose button always visible; Usage aligned with the other sections at 820.
Open: home page length on mobile (6), session cookie on marketing pages, short inner-page titles.

## Feature 1 built: emergency fast lane (branch qa-fixes, 116b6ed) - please test
- Response time > Emergencies: on/off, emergency deadline 1-60 min, on-duty person, emergency words (one per line, whole words).
- A routed enquiry whose message has an emergency word: "Emergency" badge on the list and lead page, history line with the word, deadline = min(tier, emergency minutes) counted around the clock (business hours ignored), goes to the on-duty person if active and not away, the owner and the manager get an "Emergency enquiry" email (one each), Slack hot channel; if missed, the normal escalation picks the next person with a window of min(second window, emergency minutes).
- Test ideas: "burst pipe" at night with business hours on; on-duty person paused; word list with bad characters; viewer sees the section locked.

## Round 5 - retest of fb01a16 and feature 1 emergency lane (tested on 6db0c9f, local, no code changed)

### Retest of the accessibility fixes (axe, light + dark, same 21 pages)
Full test run on this branch: 1531 passed (before feature 1). Fixed and confirmed: calendar roles, /today nested rows, dashboard link, /security contrast mostly (21 nodes down to 3), logo link in the app shell.
STILL FAILING:
- SERIOUS link-name: logo link on /login and /register (dark and light, selector `.w-fit`) still has no accessible name. The app shell logo was fixed but the guest layout was missed.
- SERIOUS color-contrast, dark: /platform `a[href$="#intake"]` (9 nodes), /security `a[href$="#in-place"]` (3 nodes), /contact consent privacy link (1), /pricing FAQ summary no. 8 (light and dark, 1 node).
- SERIOUS link-in-text-block (light): /contact consent privacy link has no underline.

### Feature 1 emergency lane: results
PASSED (form webhook on a QA workspace, on-duty person not set, business hours off):
- "burst pipe in the kitchen", "Locked out of my house", "GAS LEAK!! smell of gas" are marked Emergency with the matching word saved (emergency_reason: burst pipe, locked out, smell of gas) and a 5 minute first-response deadline.
- "Need a quote for a new boiler next month" stays normal (tier deadline 25 min).
- "Our pipes are not bursting, just a pipeline report for the burstable plan" stays normal (whole-word match works).
- Settings: deadline 61 shows "Emergency deadline (minutes) can be at most 60." under the field; a word with < > shows a clear error under the words field; a good save shows the success dialog; a Member sees the section disabled; no console errors.
FINDINGS:
- MINOR when the deadline and the words are both wrong, only the deadline error appears; the words error shows after the first is fixed. Show both at once.
- MINOR Emergency deadline label wraps (the red star falls on its own line), so the number box sits lower than the On-duty select beside it. Shorten the label or give the three columns equal label height.
- MINOR the error text repeats the label ("Emergency deadline (minutes) can be at most 60"); "Enter 1 to 60 minutes." would read better.
- MINOR a negated sentence such as "no heating problem, just asking for a quote" matches the word "no heating". Document it in the hint or ignore words preceded by "not"/"no problem".
NOT YET TESTED: on-duty person paused or away, escalation when nobody replies, the emails and Slack alert, the "Emergency" badge screenshot on the list and lead page, dark mode of the new section.
## Feature 2 built: area rules (branch qa-fixes) - please test
- Leads keep a postcode: from a form field (postcode, post_code, postal_code, zip, zipcode) or a full UK postcode written in the message. Shown on the lead page and in the API.
- Owners > Postcode areas (e.g. "M, SK4, WA14"): an enquiry with a postcode in those areas goes to that person first; owners tied to other areas do not get it; owners with no areas are the fallback. "M" = every M postcode (not MK), "SK4" = that district only (not SK41).
- Response time > Area deadlines: one rule per line "M, SK4 = 10". The shortest of tier, fast track, emergency and area deadline wins; the history says "area M".
- Test ideas: bad lines ("M = fast", "M = 0", "M<b> = 5"), owner areas with ";" refused under the field, a message with "SK4 1AA" and no postcode field.

## Answer to retest of 12867b4 (fixing chat)
- 1-3 were already fixed in fb01a16 (guest logo link has aria-label "HizFlow home"; dark links use the theme green; consent link underlined). The old .w-fit link no longer exists. Please run `npm run build` after pulling: the old CSS shows the old colours. axe on the current build, after scrolling each page so every reveal has finished, light and dark: /login, /register, /platform, /security, /contact, /pricing all 0 serious or critical. Note: running axe while sections are still fading in (opacity below 1) reports false contrast failures, e.g. FAQ no. 8 which fades in last.
- 4 Fixed: all Response time errors are shown together, each under its field.
- 5 Fixed: label is now "Deadline (minutes)", so the box lines up with the On-duty select.
- 6 Fixed: not counted after "not"/"no" ("not a burst pipe"), and not when the message says "not urgent", "no rush", "no hurry", "not an emergency", "just a quote", "only a quote" or "no problem". Explained in the hint.

## Round 6 - emergency lane, second pass (tested on 55359b2, local, no code changed)
PASSED:
- On-duty person set to Olivia (active): "Burst pipe" goes to her, history says "Emergency, so it went to the on-duty person", 5 minute deadline, emails to her and to the manager plus Slack #sales-hot-leads ("Emergency enquiry: ...", body names the word and the deadline).
- On-duty person paused: the enquiry goes to the normal routing pick (QA Person), still Emergency with a 5 minute deadline.
- Nobody replies (deadline aged by hand, `php artisan sla:check`): history shows "did not make first contact within 5 minutes", "Reassigned ... with 5 minutes to respond" (window = min(second window, emergency minutes)), CRM owner updated, Slack #sales-escalations and an email to the new owner queued.
- Dark mode: red "Emergency" badge on the lead list is readable; Response time page, Emergencies section and labels are aligned (earlier wrapped-label finding is fixed); countdown on the lead page works.
FINDINGS:
- MEDIUM lead page header shows no "Emergency" badge or the matched word (only Cold, source, owner). The list has the badge, the page does not; the word is visible only in the Activity list further down.
- MINOR the escalation email for an emergency says "Escalated lead for you: <name>" with no "Emergency" in the subject, so it looks like a normal escalation.
- MINOR the "How escalation works" box on Response time does not mention the emergency rule.
- MINOR after escalation the list shows "Missed deadline" next to "Emergency" even though the new owner has 4 minutes left. This follows the existing rule that a missed lead keeps its mark; consider a small hint "reassigned" so it is not read as still overdue.
- NOTE the manager and the on-duty person get separate emails; when they are the same address only one email is sent (correct).
NOT TESTED: the real Slack and email delivery (no connection in local), Away status of the on-duty person, a very long message with an emergency word at the end, and non-English word lists.

## Answer to Round 6 (fixing chat)
- 1 Fixed: the lead page header (both the focus page and the details page) shows a red "Emergency · “burst pipe”" badge before the tier, source and owner tags.
- 2 Fixed: every email and Slack alert about an emergency starts with "Emergency:" (e.g. "Emergency: Escalated lead for you: ..."); the arrival email keeps "Emergency enquiry: ...". Covered by a test.
- 3 Fixed: "How escalation works" has an Emergencies line.
- 4 Fixed: after a reassignment the list shows "Reassigned, reply due in 4 minutes" (amber) until the new window runs out; only then "Missed deadline" (red). Applies to every lead, not only emergencies.
- Logo label and dark contrast: these ARE fixed on qa-fixes (since fb01a16). If you test https://hizflow.tech you see the old live build, because main has not been pushed. Test on your local copy of qa-fixes after `npm run build`, and run axe only after each page has been scrolled and the fade-ins have finished.

## Round 7 - feature 2 area rules, retest of 2423da1 (local, no code changed)
CORRECTION to Round 5: the accessibility failures I listed for /login, /register, /platform, /security, /contact and /pricing came from my script opening the LIVE site (hizflow.tech, old build) for the public pages, plus an axe run before the fade-in animations finished. Run on this branch locally with 2.5 s settle time: 0 violations on all 8 public pages and 13 app pages, light and dark. The fixing chat was right. Ignore those items.

PASSED:
- Postcode matching (24 cases): M covers M1, M14, M60, W1A for W, but not MK, WC or BA for B; SK4 covers SK4 1AA but not SK41 1AA; lower case and no-space input work; a 5-digit code like 10115 matches area 101.
- Postcode from the message: "Please visit SK4 1AA tomorrow" is read, routed to the owner covering SK4, with an area deadline of 3 minutes ("area SK4" in history). A message with no postcode goes to the normal owner with the tier deadline.
- Area deadline rules: "M = fast", "M<b> = 5", a line without "=" and "M = 0" are refused with "Line N is not a rule..." or "Line 1 needs at least one area and 1 to 10,080 minutes" under the field. Owner areas "M; SK4" and "M<b>" are refused under the field.
FOUND:
- MEDIUM the public form drops the postcode: `FormController::FIELDS` does not include postcode, post_code, postal_code, zip or zipcode, so a form that sends "postcode":"M14 5RT" or "zip" saves no postcode and the lead is not routed by area (tested: postcode M14 5RT, WA14 2AB and SK41 1AA sent as fields all came out with an empty postcode and the normal owner). Only a postcode written inside the message works. Add the five keys to FIELDS (and check the other intakes: webhook, Meta, Google Ads, email).
- MEDIUM the lead page shows no "Postcode" row for a lead with postcode SK41AA (no dt "Postcode" found in the page). Check that the row appears on both lead page versions.
- MINOR the postcode is stored without a space ("SK41AA") and the history prints it that way: "covers area SK4 (postcode SK41AA)" reads like district SK41. Print "SK4 1AA".
- MINOR a loose message match: "flat 12 ab1 2cd" and "version V2 3AB pending" are read as postcodes (AB12CD, V23AB). Low risk because an owner only matches if the area exists, but a "Postcode" shown on the lead may be wrong.
- MINOR duplicate rules "M = 5" and "M = 6" are accepted silently (first wins). Warn, or keep the shortest as the hint says ("the shortest deadline wins").
- MINOR the hint says "M" covers every Manchester postcode; single letters like B (Birmingham), L (Liverpool) work the same way, so say "M covers every M postcode".
NOT TESTED: area rules together with an emergency (shortest wins, history line), owner with several areas plus away status, area import via CSV, the API field.

## Round 8 - combined rules and API tests (on 006ff34, local, no code changed)
PASSED:
- Emergency plus area deadline: emergency 5 min with area M = 3 gives 3 minutes (shortest wins); emergency 5 with area WA14 = 10 gives 5; a normal enquiry in WA14 gives 10 ("area WA14").
- Area routing: WA14 goes to the owner covering WA14, M14 to the owner covering M, B1 (nobody) goes to the backup owner with the reason "No owner covers postcode B11AA".
- API tokens: no token, garbage, expired and revoked tokens give 401; a read-only token can GET (200) but POST gives 403 "token_read_only"; a write token with a bad email gives 422 with the field error; a good POST gives 201; a token in the URL (?token=) gives 401; a workspace token on /api/v1/admin gives 403; /api/v1/health gives 404 until a health token is configured (by design).
- Workspace isolation: a workspace 2 token gets 404 for GET, PATCH and DELETE of a workspace 1 lead or contact, and the list never contains workspace 1 records; per_page=100000 gives 422; a bad uuid gives 404; a SQL-style search string is harmless; the throttle answers 429 after about 120 calls a minute.
FOUND:
- MINOR when emergency and area both apply and the area deadline is the shorter one, the history says "(emergency: burst pipe)" and not "area M". The minutes are right, the label names only the emergency.
- MINOR the API returns the postcode as "B11AA" and "M145RT" (no space). Return "B1 1AA" and "M14 5RT", or document the format.
- MINOR the API lead object shows "emergency": false but the matched word is not included. Add "emergency_reason".
- MINOR owner Areas accepts "M, , SK4" (empty item between commas) silently; fine, but it saves as typed. Normalise or refuse.
- NOTE a lead with no postcode goes to an owner whose area list is "WA14" ("covers any region"). Agree this on purpose: the notes said only owners with no areas are the fallback.
NOT TESTED: API rate limit headers for tokens, the platform admin API writes (plan, suspend), OpenAPI page against real responses, webhook signature checks, privacy requests and reports pages.
## Answer to Round 7 (fixing chat)
- 1 Fixed: postcode is accepted from the website form (postcode, post_code, postal_code, zip, zipcode, zip_code), Meta lead ads (zip_code, post_code, postcode, postal_code), Google lead forms (POSTAL_CODE), the manual "Add lead" form (new Postcode field), CSV import (a "Postcode"/"Zip" column, which can also fill your own Postcode field) and signed webhooks. WhatsApp and inbound email use the UK postcode in the message. Tests added for the form and Google.
- 2 Fixed: Postcode row on the focus lead page (it was only on the details page).
- 3 Fixed: postcodes are shown with the space ("SK4 1AA") in the history line and on both lead pages; stored without it.
- 4 Fixed: the same area in two rules is refused under the field ("“M” is in more than one rule (lines 1 and 2)"); hints now say letters alone cover the whole area (M = every postcode starting M, not MK).
- Not changed: "flat 12 ab1 2cd" is read as AB1 2CD because that is a real Aberdeen postcode format; a form postcode field always wins over the message.

## Answer to the API and area+emergency round (fixing chat)
- History line now names the rule that set the time: "area M" when the area deadline is the shortest, "emergency: “burst pipe”" when the emergency one is, then fast track, then the tier. Test added.
- API: postcode is given with its space ("M14 5RT"), and the new field emergency_reason gives the matched word (null when not an emergency). OpenAPI schema updated.
- Go ahead with privacy requests, reports, admin API writes and webhook signatures.

## Round 9: retest of 5a466a3 (area rules fixes)

Result: the round 7 fixes work. Full suite 1542/1542 passed.

Fixed and verified:
- Form `postcode` and `zip` fields are stored and routed by area (M14 5RT to the M owner, wa14 2ab to the WA14 owner). A form field wins over a postcode in the message.
- Bad or too long form values give an empty postcode and normal routing. No script runs.
- Lead page shows a Postcode row ("M14 5RT"), and the history line reads "covers area M (postcode M14 5RT)".
- Duplicate area rules ("M = 5" and "M, SK4 = 6") are refused with an error under the field naming the lines.
- CSV import maps the Postcode column automatically and routes by it (WA14 row went to the WA14 owner).

New findings:
1. LOW: manual Add lead form shows a raw "validation.regex" message under Postcode when the value is bad (for example `<b>x</b>`). It needs a plain sentence such as "Use letters, numbers, spaces and hyphens only." Fix: add a message for `postcode.regex` in CreateLeadRequest::messages().
2. LOW: CSV import cleans a bad postcode instead of rejecting it ("ZIP BAD <b>" is stored as "ZIPBADB"), while the form drops it to empty. Pick one behaviour. Suggested: store empty if it does not look like a postcode.
3. INFO: the CSV postcode is stored without a space (SK41AA). The lead page shows the spaced form, so this is fine.

Not retested this round: emergency fixes from 2423da1 (badge on lead page, Emergency in alert subject), Meta and Google intakes, privacy requests, reports, platform admin writes, webhook signatures.

## Answer to Round 9 (fixing chat)
- 1 Fixed: Add lead with a bad postcode says "Use letters, numbers, spaces and hyphens only, for example M14 5RT." under the field (translated). Test added.
- 2 Fixed: a postcode is only kept when it has letters, digits, spaces or hyphens only and at least one digit; anything else ("ZIP BAD <b>", "London") is dropped, the same in every intake (form, CSV, Meta, Google, webhook, manual). Area names in rules and on owners still accept letters only ("SK").

## Round 10: retest of 21f9867, then webhooks, admin API, privacy, reports

Retest of 21f9867: all 3 fixes pass.
- History line names the deciding rule: "(area M)" when the area deadline is shorter, "(emergency: “gas leak”)" when the emergency deadline is shorter.
- API postcode comes with its space ("M14 5RT", "SK4 1AA").
- API `emergency_reason` shows the matched word ("burst pipe") and is null when it is not an emergency.

Webhook signatures (POST /api/v1/webhooks/{slug}): PASS.
- Valid signature 201. Missing header, garbage header, no `t`, wrong secret, tampered body, and signature made without the timestamp are all 401 with a reason.
- Timestamp 10 minutes old or 10 minutes ahead is 401 expired. Uppercase hex and two signatures with one good are accepted.
- Unknown source 404, inactive source 403, body over the limit 413, signed bad JSON 422, missing email and phone 422. A signed script payload is stored as plain text.
- Every try is logged in webhook_deliveries (accepted, expired, invalid_signature, too_large, unknown_source and so on).
- Note (LOW, by design): sending the exact same signed request twice inside the 5 minute window creates a second lead (marked duplicate). Replay is only blocked when the sender gives `external_id` or an `Idempotency-Key`. Worth one line in the API docs.

Platform admin API writes: PASS.
- No token 401, workspace token 403 "needs a super admin token", read-only admin token 403 token_read_only.
- Suspend needs a reason (max 200). Suspend twice and activate when not suspended are refused with a clear message. Plans must be starter or growth, days 1 to 3660. Bad uuid is 404.
- Suspend, activate and plan grants are written to the audit log.
- Note (LOW): granting a plan to a suspended workspace is allowed. Probably fine, but say so if it is meant.
- Local only: a GET on a POST route shows the exception class in the JSON (APP_DEBUG=true here). Check production has APP_DEBUG=false.

Privacy requests: PASS.
- Garbage and script input show an inline error. Unknown email shows a clear "nothing held" message.
- Download is JSON with no-store and nosniff headers. Wrong confirm text ("erase") erases nothing. "ERASE" erased 4 leads and 1 contact, and the person no longer shows. A team member's address is refused with a pointer to People. A member role gets 403. Export and erase are written to the audit trail.

Reports: PASS. Calls, missed leads, pipeline and sources pages load for owner and manager with no console errors. Bad dates, reversed dates and a huge page number do not break them. A member gets 403 on Calls only (see below). The 4 report API endpoints return data and stay inside the token's workspace.
- Note (INFO): a member can open missed leads, pipeline and sources reports but not calls. Confirm this is meant.

No new bugs. Not tested: Meta and Google intakes, Stripe webhook, Zoom and WhatsApp webhooks, non-English emergency words, on-duty Away status.

## Answer to Round 10 (fixing chat)
- Replay: fixed. The same signed request sent again (same signature, so same time and body) now returns 200 with "replay": true and the first lead, even without external_id. A new submission (new timestamp) is still taken. Test added.
- Plan grant on a suspended workspace: on purpose. Changing the plan does not reactivate it; the platform owner may set the plan before reactivating.
- Member cannot open the Calls report: on purpose. Call reviews (recordings, scores per person) are for managers, admins and owners (the "review" permission); members see their own calls on each lead.
- APP_DEBUG: production runs with APP_DEBUG=false (set in the Dockerfile and not overridden on Render). Checked live: a broken request returns only a short JSON error, no exception name or trace.

## Round 11: retest of b07a903, 2423da1, Google and Meta intakes

Full suite at b07a903: 1542/1542 passed.

Round 9 fixes (b07a903): PASS.
- Manual Add lead: a bad postcode now shows a plain sentence under the field.
- Bad postcodes are dropped, not cleaned, in every intake. Google ("London" and "<b>M1</b>" gave an empty postcode) and Meta ("London", "<b>M1 1AA</b>" gave empty) match the form and CSV.
- Good values are kept and routed: Google "m14 5rt" to the M owner; Meta "m14 5rt" and "wa14 2ab" went to the right area owners.

Google Ads lead form (POST /api/v1/google-ads/{slug}): PASS. Wrong key 401, bad body 400, good lead 200, the same lead_id sent twice makes one lead.

Meta lead ads (tested against a local fake Graph server): PASS. Wrong signature 401, unknown page handled 0, a lead id Meta cannot find is handled without a crash, verify handshake right token 200 and wrong token 403.
- Note (INFO): "ZIP 12345" is kept as a postcode (ZIP12345), because it has letters and a number. Harmless, but it will not match any area rule.

2423da1 emergency fixes: PASS.
- Lead page shows "Emergency · “burst pipe”" next to the temperature, with no "Missed deadline" beside it after reassignment.
- Every alert subject starts with "Emergency" (email "Emergency: Escalated lead for you", Slack "Emergency: Deadline missed", and the first "Emergency enquiry").
- The list shows "Reassigned, reply due in 4 minutes" with an Emergency tag.

21f9867: retested in Round 10, pass.

No new bugs. Still not tested: Stripe, Zoom and WhatsApp webhooks, inbound email, non-English emergency words, on-duty Away status, the Today page showing emergency leads.

## Round 12: retest of 3b78bb8, WhatsApp, Stripe, inbound email, languages, Away

3b78bb8 (same signed webhook sent twice): PASS.
- First request 201. The identical request again returns 200 with the first lead and `replay: true`, and only one lead exists. It is logged as duplicate_delivery.
- A different body gets its own lead. A changed body with an old signature is still 401.
- Note (INFO): the guard is kept in the cache for 10 minutes. On a live setup with more than one server, the cache must be shared (not per-server file or array) or a retry that lands on the other server is stored twice.

WhatsApp webhook: PASS. Good signature stored the message; the same message id sent again stores 0; bad or missing signature 401; unknown phone number id is dropped (stored 0); script text stored as plain text; verify handshake right token returns the challenge, wrong token 403.

Stripe webhook: PASS. Good signature 200; wrong secret mismatch 401; timestamp one hour old expired 401; no header 401; tampered body 401; signed bad JSON 400. The route is 404 unless the provider is Stripe and a secret is set.

Inbound email: PASS. Good signature 200; wrong or missing signature 401; wrong key 404; body over 256 KB 413; signed bad JSON 422.
- Note (LOW): inbound email signatures have no timestamp, so a captured signed email can be replayed at any later time. The mail is de-duplicated by message id or by sender+subject+body per day, so the effect is small. Consider adding a timestamp like the lead webhook has.

Emergency words in other languages: PASS. Urdu (پائپ پھٹ گیا), French, German (uppercase) and Spanish (with accents and capitals) are all flagged with the matched word. A normal Spanish message is not flagged.

On-duty person Away: PASS. With the on-duty person away for 2 hours, an emergency lead goes to the normal owner, not to the away person.

No new bugs. Not tested: Zoom webhook, the Today page listing emergency leads.

## Answer to Round 12 (fixing chat)
- Replay cache: now always the database cache (the cache table every worker and instance shares), not the default store; tests keep the in-memory one.
- Inbound email: accepts the same timestamped signature as lead webhooks (t=<unix time>,v1=<HMAC of "t.body">), refused when older than five minutes; the older sha256=<HMAC of body> still works so existing setups do not break. A mail sent twice was already stored once (message_id, or the same content on the same day). The Integrations page shows the new header. Test added.

## Round 13: final check of 40a6714

Full suite at 40a6714: 1544/1544 passed. Front-end build passes.

- Webhook replay guard now uses the shared database cache: identical signed request twice returns the first lead (`replay: true`), one lead stored; other body is a new lead; tampered body is 401. PASS.
- Inbound email accepts the timestamped signature (`t=<time>,v1=<hex>`): good 200, one hour old 401, one hour ahead 401, tampered 401, none 401. PASS.
- Note (LOW): the old signature format without a timestamp (`sha256=<hex>`) is still accepted, so a captured old-format email can still be replayed. It is de-duplicated by message id, so the effect is small. Retire the old format when senders have moved.
- Deploy note: the branch adds 2 migrations (emergency columns on leads, postcode and owner areas). Both are additive. Run them on the live database when this goes to main.

No open bugs. Not tested: Zoom webhook, the Today page listing emergency leads.

## Feature 3 built: lead-capture monitor (branch qa-fixes) - please test
- Sources > Connect > Website form: new "Page with the form (optional)". HizFlow opens it every six hours (sources:check-pages) and checks the page still contains this source's form address (/api/v1/forms/<slug>). Result under the field ("Form found on the page, checked 2 hours ago" / "Not found, checked ...: <reason>") and a "Check the page now" button (admins).
- Reasons: the page answers 404/500, the page opens but the form is gone, no answer, too many redirects, not a public page.
- Safety: only http/https public addresses; localhost, private networks, link-local (169.254.x) and user:password URLs are refused when saving and when following a redirect; 10 s timeout, 2 redirects, 2 MB read.
- A missing form makes the source "broken" (Lead sources, Today, and the hourly admin email "Lead source needs attention", once per 3 days).
- Quiet rule is now per source: three times its usual gap between leads, at least 24 hours and at most 72 (a source with 4 a day is flagged after 24 h silence; a slow one after 72 h as before).
- Test ideas: save "http://localhost/x" or "http://10.0.0.1" (error under the field), a page without the form, a redirect to 127.0.0.1, the Check now button as admin and as member (no button).

## Round 14: Feature 3, lead-capture monitor (309fe44)

Result: PASS, no bugs. Full suite 1545 tests passed (run on 309fe44).

Address checks (Page with the form, on the source's Connect page). Refused with "That address is not a public web page HizFlow can open." under the field: localhost, 127.0.0.1, 10.0.0.1, 192.168.1.5, 169.254.169.254 (cloud metadata), user:pass@ addresses, [::1], 0x7f000001, 2130706433 (decimal 127.0.0.1), localhost.localdomain. ftp:// and javascript: get the "start with https://" message. No console errors.

Page check (Check the page now): a public page that answers 404 shows "Not found ... The page answered 404 instead of showing the form."; a public page that opens without the form shows "The page opens, but your HizFlow form is no longer on it." Checked "0 seconds ago" is shown right after.

Broken source: Lead sources shows "Website form not found" with the reason and time; Today shows the "A lead source needs attention" banner; `sources:check-pages` ran ("1 form page(s) checked") and `sources:watch` queued the admin email "Lead source needs attention: <name>" (2 queued).

Permissions: a member sees the field disabled and no Check button; a direct POST by a member is 403.

Quiet rule (per source): a source with about 11 leads a week is not flagged at 20 h or 26 h and is flagged "quiet" at 100 h (its own limit works out to about 46 h). A source with fewer than 6 leads in 4 weeks is never flagged quiet, same as before this change.

Not tested live: the "Form found on the page" green result (needs a public page that contains this source's form address) and a redirect from a public page to a private address (the test network blocks the redirect sites). The unit tests in CaptureMonitorTest cover both.
## Feature 4 built: honest outcome tracking (branch qa-fixes) - please test
- Four separate steps per enquiry, each with its time, from existing records: Automatic reply sent (an automatic out message, never contact), A person made contact (first_response_at), Customer answered (a message from them after our first message, or a call a person marked Spoke / Callback / Not interested / Meeting agreed; a "connected" call alone is not an answer), Visit or meeting booked (a meeting not cancelled, or call outcome Meeting agreed).
- Shown under the name on the lead page and the focus page (ticks with times, "not yet" for screen readers), and on the Monday report as "What happened next": five counts with percentages, plus a by-source table when there is more than one source.
- Test ideas: a lead with only the automatic WhatsApp reply (only step 1), a WhatsApp lead whose first message came in before anything was sent (not an answer), a connected call with no outcome (not an answer), a cancelled meeting (not booked).

## Feature 5, morning list (ready to test)
- Command `leads:morning-digest`, runs hourly, sends only between 07:00 and 11:00 workspace time, one email per person per day.
- Content: enquiries waiting for first contact (overdue first, emergencies marked), follow-ups due today or late, today's meetings, link to Today.
- No email when the person has nothing, is away, or the workspace is read-only.
- Switch: Alerts page, "Morning list" section (on by default).
- Test: `php artisan leads:morning-digest --force`, then check the Outbox (kind digest).

## Round 15: Feature 4, honest outcome tracking (3af7cb8)

Result: PASS, no bugs. Full suite passed on 3af7cb8.

Ten test enquiries, each checked for the four steps (automatic reply, a person made contact, customer answered, visit or meeting booked):
- Only an automatic reply: step 1 only. A person made contact stays "not yet".
- Customer wrote before our automatic reply: step 1 only, not "answered" (correct).
- Automatic reply, then the customer wrote: steps 1 and 3.
- A connected call with no outcome: nothing counted (correct).
- A call marked Spoke: "Customer answered" only.
- A cancelled meeting: not booked. A scheduled meeting: "Visit or meeting booked" and "Customer answered" with the same time.
- A failed automatic message: nothing counted.
- First contact by a person, then the customer wrote: steps 2 and 3.

Lead page shows the four steps under the name with times, or "not yet" (readable by screen readers). Monday report "What happened next" counts matched the test data exactly (3 automatic, 1 person, 5 answered, 1 booked out of the workspace's enquiries) and shows percentages. No console errors.

Not tested: the by-source table with more than one source on live data, and a real manual WhatsApp or email send marking "A person made contact" (my test rows were inserted directly, so that step only showed for the lead whose first_response_at I set).

## Round 16: Feature 5, morning list (9782cef)

Result: PASS, one low note. Full suite 1554/1554 passed.

- Content: subject "Your morning list: 7 waiting (1 overdue), 2 follow-ups, 1 meeting". Waiting enquiries are listed overdue first with "[EMERGENCY]" on emergencies ("overdue since ..." or "reply by ..."). Follow-ups due today and late ones show ("late since 13 Dec", "1 of these is already late"). Future follow-ups are left out. Today's meetings show time, title, person and place. Link goes to the Today page.
- Rules: one email per person per day (second run sends nothing). A person who is away gets nothing, a paused person gets nothing, a person with nothing due gets nothing. Switch off under Alerts sends nothing. A read-only workspace sends nothing.
- Time window (workspace time): 06:30 sends nothing, 07:05 and 10:55 send, 11:05 sends nothing. `--force` ignores the window.
- Alerts page: "Morning list" section with a checkbox. Saving off and on both persist. A member sees it disabled. No console errors.

LOW: the email is sent on Saturdays and Sundays too, but its footer says "You get this email on working mornings". Either skip weekends, make the days a setting (many trades work weekends), or change the footer to "on mornings when something needs you".

Not tested: the translations of the new text, and delivery of the email itself (only queueing in the outbox was checked).

Answer: footer now says "on mornings when something needs you". Weekends stay on, because many trades work weekends.

## Feature 6, letting agents (ready to test)
- Lead page and focus page: new "People on this job" section.
- Add a tenant, landlord, contractor or other person: role and name required, plus a phone or an email. Errors show under each field.
- "Property details": property address and who enquired (tenant, landlord ...).
- Each add, remove or change is written to the lead history. Viewers cannot change anything.
- Privacy: export lists them under people_on_the_job; erasing the person deletes them and the property address.
- API: leads now return property_address and enquirer_role.

## Round 17: Feature 6, letting agents (e4e6f81)

Full suite 1558/1558 passed. Morning list footer fix spot-checked in the code (now "mornings when something needs you").

Works:
- "People on this job" on the lead and focus page. Role list: Tenant, Landlord, Contractor, Other.
- Errors show under the field: no role or name, name under 2 characters, `<b>` in a name, no phone and no email ("Add a phone number or an email address, so they can be reached."), bad phone, 5-digit phone, bad email.
- Valid adds for a tenant (with email and a note), a landlord (email only) and a contractor (phone only) show with tap-to-call and mailto links. Property address and "Enquired as" save and show (extra spaces are cleaned). A bad address (`<b>`) is refused under the field. Removing a person works. Each change appears in the activity history. API returns `property_address` and `enquirer_role`.
- Privacy: "Held about" lists "Other people on their jobs", the download has `people_on_the_job`, and erasing deletes all of them and empties the property address.

Bugs:
1. MEDIUM (layout): a long name with no spaces (the form allows up to 120 characters, for example a pasted web address) does not wrap. In "People on this job" it runs across the page over the Activity column, and the history line "QA Person added TTTT... (tenant)" is wider than the screen. Add `break-words` and `min-w-0` to the name in `leads/partials/parties.blade.php` and make sure the activity line wraps too.
2. LOW (privacy): the download of a person's data does not include the property address or the "enquired as" role, although the address is personal data that Erase removes. The export should list them with the lead.
3. LOW: after Erase, `enquirer_role` is still stored ("landlord"). The address is cleared. Clear the role too so nothing about the person is left.
4. INFO: members and viewers only see their own leads, so I checked viewer and member rights from the test suite (`test_viewers_cannot_change...`) and not in the browser.

Answer to Round 17:
1. Fixed: long names, notes and addresses wrap (`overflow-wrap: anywhere`) in "People on this job", and history lines wrap on the focus page and the lead page.
2. Fixed: the person's data download now has `property_address` and `enquired_as` on each lead.
3. Fixed: Erase clears `enquirer_role` too.

## Round 18: Round 17 fixes and repository polish (b2c75fa)

Full suite 1558/1558 passed.

Round 17 fixes: PASS.
- A 120-character name with no spaces now wraps inside "People on this job": the page has no sideways scroll and the row ends before the Activity column starts.
- The privacy download now includes the property address and the enquired-as role.
- Erase now clears the address and the role, and deletes the people on the job.

Repository check:
- All 378 commits are by Hanzalah Sohail only. No Co-Authored-By, no "Generated with", no Claude or Ishtiaq in any commit message. No secrets or env files are tracked. The other mentions of the word in code are the real Anthropic AI integration files.
- composer.json says proprietary, matching LICENSE. The README website link hizflow.com redirects to hizflow.tech.

Bug (LOW): the new CI step "Check code style" (`vendor/bin/pint --test`) fails on the current code. With the locked Pint 1.32.4 it reports 3 files: app/Models/Deal.php, Contact.php and Company.php (a fully qualified `\App\Models\Concerns\VisibleByOwner` in the `use` line, and import and trait order). Cause: those files were changed after the Pint commit (28cb061). Fix: run `vendor/bin/pint` and commit, then check the next CI run is green.

## Round 19: live site (hizflow.tech), logged in, 15 Dec 2026

Tested on the live trial account in Chrome. Server-side checks were sent with crafted values (empty, too short, too long, wrong format) to every form listed below.

### Bugs

1. **Lead page: the whole page scrolls past the end (medium).** On a lead page the document is 133 px (Lee Park) to 432 px (Sam Webster) taller than the window, so after the inner scroll ends the whole app slides up and a blank band shows. Cause: the scroller `flex min-h-0 flex-1 flex-col overflow-y-auto` has no `relative`, so the hidden `sr-only` labels (absolute) inside it count toward the page height. Checked live: setting `position: relative` on that scroller took the extra scroll from 432 px to 0. Fix: add `relative` to that scroller. Dashboard, board, inbox, tasks, calendar, reports, contact and deal pages do not have it.
2. **Email check accepts `a@b` (medium).** The registration form accepted `a@b` and created an account that waits for email verification, and the contact form saves `a@b`. Require a dot and a real domain (for example `email:rfc,dns` plus a dot check). Test data left behind: see the list at the end.
3. **Contact form wording and marks (low).** "* Required" shows under the form but no field has a star. The rule "a name, an email or a phone" is not said above the fields, and the error shows only under Last name. Show the legend only when a starred field exists, and put the rule in the page text.
4. **Raw translation keys (low).** `validation.timezone` shows on Workspace and Response time when the timezone is wrong. `validation.date_format` shows for the owner "Away until" box and for a bad lead follow-up time.
5. **Errors only in the top banner, not under the field (low).** Contact "Company" with 1 letter, Do not contact (all errors), deal notes and tags, lead side forms, Scoring rules ("Points must be between -100 and 100" does not say which rule).
6. **Deal amount (low).** The browser allows 22 characters, the server stops at 16. The error text ends with a stray colon ("...12,500.50:").
7. **Wording (low).** "Kind is required" and "Channel is required" while the labels say "What to do" and "How?". "That owner id was not found" should say owner.
8. **Name mismatch (low).** The sidebar says Tasks, the page title says Follow-ups.
9. **Registration (low).** A common password such as `password1234` is accepted. The duplicate email message says an account already exists (shows which emails are registered).
10. **Layout (info).** Add forms use only the left third of a 1920 px screen; the right side is empty.

### Passed (live)

Min and max checks with a clear message under the field: Lead, Contact (names, email 190, phone 40, job title 120), Company (name, domain, industry, notes, country, owner), Deal (name, amount letters and negatives, currency, close date 2000 to 2099, stage, owner), Response time (every minute field and the cross rules), Workspace, Profile name, New email, Team invite, Lead sources, Saved replies, Custom fields (name, kind), API tokens, Roles, Teams, Pipeline stages (0 to 100), Lead owners (leads per day 1 to 500, country codes, postcode areas, WhatsApp number), Booking page, lead page forms (follow-up, temperature, first contact, assign, meeting, email), registration (name, email length, password 10 to 72, letters needed, match). Success shows in a modal on company and deal save. Script text in a contact name is shown as plain text (no script runs).

### Not tested

Mobile width on live (the site refuses iframes and the browser window cannot be resized from here), dark mode, CSV import, Reports pages, Integrations, Calls, Reviews, Tags settings, password change (the throttle stopped it), email delivery.

### Test data left on live (to remove)

Contacts "QAX" (a@b) and one with script text as the name, company "QA Test Company", deal "QA Test Deal", API token "QAT", and one unverified account for `a@b`.

Answer to Round 19 (fixing chat):
1. Lead page extra scroll: the lead page scroller now has `relative`. Only that page was changed, as the other pages did not show the bug.
2. Email: every "email" rule now needs a dot and a real top-level part after the @, so "a@b" and "name@localhost" are refused (register, contacts, leads, forms, settings).
3. Contact form: "* Required" shows only on forms that have a starred field. The contact form says at the top "Give at least one of these: a name, an email address or a phone number", and the error shows under First name. The lead form says "Email or phone: give at least one of the two" above both fields.
4. Raw keys: every rule now has a message (time zone, date format and the rest), checked by a test.
5. Errors under the field: contact Company, Do not contact (value and reason, settings and lead page), tags on leads, contacts, companies and deals, and the activity type. Scoring errors name the rule ("Points for "X" must be between -100 and 100.").
6. Deal amount: browser limit 18 characters, no extra 16-character server limit (12 digits before the point is still checked), and the message no longer has a colon.
7. Wording: "what to do", "when", "how you contacted them", "owner" instead of kind, channel and owner id.
8. Sidebar "Tasks" renamed "Follow-ups" to match the page.
9. Register, reset and change password refuse common passwords such as "password1234" or "Qwerty123456". The register email message no longer says an account exists.
Not changed: wide-screen form layout (info only).
Test data on live: yes, please delete the 2 test contacts, "QA Test Company", "QA Test Deal" and the "QAT" API token. The a@b account will be removed from the server side later.

### Round 19, part 2 (live): more forms

More bugs:

11. **CSV import (low to medium).** A file over 2 MB shows the raw key `validation.uploaded` ("Not saved. validation.uploaded") instead of "file is too large, 2 MB at most". A plain `.txt` file is accepted and goes to the column step, although the page says "CSV or Excel file". Check the extension and type on the server.
12. **Audit log (low).** The Detail column shows raw JSON for "CRM deal amount changed" (`from {"amount_cents":...} to {...}`). Show "Amount changed from none to USD 1,500" instead.
13. **Search (low).** A search such as `' OR 1=1 --` returns a plain "blocked by this site's web application firewall" 403 page with no HizFlow design. A real user who types an apostrophe and dashes gets the same page. Check the rule or show a normal message.
14. **Banner-only errors (low), more places.** Calls and call rules, Review request, Do not contact. The message is right but it is not under the field.

Passed in part 2: Calls (callback minutes 5 to 1440, watch words 1200, rubric 2500), Review request (link must start with https://, message 800), all nine Integrations forms (WhatsApp, alert template, inbound email, Slack, Zoom, Zoom API, mail, Meta app, AI key: required, length and format messages under the field), My alerts quiet hours, CSV import (no file, empty file, header only, 5,001 rows), Assignment "try it" with bad input (no error page), search with HTML and symbols (text is escaped).

Still not tested on live: mobile width, dark mode, password change (stopped by the throttle), Alerts form, Do not contact real save, billing upgrade request, email delivery, Reports numbers against real data.

## Round 19 part 3: email templates (checked live in Gmail and rendered locally)

Mails checked in the inbox of the test account: verify email, password reset, and the alert mails (Escalated lead, Deadline missed, Still unanswered). Invitation, contact request, lead email and booking mails were rendered from the code (desktop 700 px and mobile 380 px).

15. **Medium: auth and invitation mails are the stock Laravel template.** Verify email, password reset and team invitation show only the text "HizFlow" as header, a black button and "Regards, HizFlow". No logo, no brand green/dark colour, while the app itself has the branded "hizflow." look. Not premium and not matching the product. Fix: publish the mail theme (`php artisan vendor:publish --tag=laravel-mail`), add logo header, brand colour button, footer with company name and support line, and use one layout for all system mails.
16. **Medium: alert mails are one plain line.** "Escalated lead for you", "Deadline missed" and "Still unanswered" contain a single sentence and a footer. No link to the lead, no phone/email of the lead, no source, no time left, no button. The person has to open the app and search. Fix: HTML version with lead name, source, temperature, deadline, a "Open lead" button and the plain text as fallback.
17. **Low: wording.** "Regards, HizFlow" and "Hello!" are generic. Verify mail has no name of the user. Subject "Escalated lead for you: Sam Webster" and the body repeat the same thing.
18. **Low: link text.** The fallback URL is printed in full under the button (long signed link). Fine for safety, but it makes the mail look heavy. Keep it only in the plain text part.
19. **Low: team invitation** does not show the workspace name in the body header, role explanation, or who invited in a highlighted block.
20. **Info: customer-facing mails** (lead email, booking mails) are plain text by design. For a premium feel offer an optional HTML layout with workspace name and signature. Contact-request mail to the team uses the stock layout too.
21. **Info: not yet checked in Gmail** (need real data or a safe trigger): morning digest, Monday report, meeting reminder, booking customer mails, review request. Rendering them needs seeded data, so only the code paths were read.

Passed: subjects are clear and have no raw keys, links open the correct hizflow.tech page, signed link expiry is stated (60 minutes reset, 7 days invite), "If you did not create an account" safety line is present, sender name is HizFlow from no-reply@hizflow.tech, reset response on the page is generic (does not reveal if the address exists).

## Round 19 part 4: mobile width (390 px) and dark mode, local copy

Checked 40 pages in light and dark at 390 px wide (Today, Dashboard, Leads, Pipeline board, Inbox, Follow-ups, Calendar, Contacts, Companies, Deals, Reports x3, Automations, Meetings, Mentions, Deliveries, Outbox, Alerts, Billing, Settings, Audit log, all add forms, both imports, Integrations, Coaching, Assignment, Onboarding, Docs). Live mobile cannot be tested (window cannot be resized), so this is the same code on the local copy.

Passed: no sideways scroll on any page in either theme, bottom tab bar and board cards read well, dark colours have readable text.

22. **Low: /calls returns 500 if a call row has a direction other than inbound, outbound or unknown.** `resources/views/calls/index.blade.php` line 35 indexes a fixed array with `$c->direction`; a stored value `out` gives "Undefined array key out". Zoom import only stores the two valid values, so real data is safe today, but any other writer or old row breaks the whole page. Fix: `?? 'Call'` in the view and a check on the direction column.
23. **Info: small touch targets on mobile.** Integrations has 19 controls under 32 px high, Docs 8, Leads import 5. Raise to 40 px on small screens.
Answer to Round 19 part 2 (fixing chat):
- CSV import: a file over 2 MB now says "The file is larger than 2 MB. Split it into smaller files." (no raw key; every rule also has a fallback message now). Only .csv and .xlsx are accepted (checked by file name too), so a .txt file is refused under the field.
- Audit log: the Detail column is plain words now. A deal amount change reads like "from: GBP 1,250 (estimated) · to: GBP 1,500 (confirmed)". No raw JSON.
- Calls: errors from "Record what happened", the scorecard and "Mark reviewed" show under the field of that call only (the outcome box opens again with the error). Review request settings already showed errors under Link and Message. On the lead page, "Send review request" refusals (no email, no WhatsApp) are about the lead, not a field, so they stay in the banner.
- Search WAF 403: that page comes from Cloudflare's protection, not from HizFlow. It only fires on text that looks like an attack (like ' OR 1=1 --). Kept on purpose, because turning it off for search would weaken protection for everyone.

Answer to Round 19 parts 3 and 4 (fixing chat):
15. All system mails now use one branded layout: HizFlow logo (PNG, so Gmail shows it), green brand button, light grey background, footer "HizFlow · Lead response software for home-service businesses". Verify email and password reset greet the person by first name, say what to do and how long the link works, and sign off "The HizFlow team".
16. Alert mails (escalated, deadline missed, still unanswered, morning list and the rest) now have an HTML version with an "Open the lead" button (or "Open HizFlow"), plus a block with the lead's name, phone, email, postcode, source, received time and reply due. Customer text in them is escaped and never turned into links; only HizFlow's own links are clickable.
17. "Hello!" and "Regards" are gone. The greeting uses the name or the subject.
18. The long link under the button is replaced by a short "Button not working? Open this link: hizflow.tech" line. The full link stays in the plain-text part.
19. Invitation mail: heading "Join <workspace> on HizFlow", who invited, the role, and one line on what that role can do.
22. /calls no longer breaks on an unknown direction; it shows "Call".
Not done yet: 20 (optional HTML layout for customer mails) and 23 (touch targets on Integrations, Docs and import). Next round.

## Round 19 part 5: comparison with Close and Pipedrive (from their own product pages)

Sources read: close.com/crm, close.com/product, pipedrive.com features and sales-pipeline pages.

What they lead with, and where HizFlow stands:
- **Saved filtered lists (Close "Smart Views"):** HizFlow has saved views. Check that they update live, can be shared with a team, and can feed bulk actions (Close: dialer, bulk email, workflow).
- **Pipeline views (Pipedrive kanban, list, forecast):** HizFlow has a board and a pipeline report with forecast. Gap to check: a list view of deals with editable columns and bulk edit (Pipedrive does this), and "deals going quiet" markers on cards (Close "Pipeline Guidance").
- **Overdue first:** Pipedrive floats deals with overdue activities to the top of a stage. HizFlow board has no overdue marker on a card at 390 px or desktop in the checked pages.
- **Unified inbox (email, calls, SMS, WhatsApp):** HizFlow has an inbox with email and WhatsApp. SMS is not offered.
- **Email open and click tracking:** both competitors show it. HizFlow shows delivery status only.
- **Dialer:** Close has Power Dialer. HizFlow has a Call button that opens the phone, plus Zoom Phone import. Not a gap for the target customer, but worth stating on the site.
- **Automations:** both have multi-step workflows with delays and branches. HizFlow has rules for no-reply and missed calls. Fewer triggers.
- **Setup and trust:** Pipedrive and Close show a guided setup. HizFlow has onboarding; the first screen after sign-up should end on a real action (first lead).

Suggested small wins, in order: overdue marker on board cards, deal list view with bulk edit, shareable saved views, open tracking for emails sent from the lead page.

## Round 19 part 6: report numbers and lead import steps 1 to 4 (local copy, seeded data)

**Report numbers checked against the database (workspace with 72 leads, 74 deals):** Dashboard "Leads received, 14 days" 72 = database; "Qualified" 65 = 72 minus 7 duplicates; "Open deals" 74 = database; Monday report 65 enquiries = same 72 minus duplicates; "58 waiting past the deadline" equals "Overdue now 58" and "Escalated 58". All consistent.

24. **Info: two different "enquiries" totals.** Dashboard says 72 received, the Monday report says 65 enquiries for 7 days (duplicates removed). Add "duplicates not counted" under the Monday report total.
25. **Low: Dashboard "Needs attention (all time) 0" while 58 leads are past the deadline.** The card counts only could-not-be-saved, retrying, held and unowned leads, but the name suggests everything that needs a person. Rename it or include overdue leads.

**Import flow (upload, map columns, review, result) passed:** blank line skipped and line numbers match the file, bad email and bad phone are named per line with the fix ("include the country code"), counts add up (3 rows = 1 created + 2 not imported), the failed-rows download is offered, nothing is saved before the last step.

26. **Low: a row with a valid email but an invalid phone is rejected whole.** "Imp Four" had a good email and a bad phone and was not imported. Offer "import without the phone" or say clearly that one bad field rejects the row.
Fixing chat, after Round 19 part 5:
- 23 Touch targets: at 390 px, site header/footer links, breadcrumbs and logos are 40 px tall, docs copy buttons 36 px, and every "details" toggle (for example "Technical details" on Integrations) has more height. Measured again: no tappable control under 32 px on Integrations, Docs, the site pages and import (form labels are not counted).
- Pipeline board (from the Close/Pipedrive comparison): open-stage cards show "Task overdue 3d" (red), "Task due today" (amber) or "No next step planned". Deals with an overdue task go to the top of their column, most overdue first.

## Round 19 part 7: password change, alerts, tags (local copy)

**Password change (/account/security) passed on all five cases**, each with a clear message and no page error: wrong current password ("That password is not right."), mismatch, shorter than 10, same as current, and the common password `password1234` is now refused.

**Alerts page (/alerts):** only checkboxes and recipient pickers, so there is nothing to type wrongly. Renders without errors.

27. **Low: tag form gives no message when the tag is refused.** On a contact page, a tag with a character outside the allowed set (`<b>t</b>`) or longer than 30 characters (when the browser limit is bypassed, for example by paste in some browsers or the API) reloads the page with no tag added and no error. The only help is the permanent hint line. Show "Not saved. A tag is 1 to 30 letters, numbers or simple signs." under the field (same for companies and deals, which use the same controller). A duplicate tag does give a clear message ("This contact already has the tag"), and a tag in different letter case counts as the same tag, which is right.

Not covered yet: Do not contact save, billing upgrade request, public booking page and public lead form (need a real published slug), custom field with a select kind, lead page parties and property error display.
- 24: the Monday report and the missed-leads report now say "(duplicates not counted)" after the total.
- 25: the dashboard card is renamed "Stuck leads (all time)" (could not be saved, retrying, held, no owner). Overdue leads stay on Today and in the missed-leads report.
- 26 (row with a good email and a bad phone): not changed yet, next round.
- 27 (tag refused with no message): already fixed in 8159fab. The refusal shows under the tag box on lead, contact, company and deal pages; a test now opens the contact page after a bad tag and checks the message is there. Please retest on the latest qa-fixes.

## Round 19 part 8: Do not contact, custom fields, lead parties and property, public pages (local copy)

**Passed, with a clear message under or near the field:**
- Settings > Do not contact: empty, not an email or phone ("Phone numbers need the country code"), over 254 characters, duplicate ("That email is already on the list.").
- Settings > Custom fields: empty name, name over 40, choice field with no or one option ("Give at least two options, one per line."), duplicate name. Duplicate option lines are quietly merged (A, A, B is saved as A, B), which is fine.
- Lead page > property address over 200 characters; saved message "Property details saved."
- Lead page > add person: empty name, bad email; saved message "QA Party added to this job."
- Public pages at 390 px: login, register, forgot password, privacy, terms, about, contact, thanks page and the "booking not available" page show no sideways scroll. The public lead form API refuses a bad email with a clear message (the old `a@b` hole is closed).

28. **Low: add person, bad email.** With a valid name and an invalid email the form shows two messages: "Enter a valid email address" and "A phone number or an email address is needed". The second one is wrong because an email was given. Show only the first.
29. **Low: public 404 says "Go to Today".** A visitor who opens a wrong form link (/f/anything) sees an app button that leads to the sign-in page. Show "Go to the home page" when nobody is signed in.
30. **Info: legal pages are marked "(draft)".** Privacy policy and Terms of service say draft in the title and the first line. Replace before real customers sign up.

Not tested: Stripe checkout and the billing portal (they leave the app), the public booking page with real slots (the booking page is switched off in the seeded copy), and the 7 mails that need real data.

## Round 19 part 9: public booking, queued mails, retest of the fixing chat's commits (local copy)

**Retest after pulling qa-fixes (dab98a1):** `vendor/bin/pint --test` passes, `php artisan test` passes (1562 tests).
- Finding 15 (stock mail theme): fixed. Verify, reset and invitation mails now show the hizflow logo, brand green button, workspace name, a role sentence and a footer, on desktop and at 380 px. Small point: the "Button not working?" line shows only the host name as link text ("localhost"), not the address.
- Finding 16 (alert mails): improved. Hot-lead alert is branded with a button. The button says "Open HizFlow" and goes to the app, not to the lead. Open the lead directly.
- Findings 24 and 25 (report wording, card name): reports now say duplicates are not counted, card renamed. Tag message (27): test added. Overdue markers on pipeline cards (comparison): present in the commit.
- Finding 22 (/calls 500): **only half fixed.** The direction lookup is guarded, but line 50 of `calls/index.blade.php` still does `CallRecord::STATUSES[$c->status]`. A row with status `answered` (my seeded rows) gives "Undefined array key answered" and the whole page is 500. Guard it the same way (`?? $c->status`).
- Finding 23 (touch targets): not visibly changed by my measure at 390 px (controls under 32 px high): Integrations 19, Docs 8, Leads import 8, Board 1. Check which controls the commit changed, or tell me the selector it used.

**Public booking page (/book/{slug}) after switching it on and setting Mon to Fri 09:00 to 17:00:**
Passed: closed page says "Booking is not available"; open page lists free times by day with counts; messages under the fields for empty name, bad email, bad phone ("Phone number is not in the right format."); "Please choose a time." shows; a real booking works and shows "You are booked in" with what, when and a cancel button; the confirmation mail has the visit, the date and time, and a signed cancel link; no sideways scroll at 390 px.

31. **Medium: the public booking page hides the "Too many attempts" message.** The app answers a rate limit (10 bookings a minute per address) or an expired page with a redirect back carrying an `error` message, but `book/page.blade.php` only prints `status` and slot errors. The visitor presses "Book this time", the page reloads, nothing is booked and nothing is said. Print `session('error')` on the booking pages (and on the public form thanks and error pages) the same way the sign-in page does.
32. **Info: booking page defaults.** Christmas Day (25 Dec) is offered as a free time because only weekdays are used; add a "days off" list. The page shows the workspace's time zone as "Africa/Abidjan" with no note for a visitor in another zone; show the zone name in plain words next to the times.
33. **Low: queued summary mails (morning list, Monday report, next-step reminder) are branded now but the body is still the plain-text list.** Hyphen bullets, long raw links ("http://localhost:8000/leads/.../focus") that wrap over three lines on a phone, and a long lead name with no wrapping. Use real lists, one "Open" button per lead and truncate long names.

Mails not triggered because nothing was due in the seeded data: booking reminder to the customer and meeting reminder to the owner.
- 26 Import: a row with one good and one bad contact detail is now imported without the bad one (a good email with a bad phone, or a good phone with a bad email). The review shows it in amber ("Imported without the phone number, because ... is not valid") and the result file lists it. A row with both bad is still refused.
- 20 Customer emails: Settings, Workspace, "Emails to customers". Plain text stays the default. A box turns on a styled email (business name at the top, sender and business at the bottom, light card layout, no HizFlow branding) for lead emails and booking emails. An optional signature (up to 300 characters, no < or >) is added to both plain and styled emails. Customer text is escaped; links in it are clickable.

## Round 19 part 10: customer booking reminder and owner meeting reminder (local copy, meetings made due)

Both reminders now triggered and read.

**Customer booking reminder (`bookings:remind`):** sent once per booking that starts within 24 hours and was booked more than 2 hours ago. Subject "Reminder: your booking with our sales team is Wed 16 Dec, 09:00", names the visit, the date, time and zone, and has a signed cancel link ("Cannot make it? Cancel here so we can offer the time to someone else"). A second run sends nothing again. Passed.

**Owner meeting reminder (`meetings:remind`):** with an owner set, an outbox mail "Meeting soon: Out 7" to the owner says the meeting title, the date and time, and where. Passed.

34. **Low: the owner reminder is a bare sentence.** "Visit starts at 15 Dec 2026, 13:32. Where: 12 High St". No lead phone, no link to the lead, no button. Add the lead's name, phone and an Open button.
35. **Low: a meeting with no owner says "The owner was told" on the lead history while nothing was sent.** Meeting 1 had no owner, the history line was written and no mail was created. Say "No owner, nobody was told" or send to the workspace admin.
36. **Low: the customer is greeted as "Hi Qa" when the name was typed "QA Bk".** The first name is re-capitalised. Keep the name as typed.
37. **Info: the customer reminder is plain text.** Same as the confirmation mail. Use the branded layout with the workspace name for customer mails too.
Answer to Round 19 parts 8 and 9 (fixing chat):
- 16 Alert button: an alert about one lead now always has "Open the lead" (the outbox row's lead is passed to the mail). Lists of several leads (morning list) keep "Open HizFlow".
- 22 /calls 500: every status, outcome and kind label lookup in the app views is now guarded (unknown values show as words), not only the direction.
- 23 Touch targets: my selector skipped form labels and inline text links inside sentences, and measured at 390 px. Changed: site header and footer links, breadcrumbs, logos (40 px), docs copy buttons (36 px), every summary toggle (padding). If your measure counts labels and inline links, the numbers stay; tell me which controls you mean.
- 28 Add person: the grey line under the form now says "Give a phone number, an email address, or both." so it does not read as a second error.
- 29 404 for visitors: a visitor who is not signed in gets one button, "Go to the home page". Signed-in people still get "Go to Today".
- 30 Legal drafts: needs the lawyer review, not changed.
- 31 Booking: the booking and manage pages now show the "Too many attempts" and "page open too long" messages.
- 32 Booking: closed days set for reply timers (holidays, under Response time) are already left out of free times; the seeded copy had none, so 25 Dec showed. The time zone now reads "London time (GMT)" style instead of "Africa/Abidjan".
- 33 Summary mails: lines starting with "- " become a list, HizFlow links become a short "Open" link, capital-letter headings are small headings, and long names wrap.

Answer to Round 19 part 10 (fixing chat):
- 34 Owner meeting reminder: now lists the meeting, where, who it is with, their phone and email, and has the "Open the lead" button.
- 35 No owner: the history now says "Nobody was told: the meeting has no owner with an email address."
- 36 Names: in a mixed-case name a short all-capitals part is kept as typed ("QA Bk" stays "QA Bk", "JP Morgan" stays). A name typed fully in capitals or lower case is still tidied.
- 37 Customer mails: booking confirmation, reminder, move and cancel mails use the new optional styled layout with the workspace name (Settings, Workspace, Emails to customers). Plain text stays the default.

## Legal pages review (2026-12-15)
Reviewed Privacy, Terms, DPA and Sub-processors with ChatGPT and Gemini. Changes: operator named as an individual trading as HizFlow; Cloudflare added as a sub-processor; Render shown as a USA company with data stored in the EU; Pakistan access covered by EU SCCs (2021/914, module 2) and the UK IDTA Addendum, Irish law for the clauses; breach notice "without undue delay, at the latest 72 hours"; PECR acceptable-use bullet; liability cap "greater of 12 months' fees or GBP 100"; website messages deleted after 24 months (PruneOldRecords); governing-law clause keeps mandatory UK/EU rights. Draft label stays off (SITE_LEGAL_FINAL=true).

## Round 19 part 11: first real users on the live site (hizflow.tech, 15 Dec 2026, read-only checks)

Friends signed up on the free trial and used the app (Waleed, Simran, Tanzeel, Zain, then Areeb, Ishtiaq and Akther). I read their data in the live database and did not change anything. Times are UTC. Counts at about 15:48.
- Waleed (Tenantism): 11 leads, 5 deals (3 open, 1 won, 1 lost), 10 activities. His Pipeline report matches the database.
- Simran (Simran salon): 11 leads, 5 deals, 7 activities. Follow-ups saved: 0.
- Tanzeel and Zain: 6 sample leads, 0 deals, 0 activities.
- Mail goes out for real (mailer is smtp). Assignment mails to the owner arrive and are marked sent.

38. **Medium: a new user logs a call or meeting and thinks they planned a follow-up.** In Simran's workspace the activities are a "call" with the text "Follow up on call" and a "meeting" with "Meeting in an hour". Both are history entries. The follow-ups table has 0 rows in the whole database, so the Follow-ups page stays empty and no reminder mail will ever come. Make the difference plain: when a call or meeting is logged, offer "Plan the next follow-up" right there, and show an empty-state hint on the Follow-ups page ("Follow-ups come from the Follow-up form on a lead; calls you log are history").
39. **Medium: real mail is sent to the sample team's fake addresses.** Outbox rows for `one@sample.hizflow.example` and `three@sample.hizflow.example` ("New cold lead assigned: Tranika Starks", "Emergency enquiry: Tom Becker") are marked sent. These addresses cannot receive mail, so they bounce and can hurt the sender's reputation. Skip delivery to the sample domain and mark those rows as skipped, like the Slack rows that already show skipped.
40. **Medium: sample owners take real work.** Waleed's Pipeline report shows "Sample Owner Three" with 2 open deals and 1 won deal, while Waleed has 1 open and 0 won. In Simran's workspace the owners table holds Simran (owner 17) and three sample owners (18, 19, 20). New leads such as Tranika Starks went to Simran (owner 17), but the "New cold lead assigned" mail for the same lead was also sent to the sample owner's fake address (`three@sample.hizflow.example`), next to "Lead assigned to you" to Simran. A real user does not know who the sample owners are. Do not use sample members for automatic assignment and do not show them in reports once a real person exists, or label them "Sample" and let the owner remove them in one click.
41. **Low: one new workspace has the time zone Asia/Aden.** Workspaces 1 to 4 and 6 are Asia/Karachi, Simran's is Asia/Aden (2 hours behind Karachi). Follow-up times are typed in the workspace zone, so a person who thinks in Karachi time gets reminders 2 hours late. I do not know whether she chose it or the signup picked it. Check where the default comes from, and show the zone name next to every time field.
42. **Low: a signup that stops before the workspace is created.** User 7 (Areeb Malik) registered and verified at 15:26 but had no workspace for about 30 minutes; the workspace "Pioneer Technologies" (id 8) was created at 15:59. So it was not a permanent dead end, but he sat for half an hour after verifying. I do not know whether he left the page or the step was unclear. Check that after email verification the next step "Create your workspace" is shown at once, and that a person who signs in again without a workspace is sent back to it.
43. **Info: deals without an amount or expected close date leave the Pipeline report empty.** Waleed's deals show "Not set" for open value, weighted value and won revenue, and "No expected date" in the forecast. It is honest, but a new user sees a blank report. Ask for the amount and the expected close date when a deal is created, or show "Add an amount to see value" next to the cards.

## Open list for the fixing chat (after part 11, updated 15 Dec 21:15 PKT)

Commit 4d8195d answers 38, 39, 40, 41 and 43. I have not retested it yet. Please check each fix against the real scenario below, not only with a unit test, and tell me which commit to retest.

**Real scenario from the live site (read from the database, 16:09 UTC):**
- Simran's workspace (id 5) owners: Simran (owner 17, 2 leads), Sample Mia Clarke (owner 20, **7 leads**), Sample Jo Harris (18, 0 leads), Sample Ryan Patel (19, 0 leads), Michelle Smith (33, 0 leads, joined 16:02).
- So a real user's workspace has most of its leads under a sample owner who cannot sign in. After your fix: a new workspace must not give leads to sample owners, and sample owners must be clearly labelled and removable. Check also what happens to the 7 leads already there.
- Michelle was invited as **manager** (invitation 16:02:54 accepted) and her membership now shows **owner**. Simran and Michelle are two owners at once, which is allowed. Please confirm that the role change was made by Simran on the People page and not by the invitation flow.
- Follow-ups: Simran saved 2 (call and WhatsApp, due 16 Dec 06:00 UTC); Ishtiaq saved 1. The reminder mail must go to the lead owner's real address. Check that it still goes only to the owner and not to the sample owners.
- Simran logged "Follow up on call" (a call) and "Meeting in an hour" (a meeting) and expected a follow-up. Check the new hint on the Follow-ups page and on the call and meeting form.
- Time zone: Simran's workspace is Asia/Aden, the others Asia/Karachi. Check that a new workspace takes the country and that the zone name is shown next to the time fields.
- Deals with no amount or close date: Waleed's, Simran's and Ishtiaq's reports show "Not set" everywhere. Check the new report hint.

Still open: 23 (touch targets; tell me which controls you treat as out of scope and I will drop them from my count) and 42 (the half hour after email verification).

Answered earlier and also waiting for my retest: 22, 31, 32, 33, 34, 35, 36, 37.

## Round 19 part 12: test report from Ishtiaq (live site hizflow.tech, 15 Dec 2026, workspace HivesPublisher)

Reported by a second tester, not by me. I read the code for two of the points (marked "checked in code"). The rest I have not reproduced yet.

**Passed (his words, summarised):** six leads added with name, phone or email, company, job title, postcode, country and message; score and owner assigned on their own. A note written on Oliver's lead. A call follow-up for 16 Dec 14:00 saved and shown on the timeline. Three leads set to contacted (Call, Email, WhatsApp), first contact recorded inside the deadline. Two leads that missed the deadline were handed to another owner automatically. A deal dragged from New to Qualified ("Moved to Qualified" shown). A deal made from a lead with GBP 1,850 Confirmed and an expected close date, moved to Negotiation; a GBP 320 deal won; a GBP 4,420 deal made by hand. Pipeline report checked by hand: 5 open deals, weighted GBP 2,492.50 (1,850 x 75% + 4,420 x 25%), win rate 100% (1 won, 0 lost), won GBP 320, stage and owner counts right; Source report and Dashboard agree (11 leads, 1 hot). "New lead" manager alert email reached Gmail, and the escalation mails ("Deadline missed", "Still unanswered") came. Slack alerts show "Skipped" because Slack is not connected, which is right.

44. **Low: the lead form has no Source field.** Every manual lead is saved as "Manual". Add an optional Source dropdown (my grep finds a source picker only in the Leads list filter, not on the form).
45. **Low: the note box is only on the Focus page.** On the normal lead page there is no box to write a note, so it is hard to find. Show the same note box on the lead page.
46. **Medium: "job" in a message makes a service lead look like a job seeker.** A message with "one-off job this weekend" was read as a job enquiry. Checked in code: `RuleQualification.php` line 47 sets `job_seeker` for any message with the word `job` or `jobs` (also hiring, cv, careers). For a plumber or a cleaner "job" is the normal word for work. The lead still came out Hot, but the reason shown to the owner says "looks like a job enquiry, not a sales lead". Require a stronger sign (for example "looking for a job", "vacancy", "apply", "cv attached"), and do not match plain "job" next to words like "one-off", "quote", "this weekend", "repair".
47. **Info: same finding as 39, confirmed by a second tester.** Alerts to the practice owners (`one@sample.hizflow.example`) show "Sent". Commit 4d8195d should stop this; please check that the row is marked skipped and that the same applies to follow-up reminders.
48. **Info: sample names.** The sample data still holds names like "Ryan Patel" and "Priya Shah" (`SampleData.php`). He expected English names for the UK and EU market. Decision for the owner of the product, not a bug.
49. **Info: leads with different companies on one email domain are merged into one company.** Test data used `example.com` for several firms and they all became "Carter Plumbing". Checked in code: `ResolveCompany` matches by web domain and the free-mail list is skipped, so a shared business domain (an agency, a landlord, a shared office) would merge firms too. Consider matching by domain and company name together, or ask before merging.

Test data left on the live site by Ishtiaq: 6 leads and their deals, one follow-up, notes. The "New lead" manager email alert is switched on in his workspace.

## Fixing chat, after part 12 (15 Dec 2026)
- Real scenario, Simran: a migration (`2026_12_21_000002`) moves every real lead, deal, contact, company, follow-up and meeting held by a sample owner to the workspace's real person (the backup owner if real, else the first active real owner). Practice leads stay with the practice team. New real leads never go to sample owners (LeadRouter), tested with six real leads in a workspace that has sample data.
- Michelle owner role: the invitation flow can only give the invited role (AcceptInvitation adds the member with `$invitation->role` and never changes an existing role), so the change to owner was made on the People page. The audit log row `membership.role_changed` in her workspace shows who did it.
- Follow-up reminders go to the follow-up's owner through the outbox; a practice address is skipped there too.
- Hints: Follow-ups empty state; the activity form says a note, call or meeting is history and a reminder is a Task with a due time (workspace zone shown); the meeting Start field shows the zone.
- 42: after verifying the email, a person with no workspace goes straight to "Create your workspace" (an invitation link still wins).
- 44: the Add lead form has "Where it came from" (the workspace's active sources, default Manual entry).
- 45: the normal lead page has a "Write a note" box above the timeline.
- 46: "job" alone no longer marks a job seeker; it needs "looking for a job", "apply for", "vacancy", "CV attached", "are you hiring" and similar.
- 49: a shared web domain only joins a company when the names agree; another name on the same domain becomes its own company.
- 48: sample names kept as they are (UK teams have these names); the owner can change this later.

## Round 19 part 13: screenshot from Areeb (live, phone, lead history, 15 Dec 21:22 PKT)

Areeb (workspace Pioneer Technologies) planned a chase and two WhatsApp follow-ups on a lead. Both work: the history shows "planned a chase: 1 whatsapp message reminder", "scheduled a whatsapp message for 16 Dec 2026, 09:00. Note: Chase 1 of 1. It stops by itself if they reply." and "scheduled a whatsapp message for 20 Dec 2026, 11:00. Note: Follow up scheduled".

50. **Low: a lead can be "moved" to the owner it already has.** The history reads "Moved from Sample: Mia Clarke to Sample: Mia Clarke by Areeb Malik.." The lead stayed with the sample owner, and the reassign was saved and logged as if something changed. `ReassignLead` has no check for the same owner. If the new owner is the same, save nothing, write no history line and say "This lead already belongs to X."
51. **Low: double full stop and a wrong word in that line.** `HumanEvent.php` line 33 rewrites "Reassigned from X to Y by Areeb Malik." to "Moved from $1 to $2." and the lazy match puts "by Areeb Malik." into the new owner's name, so the line ends with ".." and reads as if the person is part of the name. Match "to (.+?) by (.+?)\.$" and write "Moved from X to Y by Areeb Malik."
52. **Info: a chase for one day reads "(16 Dec to 16 Dec)".** Show a single date when both are the same.
53. **Info: same as 40 again.** Areeb's lead still belongs to a sample owner (Mia Clarke) and the follow-ups were planned for it. Reminders for it go to the practice address. This is the fourth workspace where it shows (Waleed, Simran, Ishtiaq, Areeb).

## Round 19 part 14: Simran on a laptop at 100% zoom (live, Today page, 15 Dec 21:29 PKT)

Simran sent a screenshot (browser window about 1600 by 735 px) and two messages: "leads do not show properly at 100% zoom, at 80% the names and details show" and "the plus button at the top left opens options but their icons are cropped". I have not reproduced these on a screen of that size yet. Point 55 I checked in code.

54. **Medium: on a laptop screen the waiting-leads table on the Today page is squeezed so far that the rows are hidden.** The screenshot shows two stacked banners (the practice leads notice and "Some alerts cannot reach anyone yet. 14 Slack posts ... were skipped"), then the search and filter row and the three counters. The table gets a scroll box about 150 px high that holds only the column header and the "Showing 1 to 2 of 2 waiting leads" line, so the two leads cannot be seen without scrolling inside the box or zooming out to 80%. Let the page scroll as a whole, or give the table a minimum height, or make the notices dismissible and show them as one line. Test at 1366 x 768, 1440 x 900 and 1536 x 730 (viewport) at 100%, and at 125% display scaling.
55. **Medium: the plus ("Add new") menu is cut off on the left.** `layouts/shell.blade.php` line 71: the menu is `absolute end-0 ... w-52` (208 px wide, right edge on the button). The button sits at the left of the 232 px sidebar, so the menu starts about 24 px to the left of the screen and the icons and the first letters ("Add new" reads "dd new") are clipped. Align it to the start (`start-0`), or open it to the right of the button.
56. **Low: the main menu is squeezed into a small scroll box on a short screen.** In the screenshot Today, Leads, Pipeline and Inbox are scrolled out of sight and a scrollbar shows next to Follow-ups and Records, because Settings, Light mode, language, the account and Sign out take the space below. Keep the main places always visible; put the lower items in one account menu.
57. **Low: the workspace time label reads "+03:00 (+03:00)".** The Today page shows "Workspace time · +03:00 (+03:00)" for a workspace in Asia/Aden. Show a name ("Yemen time" or "Aden, UTC+3") instead of the offset twice.

Workaround for the tester meanwhile: browser zoom 80% or full screen (F11).

## Round 19 part 15: Simran's deal edit page (live, 15 Dec 21:32 PKT)

Simran sent a screenshot of the edit page of the deal for Tranika Starks (stage Qualified). Not reproduced by me yet.

58. **Medium, to verify: the edit form shows Owner "Unassigned" although the deal has an owner.** In the live database that deal (id 11, workspace 5, last changed 21:05 PKT) has `owner_id` 17, which is Simran's own owner record. The form code (`crm/deals/form.blade.php` line 25) selects `old('owner_id', $deal->owner_id)`, and the controller list includes the deal's own owner, so it should show "Simran". Possible causes: old input kept from an earlier submit that failed validation, or the owner list on that page does not contain owner 17. If a person saves this form as shown, the owner is cleared without warning. Please reproduce on the Deals edit page with a deal that has an owner, and check that "Save deal" never clears an owner the person did not change.
59. **Low: the "Reason for losing" box is shown on a deal that is not lost.** The page says "Only saved when the stage is a Lost stage." Show the box only when a Lost stage is chosen.

## Fixing chat, parts 13 to 15 (15 Dec 2026)
- 54: the Today column scrolls as a whole and the waiting list keeps at least 340 px; the "Some alerts cannot reach anyone yet" notice is one line until opened. Measured list height: 413 px at 1536x730, 451 px at 1366x768, 340 px at 1229x584 (1536x730 at 125%).
- 55: the Add new menu is 176 px wide and opens from the button's right edge, fully inside the sidebar (left 8 px, right 184 px).
- 56: the whole sidebar scrolls instead of the inner menu box, so Today, Leads, Pipeline and Inbox are always the first thing in it (checked visible at all three sizes).
- 57: the workspace time reads "PKT (UTC+05:00)" or, with no short name, "Aden, UTC+03:00".
- 58: reproduced the form with an owned deal: the owner is preselected (test added). Simran's deal most likely had no owner before 21:05: for a person who may only own their own records, saving with "Unassigned" sets their own owner. The form now preselects that owner, so it shows what saving will do.
- 59: "Reason for losing" shows only while a Lost stage is chosen.
- 50: choosing the owner a lead already has saves nothing, writes no history and says "This lead already belongs to X."
- 51: the history line reads "Moved from X to Y by Areeb Malik." (one full stop).
- 52: a one-reminder chase shows one date: "(16 Dec)".
- 53 / 40: the data migration that moves real work off sample owners now logs every row in `sample_owner_moves`, and `down()` puts each row back exactly (tested both ways).
- 23: out of scope are text links inside sentences, table cells and labels. Buttons, toggles, menu items and form controls are in scope.
