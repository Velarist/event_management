<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->hasAnyRole(['admin', 'staff'])) {
            return redirect()->route('staff.checkin');
        }

        return view('auth.staff-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Email atau password staff tidak cocok.'])
                ->onlyInput('email');
        }

        if (! $request->user()->hasAnyRole(['admin', 'staff'])) {
            Auth::logout();

            return back()->withErrors([
                'email' => 'Akun ini bukan akun staff check-in.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('staff.checkin'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('staff.login');
    }
}
