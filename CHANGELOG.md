# Changelog

Notable changes to HizFlow. Dates are when the work reached the `qa-fixes` or `main` branch.

## Unreleased (on `qa-fixes`)

### Added
- Emergency fast lane: emergency words give an enquiry a short 24/7 deadline and an on-duty owner.
- Area rules: owner and reply deadline by postcode or area.
- Lead-capture monitor: checks that each website form page still holds the form, and flags quiet sources.
- Outcome tracking: automatic reply, person contacted, customer answered, booked, per lead and in the missed-lead report.
- Morning list: one email per person each morning with waiting enquiries, follow-ups due and today's meetings.
- People on this job: tenant, landlord and contractor on one enquiry, with the property address.
- Replay protection on signed webhooks; inbound email accepts the timestamped signature.

### Changed
- Success messages show in a dialog. Errors stay under each field.
- Code style applied with Laravel Pint, checked in CI.
- Laravel 13.46 (security updates). Composer and npm audits run in CI.

## 2026-12

- HizFlow rename, marketing site redesign, app redesign (Today, focus mode, lead page), translations, GDPR tools, billing, public booking page, Zoom calls, WhatsApp, Meta and Google Ads intake.
