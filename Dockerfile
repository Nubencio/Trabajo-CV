FROM php:8.5-cli

RUN apt-get update && apt-get install -y --no-install-recommends git unzip libzip-dev \
    && docker-php-ext-install pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN mkdir -p storage/app/private storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 8000
CMD ["sh", "-c", "mkdir -p storage/app/private storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache; if [ ! -f .env ]; then cp .env.example .env; fi; composer install --no-interaction --prefer-dist; grep -q '^APP_KEY=base64:.' .env || php artisan key:generate --force; grep -q '^JWT_SECRET=.' .env || php artisan jwt:secret --force; php artisan migrate --seed --force; php artisan serve --host=0.0.0.0 --port=8000"]
