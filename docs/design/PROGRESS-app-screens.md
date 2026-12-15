# Progress: app screens + videos (14 Dec 2026)

## Done
- hizflow.tech live (main 18dd440): new site, hero demo, 3 mini demos, hizflow.com 301 redirects.
- App benchmark written: docs/design/app-comparison.md.
- Lead page: meeting form behind "Plan a meeting" button (branch home-motion, commit 42ca42c). 1517/1517 tests pass.

## Open
- Branch home-motion not pushed to main yet (needs owner OK).
- ChatGPT + Gemini review of app changes: Chrome (Browser 6) did not respond.
- Re-record 7 journey videos from new app; update config/journeys.php chapter times.

## Next
1. Push home-motion to main after OK.
2. Review with ChatGPT/Gemini when Chrome is back.
3. Record videos with ~/tools/rec.mjs.

## 14 Dec, later (commit 68cdd92, branch home-motion)
- Home: activity + report rows now animated (partials motion/activity, motion/report); inbox ages tick; 3 rule cards step; team roles/log animate; new integrations hub section.
- Dark mode fixed: video tab, role pill, pilot button, toast text, avatars.
- Still missing vs Close/Pipedrive (by choice, pre-launch): customer logos, testimonials, G2 badges, AI section, blog strip.

## 14 Dec, 23:00
- LIVE on hizflow.tech (main 51d848c): new home order, animated sections, integrations hub, blog strip, review links (footer until real ratings), dark mode fixes, lead page meeting form.
- Blog plan agreed: docs/content/blog-strategy.md. Next: Keyword Planner check (Google Ads account picker page, needs owner), then write post 1.
- Videos still to re-record.

## 14 Dec, 23:58 DNS fix
- hizflow.tech apex A 216.24.57.1 was unreachable from owner's ISP (Pakistan). Replaced with Namecheap ALIAS @ -> hizflow-app.onrender.com (resolves 216.24.57.16/.18). www CNAME unchanged. Verified opening in owner's Chrome.

## 15 Dec, 02:35 email + legal
- Namecheap forwarding: hello@ and privacy@hizflow.tech -> hizflow2@gmail.com.
- Brevo (free, login via hanzalasohail8 Google) sends app mail: no-reply@hizflow.tech, domain authenticated (brevo-code TXT, DKIM CNAMEs brevo1/brevo2, DMARC p=none). SMTP login c89531001@smtp-brevo.com; key (Standard, expires 15 Dec 2027, also after 90 days unused) set by owner in Render MAIL_PASSWORD.
- Render env added: MAIL_MAILER/HOST/PORT/USERNAME/FROM_*, SITE_CONTACT_EMAIL, SITE_LEGAL_EMAIL, SITE_MAIL_PROVIDER, SITE_LEGAL_FINAL=true. Contact form test email delivered (Brevo log: sent + opened).
- Pushed: everything through 238b78d is live on hizflow.tech (15 Dec 08:15).

## 15 Dec, 03:15 "real product" pass (live since 15 Dec 08:15)
Decided with ChatGPT + Gemini: publish plans, drop pilot/pre-launch/sample wording, no invented proof.
- Plans (config/plans.php, single source): Starter £39/mo £390/yr (€45/€450), Growth £99/mo £990/yr (€115/€1,150), Larger teams = talk to us. 14-day trial, no card. Purchasable stays false until Stripe keys; in-app Choose opens contact form prefilled with the plan, team switches the plan on.
- New partial site/partials/plan-cards (monthly/yearly + GBP/EUR via CSS :has). Pricing page rebuilt (cards, comparison table, FAQ incl. limits, cancel, VAT). Home pricing uses same cards; founder note removed from home (About only).
- About, Solutions (industries + fit), Integrations (Available / Coming soon, no internal test notes), Security (Hosting and data band), Platform cleaned. /availability removed, 301 to /integrations.
- Terms: plans, renewal, failed payments, cancellation and refunds for monthly/yearly; legal price/refund facts updated.
- Footer and guest panel: "Data hosted in Frankfurt, Germany". Billing page copy, £ prices, no draft badges.
- sources-1000/2000.webp recaptured with hizflow.tech addresses.
- Tests 1522/1522, QA 3 widths no errors, 65-page link crawl clean, customer flow walked (register, verify, onboarding, today, sources, billing).
Open: translations of new strings (other languages fall back to English); Stripe keys for online checkout; app screenshots still show USD deal values; lawyer review of terms.


## QA pass 2 (15 Dec 2026, branch qa-pass-2)
Done:
- Word-by-word read of all 19 public pages; removed leftover pre-launch wording (meta descriptions, contact, platform "Available" badges, hero "New" chip), home-service examples, curly quotes.
- Security: Laravel 13.45 -> 13.46 (6 advisories fixed); CI now runs composer audit and npm audit. New "Secure sessions" card.
- Legal: backup wording matches Render Postgres (point-in-time recovery, 3 days; copies expire within ~7 days).
- Motion: every section on every page reveals on scroll (home.js auto-tags), grids stagger, inner-page heroes animate on load; tall blocks are skipped so nothing stays hidden; 4 s fallback removes the hidden state if the script fails.
- Hero email sign-up (prefills /register?email=), "What is HizFlow?" FAQ, plan table ticks.
Open: Stripe keys, ~270 translations, lawyer review, review profile links.
