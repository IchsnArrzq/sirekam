#!/bin/sh
set -e

# vendor/ berada di named volume (bind mount drive Windows terlalu lambat untuk ribuan file).
# Install otomatis saat volume masih kosong, mis. setelah clone pertama.
if [ ! -f vendor/autoload.php ]; then
    composer install --no-interaction --prefer-dist --no-progress
fi

exec "$@"
