# Neural Soft website: standing rules

- Stack: Laravel 13, PHP 8.4, Blade (MVC, no SPA), MySQL 8, Vite, Tailwind CSS v4, Alpine.js.
- The spec is `MASTER_PROMPT.md`. Exact design values are in `design/tokens.md`. Screenshots are in `design/screenshots/`.
- Before writing or changing any section's UI, open its screenshot. After building it, compare at 1440px.
- Work phase by phase. Run tests and build after each phase, report, and wait for approval.
- Do not add packages without saying why. Do not invent logos or brand marks; list gaps in `design/MISSING.md`.
- Check official docs before using version-specific APIs.
- Never commit `.env` or admin credentials.
