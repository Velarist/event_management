# Final Check Before Live

## 1. Production Environment
- [ ] Copy `.env.production.example` to `.env`
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_URL` to the real production domain
- [ ] Fill `DB_*` values for production database
- [ ] Fill `MAIL_*` values for live SMTP or provider
- [ ] Set `ADMIN_EMAIL` to the correct admin inbox
- [ ] Generate a fresh `APP_KEY`
- [ ] If behind a reverse proxy/CDN (Cloudflare, Nginx load balancer, etc.), set `TRUSTED_PROXIES` to the correct proxy IPs (or `*` only when the proxy layer is fully trusted) so per-IP rate limiting (`forms`, `otp.verify`, `otp.resend`) sees the visitor IP instead of the proxy IP

## 2. Server Preparation
- [ ] PHP version is compatible (PHP 8.2+ recommended)
- [ ] Composer dependencies are installed
- [ ] Composer autoloader is up-to-date
- [ ] Storage directory is writable
- [ ] Public assets are available
- [ ] SSL certificate is installed and valid

## 3. Database Setup
- [ ] Production database already exists
- [ ] Database user has full access to the target database
- [ ] `php artisan migrate --force` runs successfully
- [ ] `php artisan db:seed` runs successfully
- [ ] Admin account can log in
- [ ] Create a staff account manually in Filament (Users), assign the `staff` role, and verify staff access before launch
- [ ] Roles `admin` and `staff` exist

## 4. Asset & Cache Setup
- [ ] `php artisan storage:link` is executed
- [ ] `php artisan optimize:clear` is executed
- [ ] `php artisan view:cache` is executed
- [ ] `php artisan config:cache` is executed
- [ ] `php artisan route:cache` is executed

## 5. Critical Business Flow Tests
### Registration
- [ ] Congress registration works
- [ ] Expo registration works
- [ ] Confirm Congress and Expo use the same limited email-domain whitelist
- [ ] Expo registration type is restricted to exhibitor only
- [ ] Email verification code is sent
- [ ] Verification flow works
- [ ] Login with email + password works

### Booth Booking
- [ ] Exhibitor can book booth after registration
- [ ] Booth number selection works
- [ ] Max 3 booths per exhibitor is enforced
- [ ] Duplicate booth booking is blocked
- [ ] Approved booth becomes confirmed
- [ ] Rejected booth becomes cancelled and available again

### Admin
- [ ] Admin login works
- [ ] Floor Plan admin page shows booth requests
- [ ] Approve Booking works
- [ ] Reject Booking works
- [ ] Registrations report PDF works
- [ ] Registrations export Excel works

### Participant Features
- [ ] Forgot password page works
- [ ] Reset password flow works
- [ ] Email reuse rule for active accounts works
- [ ] Soft-deleted email can be reused for re-registration

## 6. Final Smoke Tests
- [ ] `php artisan test` passes
- [ ] No critical errors in Laravel logs
- [ ] No missing route or asset errors in browser console
- [ ] All important pages load without 500 errors

## 7. Launch Approval
- [ ] Stakeholder has reviewed homepage content
- [ ] Booth booking flow approved
- [ ] Admin approval workflow approved
- [ ] Reports / exports approved
- [ ] Payment CTA and WhatsApp number are confirmed
- [ ] Final production sign-off is obtained

## 8. Launch Command Sequence
```bash
cp .env.production.example .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed
php artisan storage:link
php artisan optimize:clear
php artisan view:cache
php artisan config:cache
php artisan route:cache
php artisan test
```

## 9. Final Notes
- `Home` floor plan is read-only; booking occurs only after expo registration.
- Approval flow should be handled in Floor Plan admin.
- Do not reuse an active email for a new registration.
- After soft delete, the email can be reused safely.
