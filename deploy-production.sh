#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")"

echo "=== Starting production deployment for Fashion & F&B Festival ==="

echo "[1/8] Installing Composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev

echo "[2/8] Running database migrations..."
php artisan migrate --force

echo "[3/8] Running database seeder..."
php artisan db:seed

echo "[4/8] Creating storage link..."
php artisan storage:link

echo "[5/8] Clearing caches..."
php artisan optimize:clear
php artisan view:cache
php artisan config:cache
php artisan route:cache

echo "[6/8] Running tests..."
php artisan test

echo "[7/8] Checking admin routes..."
php artisan route:list --path=admin/registrations

echo "[8/8] Deployment finished successfully."
