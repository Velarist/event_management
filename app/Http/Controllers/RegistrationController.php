<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use App\Mail\EmailVerificationCodeMail;
use App\Mail\AdminRegistrationNotification;
use App\Http\Requests\StoreCongressRegistrationRequest;
use App\Http\Requests\StoreExpoRegistrationRequest;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class RegistrationController extends Controller
{
    public function reserveExpoBooth(Request $request, int $boothNumber)
    {
        abort_unless($boothNumber >= 1 && $boothNumber <= 30, 422, 'Nomor booth tidak valid.');

        $registration = $request->attributes->get('registration');
        abort_unless(
            $registration?->event?->slug === 'expo' && $registration->registration_type === 'exhibitor',
            403,
            'Hanya peserta pameran yang dapat memilih booth.',
        );

        $reserved = DB::transaction(function () use ($registration, $boothNumber) {
            $reservedBooths = Registration::whereHas('event', fn ($query) => $query->where('slug', 'expo'))
                ->whereNot('status', 'cancelled')
                ->lockForUpdate()
                ->get(['id', 'booth_number', 'booth_numbers', 'status']);

            $alreadyReserved = $reservedBooths
                ->where('id', '!=', $registration->getKey())
                ->contains(function (Registration $item) use ($boothNumber) {
                    $selectedBooths = array_values(array_unique(array_map('intval', is_array($item->booth_numbers) ? $item->booth_numbers : [])));

                    if (! is_null($item->booth_number)) {
                        $selectedBooths[] = (int) $item->booth_number;
                    }

                    return in_array($boothNumber, $selectedBooths, true);
                });

            if ($alreadyReserved) {
                return false;
            }

            $selectedBooths = array_values(array_unique(array_map(
                'intval',
                $registration->booth_numbers ?: array_filter([$registration->booth_number])
            )));

            if (count($selectedBooths) >= 3 || in_array($boothNumber, $selectedBooths, true)) {
                return false;
            }

            $selectedBooths[] = $boothNumber;
            $registration->update([
                'booth_number' => $selectedBooths[0],
                'booth_numbers' => $selectedBooths,
            ]);

            return true;
        });

        if (! $reserved) {
            return response()->json(['message' => 'Booth sudah dipesan peserta lain.'], 409);
        }

        return response()->json(['status' => 'ok', 'booth_number' => $boothNumber]);
    }

    public function qrCode(Request $request)
    {
        $registration = $request->attributes->get('registration');
        $payload = $registration->qr_code ?: $registration->registration_code;

        return response(QrCode::format('svg')->size(300)->margin(1)->generate($payload))
            ->header('Content-Type', 'image/svg+xml')
            ->header('Cache-Control', 'private, max-age=3600');
    }

    public function storeCongress(StoreCongressRegistrationRequest $request)
    {
        // Honeypot: pretend success, don't actually save anything.
        if (!empty($request->input('_hp'))) {
            return redirect(route('home') . '#register');
        }

        $validated = $request->validated();

        $event = Event::where('slug', 'expo')->firstOrFail();

        $registration = new Registration($validated);
        $registration->event_id = $event->id;
        $registration->registration_type = 'participant';
        $registration->registration_code = strtoupper(Str::random(8));
        $registration->qr_code = $registration->registration_code;
        $registration->status = 'pending';
        $registration->locale_used = app()->getLocale();
        $registration->save();

        return $this->sendVerificationCodeAndRedirect($request, $registration);
    }

    public function storeExpo(StoreExpoRegistrationRequest $request)
    {
        // Honeypot: pretend success, don't actually save anything.
        if (!empty($request->input('_hp'))) {
            return redirect(route('home') . '#register');
        }

        $validated = $request->validated();

        $event = Event::where('slug', 'expo')->firstOrFail();
        $boothUnitPrice = (int) config('event.booth_price', 15800000);
        $boothQty = max(0, (int) ($validated['booth_interest_qty'] ?? 0));
        $validated['booth_unit_price'] = $boothUnitPrice;
        $validated['total_price'] = $boothQty * $boothUnitPrice;

        $registration = new Registration($validated);
        $registration->event_id = $event->id;
        $registration->registration_code = strtoupper(Str::random(8));
        $registration->qr_code = $registration->registration_code;
        $registration->status = 'pending';
        $registration->locale_used = app()->getLocale();
        $registration->save();

        return $this->sendVerificationCodeAndRedirect($request, $registration);
    }

    /**
     * Shared step for both registration flows: generate a one-time code,
     * email it to the registrant, notify the admin, and send the user
     * to the "verify your email" screen.
     */
    protected function sendVerificationCodeAndRedirect(Request $request, Registration $registration)
    {
        $registration->generateEmailVerificationCode();

        $mailFailed = false;

        try {
            Mail::mailer('resend')
                ->to($registration->email)
                ->send(new EmailVerificationCodeMail($registration));
        } catch (\Throwable $exception) {
            $mailFailed = true;
            Log::error('Unable to send registration verification email.', [
                'registration_id' => $registration->id,
                'recipient' => $registration->email,
                'exception' => $exception,
            ]);
        }

        try {
            Mail::mailer('resend')
                ->to(config('mail.admin_email'))
                ->send(new AdminRegistrationNotification($registration));
        } catch (\Throwable $exception) {
            Log::error('Unable to send admin registration notification.', [
                'registration_id' => $registration->id,
                'recipient' => config('mail.admin_email'),
                'exception' => $exception,
            ]);
        }

        // Remember which registration is pending verification for this browser session,
        // so the verify-email page can prefill the email field.
        $request->session()->put('pending_verification_registration_id', $registration->id);

        return redirect()->route('verify-email.show')->with([
            'verification_notice' => $mailFailed
                ? 'Pendaftaran tersimpan, tetapi kode email belum terkirim. Periksa konfigurasi email atau gunakan tombol kirim ulang.'
                : (__('site.messages.verification_code_sent') ?: 'Kode verifikasi telah dikirim ke email Anda.'),
            'verification_email' => $registration->email,
        ]);
    }
}