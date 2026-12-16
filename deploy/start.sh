set -eu
: "${APP_SECRET:?Missing APP_SECRET}"
: "${DB_URL:?Missing DB_URL}"
export APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("APP_SECRET"), true));')"
php artisan migrate --force
php artisan db:seed --force
exec apache2-foreground
