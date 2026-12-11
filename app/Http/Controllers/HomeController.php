<?php

namespace App\Http\Controllers;

use App\Models\AgendaSession;
use App\Models\Event;
use App\Models\GalleryItem;
use App\Models\Journal;
use App\Models\Registration;
use App\Models\Speaker;
use App\Models\Sponsor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    public function booking(Request $request)
    {
        $expoEvent = Event::where('slug', 'expo')->published()->firstOrFail();
        $readonly = $request->boolean('readonly');
        $registration = session('participant_registration_id')
            ? Registration::with('event')->find(session('participant_registration_id'))
            : null;
        $bookedBooths = [];
        Registration::where('event_id', $expoEvent->id)
            ->whereNot('status', 'cancelled')
            ->where(function ($query) {
                $query->whereNotNull('booth_number')->orWhereNotNull('booth_numbers');
            })
            ->get(['booth_number', 'booth_numbers', 'company_name', 'name', 'status'])
            ->each(function ($item) use (&$bookedBooths) {
                $numbers = $item->booth_numbers ?: array_values(array_filter([$item->booth_number]));
                foreach ($numbers as $number) {
                    $bookedBooths[(string) $number] = [
                        'status' => $item->status === 'confirmed' ? 'booked' : 'pending',
                        'name' => $item->company_name ?: $item->name,
                    ];
                }
            });

        $bookingRegistrationData = $registration ? [
            'name' => $registration->name,
            'registration_code' => $registration->registration_code,
            'booth_numbers' => $registration->booth_numbers ?: array_values(array_filter([$registration->booth_number])),
        ] : null;

        return view('preview-booking', [
            'bookedBooths' => $bookedBooths,
            'canBook' => ! $readonly
                && $registration?->event?->slug === 'expo'
                && $registration->registration_type === 'exhibitor'
                && $registration->isEmailVerified()
                && $registration->status !== 'confirmed'
                && $registration->status !== 'cancelled',
            'readonly' => $readonly,
            'bookingRegistrationData' => $bookingRegistrationData,
        ]);
    }

    public function index()
    {
        $participantRegistrationId = session('participant_registration_id');

        if ($participantRegistrationId) {
            $registration = Registration::with('event')->find($participantRegistrationId);

            if ($registration && $registration->isEmailVerified() && $registration->event?->slug === 'expo') {
                return redirect()->route('participant.dashboard');
            }
        }

        $expoEvent = Event::where('slug', 'expo')->published()->firstOrFail();
        $bookedBoothNumbers = Registration::where('event_id', $expoEvent->id)
            ->where('status', 'confirmed')
            ->whereNotNull('booth_number')
            ->pluck('booth_number')
            ->map(fn ($number) => (int) $number)
            ->all();

        // Semua sesi (bukan cuma 4 upcoming lagi), dikelompokkan per tanggal
        // untuk agenda bersama Fashion dan F&B.
        $sessions = AgendaSession::with(['event', 'speakers'])
            ->where('event_id', $expoEvent->id)
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn ($session) => Carbon::parse($session->session_date)->toDateString());

        $speakers = Speaker::orderBy('name')->get();

        $sponsors = Sponsor::ordered()->take(12)->get();

        $items = GalleryItem::latest()->get();

        $journals = Journal::published()
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('home', compact(
            'expoEvent',
            'bookedBoothNumbers',
            'sessions',
            'speakers',
            'sponsors',
            'items',
            'journals'
        ));
    }
}
