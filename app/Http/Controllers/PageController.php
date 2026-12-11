<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Speaker;
use App\Models\Sponsor;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about');
    }

    public function congress()
    {
        $event = Event::where('slug', 'kongres')->published()->firstOrFail();
        $speakers = Speaker::all();
        $sponsors = Sponsor::orderBy('level')->get();

        return view('pages.congress', compact('event', 'speakers', 'sponsors'));
    }

    public function expo()
    {
        $event = Event::where('slug', 'expo')->published()->firstOrFail();
        return view('pages.expo', compact('event'));
    }

    public function venue()
    {
        return view('pages.venue');
    }
}
