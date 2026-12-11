<?php

use App\Http\Controllers\Auth\ParticipantAuthController;
use App\Http\Controllers\Auth\StaffAuthController;
use App\Http\Controllers\CheckinController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FloorPlanController;
use App\Http\Controllers\JournalController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ParticipantDashboardController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\RegistrationReportController;
use App\Http\Controllers\SponsorController;
use App\Http\Controllers\VerifyEmailController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — One Page Microsite
|--------------------------------------------------------------------------
| Semua konten (about, congress, expo, schedule, speakers, gallery, venue,
| register, contact) sekarang jadi satu halaman: HomeController@index.
| Route lama (about/congress/expo/venue/schedule/speakers/gallery) diarahkan
| (redirect) ke anchor yang sesuai di halaman utama, supaya link lama /
| bookmark / hasil SEO lama tidak 404.
*/

// Locale switcher
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])
    ->where('locale', 'en|id')
    ->name('lang.switch');

// Home (satu-satunya halaman utama)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/expo/booking', [HomeController::class, 'booking'])->name('expo.booking');

// Static pages
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/privacy', 'pages.privacy')->name('privacy');

// Redirect halaman lama ke anchor di halaman utama (biar link lama tetap jalan)
Route::redirect('/about', '/#about', 301);
Route::redirect('/congress', '/#exhibitions', 301);
Route::redirect('/expo', '/#exhibitions', 301);
Route::redirect('/venue', '/#venue', 301);
Route::redirect('/schedule', '/#schedule', 301);
Route::redirect('/speakers', '/#speakers', 301);
Route::redirect('/gallery', '/#gallery', 301);
Route::get('/sponsors', [SponsorController::class, 'index'])->name('sponsors.index');
Route::get('/jurnal', [JournalController::class, 'index'])->name('journal.index');
Route::get('/jurnal/{slug}', [JournalController::class, 'show'])->name('journal.show');
Route::get('/floorplan', [FloorPlanController::class, 'index'])->name('floorplan.index');
Route::redirect('/contact', '/#contact', 301);

// Visitor registration for the Fashion & F&B Festival.
Route::post('/register/visitor', [RegistrationController::class, 'storeCongress'])
    ->name('register.visitor.store')
    ->middleware('throttle:forms');

// Keep the former endpoint available for existing links.
Route::post('/register/congress', [RegistrationController::class, 'storeCongress'])
    ->name('register.congress.store')
    ->middleware('throttle:forms');

// Expo registration — submit dari section #register di home
Route::post('/register/expo', [RegistrationController::class, 'storeExpo'])
    ->name('register.expo.store')
    ->middleware('throttle:forms');

Route::post('/expo/booking/{boothNumber}', [RegistrationController::class, 'reserveExpoBooth'])
    ->whereNumber('boothNumber')
    ->name('expo.booking.reserve')
    ->middleware('participant.auth');

// Contact — submit dari section #contact di home
Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store')
    ->middleware('throttle:forms');

/*
|--------------------------------------------------------------------------
| Email Verification (setelah registrasi congress / expo)
|--------------------------------------------------------------------------
| Peserta menerima kode 6 digit via email setelah mendaftar. Mereka
| memasukkan kode itu di /verify-email. Setelah berhasil, mereka otomatis
| login (session) dan diarahkan ke /dashboard.
*/
Route::get('/verify-email', [VerifyEmailController::class, 'show'])
    ->name('verify-email.show');

Route::post('/verify-email', [VerifyEmailController::class, 'verify'])
    ->name('verify-email.verify')
    ->middleware('throttle:otp.verify');

Route::post('/verify-email/resend', [VerifyEmailController::class, 'resend'])
    ->name('verify-email.resend')
    ->middleware('throttle:otp.resend');

/*
|--------------------------------------------------------------------------
| Participant Auth & Dashboard
|--------------------------------------------------------------------------
| Peserta login dengan email + registration_code (dikirim via email
| setelah daftar). Setelah login mereka masuk ke dashboard peserta yang
| berisi menu-menu relevan event +  code e-ticket untuk check-in.
*/
Route::get('/login', [ParticipantAuthController::class, 'showLogin'])
    ->name('participant.login');

Route::post('/login', [ParticipantAuthController::class, 'login'])
    ->name('participant.login.submit')
    ->middleware('throttle:forms');

Route::get('/forgot-password', [ParticipantAuthController::class, 'showForgotPassword'])
    ->name('participant.password.request');
Route::post('/forgot-password', [ParticipantAuthController::class, 'sendResetLink'])
    ->name('participant.password.email')
    ->middleware('throttle:forms');
Route::get('/reset-password/{token}', [ParticipantAuthController::class, 'showResetPassword'])
    ->name('participant.password.reset');
Route::post('/reset-password', [ParticipantAuthController::class, 'resetPassword'])
    ->name('participant.password.update')
    ->middleware('throttle:forms');

Route::post('/logout', [ParticipantAuthController::class, 'logout'])
    ->name('participant.logout');

Route::get('/logout', [ParticipantAuthController::class, 'logout'])
    ->name('participant.logout.get');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/registrations/report/{eventSlug}', [RegistrationReportController::class, 'index'])
        ->name('admin.registrations.report');

    Route::get('/admin/registrations/export/{eventSlug}', [RegistrationReportController::class, 'exportExcel'])
        ->name('admin.registrations.export');
});

Route::get('/staff/login', [StaffAuthController::class, 'showLogin'])
    ->name('staff.login');

Route::post('/staff/login', [StaffAuthController::class, 'login'])
    ->name('staff.login.submit')
    ->middleware('throttle:forms');

Route::post('/staff/logout', [StaffAuthController::class, 'logout'])
    ->name('staff.logout');

Route::middleware('participant.auth')->group(function () {
    Route::get('/dashboard', [ParticipantDashboardController::class, 'index'])
        ->name('participant.dashboard');

    Route::get('/participant/e-ticket', [ParticipantDashboardController::class, 'downloadTicket'])
        ->name('participant.e-ticket');

    Route::post('/participant/track', [ParticipantDashboardController::class, 'selectTrack'])
        ->name('participant.track.select');

    Route::get('/participant/certificate', [ParticipantDashboardController::class, 'downloadCertificate'])
        ->name('participant.certificate');

    Route::get('/api/participant/qr-code', [RegistrationController::class, 'qrCode'])
        ->name('participant.qrcode');
});

/*
|--------------------------------------------------------------------------
| Staff Check-in (scan  di lokasi acara)
|--------------------------------------------------------------------------
| Menggunakan guard 'auth' bawaan Filament/Spatie Permission untuk staff
| panitia (bukan peserta). Sesuaikan middleware role jika nama role Anda
| berbeda dari 'admin' / 'staff'.
*/
Route::middleware('staff.auth')->group(function () {
    Route::get('/staff/checkin', [CheckinController::class, 'index'])
        ->name('staff.checkin');

    Route::post('/staff/checkin/lookup', [CheckinController::class, 'lookup'])
        ->name('staff.checkin.lookup')
        ->middleware('throttle:60,1');

    Route::post('/staff/checkin', [CheckinController::class, 'store'])
        ->name('staff.checkin.store')
        ->middleware('throttle:60,1');
});