# Handoff: re-record the product videos (14 Dec 2026, 21:45 PKT)

Main is live on hizflow.com at `1b10c95`: the marketing redesign, the hero HTML demo, the full app redesign (`redesign-phase-2`) and the corrected availability page.

## Job
The seven videos in `public/videos/` show the OLD app (beige, Hanken font, recorded 3 Dec). Re-record them from the NEW app:
- `journey-capture`, `journey-understand`, `journey-assign`, `journey-talk`, `journey-track`, `journey-team` (`.mp4` and `.jpg` poster). Their chapters, captions and durations live in `config/journeys.php` and drive the home page player (chapter buttons seek to those seconds). Keep the same jobs and chapter titles unless a step no longer exists, then update the config so the times match the new recordings.
- `portal-tour.mp4` and `.jpg` (opened by "Watch the 2-minute tour" in the home hero).

## How (suggested)
- There is no recording script in the repo. Write one (for example `tools/video/record.mjs`) with Playwright: run the app locally with SQLite and the onboarding sample data, record at 1440x900 with `recordVideo`, drive each journey with real clicks and typing, and burn captions in through a small DOM overlay so each chapter title shows on screen.
- A recording has no browser address bar, so no localhost URL appears. Check that no page text shows `127.0.0.1` or `localhost`.
- Encode with ffmpeg: H.264, `-preset veryfast -crf 26 -pix_fmt yuv420p -movflags +faststart`, no audio needed (captions carry it). Poster: one clear frame as JPG.
- Sample data only (made-up names). No real customers.

## Rules (from the owner)
- Discuss the plan with ChatGPT and Gemini in the owner's Chrome (Browser 1) before building.
- `php artisan test` must stay green. Commit as Hanzalah Sohail, no AI tool lines. Work on a branch and ask before pushing to main (main deploys live on Render).
- Domain: the owner is buying `hizflow.tech`; after that set `SITE_APP_DOMAIN` and `APP_URL` on Render. Not needed for the recordings.
- Do not edit `resources/css/shell.css`, `resources/css/site.scss` or the layouts in this job.
