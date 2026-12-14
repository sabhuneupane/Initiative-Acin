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
