@extends('layouts.app')

@section('title', __('site.journal.title'))

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <p class="text-sm font-semibold uppercase tracking-[0.24em] text-primary">MODE &amp; TABLE · JOURNAL</p>
        <h1 class="mt-4 text-4xl font-bold text-gray-900">{{ __('site.journal.title') }}</h1>
        <p class="mt-3 text-lg text-gray-600">{{ __('site.journal.subtitle') }}</p>
    </div>

    @if($journals->isNotEmpty())
        <div class="grid gap-8 md:grid-cols-2 xl:grid-cols-3">
            @foreach($journals as $journal)
                <article class="group overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="aspect-[4/5] bg-gray-100">
                        @if($journal->cover_image)
                            <img src="{{ asset('storage/' . $journal->cover_image) }}" alt="{{ $journal->title }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center bg-gradient-to-br from-green-50 to-emerald-100 text-center text-gray-700">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">{{ __('site.journal.edition') }}</p>
                                    <p class="mt-2 text-2xl font-bold">{{ $journal->edition ?? 'Vol. 1' }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="p-6">
                        <div class="mb-3 flex items-center justify-between text-xs font-medium uppercase tracking-[0.12em] text-gray-500">
                            <span>{{ __('site.journal.edition') }} {{ $journal->edition ?? '-' }}</span>
                            <span>{{ $journal->published_at ? $journal->published_at->format('d M Y') : '-' }}</span>
                        </div>

                        <h2 class="text-2xl font-bold text-gray-900">{{ $journal->title }}</h2>
                        <p class="mt-4 line-clamp-4 text-sm leading-6 text-gray-600">{{ Str::limit(strip_tags($journal->summary ?? ''), 180) }}</p>

                        <div class="mt-6 flex items-center justify-between gap-3">
                            <a href="{{ route('journal.show', $journal->slug) }}" class="inline-flex items-center font-semibold text-primary hover:text-accent">
                                {{ __('site.journal.read') }}
                            </a>
                            @if($journal->pdf_file)
                                <a href="{{ asset('storage/' . $journal->pdf_file) }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-primary px-3 py-1.5 text-sm font-semibold text-primary hover:bg-primary hover:text-white">
                                    PDF
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 px-6 py-12 text-center text-gray-500">
            {{ __('site.journal.empty') }}
        </div>
    @endif
</div>
@endsection
