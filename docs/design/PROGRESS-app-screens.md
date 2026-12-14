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
- Unpushed on main: 528aa7b (hero ticks, reviews band only with real ratings), eb206d5 (no "(draft)" in legal titles). Needs owner OK to push.
