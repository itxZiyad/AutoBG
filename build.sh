#!/usr/bin/env bash
# exit on error
set -o errexit

# Install dependencies
composer install --no-dev --optimize-autoloader --no-interaction

# Create SQLite database if it doesn't exist
touch database/database.sqlite

# Set proper permissions
chmod -R 775 storage bootstrap/cache
chmod 664 database/database.sqlite

# Clear and cache config
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Cache for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run migrations
php artisan migrate --force --no-interaction

# Create storage link
php artisan storage:link || true

echo "Build completed successfully!"
