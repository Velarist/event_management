<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffLoggedIn
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('staff.login');
        }

        abort_unless($request->user()->hasAnyRole(['admin', 'staff']), 403);

        return $next($request);
    }
}
