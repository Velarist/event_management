# Deployment Checklist for Fashion & F&B Festival 2027

## 1. Pre-Deployment
- [ ] Confirm production domain and target server
- [ ] Confirm Laravel app is running with PHP 8.2+
- [ ] Confirm MySQL/PostgreSQL database is available
- [ ] Confirm storage folder is writable
- [ ] Confirm `.env.production` (or equivalent production env) is prepared
- [ ] Confirm admin email and sender email are configured
- [ ] Confirm SMTP / mail provider credentials are valid

## 2. Environment Configuration
Update production `.env` with the following minimum checks:

- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false`
- [ ] `APP_URL=https://your-domain.com`
- [ ] `APP_KEY` already generated and valid
- [ ] `DB_CONNECTION=mysql`
- [ ] `DB_HOST=...`
- [ ] `DB_PORT=...`
- [ ] `DB_DATABASE=...`
- [ ] `DB_USERNAME=...`
- [ ] `DB_PASSWORD=...`
- [ ] `MAIL_MAILER=smtp` (or your chosen provider)
- [ ] `MAIL_HOST=...`
- [ ] `MAIL_PORT=...`
- [ ] `MAIL_USERNAME=...`
- [ ] `MAIL_PASSWORD=...`
- [ ] `MAIL_FROM_ADDRESS=...`
- [ ] `MAIL_FROM_NAME=...`
- [ ] `ADMIN_EMAIL=...`

## 3. Database & Schema
Run these in production order:

```bash
php artisan migrate --force
php artisan db:seed
```

Checklist:
- [ ] Database migration completed successfully
- [ ] Seeder completed successfully
- [ ] Admin user exists and can login
- [ ] Roles `admin` and `staff` exist
- [ ] Floor plan image exists in storage

## 4. Application Assets
Run:

```bash
php artisan storage:link
php artisan optimize:clear
php artisan view:cache
php artisan config:cache
php artisan route:cache
```

Checklist:
- [ ] Storage symlink exists
- [ ] Public assets load correctly
- [ ] Floor plan image can be rendered from the web
- [ ] Reports export route works

## 5. Business Flow Verification
Check these end-to-end in production:

### 5.1 Registration Flow
- [ ] Industry Summit registration page loads
- [ ] Expo registration page loads
- [ ] Expo registration type is restricted to exhibitor only
- [ ] Email verification code is sent
- [ ] Verify-email page works
- [ ] Successful verification redirects to dashboard
- [ ] Login with email + password works

### 5.2 Booth Booking Flow
- [ ] Registered exhibitor can enter booking flow
- [ ] Booth selection works for up to 3 booths
- [ ] Duplicate booth reservation is blocked
- [ ] Approved booth status becomes confirmed
- [ ] Rejected booth status becomes cancelled
- [ ] Rejected booth becomes available again for future selection

### 5.3 Admin Flow
- [ ] Admin login works
- [ ] Registrations pages show correct data
- [ ] Industry Summit / Expo pages are separated correctly
- [ ] Floor Plan admin page shows booked booths
- [ ] Approve Booking works
- [ ] Reject Booking works
- [ ] PDF and Excel export buttons work

### 5.4 Participant Features
- [ ] Forgot password page works
- [ ] Reset password link works
- [ ] Email reuse for deleted account is allowed
- [ ] Active account email cannot be reused for new registration

## 6. Final Smoke Tests
Run:

```bash
php artisan test
```

Checklist:
- [ ] Test suite passes
- [ ] No runtime errors in logs
- [ ] `php artisan route:list` shows expected routes
- [ ] Admin routes are accessible with proper roles

## 7. Production Readiness Sign-Off
- [ ] All critical routes tested
- [ ] Admin panel reviewed
- [ ] Floor plan / booking flow reviewed
- [ ] Mail delivery tested
- [ ] Payment CTA (WhatsApp) reviewed
- [ ] Final stakeholder approval obtained

## 8. Recommended Live Audit Sequence
1. Confirm `.env` production values
2. Run migrations and seeder
3. Verify admin login
4. Verify email registration and verification flow
5. Verify expo booking and duplicate protection
6. Verify approval / rejection in Floor Plan admin
7. Verify report export pages
8. Verify forgot/reset password
9. Run tests and check logs
10. Go live

## 9. Useful Commands
```bash
php artisan test
php artisan route:list
php artisan migrate --force
php artisan db:seed
php artisan storage:link
php artisan optimize:clear
php artisan view:cache
php artisan config:cache
php artisan route:cache
```

## 10. Quick Notes
- Do not reuse the same email for an active registration.
- Deleted registrations should be able to re-register with the same email after soft delete.
- `Floor Plan` on homepage is read-only; actual booking must happen after expo registration.
- Approval should be done in the Floor Plan admin page, not mixed with general registrations.
