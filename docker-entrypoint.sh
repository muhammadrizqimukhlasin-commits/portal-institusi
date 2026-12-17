#!/bin/sh
set -eu

RUNTIME_DIR="${LARAVEL_RUNTIME_DIR:-/tmp/laravel}"

mkdir -p \
    "$RUNTIME_DIR/views" \
    "$RUNTIME_DIR/cache" \
    "$RUNTIME_DIR/sessions" \
    "$RUNTIME_DIR/logs" \
    "$RUNTIME_DIR/bootstrap-cache"

# Semua path cache Laravel harus berada di /tmp karena filesystem Vercel read-only.
export LARAVEL_RUNTIME_DIR="$RUNTIME_DIR"
export VIEW_COMPILED_PATH="$RUNTIME_DIR/views"
export APP_PACKAGES_CACHE="$RUNTIME_DIR/bootstrap-cache/packages.php"
export APP_SERVICES_CACHE="$RUNTIME_DIR/bootstrap-cache/services.php"
export APP_CONFIG_CACHE="$RUNTIME_DIR/bootstrap-cache/config.php"
export APP_ROUTES_CACHE="$RUNTIME_DIR/bootstrap-cache/routes.php"
export APP_EVENTS_CACHE="$RUNTIME_DIR/bootstrap-cache/events.php"

# Vercel menangkap log runtime dari stdout/stderr.
export LOG_CHANNEL=stderr
export LOG_LEVEL="${LOG_LEVEL:-info}"

if [ -z "${APP_KEY:-}" ]; then
    echo "ERROR: APP_KEY belum diset di environment Vercel." >&2
    exit 1
fi

if [ -z "${APP_URL:-}" ]; then
    host="${VERCEL_PROJECT_PRODUCTION_URL:-${VERCEL_URL:-}}"
    if [ -n "$host" ]; then
        case "$host" in
            http://*|https://*) APP_URL="$host" ;;
            *) APP_URL="https://$host" ;;
        esac
        export APP_URL
    fi
fi

cd /app

# Cache dibuat ulang per instance karena /tmp tidak dipakai bersama antar instance.
if ! php artisan optimize --no-interaction; then
    echo "WARNING: php artisan optimize gagal; melanjutkan tanpa cache." >&2
fi

exec "$@"
