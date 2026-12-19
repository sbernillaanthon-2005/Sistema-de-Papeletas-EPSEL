#!/bin/sh
set -eu
: "${APP_KEY:?Configura APP_KEY en Railway}"
: "${DB_HOST:?Configura DB_HOST en Railway}"
: "${REVERB_APP_SECRET:?Configura REVERB_APP_SECRET en Railway}"
: "${PORT:=8080}"
: "${REVERB_APP_ID:=epsel}"
: "${REVERB_APP_KEY:=epsel-railway}"
: "${REVERB_HOST:=127.0.0.1}"
: "${REVERB_PORT:=8080}"
: "${REVERB_SCHEME:=http}"
export PORT REVERB_APP_ID REVERB_APP_KEY REVERB_HOST REVERB_PORT REVERB_SCHEME
mkdir -p storage/app/private storage/app/public storage/app/private/backups/automatic \
    storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
chown -R www-data:www-data storage bootstrap/cache
envsubst '${PORT}' < /etc/nginx/templates/epsel.conf.template > /etc/nginx/conf.d/epsel.conf
php artisan optimize
php artisan migrate --force
php artisan epsel:bootstrap-admin
exec supervisord -c /etc/supervisor/conf.d/epsel.conf
