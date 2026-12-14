# HizFlow website redesign v5: testing report and changed files

Date: 14 Dec 2026. Branch: `site-redesign-v5`.

## What was done

1. Close and Pipedrive public pages saved locally with wget (robots.txt respected, 0.5 s between requests, font files and videos left out on purpose) and measured in headless Chrome. See `design-comparison.md`.
2. New design system written (`hizflow-design-system.md`) and reviewed with ChatGPT and Gemini in the owner's Chrome. Both approved; their changes are listed in the review log at the end of that file.
3. Website rebuilt on the new system: one stylesheet, new header, mega dropdown, mobile menu, footer, home, pricing and about pages, closing call to action. Platform (features), Solutions, Integrations, Security, Resources, legal and contact pages take the new look through shared classes.

## Tests run

| Check | Result |
|---|---|
| `php artisan test` (full suite) | 1,513 / 1,513 pass. The retention test used to fail on any machine whose `.env` came from `.env.example` (it has `HIZFLOW_LEAD_RETENTION_DAYS=` empty, and `env()` reads `$_SERVER` first). The 30-day floor in `config/hizflow.php` was always correct; the test now sets `$_SERVER` too. |
| Site, home, theme and pricing tests | 74 / 74 pass |
| 12 pages x 3 widths (390, 820, 1440 px) in Chrome | all HTTP 200, no horizontal overflow, one `h1` each, no image without `alt`, no console errors |
| Mobile menu and Product dropdown | open in Chrome at 390 and 1440 px; keyboard and click-outside code in `site.js` unchanged |
| Dark theme toggle | works, logo swaps, product screenshots stay light |
| Scroll reveal | every `.pv-reveal` block gets `.in` on normal scrolling; content is fully visible with reduced motion |
| `npm run build` | passes |

HBR figures re-checked against published quotes of the article: 2,241 audited firms, 23 % never replied, 42 h average among firms that replied within 30 days; the "nearly 7×" comes from a separate set of 1.25 million leads at 42 companies. The home page copy now says exactly that.

Contrast (computed): primary `#0E6B4A` with white text 6.6:1; muted `#55665E` on white 5.9:1, on tint 5.3:1; signal ink `#B03A15` on `#FDEDE6` 5.2:1.

## Reviews

ChatGPT and Gemini approved the design system twice (once in each browser). Final ChatGPT review in the owner's chat: design approved, release conditional on the GDPR test, the HBR check and clear sample-data labelling. All three done. A "Demo data" tag was tried on the hero frame but removed because an existing owner rule (HomePageTest) forbids that label on the home page; a plain sentence under the product heading says the screens use sample data instead.

## Hero product demo (added after review)

Like close.com, the hero is now the app drawn in HTML and played by `resources/js/hero-demo.js`, not a video: a new enquiry lands, is scored hot (fast track), gets an owner and a 5-minute clock, turns amber in the last minute, misses, shows the escalation and manager alert, moves to the next owner with the 15-minute second window, and the cursor presses Call now, which stops the clock as first contact. It loops every 17.5 s, pauses off screen and in hidden tabs, and with reduced motion or no JavaScript it shows the finished state. Markup: `resources/views/site/partials/hero-demo.blade.php`. Sample names only.

## Content rules kept

No customer logos, testimonials, ratings or results. The only statistic is the HBR 2011 study, with its source and limits. Every product picture is a real screenshot from `public/images/product/`. The pilot card shows the configured price, or "Price agreed with you" when none is set.

## Changed files

- `resources/css/site.scss` (rewritten: tokens, components, all page styles; old v1 to v4 layers removed)
- `resources/css/site-dark.scss` (rewritten to token overrides)
- `resources/css/site-i18n.scss` (right-to-left rules reduced to the few the logical properties do not cover)
- `resources/views/layouts/site.blade.php` (header, dropdown with icons, About in nav, Sign in as text link, footer)
- `resources/views/site/home.blade.php` (new page structure)
- `resources/views/site/pages/pricing.blade.php` (hero, plan cards, FAQ)
- `resources/views/site/pages/about.blade.php` (values grid, dark status band, founder)
- `resources/views/site/partials/closing.blade.php` (dark band call to action)
- `resources/views/site/partials/hero-demo.blade.php`, `resources/js/hero-demo.js`, `resources/js/home.js` (animated hero)
- `tests/Feature/HomePageTest.php` (section markers follow the new story order)
- `tests/Feature/SiteThemeTest.php` (checks for `.hz-hero` instead of the removed `.pv-panel`)
- `tests/Feature/GdprControlsTest.php` (retention floor test no longer depends on the local `.env`)
- `docs/design/*` (this report, the comparison, the design system, after screenshots)

## Open items

- Pilot price: `SITE_PILOT_PRICE` is empty in `.env`, so the site says "Price agreed with you". Set it if a fixed price should show.
- The portal-tour section with jump points was removed from the home page (the six journey videos cover the same ground); the hero "Watch the 2-minute tour" button still opens that video.
- Gemini suggested letting visitors switch the clock demo between sample enquiries. Not built yet.
- Reference mirrors and all screenshots live outside the repo (they are other companies' material) in the `reference-sites` archive.

## Next steps (progress note, 14 Dec 2026)

- Owner is buying a new domain for the EU application. When known, set `SITE_APP_DOMAIN` (hero address bar) and `APP_URL`.
- Branch `site-redesign-v5` is committed, not pushed. Push when approved.
- ChatGPT hero review applied: SLA shown as "your rule", second window labelled, a "Calling" state before first contact. Its point to mark the score as sample is covered by the sample-data line on the page.

## Hero demo v2 (14 Dec 2026)

Four scenes, about 43 s, modelled on close.com's 45 s, 4-screen hero: 1 owner and deadline, 2 reply and follow-up (suggested draft that a person sends, opened in WhatsApp, reply logged, task in calendar), 3 pipeline (deal moves New to Proposal through the stage menu), 4 speed-to-lead report. Scene buttons, pause and play, "Sample data" label. ChatGPT approved the 4-scene plan; its accuracy points are applied.

## Product gaps found while checking (for the owner)

- The availability page lists two-factor sign-in as planned, but two-factor routes exist in the app. One of them is out of date.
- The availability page says WhatsApp has no screen to connect a number, while the pricing table says "connect it yourself under Integrations". Check which is true.
