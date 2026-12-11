@extends('layouts.app')

@section('title', $journal->title)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-16 sm:px-6 lg:px-8">
    <a href="{{ route('journal.index') }}" class="inline-flex items-center text-sm font-semibold text-primary hover:text-accent">
        ← {{ __('site.journal.back') }}
    </a>

    <article class="mt-8 overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm">
        <div class="grid gap-8 p-6 md:grid-cols-[280px_1fr] md:p-8">
            <div class="overflow-hidden rounded-2xl bg-gray-100">
                @if($journal->cover_image)
                    <img src="{{ asset('storage/' . $journal->cover_image) }}" alt="{{ $journal->title }}" class="h-full w-full object-cover">
                @else
                    <div class="flex h-full min-h-[320px] items-center justify-center bg-gradient-to-br from-green-50 to-emerald-100 text-center text-gray-700">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">{{ __('site.journal.edition') }}</p>
                            <p class="mt-3 text-3xl font-bold">{{ $journal->edition ?? 'Vol. 1' }}</p>
                        </div>
                    </div>
                @endif
            </div>

            <div>
                <div class="mb-4 flex flex-wrap gap-3 text-xs font-medium uppercase tracking-[0.12em] text-gray-500">
                    <span>{{ __('site.journal.edition') }} {{ $journal->edition ?? '-' }}</span>
                    <span>•</span>
                    <span>{{ $journal->published_at ? $journal->published_at->format('d M Y') : '-' }}</span>
                </div>

                <h1 class="text-3xl font-bold text-gray-900 md:text-4xl">{{ $journal->title }}</h1>

                @if($journal->author)
                    <p class="mt-4 text-sm uppercase tracking-[0.18em] text-gray-500">{{ $journal->author }}</p>
                @endif

                <div class="mt-8 rounded-2xl border border-green-100 bg-green-50 p-4 text-sm text-gray-700">
                    <p class="font-semibold text-primary">{{ __('site.journal.summary') }}</p>
                    <div class="mt-3 prose prose-sm max-w-none text-gray-700">
                        {!! nl2br(e($journal->summary)) !!}
                    </div>
                </div>

                @if($journal->pdf_file)
                    <div class="mt-8">
                        <a href="{{ asset('storage/' . $journal->pdf_file) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center rounded-full bg-primary px-6 py-3 text-base font-bold text-white transition hover:bg-primary/85">
                            {{ __('site.journal.download') }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </article>
</div>
@endsection
