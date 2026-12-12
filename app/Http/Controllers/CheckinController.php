<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;

class CheckinController extends Controller
{
    /**
     * Show the staff scanner page.
     */
    public function index()
    {
        return view('staff.checkin');
    }

    /**
     * Find a participant from a scanned or manually-entered QR payload.
     */
    public function lookup(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:100',
        ]);

        $code = strtoupper(trim($data['code']));

        $registration = Registration::findByQrPayload($code);

        if (! $registration) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Kode registrasi tidak ditemukan.',
            ], 404);
        }

        if ($registration->status === 'cancelled') {
            return response()->json([
                'status'  => 'error',
                'message' => "{$registration->name} — registrasi ini sudah dibatalkan.",
            ], 422);
        }

        if ($this->requiresExhibitorPayment($registration) && $registration->status !== 'confirmed') {
            return response()->json([
                'status' => 'error',
                'message' => "{$registration->name} belum dikonfirmasi pembayarannya dan belum dapat check-in.",
                'data' => $this->participantData($registration),
            ], 422);
        }

        if ($registration->isCheckedIn()) {
            return response()->json([
                'status'  => 'warning',
                'message' => "{$registration->name} sudah check-in pada "
                    . $registration->checked_in_at->format('d M Y, H:i'),
                'data' => $this->participantData($registration),
            ]);
        }

        return response()->json([
            'status' => 'ready',
            'message' => 'Exhibitor ditemukan. Periksa profil sebelum mengonfirmasi check-in.',
            'data' => $this->participantData($registration),
        ]);
    }

    /**
     * Confirm check-in after staff has reviewed the participant profile.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => 'required|string|max:100',
        ]);

        $code = strtoupper(trim($data['code']));
        $registration = Registration::findByQrPayload($code);

        if (! $registration) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kode registrasi tidak ditemukan.',
            ], 404);
        }

        if ($registration->status === 'cancelled') {
            return response()->json([
                'status' => 'error',
                'message' => "{$registration->name} — registrasi ini sudah dibatalkan.",
            ], 422);
        }

        if ($this->requiresExhibitorPayment($registration) && $registration->status !== 'confirmed') {
            return response()->json([
                'status' => 'error',
                'message' => "{$registration->name} belum dikonfirmasi pembayarannya dan belum dapat check-in.",
                'data' => $this->participantData($registration),
            ], 422);
        }

        if ($registration->isCheckedIn()) {
            return response()->json([
                'status' => 'warning',
                'message' => "{$registration->name} sudah check-in pada "
                    . $registration->checked_in_at->format('d M Y, H:i'),
                'data' => $this->participantData($registration),
            ]);
        }

        $registration->markCheckedIn($request->user()?->id);

        return response()->json([
            'status'  => 'success',
            'message' => "Check-in berhasil: {$registration->name}",
            'data' => $this->participantData($registration),
        ]);
    }

    private function participantData(Registration $registration): array
    {
        return [
            'name' => $registration->name,
            'email' => $registration->email,
            'phone' => $registration->phone,
            'institution' => $registration->institution ?: $registration->company_name,
            'category' => $registration->category,
            'event' => $registration->event?->name,
            'status' => $registration->status,
            'code' => $registration->registration_code,
            'booth_number' => $registration->booth_number,
            'booth_numbers' => $registration->booth_numbers,
            'total_price' => $registration->total_price,
            'checked_in_at' => $registration->checked_in_at?->format('d M Y, H:i'),
        ];
    }

    private function requiresExhibitorPayment(Registration $registration): bool
    {
        return $registration->registration_type === 'exhibitor';
    }
}
