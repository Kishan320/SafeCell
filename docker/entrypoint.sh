#!/bin/sh
set -eu

# Bind Nginx to the platform-assigned PORT (defaults to 80)
PORT="${PORT:-80}"
echo "Configuring Nginx to listen on 0.0.0.0:${PORT}..."
sed "s/__PORT__/${PORT}/g" /etc/nginx/sites-available/default.template > /etc/nginx/sites-available/default
ln -sfn /etc/nginx/sites-available/default /etc/nginx/sites-enabled/default

# Ensure required writable Laravel directories exist
mkdir -p /var/www/html/storage/app/public \
         /var/www/html/storage/app/private \
         /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache \
         /var/www/html/database

# Ensure public/storage symlink points to storage/app/public
rm -rf /var/www/html/public/storage 2>/dev/null || true
ln -sfn /var/www/html/storage/app/public /var/www/html/public/storage

# Bootstrap .env only when missing and APP_KEY is not already injected via env
if [ ! -f /var/www/html/.env ] && [ -z "${APP_KEY:-}" ]; then
    if [ -f /var/www/html/.env.example ]; then
        echo "No .env or APP_KEY detected; initializing .env from .env.example..."
        cp /var/www/html/.env.example /var/www/html/.env
        if [ "${APP_ENV:-}" = "production" ]; then
            sed -i 's/^APP_DEBUG=true/APP_DEBUG=false/' /var/www/html/.env
        fi
    fi
    php artisan key:generate --force --no-interaction
fi

# Resolve effective DB_CONNECTION and APP_ENV from env or .env
EFFECTIVE_DB_CONNECTION="${DB_CONNECTION:-}"
if [ -z "${EFFECTIVE_DB_CONNECTION}" ] && [ -f /var/www/html/.env ]; then
    EFFECTIVE_DB_CONNECTION="$(grep -E '^DB_CONNECTION=' /var/www/html/.env | tail -n 1 | cut -d '=' -f2- | tr -d "\"'\r" || true)"
fi
EFFECTIVE_DB_CONNECTION="${EFFECTIVE_DB_CONNECTION:-sqlite}"

EFFECTIVE_APP_ENV="${APP_ENV:-}"
if [ -z "${EFFECTIVE_APP_ENV}" ] && [ -f /var/www/html/.env ]; then
    EFFECTIVE_APP_ENV="$(grep -E '^APP_ENV=' /var/www/html/.env | tail -n 1 | cut -d '=' -f2- | tr -d "\"'\r" || true)"
fi
EFFECTIVE_APP_ENV="${EFFECTIVE_APP_ENV:-production}"

# Create SQLite database file if using sqlite and missing
if [ "${EFFECTIVE_DB_CONNECTION}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-}"
    if [ -z "${DB_FILE}" ] && [ -f /var/www/html/.env ]; then
        DB_FILE="$(grep -E '^DB_DATABASE=' /var/www/html/.env | tail -n 1 | cut -d '=' -f2- | tr -d "\"'\r" || true)"
    fi
    DB_FILE="${DB_FILE:-/var/www/html/database/database.sqlite}"
    if [ ! -f "${DB_FILE}" ]; then
        mkdir -p "$(dirname "${DB_FILE}")"
        touch "${DB_FILE}"
    fi
fi

# Run migrations unless explicitly disabled
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    echo "Running database migrations..."
    php artisan migrate --force --no-interaction || echo "Warning: database migration skipped or failed."
fi

# Optionally run seeders when explicitly requested
if [ "${RUN_SEEDERS:-false}" = "true" ]; then
    echo "Running database seeders..."
    php artisan db:seed --force --no-interaction || echo "Warning: database seeding skipped or failed."
fi

# Cache framework bootstrap files in production
if [ "${EFFECTIVE_APP_ENV}" = "production" ]; then
    echo "Caching Laravel config, routes, and views for production..."
    php artisan config:cache --no-interaction || true
    php artisan route:cache --no-interaction || true
    php artisan view:cache --no-interaction || true
else
    php artisan optimize:clear --no-interaction || true
fi

# Ensure www-data owns runtime-writable directories after artisan boot commands
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

exec "$@"
