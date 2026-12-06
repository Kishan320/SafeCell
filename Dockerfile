# syntax=docker/dockerfile:1

# ==========================================
# Stage 1: Build Frontend Assets (Vite + Vue)
# ==========================================
FROM node:22-bookworm-slim AS frontend

WORKDIR /app

COPY package.json package-lock.json .npmrc ./
RUN npm ci --no-audit --no-fund

COPY vite.config.js ./
COPY resources ./resources
COPY public ./public

RUN npm run build

# ==========================================
# Stage 2: Production PHP 8.4 + Nginx + FPM
# ==========================================
FROM php:8.4-fpm-bookworm

LABEL maintainer="SafeCell Team"
LABEL description="SafeCell Laravel 12 + Vue 3 Application Container"

ENV DEBIAN_FRONTEND=noninteractive \
    COMPOSER_ALLOW_SUPERUSER=1

# Install system dependencies, Nginx, Supervisor, and PHP extension build libs
RUN apt-get update && apt-get install -y --no-install-recommends \
    nginx \
    supervisor \
    curl \
    unzip \
    zip \
    ca-certificates \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    libzip-dev \
    libicu-dev \
    libxml2-dev \
    libonig-dev \
    libcurl4-openssl-dev \
    libpq-dev \
    libsqlite3-dev \
    && rm -rf /var/lib/apt/lists/*

# Configure and install required PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        exif \
        gd \
        intl \
        mysqli \
        opcache \
        pcntl \
        pdo_mysql \
        pdo_pgsql \
        zip \
    && for ext in curl dom fileinfo mbstring pdo_sqlite; do \
        php -m | grep -qi "^${ext}$" || docker-php-ext-install -j"$(nproc)" "${ext}"; \
    done

# Install phpredis extension
RUN pecl install redis \
    && docker-php-ext-enable redis \
    && rm -rf /tmp/pear

# Install Composer 2
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install PHP production dependencies first for Docker layer caching
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-autoloader \
    --prefer-dist \
    --no-interaction \
    --no-progress

# Copy application code
COPY . .

# Copy compiled Vite assets from Stage 1
COPY --from=frontend /app/public/build ./public/build

# Ensure writable directories exist, clear stale cache, optimize autoloader, and link storage
RUN mkdir -p \
        storage/app/public \
        storage/app/private \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
        database \
        /var/log/supervisor \
    && rm -f bootstrap/cache/*.php \
    && composer dump-autoload --optimize --no-dev --no-interaction \
    && rm -rf public/storage \
    && ln -s /var/www/html/storage/app/public public/storage

# Copy PHP, PHP-FPM, Nginx, Supervisor, and Entrypoint configurations
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-safecell.ini
COPY docker/php-fpm.conf /usr/local/etc/php-fpm.d/zz-safecell.conf
COPY docker/nginx.conf.template /etc/nginx/sites-available/default.template
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh

RUN chmod +x /usr/local/bin/entrypoint.sh \
    && rm -f /etc/nginx/sites-enabled/default \
    && cp /etc/nginx/sites-available/default.template /etc/nginx/sites-available/default \
    && sed -i 's/__PORT__/80/g' /etc/nginx/sites-available/default \
    && ln -s /etc/nginx/sites-available/default /etc/nginx/sites-enabled/default \
    && nginx -t \
    && php-fpm -t \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Default port; overridden dynamically at runtime via $PORT
EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=15s --retries=3 \
    CMD curl -fsS "http://127.0.0.1:${PORT:-80}/up" || exit 1

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
