#!/usr/bin/env bash
# Render passes the port to bind via $PORT (default 10000).
set -euo pipefail

PORT="${PORT:-10000}"

# Apache must listen on Render's port
sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
if [ -f /etc/apache2/sites-available/000-default.conf ]; then
  sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" \
    /etc/apache2/sites-available/000-default.conf
fi

# Silence the "Could not reliably determine the server's FQDN" warning
grep -q "^ServerName" /etc/apache2/apache2.conf || echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Make sure CodeIgniter can always write
mkdir -p /var/www/html/writable/cache /var/www/html/writable/session \
         /var/www/html/writable/logs /var/www/html/writable/uploads
chown -R www-data:www-data /var/www/html/writable || true

echo "Starting Apache on port ${PORT} ..."
exec apache2-foreground
