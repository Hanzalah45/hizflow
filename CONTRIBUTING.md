# Contributing

HizFlow is a commercial product. Outside contributions are not accepted without a prior written agreement. These notes describe how work is done in this repository.

## Branches

- `main` is production. Every push to `main` deploys to https://hizflow.com.
- Work happens on a feature branch, then goes to `qa-fixes` for testing, then to `main` after QA signs off.
- Branch names: `feature/...`, `fix/...`, `chore/...`.

## Commits

- One logical change per commit, written in plain English: what changed and why.
- Formatting-only commits are listed in `.git-blame-ignore-revs`.

## Before you push

```bash
php artisan test
vendor/bin/pint --test
```

- New or changed text goes into every file in `lang/` (the language test checks this).
- UI changes are checked in light and dark mode and at phone width.
- Form errors show under their own field. Success messages show in the dialog.
- No invented customers, numbers or features in product copy.

## Database

- Never edit a migration that has run in production. Add a new one.
- Every new table has `workspace_id` and uses the `BelongsToWorkspace` trait.
- Personal data in a new table must be covered by export and erase in `app/Services/Privacy/PersonData.php`.
