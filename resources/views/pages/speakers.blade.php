@extends('layouts.app')

@section('title', 'Creators & Speakers | Fashion & F&B Festival 2027')
@section('meta_description', 'Meet the creators, chefs, and industry voices at Fashion & F&B Festival 2027.')
@section('og_title', 'Creators & Speakers | Fashion & F&B Festival 2027')
@section('og_description', 'Meet the creators, chefs, and industry voices at Fashion & F&B Festival 2027.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-4xl font-bold text-primary mb-12 text-center">{{ __('site.nav.speakers') }}</h1>
    
    @if($speakers->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($speakers as $speaker)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 transition-transform hover:-translate-y-1">
                    <div class="p-8 text-center">
                        @if($speaker->photo)
                            <img src="{{ Storage::url($speaker->photo) }}" alt="{{ $speaker->name }}" class="w-32 h-32 rounded-full mx-auto object-cover mb-6 border-4 border-gray-50">
                        @else
                            <div class="w-32 h-32 bg-gray-100 rounded-full mx-auto mb-6 flex items-center justify-center text-gray-400 text-4xl border-4 border-gray-50">👤</div>
                        @endif
                        <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $speaker->name }}</h3>
                        <p class="text-primary font-medium text-sm mb-2">{{ $speaker->title }}</p>
                        <p class="text-gray-500 text-sm">{{ $speaker->company }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center bg-gray-50 py-16 rounded-2xl border border-gray-200 text-gray-500">
            Speakers will be announced soon.
        </div>
    @endif
</div>
@endsection
