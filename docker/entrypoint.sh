#!/bin/sh
set -e

# Load helper functions if needed
# source /usr/local/bin/helpers.sh

echo "Starting Entrypoint Script..."

# 1. Ensure .env exists
if [ ! -f .env ]; then
    echo "Creating .env from .env.example..."
    cp .env.example .env
fi

# 2. Generate Application Key if not set
if ! grep -q "APP_KEY=base64:" .env || [ -z "$(grep "APP_KEY=" .env | cut -d '=' -f2)" ]; then
    echo "Generating Application Key..."
    php artisan key:generate --force
fi

# 3. Wait for Database
echo "Waiting for database connection (Host: ${DB_HOST:-db})..."
max_tries=60
count=0
until php -r "try { new PDO('mysql:host=' . getenv('DB_HOST') . ';dbname=' . getenv('DB_DATABASE'), getenv('DB_USERNAME'), getenv('DB_PASSWORD'), [PDO::ATTR_TIMEOUT => 2]); exit(0); } catch (Exception \$e) { exit(1); }" || [ $count -eq $max_tries ]; do
    sleep 2
    count=$((count + 1))
    echo "Attempt $count: Database not ready yet... (Check 'docker logs salon-db-prod' if this persists)"
done

if [ $count -eq $max_tries ]; then
    echo "ERROR: Database connection failed after $max_tries attempts."
    echo "Please check your DB_HOST, DB_DATABASE, DB_USERNAME, and DB_PASSWORD environment variables."
    exit 1
fi

echo "Database is ready!"

# 4. Set Permissions
echo "Setting permissions for storage and bootstrap/cache..."
chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache
chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# 5. Run Migrations (Central)
echo "Running central migrations..."
php artisan migrate --force

# 6. Run Tenant Migrations (if applicable)
if php artisan list | grep -q "tenants:migrate"; then
    echo "Running tenant migrations..."
    php artisan tenants:migrate --force
fi

# 7. Seed (optional - usually only once)
# php artisan db:seed --force

# 8. Optimize Performance
echo "Optimizing Laravel for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

echo "Entrypoint Script Completed. Starting Application..."

exec "$@"
