#!/bin/bash
set -e

# Substitute PORT into nginx config
export DOLLAR='$'
envsubst '${PORT}' < /etc/nginx/nginx.conf.template > /etc/nginx/nginx.conf

# Clear config cache and re-cache with runtime env vars
php artisan config:clear
php artisan config:cache

# Run migrations
php artisan migrate --force

# Start PHP-FPM in background
php-fpm -D

echo "Starting nginx on port ${PORT}..."

# Start Nginx in foreground
exec nginx -g "daemon off;"
