#!/bin/sh
set -e

# storage/ di-bind mount dari host (SIREKAM_STORAGE_DIR, mis. /opt/data/sirekam/storage)
# dan mulanya kosong: buat struktur yang dibutuhkan Laravel. Folder host harus
# milik UID 82 (www-data image ini).
if ! mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs; then
    echo "storage/ tidak bisa ditulis oleh $(id -un) (UID $(id -u)). Di host: chown -R 82:82 <SIREKAM_STORAGE_DIR>" >&2
    exit 1
fi

# Cache config, route, view, dan event dengan nilai .env terbaru setiap container start.
php artisan optimize --no-interaction

exec "$@"
