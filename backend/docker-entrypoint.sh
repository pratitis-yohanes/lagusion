#!/bin/sh
set -e

echo "=== Lagu Sion Digital - Starting ==="

# Wait for PostgreSQL to be ready
echo "Waiting for PostgreSQL..."
until php artisan tinker --execute="DB::connection()->getPdo();" 2>/dev/null; do
    sleep 2
done
echo "PostgreSQL is ready!"

# Generate key if not set
php artisan key:generate --force --no-interaction 2>/dev/null || true

# Run migrations
echo "Running migrations..."
php artisan migrate --force --no-interaction

# Seed database (only if songs table is empty)
SONG_COUNT=$(php artisan tinker --execute="echo App\Models\Song::count();" 2>/dev/null || echo "0")
if [ "$SONG_COUNT" = "0" ] || [ -z "$SONG_COUNT" ]; then
    echo "Seeding database..."
    php artisan db:seed --force --no-interaction
fi

# Create storage link
php artisan storage:link 2>/dev/null || true

# Cache config and routes for production
if [ "$APP_ENV" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

echo "=== Application ready! ==="

exec "$@"
