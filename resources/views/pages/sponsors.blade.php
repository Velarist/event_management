@extends('layouts.app')

@section('title', 'Festival Partners | Fashion & F&B Festival 2027')
@section('meta_description', 'Meet the partners of Fashion & F&B Festival 2027.')
@section('og_title', 'Festival Partners | Fashion & F&B Festival 2027')
@section('og_description', 'Meet the partners of Fashion & F&B Festival 2027.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-4xl font-bold text-primary mb-12 text-center">Our Sponsors</h1>

    @if($sponsors->isNotEmpty())
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($sponsors as $sponsor)
                <a href="{{ $sponsor->website ?: '#' }}" @if($sponsor->website) target="_blank" rel="noopener noreferrer" @endif class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 flex flex-col items-center justify-center text-center transition-transform hover:-translate-y-1">
                    @if($sponsor->logo_url)
                        <img src="{{ $sponsor->logo_url }}" alt="{{ $sponsor->name }}" class="max-h-24 max-w-full object-contain mb-5">
                    @endif
                    <span class="text-xs uppercase tracking-wide text-gray-500 mb-2">{{ $sponsor->level_label }}</span>
                    <h2 class="text-lg font-bold text-gray-900">{{ $sponsor->name }}</h2>
                </a>
            @endforeach
        </div>
    @else
        <div class="text-center bg-gray-50 py-16 rounded-2xl border border-gray-200 text-gray-500">
            Sponsors will be announced soon.
        </div>
    @endif
</div>
@endsection