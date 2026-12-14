# App screens benchmark: HizFlow vs Close vs Pipedrive

Date: 14 Dec 2026

## What could be captured

- Close and Pipedrive apps need a login. We did not sign up or bypass anything.
- Close: measured its public in-page HTML app demo on close.com (lead page, list, sidebar).
- Pipedrive: public product images on pipedrive.com only (no live DOM to measure).
- HizFlow: local demo workspace, 14 screens in `reference-sites/screenshots/app-before/`.

## Close (measured from the public demo)

| Item | Value |
|---|---|
| Lead name | 17px / 600, #1A1A1A |
| Column labels | 12.5px / 500, line-height 17.5px |
| Section labels | 11.5px / 700, uppercase |
| Canvas | light grey, white cards, radius about 10px, 1px borders |
| Lead page | left panel (contacts, company, fields as label/value rows), activity timeline in the middle, icon actions top right |

## Pipedrive (from public images)

- Board first: deal cards with title, org, value, owner avatar, stage totals on top.
- Dense list rows, about 40px, green primary, left icon rail.

## HizFlow today

- Light sidebar, 13 to 14px body, 44 to 60px rows, Geist. Close to Close in density and tone.
- Today screen: reply timers, call buttons and a side preview. Stronger than both refs for the "first reply" job.
- Leads list: status chips inline with the name, filters as one row. Matches Close.
- Pipeline board: matches Pipedrive's pattern.

## Gaps found and what we did

| Gap | Change |
|---|---|
| Lead page sidebar opened with a full meeting form (7 fields) before Email and Conversation | Form now sits behind a "Plan a meeting" button; opens on its own after a validation error |

## Kept on purpose

- No grey canvas with floating cards: flat white panels with 1px rules read cleaner at HizFlow's density and match the marketing site.
- No uppercase section labels: sentence case fits HizFlow's plain-English copy.

## Still to do

- Review with ChatGPT and Gemini in the user's Chrome (Chrome did not respond on 14 Dec).
- Re-record the 7 journey videos and update chapter times in `config/journeys.php`.
