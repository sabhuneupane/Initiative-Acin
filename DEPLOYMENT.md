# ACIN Deployment Guide

1. Set document root to `public/`.
2. Copy `.env.example` to `.env`, set APP_ENV=production, APP_DEBUG=false, APP_URL=https://domain.
3. Configure DB_* and MAIL_* variables.
4. Run `composer install --no-dev --optimize-autoloader`.
5. Run `php artisan key:generate`.
6. Run `php artisan migrate --force`.
7. Run `php artisan storage:link`.
8. Run `php artisan config:cache && php artisan route:cache && php artisan view:cache`.
9. Set permissions: storage/, bootstrap/cache/ writable.
10. Configure HTTPS via Let's Encrypt.
11. Set up cron: `* * * * * php artisan schedule:run`.
12. Backup DB daily via mysqldump.
13. Create admin user via tinker.