<?php

namespace App\Http\Controllers;

use App\Models\AgendaSession;

class ScheduleController extends Controller
{
    public function index()
    {
        $sessions = AgendaSession::with(['event', 'speakers'])
            ->orderBy('session_date')
            ->orderBy('start_time')
            ->get()
            ->groupBy('session_date');

        return view('pages.schedule', compact('sessions'));
    }
}
