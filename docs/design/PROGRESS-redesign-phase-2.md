# Redesign phase 2: progress (14 Dec 2026)

Branch: `redesign-phase-2` (from main `3330a55`). Not pushed to main yet: pushing main deploys hizflow.com.

## Done
- **Design decisions** reviewed with ChatGPT and Gemini in the owner's Chrome (Browser 1). Both approved the merged plan. Written down in `app-design-system.md`.
- **Signed-in app**
  - `shell.css`: site palette, Geist + Geist Mono, new radii, focus ring, disabled state, dark mode re-tuned (green-black), muted sage avatars.
  - New sidebar (`layouts/shell.blade.php`): quick add (+), search with Ctrl K, groups (work / Records / Insights), Settings pinned at the bottom. Sheet joined to the sidebar.
  - All app views: form errors and delete actions use the error red (never the overdue orange); hot/warm/cold are green shades; no uppercase labels; page titles 22 px; section heads in ink; 40 px controls; popovers radius 12.
  - Leads list denser (32 px avatars, owner avatar + name). Today's side panel is flush. Lead page: facts on the left, activity in the centre, pinned clock bar on phones. Dashboard numbers in Geist; only times in mono.
  - Sign-in and sign-up pages: form on white, real product on the dark green.
- **Website** (all with the same v6 inner-page pattern: split hero with the real product, sticky jump bar, feature rows, cards, dark band, closing):
  - Rebuilt: Platform, Solutions, Integrations, Security, Resources, every article (new article layout with a side call to action and "More guides"), Contact, Privacy, Terms, DPA, Cookies, Sub-processors. Docs pages use the same colours and fonts.
  - Contact form: error under each field (the interest field had none), short summary at the top, success shown in a modal (focus moves in, Escape or Close shuts it).
  - Two-tone headlines removed everywhere.
  - Product screenshots in `public/images/product/` re-captured from the new app, so site and app look like one product.
  - Stale claims fixed on my pages: alerts are sent by email or Slack when connected; custom fields and an inbound email address exist; a Content-Security-Policy and self-service privacy requests exist.
- **Translations**: 67 new strings added to `_source.json` and to ar, de, es, fr, hi, ur (et is partial by design).
- **Checks**: `php artisan test` 1513/1513 pass. Every site and app page checked in headless Chrome at 390, 820 and 1440: HTTP 200, no horizontal overflow, no console errors. Dark mode checked. Contact form errors and modal checked by script. `npm run build` passes.

## Open items
- Availability page left alone (the other chat owns it). It may still say two-factor sign-in is planned, and that alerts are not sent; the other pages now say otherwise.
- Pricing, About and Home were not rebuilt (done in phase 1); they pick up the new screenshots.
- A Close-style composer with tabs (note, email, call, task) on the lead page was approved but not built yet: the page keeps its working note box and contact forms.
- Right rail (deal and tasks) on lead pages wider than 1400 px not built; those items stay in the left panel.
- Estonian (`et.json`) has no entries for the new strings (falls back to English, as before).

## Next steps
1. Owner looks at the branch, then approves the push to main (deploys live).
2. If approved: `git push origin redesign-phase-2`, merge into main (fast-forward), push main.
3. Later: lead page composer tabs, right rail at 1400+, command palette (ChatGPT suggestion).
