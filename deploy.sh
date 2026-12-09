#!/usr/bin/env bash
# Deploy / update SIREKAM di VPS, di belakang reverse-proxy server-infra
# (https://sirekam.ichsnarrzq.my.id).
#   ./deploy.sh           build ulang image, jalankan container, migrasi database
#   ./deploy.sh --seed    sama seperti di atas + isi role, master data, akun & data demo (sekali saja)
#
# Prasyarat dari server-infra: network app-network, postgres-main berisi
# database + user sirekam, folder storage, sertifikat, dan conf.d/sirekam.conf.
# Pemasangan pertama cukup lewat server-infra/scripts/11-sirekam.sh.
set -euo pipefail
cd "$(dirname "$0")"

COMPOSE="docker compose -f docker-compose.prod.yml"

if [ ! -f .env ]; then
    cp .env.production.example .env
    chmod 600 .env
    echo ">> .env dibuat. Isi DB_PASSWORD (password user sirekam di postgres-main), lalu jalankan ./deploy.sh lagi."
    exit 1
fi

if grep -q '^DB_PASSWORD=GANTI_DENGAN_PASSWORD_KUAT' .env; then
    echo ">> Ubah DB_PASSWORD di .env terlebih dahulu."
    exit 1
fi

if grep -q '^APP_KEY=$' .env; then
    sed -i "s|^APP_KEY=$|APP_KEY=base64:$(openssl rand -base64 32)|" .env
    echo ">> APP_KEY dibuat."
fi

if ! docker network inspect app-network >/dev/null 2>&1; then
    echo ">> Network app-network belum ada. Pasang server-infra dulu (scripts/02-folder.sh)."
    exit 1
fi

if [ "$(docker inspect -f '{{.State.Running}}' postgres-main 2>/dev/null)" != true ]; then
    echo ">> postgres-main tidak jalan. Nyalakan: cd /opt/infra/postgres && docker compose up -d"
    exit 1
fi

STORAGE_DIR=$(grep '^SIREKAM_STORAGE_DIR=' .env | cut -d= -f2- || true)
STORAGE_DIR=${STORAGE_DIR:-/opt/data/sirekam/storage}
if [ ! -d "$STORAGE_DIR" ]; then
    echo ">> $STORAGE_DIR belum ada. Buat: install -d -m 0755 -o 82 -g 82 $STORAGE_DIR"
    exit 1
fi

$COMPOSE build
$COMPOSE up -d --remove-orphans

$COMPOSE exec -T app php artisan migrate --force --no-interaction

if [ "${1:-}" = "--seed" ]; then
    $COMPOSE exec -T app php artisan db:seed --force --no-interaction
    $COMPOSE exec -T app php artisan db:seed --class=DemoSeeder --force --no-interaction
    echo ">> PERHATIAN: akun demo berpassword \"password\" dan situs ini publik. Ganti password-nya segera."
fi

$COMPOSE ps
echo ">> Selesai. Buka $(grep '^APP_URL=' .env | cut -d= -f2-)"
