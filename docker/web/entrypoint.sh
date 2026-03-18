#!/bin/bash

# Navigate to the backend directory
cd /var/www/backend 
# Install Composer dependencies if not already done
composer install --no-interaction --prefer-dist
# Install NPM dependencies for backend
npm install
# Run Migrations
php artisan migrate --force
# Create symbolic link for storage
php artisan storage:link --quiet

# Navigate to the frontend directory
cd /var/www/frontend 
# Install NPM dependencies for frontend
npm install

# Set permissions for backend
chmod -R 775 /var/www/backend/storage /var/www/backend/bootstrap/cache
chown -R www-data:www-data /var/www/backend/storage /var/www/backend/bootstrap/cache

# Start Supervisor to manage processes
exec /usr/bin/supervisord
