#!/bin/bash
set -e

# Only replace $PORT, not nginx variables like $uri
sed "s/\${PORT}/${PORT:-8080}/g" /etc/nginx/nginx.conf.template > /etc/nginx/nginx.conf

php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan migrate --force

php-fpm -D

echo "Starting nginx on port ${PORT}..."
exec nginx -g "daemon off;"