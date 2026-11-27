# UniSys

New unified Laravel rebuild for the university system.

## Portals

- HRMS: `/hrms`
- eACADEMIC Admin: `/eacademic/admin`
- eACADEMIC HEPA: `/eacademic/hepa`
- eACADEMIC Student: `/eacademic/student`

## Architecture rule

- `app/Portals/` and `resources/js/Portals/` contain portal-specific controllers, requests, pages, layouts, and UI.
- `app/Domains/` contains reusable business logic, models, policies, actions, and services.
- `app/Shared/` and `resources/js/Shared/` contain cross-portal shared code.

Do not duplicate business rules inside portal folders. Put rules in Domains and let portals call them.

## Stack

- Laravel 13
- PHP 8.3+
- Inertia.js
- Vue 3
- TypeScript
- Tailwind CSS 4
- Vite

## Deploy the demo to Vercel

1. Import the GitHub repository in Vercel and keep the root directory at the repository root.
2. Generate a key with `php artisan key:generate --show`. Add it as `APP_KEY` in Vercel for the Production and Preview environments.
3. Deploy. `vercel.json` selects the PHP 8.5 community runtime. Its Composer build hook runs Vite and seeds a fresh SQLite database.

Sign in at `/login` with `admin@example.test` for HRMS, eACADEMIC Admin, and HEPA, or `student@example.test` for the student portal. Both accounts use the demo password `admin123`.

Sessions use encrypted cookies. Each function instance starts with the seeded SQLite database and writes to temporary storage. Edits can reset when Vercel starts another instance or redeploys. Demo accounts are read-only and online payment is disabled. Student payables include sample fees and a downloadable receipt.

## Local commands

```bash
composer install
npm install
php artisan serve
npm run dev
```

Build check:

```bash
php artisan about
npm run build
php artisan test
```
