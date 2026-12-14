# HizFlow design system (website, v5 "clear desk")

Every value below is taken from, or scaled between, the measured Close and Pipedrive values in `design-comparison.md`. Nothing is decorative for its own sake.

## Direction

A calm, light, cool-neutral site like Close, with a confident brand green like Pipedrive. The real product screenshots are the hero of every page. Orange (the dot in the HizFlow logo) is kept only for the thing HizFlow is about: a deadline that is close or missed.

Replaced from the old site: Newsreader serif, Hanken Grotesk, warm paper `#F8F6F1`, saffron/terracotta, grain textures, two-tone headlines, hard offset shadows.

## Typography

One family, like Close: **Geist Variable** (open licence, already in the project). Geist Mono only for clocks and times (`02:48`, `10:03`).
Why Geist: neutral grotesk with the same tight, modern texture as InnovatorGrotesk; good tabular figures; variable weight.

| Token | Desktop (≥992 px) | Mobile (<640 px) | Weight | Tracking | Use |
|---|---|---|---|---|---|
| display (h1) | 60 / 64 px | 42 / 46 px | 600 | -0.03em | one per page |
| h2 | 48 / 52 px | 32 / 36 px | 600 | -0.025em | section titles |
| h3 | 28 / 34 px | 22 / 28 px | 600 | -0.02em | feature rows, plan names |
| h4 | 20 / 26 px | 18 / 24 px | 600 | -0.01em | card titles |
| lede | 19 / 29 px | 17 / 26 px | 400 | 0 | under h1/h2 |
| body | 17 / 27 px | 17 / 27 px | 400 | 0 | paragraphs |
| small | 14 / 20 px | 14 / 20 px | 400-500 | 0 | captions, meta |
| eyebrow | 12 / 16 px | 12 / 16 px | 600 | +0.08em, uppercase | above h2 |
| button | 16 px (lg 17 px) | 16 px | 600 | -0.005em | |
| nav | 15 px | 17 px (mobile menu) | 500 | 0 | |

Tablet (640-991 px) uses `clamp()` between the two columns.

## Colour

| Token | Value | Role |
|---|---|---|
| `--ink` | `#0C1A14` | headings, strong text |
| `--body` | `#24332C` | paragraphs |
| `--muted` | `#55665E` | secondary text (5.9:1 on white) |
| `--line` | `#E1E7E3` | borders, rules |
| `--line-strong` | `#C8D2CC` | input borders, secondary button border |
| `--tint` | `#EEF3F0` | header, hero, alternate sections (Close `#EEF0F6`, turned green) |
| `--tint-2` | `#F6F8F7` | card fill on white |
| `--primary` | `#0E6B4A` | buttons, links, active states (white text 6.6:1) |
| `--primary-hover` | `#0A5A3D` | |
| `--primary-soft` | `#E1F1E9` | secondary button fill, chips |
| `--dark` | `#061A12` | dark band, footer (Close `#061029`, turned green) |
| `--dark-2` | `#0D2A1E` | cards on dark |
| `--on-dark` | `#B8C8C0` | body text on dark |
| `--signal` | `#E2552B` | overdue / escalated only (logo dot) |
| `--signal-soft` | `#FDEDE6` | |
| `--signal-ink` | `#B03A15` | text on signal-soft |
| `--ok` | `#127A4F` | answered on time |
| `--warn` | `#9A5B00` on `#FFF4DE` | due soon (at risk, before breach) |
| `--error` | `#B42318` | form errors only (never the overdue orange) |

## Buttons

| Variant | Height | Padding | Radius | Font | Colours |
|---|---|---|---|---|---|
| primary | 44 px | 0 20 px | 12 px | 16/600 | `--primary` / white, hover `--primary-hover` |
| primary lg | 52 px | 0 26 px | 12 px | 17/600 | same |
| secondary | 44 / 52 px | same | same | same | white fill, 1 px `--line-strong`, ink text; hover border `--ink` |
| soft | 44 px | 0 20 px | 12 px | 16/600 | `--primary-soft` / `--primary-hover` |
| on dark | as primary | | | | white fill, ink text |
| text link | | | | 16/600 | `--primary`, arrow →, underline on hover |

Focus: 3 px outline `#0E6B4A` at 40 % + 2 px offset.

## Shape, depth, spacing

- Radii: 8 px (chips, inputs), 12 px (buttons, small cards), 16 px (cards, dropdown), 24 px (product frames, dark band).
- Shadows: product frame `0 1px 2px rgba(12,26,20,.06), 0 24px 60px -20px rgba(12,26,20,.28)`; dropdown `0 18px 40px -12px rgba(12,26,20,.25)`; cards: none, 1 px `--line`.
- Spacing scale (4 px base): 4, 8, 12, 16, 24, 32, 48, 64, 96, 128.
- Section padding: 96 px desktop, 64 px mobile. Hero: 72 px top.
- Container: max 1280 px, side padding 32 px (20 px under 640 px). Text column max 64ch; centred heads max 760 px.
- Header: 72 px, sticky, `--tint` at top, white with bottom line once scrolled.
- Breakpoints: 640, 768, 992, 1280.
- Motion: 200 ms `cubic-bezier(.4,0,.2,1)` on colour, border and shadow only. Reveal on scroll: 12 px rise + fade, 500 ms, off under `prefers-reduced-motion`.

## Components

- **Header**: logo, Product (dropdown with icon + title + line), Solutions, Pricing, Resources, About; right: language, theme, Sign in (text), primary CTA.
- **Product frame**: real screenshot in a 24 px-radius white frame with a 40 px browser bar (three dots + page name), big soft shadow.
- **Live callouts**: small white cards placed on a frame (owner, deadline, escalation) using `--signal` only for overdue.
- **Feature row**: 50/50 split, eyebrow, h3, lede, 3 check points, one text link; image side alternates.
- **Dark band**: `--dark`, 24 px radius, inset inside the container (Close pattern).
- **Plan card**: white, 1 px line, 16 px radius; featured card is `--dark`.
- **FAQ**: rows separated by `--line`, plus/minus icon.
- **Footer**: `--dark`, 5 columns, legal row.

## Content rules (unchanged)

No logos, testimonials, ratings or statistics that HizFlow does not have. Only real screenshots from `public/images/product/`. The HBR 2011 study stays, with its source and limits.

## Review log (14 Dec 2026)

Sent to ChatGPT and Gemini in Chrome. Both approved the system. Changes taken:
- Gemini: mobile H1 42/46; body 17/27; add an amber "due soon" state so it is not confused with escalated.
- ChatGPT: separate semantic colours (ok / warn / error / signal); show owner, countdown and an escalation in the hero product view; restrained site, let the product carry the detail.
- Gemini: pricing stays as free trial + founding pilot (no invented tiers). The price text is left as configured (not changed to GBP/EUR without the owner deciding).
- ChatGPT (second pass, owner's own Chrome): one button radius (12 px) for all sizes; lighter frame shadow `0 20px 48px -24px` at 22 %; 24 px mobile gutters; footer and secondary text 16/25; pricing must say the pilot price is agreed in writing and must not suggest subscription tiers; every section has to show a real capability or a real customer problem.
- Gemini (second pass, owner's Chrome): lede 19/27; a 'what happens next' line under each plan card. Its idea of a toggle between sample enquiries in the clock demo is left for later (adds JS for little gain).
