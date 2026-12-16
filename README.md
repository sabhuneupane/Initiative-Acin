# ACIN Website – Laravel Application

Accountability Initiative Pvt. Ltd. (ACIN) website.

## Requirements
- PHP 8.4+
- Composer
- MySQL 8.0+

## Installation
1. Copy `.env.example` to `.env` and configure MySQL credentials.
2. Run `composer install`.
3. Generate key: `php artisan key:generate`.
4. Create database `acin_website`.
5. Run migrations: `php artisan migrate`.
6. Serve: `php artisan serve`.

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

Page content is drawn from the company profile in `profile/`. The contact form
opens the visitor's email app addressed to
info@accountabilityinitiative.com.np — there is no form backend on the static
site. The Laravel application above remains the codebase for a future
database-backed version with an admin panel.
