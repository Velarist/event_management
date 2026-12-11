<?php

namespace App\Http\Controllers;

use App\Exports\RegistrationsExport;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class RegistrationReportController extends Controller
{
    public function index(Request $request, string $eventSlug)
    {
        $query = Registration::query()->with('event')->orderBy('created_at', 'desc');

        $event = null;

        if ($eventSlug !== 'all') {
            $event = Event::where('slug', $eventSlug)->first();

            if (! $event) {
                abort(404, 'Event not found.');
            }

            $query->where('event_id', $event->id);
        }

        $registrations = $query->get();
        $eventName = $eventSlug === 'all'
            ? 'Semua Event'
            : ($event?->title_id ?? $event?->title_en ?? ucfirst($eventSlug));

        return response()->view('reports.registration-pdf', [
            'registrations' => $registrations,
            'eventName' => $eventName,
            'generatedAt' => now()->format('d M Y, H:i'),
        ]);
    }

    public function exportExcel(string $eventSlug)
    {
        $query = Registration::query()->with('event');

        if ($eventSlug !== 'all') {
            $event = Event::where('slug', $eventSlug)->first();

            if (! $event) {
                abort(404, 'Event not found.');
            }

            $query->where('event_id', $event->id);
        }

        $ids = $query->pluck('id')->toArray();

        $filename = $eventSlug === 'all'
            ? 'registrations-all.xlsx'
            : 'registrations-' . $eventSlug . '.xlsx';

        return Excel::download(new RegistrationsExport($ids), $filename);
    }
}
