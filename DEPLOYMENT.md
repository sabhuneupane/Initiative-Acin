# ACIN Deployment Guide

The site has two parts:

- **Static frontend on Vercel** (`*.html` + `vercel.json`) — the public site
  currently live at https://initiative-acin.vercel.app
- **Laravel site + admin panel** (this codebase) — public pages served from
  the database, with an admin panel at `/admin`. It needs PHP hosting with a
  database; Vercel does not run Laravel.

Once the Laravel version is hosted and checked, point the domain
(`accountabilityinitiative.com.np`) at it and retire the static copy.

## Admin panel

- Sign in at `/login`, then use `/admin`.
- Only users with `is_admin = 1` can open the admin panel. Public
  registration is disabled.
- Manage: Services, Expertise/Sectors, Projects, Clients, Team, Publications,
  News, Events, Gallery, Testimonials, homepage statistics, categories, and
  contact inquiries (submitted from the contact form).
- Uploaded images/PDFs are stored on the `public` disk
  (`storage/app/public`, served via `php artisan storage:link`). On hosts
  with ephemeral disks, attach a persistent volume or switch
  `FILESYSTEM_DISK` to S3-compatible storage.

## Option A: Docker host (Render, Railway, Fly.io, VPS)

A `Dockerfile` is included. It builds the Vite assets, installs PHP
dependencies, runs migrations on start, and serves the app with Apache.

Required environment variables:

```
APP_NAME=ACIN
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:...        # generate once: php artisan key:generate --show
APP_URL=https://your-domain
DB_CONNECTION=mysql       # or pgsql
DB_HOST=...
DB_PORT=3306
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...
ADMIN_NAME="ACIN Admin"
ADMIN_EMAIL=you@example.com
ADMIN_PASSWORD=<strong password>
SEED_DATABASE=true        # first deploy only; seeds content + admin account
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

After the first deploy, set `SEED_DATABASE=false` (seeding is idempotent, but
it would overwrite content edits made in the admin panel). Change the admin
password after first sign-in and remove `ADMIN_PASSWORD` from the host.

## Option B: Shared PHP hosting (cPanel etc.)

1. Set the document root to `public/`.
2. Copy `.env.example` to `.env`; set `APP_ENV=production`,
   `APP_DEBUG=false`, `APP_URL=https://your-domain`, the `DB_*` (MySQL)
   variables, and `ADMIN_EMAIL` / `ADMIN_PASSWORD`.
3. Run `composer install --no-dev --optimize-autoloader`.
4. Run `npm install && npm run build` (or upload a pre-built `public/build`).
5. Run `php artisan key:generate`.
6. Run `php artisan migrate --force`.
7. Run `php artisan db:seed --force` (first deploy only).
8. Run `php artisan storage:link`.
9. Run `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
10. Make `storage/` and `bootstrap/cache/` writable by the web server.
11. Enable HTTPS (Let's Encrypt).
12. Back up the database and `storage/app/public` regularly.

## Local development

```
composer install
cp .env.example .env
php artisan key:generate
# set ADMIN_EMAIL / ADMIN_PASSWORD in .env
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Then open http://localhost:8000 and sign in at `/login` for the admin panel.
SQLite works locally with the defaults in `.env.example`.
