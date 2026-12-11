<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index()
    {
        $journals = Journal::published()
            ->orderByDesc('published_at')
            ->get();

        return view('pages.journal', compact('journals'));
    }

    public function show(string $slug)
    {
        $journal = Journal::published()->where('slug', $slug)->firstOrFail();

        return view('pages.journal-show', compact('journal'));
    }
}
