<?php

namespace App\Http\Middleware;

use App\Models\Registration;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureParticipantLoggedIn
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $registrationId = $request->session()->get('participant_registration_id');

        $registration = $registrationId
            ? Registration::with('event')->find($registrationId)
            : null;

        if (! $registration) {
            $request->session()->forget('participant_registration_id');

            return redirect()
                ->route('participant.login')
                ->with('login_notice', 'Silakan login terlebih dahulu untuk mengakses menu exhibitor.');
        }

        // Make the registration available to controllers/views down the chain.
        $request->attributes->set('registration', $registration);
        view()->share('authRegistration', $registration);

        return $next($request);
    }
}
