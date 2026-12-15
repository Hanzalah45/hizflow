<p align="center">
  <img src="public/brand/hizflow-logo-clear.svg" alt="HizFlow" width="220">
</p>

<p align="center">
  <strong>Lead response software with a built-in CRM for home-service businesses.</strong><br>
  Every enquiry gets an owner and a reply deadline.
</p>

<p align="center">
  <a href="https://github.com/Hanzalah45/hizflow/actions/workflows/tests.yml"><img src="https://github.com/Hanzalah45/hizflow/actions/workflows/tests.yml/badge.svg?branch=main" alt="Tests"></a>
  <img src="https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white" alt="PHP 8.3">
  <img src="https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white" alt="Laravel 13">
  <img src="https://img.shields.io/badge/code%20style-Pint-orange" alt="Code style: Pint">
  <img src="https://img.shields.io/badge/license-proprietary-lightgrey" alt="License: proprietary">
</p>

<p align="center">
  <a href="https://hizflow.com">Website</a> ·
  <a href="docs/USER-MANUAL.md">User manual</a> ·
  <a href="docs/API.md">API</a> ·
  <a href="docs/OPERATIONS.md">Operations</a> ·
  <a href="CHANGELOG.md">Changelog</a>
</p>

---

## Why HizFlow

Small trades and service businesses lose work when an enquiry sits unanswered. HizFlow takes enquiries from every channel, gives each one an owner and a reply deadline, and escalates when nobody replies in time. It also keeps the contacts, deals and history in its own CRM, so a team does not need a second tool.

Built for UK and EU businesses. Hosted in Frankfurt.

## Features

**Capture**
- Website forms, signed webhooks, Meta lead ads, Google Ads lead forms, inbound email, WhatsApp, CSV and Excel import, manual entry
- Lead-capture monitor that warns when a form page or source stops delivering
- Clean-up and duplicate detection on email and phone, with merge and undo

**Respond**
- One owner and a reply deadline per enquiry, set by business hours, lead tier, fast-track rules and postcode areas
- Emergency fast lane (burst pipe, no heating) with an on-duty owner and a 24/7 deadline
- Escalation in steps when a deadline is missed: alert, manager, reassign
- Today view, focus mode, inbox, saved replies, AI reply drafts (optional, with the workspace's own key)
- Morning list email per person: waiting enquiries, follow-ups due, today's visits

**Work the job**
- Contacts, companies, deals and pipelines
- Follow-ups, meetings, public booking page, calendar feed
- People on this job: tenant, landlord and contractor on one enquiry, with the property address
- Calls from Zoom Phone with outcomes, notes and coaching
- Files, tags, custom fields, mentions, saved views, bulk actions

**Measure**
- Missed-lead report, honest outcome tracking (automatic reply, person contacted, customer answered, booked)
- Source, pipeline, call and team reports, Monday summary email

**Run a business on it**
- Workspaces with owner, admin, member and viewer roles plus custom roles
- Two-factor sign-in, audit log, trash with restore
- GDPR tools: per-person export and erase, consent log, retention
- REST API with OpenAPI spec, outgoing webhooks, Slack, n8n workflows
- Stripe billing per workspace
- Interface in English, German, French, Spanish, Urdu, Arabic (right to left) and Hindi

## Tech stack

| Layer | Choice |
|---|---|
| Backend | PHP 8.3, Laravel 13 |
| Frontend | Blade, Alpine.js (CSP build), Tailwind CSS (app), SCSS (site), Vite |
| Database | PostgreSQL in production, SQLite for local work and tests |
| Jobs | Laravel scheduler and database queue |
| Hosting | Docker on Render (Frankfurt), Cloudflare in front |
| Quality | PHPUnit (1,500+ tests), Laravel Pint, Playwright and axe-core checks, GitHub Actions |

## Getting started

Requirements: PHP 8.3 with `pdo_sqlite`, `mbstring`, `intl`, Composer 2, Node.js 22.

```bash
git clone https://github.com/Hanzalah45/hizflow.git
cd hizflow
composer install
npm ci && npm run build
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Then open http://127.0.0.1:8000 and sign in with a seeded account from `database/seeders` (local only).

Run the scheduler in a second terminal so deadlines, alerts and the morning list fire:

```bash
php artisan schedule:work
```

## Tests and code style

```bash
php artisan test          # full suite
vendor/bin/pint --test    # code style check
vendor/bin/pint           # fix code style
```

Every push and pull request runs the tests, a Pint check and a dependency audit in GitHub Actions.

## Project layout

```
app/
  Actions/        single-purpose write operations (assign, merge, import ...)
  Http/           controllers, API presenters, OpenAPI spec, middleware
  Models/         Eloquent models, all scoped to a workspace
  Services/       domain logic: Leads, Engage (deadlines and alerts), Crm, Calls, Billing, Privacy ...
  Console/        scheduled commands
resources/views/  Blade views for the app and the marketing site
lang/             translations (JSON, one file per language)
tests/            Feature and Unit tests
docs/             product, API, operations and QA documents
```

## Deployment

Production runs the `Dockerfile` on Render, defined in `render.yaml`. Pushes to `main` deploy automatically, so work goes on a branch and reaches `main` only after review and a green test run. See [docs/OPERATIONS.md](docs/OPERATIONS.md).

## Security

Please report security issues privately. See [SECURITY.md](SECURITY.md).

## License

Copyright (c) 2026 Hanzalah Sohail. All rights reserved. The source is published for viewing and evaluation only. See [LICENSE](LICENSE).

## Author

Built and maintained by **Hanzalah Sohail**.
