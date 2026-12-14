# Handoff to the "HizFlow domain and video flow" chat (14 Dec 2026, 21:30 PKT)

From the redesign phase 2 chat. Read this before re-recording any video or deploying.

- Branch `redesign-phase-2` (pushed, not merged; based on main `3330a55`). Owner has not yet approved the push to main.
- The whole signed-in app and every inner site page are redesigned (see `docs/design/PROGRESS-redesign-phase-2.md` and `app-design-system.md`). 1513/1513 tests pass.
- `public/images/product/*.webp` were re-captured from the new app.
- **Videos are now out of date:** `public/videos/portal-tour.mp4` and the six `journey-*.mp4` (made 3 Dec) show the old app (beige, Hanken font). Re-record them from the new app, after the branch is merged, with the final domain and no localhost address. The hero demo is HTML and already matches.
- `SITE_APP_DOMAIN` is unset on the server, so the hero address bar shows `hizflow.com/leads`. Set it, and `APP_URL`, once `hizflow.tech` is bought.
- Availability page left untouched for you: it may still say two-factor sign-in is planned and alerts are not sent. Platform, security and solutions now say what the code does (2FA available, alerts by email or Slack when connected, CSP set, privacy requests in Settings).
- Avoid editing in parallel: `resources/css/shell.css`, `resources/css/site.scss`, `layouts/shell.blade.php`, `layouts/guest.blade.php`, the site pages and lang files. Pull `redesign-phase-2` (or main after merge) first.
