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
            ->whereIn('status', ['confirmed', 'verified'])
            ->where(function ($query) {
                $query->whereNotNull('booth_number')
                    ->orWhereNotNull('booth_numbers');
            })
            ->get(['booth_number', 'booth_numbers', 'name', 'company_name']);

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

            if ($ownerName === '') {
                continue;
            }

            foreach ($numbers as $number) {
                $bookedBooths[(string) $number] = [
                    'name' => $ownerName,
                    'label' => 'Sudah dipesan a.n. ' . $ownerName,
                ];
            }
        }

        return view('pages.floorplan', compact('bookedBooths'));
    }
}
