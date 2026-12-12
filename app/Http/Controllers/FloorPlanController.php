<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;

class FloorPlanController extends Controller
{
    public function index()
    {
        $expoEvent = Event::where('slug', 'expo')->published()->firstOrFail();

        $registrations = Registration::where('event_id', $expoEvent->id)
            ->whereNot('status', 'cancelled')
            ->where(function ($query) {
                $query->whereNotNull('booth_number')
                    ->orWhereNotNull('booth_numbers');
            })
            ->get(['booth_number', 'booth_numbers', 'name', 'company_name', 'status']);

        $bookedBooths = [];

        foreach ($registrations as $registration) {
            $numbers = [];

            if (! empty($registration->booth_number)) {
                $numbers[] = (int) $registration->booth_number;
            }

            if (! empty($registration->booth_numbers)) {
                $decoded = is_array($registration->booth_numbers)
                    ? $registration->booth_numbers
                    : json_decode($registration->booth_numbers, true);

                if (is_array($decoded)) {
                    foreach ($decoded as $number) {
                        $numbers[] = (int) $number;
                    }
                }
            }

            $numbers = array_values(array_unique(array_filter(array_map('intval', $numbers))));
            $ownerName = trim((string) ($registration->name ?: ($registration->company_name ?? '')));

            // Belum lunas: tandai sedang diproses, tanpa menampilkan nama.
            $booked = in_array($registration->status, ['confirmed', 'verified'], true) && $ownerName !== '';

            foreach ($numbers as $number) {
                $bookedBooths[(string) $number] = $booked
                    ? ['status' => 'booked', 'name' => $ownerName, 'label' => 'Sudah dipesan a.n. ' . $ownerName]
                    : ['status' => 'pending', 'name' => '', 'label' => 'Sedang diproses'];
            }
        }

        $participant = session('participant_registration_id')
            ? Registration::with('event')->find(session('participant_registration_id'))
            : null;

        return view('pages.floorplan', [
            'bookedBooths' => $bookedBooths,
            'canBook' => (bool) $participant?->canBookBooth(),
            'bookingRegistrationData' => $participant?->boothBookingData(),
        ]);
    }
}
