# Security policy

## Reporting a vulnerability

Please do not open a public issue for a security problem.

Report it privately through [GitHub security advisories](https://github.com/Hanzalah45/hizflow/security/advisories/new).

Include what you found, the steps to reproduce it and the impact you expect. You will get a reply within 3 working days, and a fix or a plan within 14 days for confirmed issues.

## Scope

- The application in this repository and https://hizflow.com
- Not in scope: denial of service, spam, social engineering, and findings that need a compromised device or account

## How the application is protected

- Signed webhooks (HMAC-SHA256 with timestamp and replay protection)
- Content Security Policy without inline scripts, CSRF protection, rate limits on every write route
- Two-factor sign-in, audit log, role and workspace checks on every record
- Dependency audits (Composer and npm) on every CI run, Dependabot updates weekly
