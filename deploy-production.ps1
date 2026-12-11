$ErrorActionPreference = 'Stop'

$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $projectRoot

Write-Host "=== Starting production deployment for Fashion & F&B Festival ===" -ForegroundColor Cyan

Write-Host "[1/8] Installing Composer dependencies..." -ForegroundColor Yellow
composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev

Write-Host "[2/8] Running database migrations..." -ForegroundColor Yellow
php artisan migrate --force

Write-Host "[3/8] Running database seeder..." -ForegroundColor Yellow
php artisan db:seed

Write-Host "[4/8] Creating storage link..." -ForegroundColor Yellow
php artisan storage:link

Write-Host "[5/8] Clearing caches..." -ForegroundColor Yellow
php artisan optimize:clear
php artisan view:cache
php artisan config:cache
php artisan route:cache

Write-Host "[6/8] Running unit/feature tests..." -ForegroundColor Yellow
php artisan test

Write-Host "[7/8] Checking key routes..." -ForegroundColor Yellow
php artisan route:list --path=admin/registrations

Write-Host "[8/8] Deployment finished successfully." -ForegroundColor Green
