FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
    git curl libpng-dev libonig-dev libxml2-dev zip unzip nginx gettext-base \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN mkdir -p bootstrap/cache storage/framework/cache storage/framework/sessions storage/framework/views storage/logs \
    && chmod -R 777 bootstrap/cache storage

RUN composer install --optimize-autoloader --no-dev

RUN cp .env.example .env \
    && php artisan key:generate \
    && php artisan config:cache \
    && php artisan route:cache \
    && php artisan view:cache

# Nginx template that uses $PORT at runtime
COPY docker/nginx.conf.template /etc/nginx/nginx.conf.template

# Startup script
COPY docker/start.sh /app/start.sh
RUN chmod +x /app/start.sh

# Railway injects PORT env var (default 8080 if not set)
ENV PORT=8080

EXPOSE 8080

CMD ["/app/start.sh"]
