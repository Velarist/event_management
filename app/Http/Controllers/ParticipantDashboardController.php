<?php

namespace App\Http\Controllers;

use App\Models\AgendaSession;
use App\Models\Announcement;
use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ParticipantDashboardController extends Controller
{
    public function index(Request $request)
    {
        $registration = $this->loadRegistration($request);
        $event = $registration->event;
        $isParticipant = $registration->registration_type === 'participant';
        $sessions = $isParticipant && $event
            ? $event->agendaSessions
                ->where('is_published', true)
                ->sortBy(fn ($session) => $session->session_date->format('Y-m-d') . ' ' . $session->start_time)
                ->values()
            : collect();
        $announcements = Announcement::published()
            ->where(function ($query) use ($event) {
                $query->whereNull('event_id')->orWhere('event_id', $event->id);
            })
            ->with('event')
            ->get();
        $parallelGroups = $sessions
            ->filter(fn ($session) => filled($session->track_group))
            ->groupBy(fn ($session) => $session->session_date->format('Y-m-d') . '|' . $session->start_time)
            ->filter(fn ($group) => $group->pluck('track_group')->unique()->count() > 1)
            ->values();
        $trackSelectionOpen = $isParticipant
            && $event
            && Carbon::today()->lt($event->start_date->copy()->subDay());

        return view('participant.dashboard', compact(
            'registration',
            'event',
            'sessions',
            'announcements',
            'parallelGroups',
            'trackSelectionOpen',
        ));
    }

    public function selectTrack(Request $request)
    {
        $registration = $this->loadRegistration($request);
        abort_unless(
            $registration->event?->slug === 'expo' && $registration->registration_type === 'participant',
            403,
        );

        $event = $registration->event;
        abort_if(! Carbon::today()->lt($event->start_date->copy()->subDay()), 403, 'Pemilihan track sudah ditutup.');

        $validated = $request->validate([
            'track_id' => ['required', 'integer', 'exists:agenda_sessions,id'],
        ]);
        $track = AgendaSession::whereKey($validated['track_id'])
            ->where('event_id', $event->id)
            ->firstOrFail();
        abort_unless(filled($track->track_group), 422);

        DB::transaction(function () use ($event, $registration, $track): void {
            $lockedTrack = AgendaSession::whereKey($track->id)
                ->where('event_id', $event->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTrack->capacity !== null) {
                $taken = Registration::where('selected_track_id', $lockedTrack->id)
                    ->where('event_id', $event->id)
                    ->where('id', '!=', $registration->id)
                    ->lockForUpdate()
                    ->count();
                abort_if($taken >= $lockedTrack->capacity, 422, 'Kuota track sudah penuh.');
            }

            $registration->update(['selected_track_id' => $lockedTrack->id]);
        });

        return back()->with('track_success', 'Pilihan track berhasil disimpan.');
    }

    public function downloadTicket(Request $request)
    {
        $registration = $this->loadRegistration($request);
        $qrCode = base64_encode(QrCode::format('svg')->size(260)->margin(1)->generate(
            $registration->qr_code ?: $registration->registration_code
        ));

        return Pdf::loadView('participant.e-ticket-pdf', [
            'registration' => $registration,
            'event' => $registration->event,
            'qrCode' => $qrCode,
        ])->setPaper('a4')->download('e-ticket-' . $registration->registration_code . '.pdf');
    }

    public function downloadCertificate(Request $request)
    {
        $registration = $this->loadRegistration($request);
        abort_unless($registration->isCheckedIn(), 403, 'Sertifikat tersedia setelah check-in.');

        if (! $registration->certificate_number) {
            $registration->update([
                'certificate_number' => 'FNF2027-' . $registration->id . '-' . random_int(1000, 9999),
            ]);
            $registration->refresh();
        }

        return Pdf::loadView('participant.certificate-pdf', [
            'registration' => $registration,
            'event' => $registration->event,
        ])->setPaper('a4', 'landscape')->download('sertifikat-' . $registration->registration_code . '.pdf');
    }

    private function loadRegistration(Request $request): Registration
    {
        return Registration::with([
            'event.agendaSessions.speakers',
            'selectedTrack',
        ])->findOrFail($request->attributes->get('registration')->id);
    }
}
