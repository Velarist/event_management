<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Mail\ParticipantPasswordResetMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ParticipantAuthController extends Controller
{
    /**
     * Show the participant login form.
     */
    public function showLogin()
    {
        // Already logged in? Skip straight to dashboard.
        if (session()->has('participant_registration_id')) {
            return redirect()->route('participant.dashboard');
        }

        return view('auth.participant-login');
    }

    /**
     * Handle login attempt.
     *
     * Participants log in with the email + password they set during
     * registration. The registration_code is no longer a login credential —
     * it now lives only inside the QR code / e-ticket shown on the dashboard.
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $registration = Registration::where('email', $data['email'])->first();

        if (! $registration || ! $registration->checkPassword($data['password'])) {
            return back()
                ->withErrors([
                    'password' => 'Email atau password tidak cocok. Cek kembali email konfirmasi pendaftaran Anda.',
                ])
                ->onlyInput('email');
        }

        if ($registration->status === 'cancelled') {
            return back()
                ->withErrors([
                    'password' => 'Registrasi ini sudah dibatalkan. Hubungi panitia jika ini keliru.',
                ])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $request->session()->put('participant_registration_id', $registration->id);

        return redirect()->route('participant.dashboard');
    }

    public function showForgotPassword()
    {
        return view('auth.participant-forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $data = $request->validate(['email' => 'required|email']);
        $registration = Registration::where('email', $data['email'])->first();

        if ($registration) {
            $token = Str::random(64);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $registration->email],
                ['token' => Hash::make($token), 'created_at' => now()]
            );

            Mail::to($registration->email)->send(new ParticipantPasswordResetMail($registration, $token));
        }

        return back()->with('status', 'Jika email terdaftar, link reset password telah dikirim.');
    }

    public function showResetPassword(string $token)
    {
        return view('auth.participant-reset-password', compact('token'));
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $reset = DB::table('password_reset_tokens')->where('email', $data['email'])->first();

        if (! $reset || now()->diffInMinutes($reset->created_at) > 60 || ! Hash::check($data['token'], $reset->token)) {
            return back()->withErrors(['email' => 'Link reset password tidak valid atau sudah kedaluwarsa.']);
        }

        $registration = Registration::where('email', $data['email'])->first();
        if (! $registration) {
            return back()->withErrors(['email' => 'Link reset password tidak valid atau sudah kedaluwarsa.']);
        }

        $registration->update(['password' => $data['password']]);
        DB::table('password_reset_tokens')->where('email', $data['email'])->delete();

        return redirect()->route('participant.login')->with('login_notice', 'Password berhasil diubah. Silakan login.');
    }

    /**
     * Log the participant out.
     */
    public function logout(Request $request)
    {
        $request->session()->forget('participant_registration_id');
        $request->session()->regenerate();

        return redirect()->route('home');
    }
}
