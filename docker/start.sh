#!/usr/bin/env bash
# Konteinera starts (Render): ports → migrācijas → demo dati (ja DB tukša) → Apache
set -e
PORT="${PORT:-10000}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

php bin/migrate.php
if [ "${SEED_DEMO:-true}" = "true" ]; then
  php bin/seed.php
fi
# PHP žurnāls uz konteinera stderr (redzams Render Logs)
ln -sf /dev/stderr storage/logs/php-error.log
chown -R www-data:www-data public/uploads storage
exec apache2-foreground
