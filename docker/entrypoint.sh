#!/bin/sh

# Set correct permissions
chown -R www-data:www-data /var/www/html/storage
chown -R www-data:www-data /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage
chmod -R 775 /var/www/html/bootstrap/cache

# Wait for MySQL to be ready
echo "Waiting for MySQL database connection..."
while ! nc -z db 3306; do
  sleep 1
done
echo "MySQL is up and running."

# Run Migrations and create caching
if [ "$APP_ENV" == "production" ]; then
    echo "Running production optimizations..."
    php artisan config:cache
    php artisan event:cache
    php artisan route:cache
    php artisan view:cache
    php artisan migrate --force
else
    echo "Running local clearing..."
    php artisan config:clear
    php artisan cache:clear
    php artisan migrate --force
    # Uncomment to auto-seed locally if desired
    # php artisan db:seed --force
fi

echo "Starting PHP-FPM..."
php-fpm
