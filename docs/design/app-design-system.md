# HizFlow app design system (signed-in app, v5 "clear desk")

The app uses the same palette, font and rules as the website (`hizflow-design-system.md`), tuned for a dense working tool.
Reviewed with ChatGPT and Gemini in the owner's Chrome on 14 Dec 2026. Both approved the merged plan below.

## Tokens (`resources/css/shell.css`)

| Token | Light | Dark | Use |
|---|---|---|---|
| `--canvas` | `#F3F6F4` | `#0B1511` | sidebar and page background |
| `--surface` | `#FFFFFF` | `#111E19` | the working sheet |
| `--surface-2` / `-3` | `#F6F8F7` / `#EEF3F0` | `#142420` / `#172721` | hover rows, chips |
| `--line` / `--line-strong` | `#E1E7E3` / `#C8D2CC` | `#1C2B25` / `#2A3C34` | borders |
| `--ink` / `--ink-2` / `--ink-3` | `#0C1A14` / `#55665E` / `#607068` | `#EEF3F0` / `#B2C2BA` / `#93A49B` | text |
| `--accent` | `#0E6B4A` (hover `#0A5A3D`) | `#4CC79A` | buttons, links, active |
| `--warn` | `#9A5B00` on `#FFF4DE` | | due soon, needs attention |
| `--late` | `#B03A15` on `#FDEDE6` | | overdue, missed, escalated only |
| `--err` | `#B42318` on `#FEF3F2` | | form errors and destructive actions only |
| `--disabled` | `#F3F6F4` fill, `#8A968F` text | | no opacity fade |
| `--focus` | `#0E6B4A` at 45 %, 2 px + 2 px offset | | |

Hot / warm / cold are green shades, never orange.

## Type
Geist 14 px body, 13 px table cells (names 500), page titles 22/28 600, section heads 13–15/600 in ink, table headers 12 px 500 sentence case (no uppercase anywhere).
`.tick` = Geist Mono, only for countdowns, deadlines and elapsed times. `.clock` = Geist with even digits for counts and money.

## Shape
Buttons 36–40 px, radius 8. Inputs 40 px, radius 8. Cards radius 10, 1 px line, no shadow. Popovers radius 12 (`rounded-popover`) with the soft shadow. Tags radius 5.

## Layout
- Sidebar 232 px on the canvas: logo, quick add (+: lead, deal, contact, company), search with a Ctrl K hint (Ctrl K, Cmd K or "/" focuses it).
- Groups: Today, Leads, Pipeline, Inbox, Tasks, (Mentions), (Calls) · Records: Contacts, Companies, Calendar · Insights: Dashboard, Reports · Settings pinned at the bottom.
- The white sheet is joined to the sidebar (no floating card). Today's lead panel is a flush side panel.
- Lead page: facts on the left (320 px), activity and composer in the centre. On a phone the reply clock and the main action stay pinned at the top while the clock runs.
- Phone bar unchanged: Today, Leads, Pipeline, Inbox, Settings (+ Mentions, Calls when they apply).
- Avatars: one muted sage tone for everyone.
- Sign-in pages: form on white, real product on the dark brand green.

## Not changed
Every route, form, Alpine component, test and translation key the screens used before.
