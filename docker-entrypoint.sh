#!/bin/sh
set -e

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
