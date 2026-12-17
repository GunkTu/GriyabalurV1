#!/usr/bin/env bash
# Update situs di server setelah `git push` dari komputer pengembangan.
# Tidak menyentuh .env, database, maupun public/uploads.
set -euo pipefail

cd "$(dirname "$0")"

git pull --ff-only
composer install --no-dev --optimize-autoloader
# CSS/JS (public/build) sudah dibangun di komputer pengembangan dan ikut di Git,
# jadi server tidak butuh Node.js.
php artisan migrate --force
php artisan optimize

# Sesuaikan nama layanan dengan versi PHP di server (php8.3-fpm, php8.4-fpm, ...)
sudo systemctl reload php8.3-fpm

echo "Selesai."
