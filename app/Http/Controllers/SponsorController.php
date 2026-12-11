<?php

namespace App\Http\Controllers;

use App\Models\Sponsor;

class SponsorController extends Controller
{
    public function index()
    {
        $sponsors = Sponsor::with('event')->ordered()->get();

        return view('pages.sponsors', compact('sponsors'));
    }
}