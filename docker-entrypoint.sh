#!/bin/sh
set -e

# Ensure SQLite database exists if using sqlite
if [ "$DB_CONNECTION" = "sqlite" ]; then
    if [ ! -f "$DB_DATABASE" ]; then
        echo "Creating SQLite database at $DB_DATABASE"
        touch "$DB_DATABASE"
        chown www-data:www-data "$DB_DATABASE"
    fi
fi

# Cache configuration, routes, and views
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations (force for production)
php artisan migrate --force

# Link storage
php artisan storage:link --force

# Execute the main command
exec "$@"
