<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Registration;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale): \Illuminate\Http\RedirectResponse|\Illuminate\Http\JsonResponse
    {
        if (in_array($locale, ['en', 'id'])) {
            Session::put('locale', $locale);
        }

        if ($request->expectsJson()) {
            return response()->json(['locale' => $locale]);
        }

        $registration = session('participant_registration_id')
            ? Registration::with('event')->find(session('participant_registration_id'))
            : null;

        $redirectUrl = $request->query('redirect');
        $isSafeRedirect = $redirectUrl
            && str_starts_with($redirectUrl, '/')
            && ! str_starts_with($redirectUrl, '//')
            && ! str_contains($redirectUrl, '\\')
            && parse_url($redirectUrl, PHP_URL_HOST) === null;

        if ($isSafeRedirect) {
            return redirect($this->withLocaleQuery($redirectUrl, $locale));
        }

        if ($registration?->isEmailVerified()) {
            return redirect()->route('participant.dashboard', ['lang' => $locale]);
        }

        return redirect()->back()->withInput();
    }

    private function withLocaleQuery(string $url, string $locale): string
    {
        $separator = str_contains($url, '?') ? '&' : '?';

        return $url . $separator . 'lang=' . urlencode($locale);
    }
}
