# Fashion & F&B Festival 2027

Laravel event platform for a Jakarta fashion and food festival, with an Industry Summit, exhibitor registration, interactive booth booking, participant tickets, and staff check-in.

## Requirements

- PHP 8.2+
- Composer
- Node.js and npm
- MySQL or PostgreSQL

## Local setup

```bash
composer install
Copy-Item .env.example .env
php artisan key:generate
npm install
npm run build
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan serve
```

Configure the database, mail sender, and admin account in `.env` before running migrations or seeders. Set `ADMIN_DEFAULT_PASSWORD` to a secure value before the first database seed. Do not commit `.env` or production credentials.

The public site is available at `http://127.0.0.1:8000`. The Filament admin panel is available at `/admin`.

## Main features

- Indonesian and English public pages
- Fashion & F&B Expo exhibitor and participant registration
- MySQL-backed reservation for 30 booths, with F&B booths 1–15 and Fashion booths 16–30
- Industry Summit attendee registration and participant dashboard
- Email verification, e-tickets, QR check-in, and certificates
- Admin registration, sponsor, schedule, and event management

## Validation

```bash
php artisan test
npm run build
```
