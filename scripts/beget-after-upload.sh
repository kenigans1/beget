#!/bin/bash
set -e
export PATH=/usr/local/php/cgi/8.3/bin/:$PATH

cd "$(dirname "$0")"

echo "==> public_html -> public"
rm -rf public_html
ln -s public public_html

echo "==> База SQLite"
if [ ! -f database/database.sqlite ]; then
  touch database/database.sqlite
  php artisan migrate --force
  php artisan db:seed --force
fi
chmod 664 database/database.sqlite 2>/dev/null || true

echo "==> Права"
chmod -R 775 storage bootstrap/cache

echo "==> Кэш Laravel (сначала сброс — иначе останется путь с Windows)"
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Готово. Откройте сайт в браузере."
