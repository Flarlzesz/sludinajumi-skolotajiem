# ---------- 1) CSS būvēšana ----------
FROM node:20-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json tailwind.config.js ./
RUN npm ci --no-audit --no-fund
COPY resources ./resources
COPY app ./app
COPY public/assets/js ./public/assets/js
RUN npm run build:css

# ---------- 2) PHP + Apache ----------
FROM php:8.3-apache
RUN apt-get update && apt-get install -y --no-install-recommends \
        libpq-dev libjpeg62-turbo-dev libpng-dev libwebp-dev libfreetype6-dev libicu-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql gd intl opcache \
    && a2enmod rewrite headers expires deflate \
    && rm -rf /var/lib/apt/lists/*

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-app.ini

WORKDIR /var/www/html
COPY . .
COPY --from=assets /app/public/assets/css/app.css public/assets/css/app.css
RUN mkdir -p storage/logs public/uploads && chown -R www-data:www-data storage public/uploads

ENV PORT=10000
EXPOSE 10000
CMD ["bash", "docker/start.sh"]
