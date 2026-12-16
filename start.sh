set -eu
export APP_KEY="$(php -r 'echo "base64:".base64_encode(random_bytes(32));')"
php artisan migrate --force
php artisan db:seed --force
exec php -S 0.0.0.0:8000 -t public public/index.php
