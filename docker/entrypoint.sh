#!/bin/sh
set -e

php artisan config:cache
php artisan view:cache

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    attempt=1
    until php artisan migrate --force; do
        if [ "$attempt" -ge 30 ]; then
            echo "Database was not ready after 30 attempts." >&2
            exit 1
        fi
        attempt=$((attempt + 1))
        sleep 2
    done
fi

exec apache2-foreground
