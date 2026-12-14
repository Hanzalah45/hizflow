# Close vs Pipedrive: design comparison

Captured 14 Dec 2026 from the live public sites with headless Chrome (computed styles, not guesses).
Raw data: `close-computed.json`, `pipedrive-computed.json`. Screenshots: `../screenshots/` (desktop 1440, tablet 820, mobile 390, full page and first fold).

## 1. What was mirrored

| Site | Pages saved as HTML with CSS/JS/images | Not saved |
|---|---|---|
| Close | `/`, `/pricing`, `/about`, `/product`, `/integrations` (5.0 MB, Webflow CDN assets) | Font files (licensed, excluded on purpose), videos |
| Pipedrive | `/en`, `/en/about`, `/en/features` (1.1 MB) | `/en/pricing` and `/en/features/sales-pipeline-software` HTML returned errors to wget (exit 8); captured as screenshots and computed styles instead. Font files and videos excluded. |

robots.txt: Close allows all (`Content-Signal: ai-train=no`, so nothing is used for training). Pipedrive disallows only `/marketplace/api/`, `/*/api/v1/`, preview and search URLs. None of those were touched. Rate: 0.5 s between requests, no login, no bot-wall bypass.

## 2. Typography

| | Close | Pipedrive |
|---|---|---|
| Family | InnovatorGrotesk VF (one family for everything) | Haffer (H1 only) + Inter (everything else) |
| Licence | Commercial | Commercial (Haffer), open (Inter) |
| H1 | 60 / 64.2 px, 600, -1.5 px (-0.025em) | 52 / 62 px, 700, 0 |
| H2 (section) | 52-64 / 1.07, 500-600, -0.025em | 36 / 43 px, 700, 0 |
| H3 | 22-40 px, 600, -0.01 to -0.025em, lh 1.07-1.2 | 24-30 / 36 px, 700 |
| Lede | 19 / 27.5 px, 400 | 18 / 30 px, 400 |
| Body | 15 / 24 px | 16-18 / 25-30 px |
| Eyebrow | 12 / 15.6 px, 500, +0.06em, uppercase, primary blue | not used |
| Nav | 15 px, 400 | 16 px, 600 |

Close wins: tight negative tracking on large sizes, one family, clear eyebrows. Pipedrive's headings are heavier and looser; its body text is more readable (larger line height).

## 3. Colour

| Role | Close | Pipedrive |
|---|---|---|
| Ink | `#0F0D1F` | `#192435` |
| Body | `#0F0D1F` / `#2E2E2E` | `#192435` |
| Muted | `#566A90`, `#565470` | `#656E7A` |
| Border | `#E0E3EB`, `#E5E7EB`, ink at 9 % | `#E4E6E9` |
| Page tint | `#EEF0F6` (hero + header) | `#F4F5F6`, `#F7F7FE` |
| Primary | `#1463FF` (hover `#1257DF`) | `#6861F2` purple; brand green `#017737` on H1 |
| Soft primary | `#E8F0FF` | `#E1E1FF` (text `#413D99`) |
| Hero colour | light tint + soft gradient wave | `#D7F9D3` pale green |
| Dark band | `#061029` | `#192435` |
| Accents | violet `#7D30FA`, green `#4EC375` | yellow CTA `#FFDE00` |

Close wins: a disciplined cool-neutral scale with one primary and one deep dark band. Pipedrive wins: a confident brand colour block in the hero.

## 4. Buttons, radii, shadows

| | Close | Pipedrive |
|---|---|---|
| Primary button | blue, 44 px tall, 0 18 px, 16 px/600, radius 14 px | purple, 42 px tall, 9 20 px, 18 px/700, radius 4 px |
| Large button | 58 px, radius 18 px | 56 px, 22 px/700 |
| Secondary | tinted bg + 1 px primary border | soft purple bg `#E1E1FF` |
| Cards | radius 10 px, 1 px `#E6E6E6`, no shadow | radius 4 px, flat, or `0 3px 5px rgba(0,0,0,.08)` |
| Product frame | radius 16-24 px, `0 24px 60px -20px` ink 28 % | device mockups, no frame |

## 5. Layout and spacing

- Close: container 1280 px max, 32 px side padding. Sections 80-96 px top/bottom. Header 75 px, sticky, tinted.
- Pipedrive: container up to 1600 px, columns `calc(50% - 40px)` (80 px gutter). Header 88 px, sticky, white.
- Breakpoints: Close 480 / 640 / 768 / 992 / 1280 / 1440. Pipedrive 425 / 510 / 600 / 768 / 897 / 1024.
- Motion: Close 150-200 ms `cubic-bezier(.4,0,.2,1)` on colour only; Pipedrive 180-200 ms ease-in-out. Neither animates layout.

## 6. Composition

| Area | Close | Pipedrive |
|---|---|---|
| Hero | Centred headline, email field + CTA, full-width real product UI below the fold line | Left copy + check list, right device collage |
| Nav | 6 items, 2 dropdowns, Demo / Log in text links, one filled CTA | 4 items, 3 mega menus, search, language, Log in, CTA |
| Features | Alternating split rows; dark band for AI; each with a real UI crop | Alternating 50/50 rows with screenshots, many CTAs |
| Proof | G2 ratings, logos, quotes | 100,000+ companies, ratings |
| Pricing | 4 plan cards, featured one dark, monthly/annual toggle, comparison table | 5 plan columns, sticky header table, add-ons |
| Footer | Dark, many columns | Dark navy, many columns |

## 7. Strongest of each, used for HizFlow

From Close: single grotesk family with tight tracking; one primary colour; cool-neutral tint for header/hero; centred hero with the real product directly under it; product frames with a big soft shadow; dark band for one key story; eyebrows; 1280 px container.

From Pipedrive: a clear brand colour (green) instead of generic SaaS blue; readable 1.6 body line height; plain 50/50 feature rows with one link each; check-list under the hero CTA; soft-tinted secondary buttons.

Rejected: Pipedrive's 4 px corners and heavy 700 headings (dated next to the screenshots); device mockups (we have real browser screenshots); any proof blocks (HizFlow has no customers, logos or ratings yet).
