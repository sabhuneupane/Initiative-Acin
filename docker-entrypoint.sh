#!/bin/sh
set -e
cd /var/www/html
# Respect the port assigned by the host (Render/Railway set $PORT).
if [ -n "$PORT" ]; then
  sed -ri "s/Listen 80/Listen $PORT/" /etc/apache2/ports.conf
  sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:$PORT>/" /etc/apache2/sites-available/000-default.conf
fi
php artisan storage:link || true
php artisan migrate --force
if [ "$SEED_DATABASE" = "true" ]; then
  php artisan db:seed --force
fi
php artisan config:cache
php artisan route:cache
php artisan view:cache
exec "$@"
