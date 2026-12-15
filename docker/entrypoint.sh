#!/bin/sh
set -e
cd "$(dirname "$0")/.."

PORT="${PORT:-10000}"

if [ -z "$APP_KEY" ] && [ -n "$APP_KEY_SEED" ]; then
    # Stable key derived from a secret kept in the host's settings, so sessions and encrypted data survive restarts.
    export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256", getenv("APP_KEY_SEED"), true));')"
fi
if [ -z "$APP_KEY" ]; then
    export APP_KEY="$(php artisan key:generate --show --no-ansi)"
fi
if [ -z "$APP_URL" ] && [ -n "$RENDER_EXTERNAL_URL" ]; then
    export APP_URL="$RENDER_EXTERNAL_URL"
fi

if [ "$HIZFLOW_PUBLIC_DEMO" = "true" ]; then
    # Public demo: fresh demo data on every start.
    php artisan hizflow:demo-reset --no-interaction
else
    # Real deployment: only bring the tables up to date, never touch the data.
    php artisan migrate --force --no-interaction
fi

# CRM retries every minute, and the daily reset at 03:00, both need the scheduler.
php artisan schedule:work --no-interaction >/dev/null 2>&1 &

# PHP's built-in server with several workers, so one slow request does not hold up the rest, and a router that sends the
# hashed build files with a long cache header (see docker/router.php).
export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-3}"
exec php -d variables_order=EGPCS -S 0.0.0.0:"$PORT" -t public docker/router.php
