@extends('layouts.app')

@section('title', 'Fashion & F&B Festival 2027 | Jakarta')
@section('meta_description', 'Fashion & F&B Festival 2027 — March 4, Jakarta')
@section('og_title', 'Fashion & F&B Festival 2027 | Jakarta')
@section('og_description', 'Fashion & F&B Festival 2027 — Jakarta')

@section('content')
<div class="bg-primary text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $event->name }}</h1>
        <p class="text-xl opacity-90">📍 {{ $event->location }} | 📅 {{ __('site.hero.congress_date') }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <div class="lg:col-span-2">
            <h2 class="text-3xl font-bold mb-6 text-gray-900">About the Fashion &amp; F&amp;B Festival</h2>
            <div class="prose prose-lg text-gray-700">
                <p>{{ $event->description }}</p>
            </div>
            
            <h2 class="text-2xl font-bold mt-12 mb-6 text-gray-900">Benefits of Attending</h2>
            <ul class="list-disc pl-5 space-y-2 text-lg text-gray-700">
                <li>{{ __('site.hero.perks') }}</li>
                <li>Networking with industry leaders</li>
                <li>Access to exclusive sessions</li>
            </ul>

            <h2 class="text-2xl font-bold mt-12 mb-6 text-gray-900">Target Attendees</h2>
            <div class="flex flex-wrap gap-3">
                @foreach(__('site.form.categories') as $key => $label)
                    <span class="bg-gray-200 text-gray-800 px-4 py-2 rounded-full font-medium">{{ $label }}</span>
                @endforeach
            </div>
        </div>

        <div class="bg-gray-50 p-8 rounded-2xl border border-gray-200 h-fit">
            <h3 class="text-2xl font-bold mb-4 text-gray-900">Ready to join?</h3>
            <p class="text-gray-600 mb-8">Join the community shaping the future of fashion and F&amp;B.</p>
            <a href="{{ route('home') }}#register" class="block w-full text-center bg-highlight hover:bg-orange-500 text-white font-bold py-4 px-6 rounded-lg transition text-lg shadow-md">{{ __('site.hero.register_congress') }}</a>
        </div>
    </div>

    @if($speakers->count() > 0)
    <div class="mt-20">
        <h2 class="text-3xl font-bold mb-10 text-gray-900 text-center">Featured Speakers</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach($speakers as $speaker)
                <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 text-center p-6">
                    @if($speaker->photo_path)
                        <img src="{{ Storage::url($speaker->photo_path) }}" alt="{{ $speaker->name }}" class="w-32 h-32 rounded-full mx-auto object-cover mb-4">
                    @else
                        <div class="w-32 h-32 bg-gray-200 rounded-full mx-auto mb-4 flex items-center justify-center text-gray-400 text-3xl">👤</div>
                    @endif
                    <h3 class="text-xl font-bold text-gray-900">{{ $speaker->name }}</h3>
                    <p class="text-primary font-medium">{{ $speaker->title }}</p>
                    <p class="text-gray-500 text-sm mt-1">{{ $speaker->company }}</p>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($sponsors->count() > 0)
    <div class="mt-20">
        <h2 class="text-3xl font-bold mb-10 text-gray-900 text-center">Our Sponsors</h2>
        <div class="flex flex-wrap justify-center items-center gap-12">
            @foreach($sponsors as $sponsor)
                <div class="text-center">
                    @if($sponsor->logo_path)
                        <img src="{{ Storage::url($sponsor->logo_path) }}" alt="{{ $sponsor->name }}" class="h-20 object-contain">
                    @else
                        <div class="text-xl font-bold text-gray-400">{{ $sponsor->name }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
