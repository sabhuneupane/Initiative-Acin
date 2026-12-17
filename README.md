# ACIN Website – Laravel Application

Accountability Initiative Pvt. Ltd. (ACIN) website.

## Requirements
- PHP 8.3+
- Composer
- MySQL 8.0+

## Installation
1. Copy `.env.example` to `.env` and configure MySQL credentials.
2. Run `composer install`.
3. Generate key: `php artisan key:generate`.
4. Create database `acin_website`.
5. Set `ADMIN_EMAIL` and `ADMIN_PASSWORD` in `.env` for the first admin account.
6. Run migrations and seed content: `php artisan migrate --seed`.
7. Build assets: `npm install && npm run build`.
8. Serve: `php artisan serve`.

## Admin panel

Sign in at `/login` and manage the site at `/admin`: services, expertise,
projects, clients, team, publications, news, events, gallery, testimonials,
homepage statistics and contact inquiries. Only users flagged `is_admin` can
access it; public registration is disabled. See `DEPLOYMENT.md` for hosting.

## Structure
- `app/Http/Controllers/Frontend` – public site controllers
- `app/Http/Controllers/Admin` – admin controllers
- `resources/views/layouts`, `components`, `frontend`, `admin`

## Static frontend on Vercel

The public site at https://initiative-acin.vercel.app is the static frontend in
the repository root (`index.html`, `about.html`, `services.html`, and the other
`*.html` pages), styled by `public/css/style.css` and `public/js/main.js`, with
images in `public/images/`. `vercel.json` allowlists those HTML pages and assets
for `@vercel/static`; anything not listed there is not deployed.

Page content is drawn from the company profile in `profile/`. The static
contact form opens the visitor's email app addressed to
info@accountabilityinitiative.com.np. The Laravel application serves the same
pages from the database — with a working contact form and admin panel — and
is ready to host on PHP hosting (see `DEPLOYMENT.md`); once it is live on the
custom domain, the static copy can be retired.
