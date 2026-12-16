# HizFlow QA report
Date: 16 Dec 2026. Tested on a local copy of Hanzalah45/hizflow (commit a753da6), never on live hizflow.tech.
Accounts used (local only, password "password"): admin, agent, and qa-owner / qa-admin / qa-manager / qa-member / qa-viewer @hizflow.test.

## What was tested
- Unit tests: 1581 passed, 0 failed.
- Layout: 29 app pages x 5 roles x 5 widths (320, 390, 768, 1024, 1440). Landing, login, register at 5 widths.
- Roles: access matrix for owner, admin, manager, member, viewer.
- Auth: login (empty, wrong password, unknown user, bad email, throttle), forgot password, register (10 cases), email verify, onboarding.
- Forms: 53 POST forms, 151 cases (empty, 5000-char text in every text field, special characters).
- Languages: ur, ar (RTL), de, fr, hi, es, et on 9 pages at 4 widths. Dark mode on 3 pages.
- Retest of commits 4d8195d and d97e0d9.

## Passed
- No server crash (500) in any of the 151 form cases. Empty submits never saved. 5000-char text was always rejected (45/45).
- No sideways overflow on any of the 29 app pages at any size, any role, any language.
- Roles are correct: viewer cannot create anything; member cannot open billing, audit log, pipeline settings, new owner, new automation; manager cannot open billing, audit log, pipeline settings.
- Login gives the same message for wrong password and unknown user. Login and forgot password are rate limited.
- Register: short name, bad email, 9-char password, mismatch, no terms, common password, existing email, script in name are all refused with a clear message. A verified new user lands on "Set up your workspace" (d97e0d9 verified).
- Lead form has the Source field (d97e0d9 verified). Script in a name does not run.
- No browser console errors and no failed requests on any allowed page. No missing page titles, no duplicate titles.
- Dark mode looks fine on the pages checked.

## Bugs (fix these)
1. Hidden direction character in names. A name containing U+202E (right-to-left override) reverses the text that comes after it. I saved one in a pipeline name and the page subtitle showed "...nepo llits 002,964 USD" backwards. Anyone who can edit a name can scramble or spoof text next to it. Fix: strip U+202A to U+202E and U+2066 to U+2069 when saving names, or wrap user text in <bdi>.
2. Leads list at 390px: a row with long badges ("Reassigned, reply due in 14 minutes" + "Fast track") pushes the lead name out of view. Some rows show company and message but no name.
3. Deals board at 320px: a long name with no spaces runs past the right edge of the deal card (no word-break).
4. Landing page at 320px: the badge "Lead response software with a built-in CRM" wraps to 2 lines but the pill stays 1 line high, so text spills out.
5. Translations are incomplete in all 7 other languages. Filters ("Any status", "Any score band", "Any owner", "Any source", "Any time", "Any reply status"), "Export", "Export (Excel)", "Add lead", "2 need attention", the leads list hint text, and the Billing usage rows ("Team members", "Leads received this month", "no limit") stay in English. Lead rows ("No message", "Owner", "Manual", "30m ago") also stay English in Urdu.
6. Urdu (RTL) mixed sentences scramble the punctuation: "44 in total, 2 need attention." shows as ".in total, 2 need attention 44". Wrap the numbers and English parts in <bdi> or translate the whole sentence.
7. Landing page at 768px: the mock app screenshot showed an empty right panel at first load. Not confirmed, check lazy loading.

## Improvements
1. Duplicate warning on the Add lead form. A second lead with the same email is saved with no warning on the form (HizFlow links it as a duplicate afterwards, which is fine, but the user is not told). Close shows similar existing leads when you create a lead by hand; Pipedrive prompts you to review a possible duplicate contact.
2. Tap targets on mobile (390px): deals board has 29 controls under 36px high, leads list has 28. Aim for 44px.
3. Small text: 52 text items under 12px on the leads list and 28 on the deals board at 390px.
4. Billing at 320px: "no limit" wraps into "no / limit" in the usage rows. Use a non-breaking space.
5. Viewer 403 pages: say who can do it (ask an admin) and give a button back.
6. Browser maxlength silently cuts pasted text (160 on name). Show a counter near the limit.
7. Mobile quick-add menu items and language switcher have no accessible names in the scan (probably false positives from hidden menus, check with a screen reader).

## Corrections to my earlier notes
- "300-char name accepted and cut" was wrong. The browser cut the text to 160 before sending; the server rejects longer text.
- Member 403 results in one run were wrong because my test login was rate limited. A clean rerun confirmed member is blocked as listed above.

## Not tested
Real email delivery, Stripe or any payment, WhatsApp and calendar integrations, CSV import with real files, bulk actions, two-factor login, keyboard-only use, screen reader, Safari and Firefox, and the live site. Code was not changed.

---

## Round 2 (16 Dec 2026, local copy only)

### CSV import (/leads/import), owner
- valid.csv: map, review, ready 2. OK.
- mixed.csv (empty name, bad email, no contact, duplicate): review shows 1 ready, 1 repeated in file, rest not imported. OK.
- formula.csv (=HYPERLINK, +cmd, @SUM): import works. CSV export prefixes a quote ('=HYPERLINK, '+cmd). Formula injection is blocked. Good.
- unicode.csv (utf-8 BOM), long.csv (400-char name, 6000-char message), big.csv (1200 rows): all reach the map step, no 500.
- empty.csv and header-only: clear message "The file has a header but no rows". notcsv (PNG bytes): returns to the import page, no crash.
- Upload throttle works ("Too many attempts. Try again in 43 seconds") after about 6 uploads in a minute.
- Note: the throttle message is English while the page is German.

### Bulk actions
- viewer: bulk-assign and bulk-close give 403. OK.
- member and owner: opening bulk pages with nothing ticked redirects to the leads list with a clear message. No crash.
- Improvement: member can bulk assign and close. Confirm this is intended.

### Security page / 2FA
- /account/security opens for every role, page loads in all languages tested. 2FA enrol and challenge flow not run (needs an authenticator code).

### Keyboard only (leads page)
- First Tab goes to "skip to main content", then logo and menu in a sensible order. Every link and button shows a focus outline.
- Search box (input q) has no outline. Improvement: add a visible focus ring or border change.
- Locale stays German after the language test, which is fine.

### Still not tested
Screen reader, Safari/Firefox, real email sending, Stripe, WhatsApp/calendar integrations, 2FA with a real code, live site (not touched on purpose).

---

## Round 3 (16 Dec 2026)

### Other browsers (local copy, 12 key pages, owner, 390px and 1440px)
- Firefox and WebKit (Safari engine): no horizontal overflow, no JS errors, no failed pages. (Two 404s were my own wrong URLs, not bugs.)

### Accessibility (axe-core, WCAG 2 A and AA, 12 pages)
- Only 1 issue: low colour contrast on /pipeline (element `.ms-1.5`, a small label). Improvement: darken that text.
- This is an automated check only. A real screen reader test (NVDA/VoiceOver) was not done.

### Email (local, log driver)
- Forgot-password creates a mail "Reset your HizFlow password" with a working reset link and the correct email in it. Real delivery (SMTP/provider) not tested.

### Server log
- No unexpected 500s from the browser tests. The only SQL errors in the log come from the in-memory test database during `php artisan test`, not from the app.

### Live site hizflow.tech (read-only, nothing created)
- Deployed commit on Render = a753da6 (same as tested), status Live.
- /, /login, /register, /pricing, /robots.txt, /sitemap.xml: 200, 0.3 to 1.1 s. Home page 86 KB.
- /.env, /storage/, /telescope, /horizon, debug endpoints: 404. Good.
- http to https and www to apex: 301. 
- Headers: HSTS, CSP with nonce, X-Frame-Options DENY, nosniff, Referrer-Policy, Permissions-Policy. Good.

### Still not tested
Stripe live payment flow and webhooks (needs your Stripe test keys, I do not take keys in chat), WhatsApp and calendar integrations (need your accounts), 2FA with a real authenticator code, real email delivery, screen reader.

---

## Round 4: module by module, role by role (16 Dec 2026, local copy)

Roles tested: owner, admin, manager, member, viewer (all on the same workspace). Every step was done through the real forms, then checked in the database.

### Create / edit / delete (owner, admin, manager, member, viewer)
| Module | owner | admin | manager | member | viewer |
|---|---|---|---|---|---|
| Contact create, edit, delete | OK | OK | OK | OK | blocked 403 |
| Company create, edit, delete | OK | OK | OK | OK | blocked |
| Deal create, edit, delete (to trash) | OK | OK | OK | OK | blocked |
| Lead create | OK | OK | OK | OK | blocked |
| Lead owners (create) | OK | OK | blocked | blocked | blocked |
| Automations (create) | OK | OK | blocked | blocked | blocked |
| Sources, custom fields, API tokens, pipeline stages, team invite | OK | OK | blocked | blocked | blocked |
| Do-not-contact list | OK | OK | OK | OK | blocked |
| Workspace settings, billing, booking settings, integrations | OK | OK | blocked | blocked | blocked |

Deleted contacts, companies and deals go to the trash. Restore and permanent delete both worked. Member sees only the trash items of their own scope.

### Lead actions (note, temperature, follow-up, contacted, assign, rescore, property, meeting, WhatsApp message, spam, deal move)
- Owner, admin, manager, member: all worked. Messages say clearly when WhatsApp is not connected.
- Viewer: can open leads, but no action form is shown, and direct POSTs return 403.
- Follow-ups: complete, reschedule and cancel worked for owner, manager, member. Viewer gets 403.

### Data visibility (workspace setting "member sees")
- own and team: member gets 404 on other people's lead, contact and deal, the list shows only their own 3 leads, export is blocked. No leak found.
- all: member sees everything (current default for this old workspace).

### Privilege escalation (direct requests)
- viewer, member, manager: 403 on every try (promote self to owner or admin, demote or remove an owner, invite as owner).
- admin: cannot make self owner, cannot touch owners, cannot invite an owner. Admin can promote a viewer to admin (normal for admin).
- Permission matrix: 45 write endpoints x 5 roles, all as expected.

### API (/api/v1)
- No token and bad token: 401. Read token: GET 200, POST 403. Write token: POST 201.

### Two-factor sign-in (full flow with a real code from a test authenticator)
- Wrong code on setup is refused. Right code turns it on. Login then asks for the code, wrong code refused, right code works, the same code cannot be used twice, and 6 wrong tries are throttled. Turning it off needs password and a fresh code. Works.

### Account and password
- Wrong current password, mismatch, too short, and a common password are all refused. A valid change works, old password stops working, other devices are signed out.

### Public booking page /book/hizflow-demo
- Valid booking is saved, the booked slot disappears, bad email and missing consent show clear messages, the hidden spam field books nothing, the manage link needs a signed address (plain id gives 403), no overflow at 390px, and it is throttled after about 3 tries a minute.

### Other
- Automation (lead.synced, tier = cold, add note) ran once on a new lead and added its note.
- Lead owner capacity: -1, 0, 100000 and text are all refused, 7 saved.
- A pipeline stage that has deals cannot be deleted (no button). An empty stage can.

### New small findings
1. Blocked actions behave in two ways: most give a 403 page, but some (imports and the AI settings for a viewer) quietly redirect to Today with no message. Improvement: show the same "no access" message everywhere.
2. The Follow-ups page only has "Complete". Reschedule and cancel are only reachable from the lead page. Improvement: add them to the list.
3. A new lead with a phone number that already exists is silently linked to the old lead ("This person already exists"). That is correct, but the Add lead form could warn before saving (same idea as the duplicate-warning note in Round 1).
4. Member can delete contacts, companies and deals (they go to trash). Confirm this is wanted, or make delete manager-only.

### Still not tested
Stripe payments and webhooks (need your Stripe test keys, which I do not take in chat), WhatsApp and Google Calendar connections (need your accounts), real email delivery, screen reader.
