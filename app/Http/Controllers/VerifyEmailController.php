<?php

namespace App\Http\Controllers;

use App\Mail\ExpoRegistrationConfirmation;
use App\Mail\EmailVerificationCodeMail;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class VerifyEmailController extends Controller
{
    /**
     * Show the "enter your verification code" screen.
     */
    public function show(Request $request)
    {
        $registrationId = $request->session()->get('pending_verification_registration_id');
        $registration = $registrationId ? Registration::find($registrationId) : null;

        return view('verify-email', [
            'prefillEmail' => $registration->email ?? old('email', session('verification_email')),
        ]);
    }

    /**
     * Validate the submitted code and, if correct, verify the email,
     * fire the "verification succeeded" notification, and log the
     * participant straight into their dashboard.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code'  => 'required|digits:4',
        ]);

        $registration = Registration::where('email', $request->email)
            ->whereNull('email_verified_at')
            ->latest()
            ->first();

        if (! $registration) {
            return back()
                ->withErrors(['code' => 'Kami tidak menemukan pendaftaran yang menunggu verifikasi untuk email ini.'])
                ->withInput();
        }

        if ($registration->isVerificationCodeExpired()) {
            return back()
                ->withErrors(['code' => 'Kode verifikasi sudah kedaluwarsa. Silakan minta kode baru.'])
                ->withInput();
        }

        if (! $registration->verificationCodeMatches($request->code)) {
            return back()
                ->withErrors(['code' => 'Kode verifikasi salah. Silakan periksa kembali.'])
                ->withInput();
        }

        $registration->markEmailVerified();

        // Now that the email is confirmed, send the full confirmation.
        if ($registration->registration_type === 'exhibitor') {
            try {
                Mail::to($registration->email)->send(new ExpoRegistrationConfirmation($registration));
            } catch (\Throwable $exception) {
                Log::error('Unable to send registration confirmation email.', [
                    'registration_id' => $registration->id,
                    'exception' => $exception,
                ]);
            }
        }

        // Log the participant in and drop them straight on their dashboard.
        $request->session()->forget('pending_verification_registration_id');
        $request->session()->put('participant_registration_id', $registration->id);
        $request->session()->regenerate();

        return redirect()->route('participant.dashboard')->with(
            'verification_success',
            'Email berhasil diverifikasi! Selamat datang, ' . $registration->name . '.'
        );
    }

    /**
     * Issue a fresh code if the previous one expired or was never received.
     */
    public function resend(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $registration = Registration::where('email', $request->email)
            ->whereNull('email_verified_at')
            ->latest()
            ->first();

        if (! $registration) {
            return back()->with('resend_success', 'Jika email terdaftar dan menunggu verifikasi, kode baru telah dikirim.');
        }

        $registration->generateEmailVerificationCode();

        try {
            Mail::to($registration->email)
                ->send(new EmailVerificationCodeMail($registration));
        } catch (\Throwable $exception) {
            Log::error('Unable to resend registration verification email.', [
                'registration_id' => $registration->id,
                'recipient' => $registration->email,
                'exception' => $exception,
            ]);

            return back()->withErrors([
                'error' => 'Kode belum dapat dikirim. Silakan coba lagi atau hubungi panitia.',
            ]);
        }

        return back()->with('resend_success', 'Jika email terdaftar dan menunggu verifikasi, kode baru telah dikirim.');
    }
}