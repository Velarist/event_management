<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (
            app()->environment('production')
            && parse_url((string) config('app.url'), PHP_URL_SCHEME) === 'https'
        ) {
            URL::forceScheme('https');
        }

        RateLimiter::for('forms', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        // Cegah brute-force kode OTP: maks 5 percobaan per 10 menit per IP+email.
        RateLimiter::for('otp.verify', function (Request $request) {
            return Limit::perMinutes(10, 5)
                ->by($request->ip() . '|' . $request->input('email', ''));
        });

        // Cegah spam kirim ulang kode: maks 3 kali per 10 menit per IP.
        RateLimiter::for('otp.resend', function (Request $request) {
            return Limit::perMinutes(10, 3)
                ->by($request->ip());
        });
    }
}
