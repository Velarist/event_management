<?php

use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\TrustProxies;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ----------------------------------------------------------------
        // Trust all proxies — required on Railway (and any platform with
        // a reverse-proxy / load-balancer in front of the app).
        // The actual proxy IPs are controlled via TRUSTED_PROXIES env var.
        // ----------------------------------------------------------------
        $trustedProxies = env('TRUSTED_PROXIES', null);
        if ($trustedProxies) {
            $middleware->trustProxies(
                at: $trustedProxies === '*' ? '*' : explode(',', $trustedProxies),
            );
        }

        $trustedHosts = env('TRUSTED_HOSTS', null);
        if ($trustedHosts) {
            $middleware->trustHosts(
                at: array_map('trim', explode(',', $trustedHosts)),
            );
        } elseif ($appUrl = env('APP_URL')) {
            $host = parse_url($appUrl, PHP_URL_HOST);
            if ($host) {
                $middleware->trustHosts(at: [$host]);
            }
        }

        // Secure session cookies are controlled by the runtime env vars, not by
        // calling config() during bootstrap. Calling config() here is too early
        // because the Laravel container is not fully initialized yet.

        $middleware->alias([
            'participant.auth'    => \App\Http\Middleware\EnsureParticipantLoggedIn::class,
            'staff.auth'         => \App\Http\Middleware\EnsureStaffLoggedIn::class,
            // Spatie Laravel Permission — must be registered manually in Laravel 12
            'role'                => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission'          => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission'  => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            SetLocale::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
