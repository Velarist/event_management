#!/bin/bash

set -e

echo "==> [Railway] Starting deployment setup..."

# -----------------------------------------------------------------------
# Deteksi DB credentials dari berbagai format env var Railway:
#   - MYSQLHOST / MYSQLPORT / MYSQLDATABASE / MYSQLUSER / MYSQLPASSWORD
#   - MYSQL_HOST / MYSQL_PORT / MYSQL_DATABASE / MYSQL_USER / MYSQL_PASSWORD
#   - DATABASE_URL  (mysql://user:pass@host:port/db)
# -----------------------------------------------------------------------
echo "==> [Railway] Detecting database credentials..."

# Coba semua kemungkinan nama variabel Railway
_DB_HOST="${MYSQLHOST:-${MYSQL_HOST:-${DB_HOST:-}}}"
_DB_PORT="${MYSQLPORT:-${MYSQL_PORT:-${DB_PORT:-3306}}}"
_DB_DATABASE="${MYSQLDATABASE:-${MYSQL_DATABASE:-${DB_DATABASE:-event_management}}}"
_DB_USERNAME="${MYSQLUSER:-${MYSQL_USER:-${MYSQL_USERNAME:-${DB_USERNAME:-root}}}}"
_DB_PASSWORD="${MYSQLPASSWORD:-${MYSQL_PASSWORD:-${DB_PASSWORD:-}}}"

# Fallback: parse DATABASE_URL jika variabel individual tidak ada
if [ -z "$_DB_HOST" ] && [ -n "$DATABASE_URL" ]; then
  echo "==> [Railway] Parsing DATABASE_URL..."
  _DB_HOST=$(echo "$DATABASE_URL"     | sed -n 's|.*://[^@]*@\([^:/]*\).*|\1|p')
  _DB_PORT=$(echo "$DATABASE_URL"     | sed -n 's|.*://[^@]*@[^:]*:\([0-9]*\)/.*|\1|p')
  _DB_DATABASE=$(echo "$DATABASE_URL" | sed -n 's|.*/\([^?]*\).*|\1|p')
  _DB_USERNAME=$(echo "$DATABASE_URL" | sed -n 's|.*://\([^:]*\):.*|\1|p')
  _DB_PASSWORD=$(echo "$DATABASE_URL" | sed -n 's|.*://[^:]*:\([^@]*\)@.*|\1|p')
fi

# Fallback: parse MYSQL_URL jika DATABASE_URL juga tidak ada
if [ -z "$_DB_HOST" ] && [ -n "$MYSQL_URL" ]; then
  echo "==> [Railway] Parsing MYSQL_URL..."
  _DB_HOST=$(echo "$MYSQL_URL"     | sed -n 's|.*://[^@]*@\([^:/]*\).*|\1|p')
  _DB_PORT=$(echo "$MYSQL_URL"     | sed -n 's|.*://[^@]*@[^:]*:\([0-9]*\)/.*|\1|p')
  _DB_DATABASE=$(echo "$MYSQL_URL" | sed -n 's|.*/\([^?]*\).*|\1|p')
  _DB_USERNAME=$(echo "$MYSQL_URL" | sed -n 's|.*://\([^:]*\):.*|\1|p')
  _DB_PASSWORD=$(echo "$MYSQL_URL" | sed -n 's|.*://[^:]*:\([^@]*\)@.*|\1|p')
fi

# Debug output (tanpa password)
echo "    DB_HOST     = ${_DB_HOST:-(NOT SET FAILED)}"
echo "    DB_PORT     = ${_DB_PORT}"
echo "    DB_DATABASE = ${_DB_DATABASE}"
echo "    DB_USERNAME = ${_DB_USERNAME}"
echo "    DB_PASSWORD = ${_DB_PASSWORD:+(set, hidden)}"

# Gagal cepat jika host tidak ditemukan
if [ -z "$_DB_HOST" ]; then
  echo ""
  echo "ERROR: Tidak ada DB_HOST yang ditemukan!"
  echo "   Pastikan MySQL service di Railway sudah di-CONNECT ke app service ini."
  echo "   Railway Dashboard -> Project -> klik MySQL service -> Connect -> pilih app ini."
  echo ""
  echo "   Atau set manual di Railway Variables:"
  echo "   DB_HOST=<mysql-host>  DB_PORT=3306  DB_DATABASE=...  DB_USERNAME=...  DB_PASSWORD=..."
  exit 1
fi

# -----------------------------------------------------------------------
# Validasi MAIL config SEBELUM menulis .env (supaya tidak masuk ke heredoc)
# -----------------------------------------------------------------------
RESEND_API_KEY="${RESEND_API_KEY:-}"
echo "    MAIL_MAILER  = ${MAIL_MAILER:-resend}"
echo "    RESEND_API_KEY = ${RESEND_API_KEY:+(set, hidden)}"
echo "    MAIL_FROM_ADDRESS = ${MAIL_FROM_ADDRESS:-indokongres@gmail.com}"
echo "    MAIL_FROM_NAME = ${MAIL_FROM_NAME:-Fashion & F&B Festival 2026}"

# SMTP validation intentionally removed for the Resend migration.
# For temporary testing, you may use onboarding@resend.dev.
# For production, verify your own domain in the Resend dashboard before sending from a custom address.

# -----------------------------------------------------------------------
# Tulis .env dengan credentials yang sudah terdeteksi
# -----------------------------------------------------------------------
MAIL_FROM_ADDRESS="${MAIL_FROM_ADDRESS:-${MAIL_USERNAME:-${ADMIN_EMAIL:-indokongres@gmail.com}}}"
MAIL_FROM_NAME="${MAIL_FROM_NAME:-${APP_NAME:-Fashion & F&B Festival 2026}}"
ADMIN_EMAIL="${ADMIN_EMAIL:-${MAIL_USERNAME:-indokongres@gmail.com}}"

echo "==> [Railway] Writing .env..."
cat > .env <<EOF
APP_NAME="${APP_NAME:-Fashion & F&B Festival 2026}"
APP_ENV="${APP_ENV:-production}"
APP_KEY="${APP_KEY}"
APP_DEBUG="${APP_DEBUG:-false}"
APP_URL="${APP_URL:-https://eventmanagement-production-d66f.up.railway.app}"
APP_TIMEZONE="${APP_TIMEZONE:-Asia/Jakarta}"

APP_LOCALE="${APP_LOCALE:-id}"
APP_FALLBACK_LOCALE="${APP_FALLBACK_LOCALE:-id}"
APP_FAKER_LOCALE="${APP_FAKER_LOCALE:-id_ID}"
APP_MAINTENANCE_DRIVER="${APP_MAINTENANCE_DRIVER:-file}"
BCRYPT_ROUNDS="${BCRYPT_ROUNDS:-12}"

TRUSTED_PROXIES="${TRUSTED_PROXIES:-*}"
TRUSTED_HOSTS="${TRUSTED_HOSTS:-}"

LOG_CHANNEL="${LOG_CHANNEL:-stderr}"
LOG_STACK="${LOG_STACK:-single}"
LOG_DEPRECATIONS_CHANNEL="${LOG_DEPRECATIONS_CHANNEL:-null}"
LOG_LEVEL="${LOG_LEVEL:-info}"

DB_CONNECTION="${DB_CONNECTION:-mysql}"
DB_HOST="${_DB_HOST}"
DB_PORT="${_DB_PORT}"
DB_DATABASE="${_DB_DATABASE}"
DB_USERNAME="${_DB_USERNAME}"
DB_PASSWORD="${_DB_PASSWORD}"

SESSION_DRIVER="${SESSION_DRIVER:-database}"
SESSION_LIFETIME="${SESSION_LIFETIME:-120}"
SESSION_ENCRYPT="${SESSION_ENCRYPT:-false}"
SESSION_PATH="${SESSION_PATH:-/}"
SESSION_DOMAIN="${SESSION_DOMAIN:-null}"
SESSION_SECURE_COOKIE="${SESSION_SECURE_COOKIE:-true}"
SESSION_SAME_SITE="${SESSION_SAME_SITE:-lax}"

CACHE_STORE="${CACHE_STORE:-database}"
QUEUE_CONNECTION="${QUEUE_CONNECTION:-database}"
FILESYSTEM_DISK="${FILESYSTEM_DISK:-public}"
BROADCAST_CONNECTION="${BROADCAST_CONNECTION:-log}"

RESEND_API_KEY="${RESEND_API_KEY:-}"
MAIL_MAILER="${MAIL_MAILER:-resend}"
MAIL_SCHEME="${MAIL_SCHEME:-}"
MAIL_HOST="${MAIL_HOST:-}"
MAIL_PORT="${MAIL_PORT:-}"
MAIL_USERNAME="${MAIL_USERNAME:-}"
MAIL_PASSWORD="${MAIL_PASSWORD:-}"
MAIL_ENCRYPTION="${MAIL_ENCRYPTION:-}"
MAIL_FROM_ADDRESS="${MAIL_FROM_ADDRESS:-${MAIL_USERNAME:-${ADMIN_EMAIL:-indokongres@gmail.com}}}"
MAIL_FROM_NAME="${MAIL_FROM_NAME:-${APP_NAME:-Fashion & F&B Festival 2026}}"

ADMIN_EMAIL="${ADMIN_EMAIL:-${MAIL_USERNAME:-indokongres@gmail.com}}"
ADMIN_DEFAULT_PASSWORD="${ADMIN_DEFAULT_PASSWORD:-}"

RECAPTCHA_SITE_KEY="${RECAPTCHA_SITE_KEY:-}"
RECAPTCHA_SECRET_KEY="${RECAPTCHA_SECRET_KEY:-}"

RAILWAY_RUN_SEED="${RAILWAY_RUN_SEED:-false}"
PORT="${PORT:-8080}"
VITE_APP_NAME="${VITE_APP_NAME:-Fashion & F&B Festival 2026}"
EOF

# -----------------------------------------------------------------------
# Pastikan storage & bootstrap/cache writable
# -----------------------------------------------------------------------
mkdir -p storage/framework/{sessions,views,cache}
mkdir -p storage/logs
mkdir -p bootstrap/cache
chmod -R 775 storage bootstrap/cache

# APP_KEY wajib di Railway Dashboard -> Variables
if [ -z "$APP_KEY" ]; then
  echo "ERROR: APP_KEY tidak di-set!"
  echo "   Jalankan lokal: php artisan key:generate --show"
  echo "   Lalu set APP_KEY di Railway Dashboard -> Variables."
  exit 1
fi

# -----------------------------------------------------------------------
# Jalankan composer hooks yang di-skip saat build (--no-scripts)
# -----------------------------------------------------------------------
echo "==> [Railway] Discovering packages & upgrading Filament..."
php artisan package:discover --ansi
php artisan filament:upgrade

# Link storage
echo "==> [Railway] Linking storage..."
php artisan storage:link --force 2>/dev/null || true

# Jalankan migrations
echo "==> [Railway] Running migrations..."
php artisan migrate --force

# Cache config, routes, views
echo "==> [Railway] Caching config, routes, views..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Seed jika RAILWAY_RUN_SEED=true
if [ "$RAILWAY_RUN_SEED" = "true" ]; then
  echo "==> [Railway] Running seeders..."
  php artisan db:seed --force
fi

# Process queued verification and password-reset emails alongside the web server.
echo "==> [Railway] Starting queue worker..."
php artisan queue:work --sleep=3 --tries=3 --timeout=90 > storage/logs/queue-worker.log 2>&1 &

echo "==> [Railway] Starting PHP built-in server on port ${PORT:-8080}..."
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
