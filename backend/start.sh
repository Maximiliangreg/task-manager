#!/bin/bash
set -e

echo "=== Task Manager Startup ==="

# Esperar a que PostgreSQL esté listo
echo "Waiting for PostgreSQL..."
DB_HOST="${DB_HOST:-postgres}"
DB_PORT="${DB_PORT:-5432}"
MAX_TRIES=30
TRIES=0

while ! nc -z $DB_HOST $DB_PORT; do
    TRIES=$((TRIES + 1))
    if [ $TRIES -ge $MAX_TRIES ]; then
        echo "ERROR: PostgreSQL not available after $MAX_TRIES attempts"
        exit 1
    fi
    echo "Waiting for PostgreSQL... ($TRIES/$MAX_TRIES)"
    sleep 2
done

echo "PostgreSQL is ready!"

# Configurar Apache
echo "Configuring Apache..."
echo '<VirtualHost *:80>
    DocumentRoot /var/www/html/public
    <Directory /var/www/html/public>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>' > /etc/apache2/sites-available/000-default.conf

# Permisos
chown -R www-data:www-data /var/www/html
chmod -R 755 /var/www/html/storage 2>/dev/null || true
chmod -R 755 /var/www/html/bootstrap/cache 2>/dev/null || true

# Generar APP_KEY si no existe
if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "base64:your+key+here" ]; then
    echo "Generating APP_KEY..."
    php artisan key:generate --force 2>/dev/null || true
fi

# Migraciones
echo "Running migrations..."
php artisan migrate --force 2>/dev/null || echo "Migration skipped or failed"

echo "=== Starting Apache ==="
exec apache2-foreground
