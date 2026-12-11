@extends('layouts.app')

@section('title', 'Fashion & F&B Festival 2027 | Jakarta')
@section('meta_description', 'Fashion & F&B Festival 2027 — March 4, Jakarta')
@section('og_title', 'Fashion & F&B Festival 2027 | Jakarta')
@section('og_description', 'Fashion & F&B Festival 2027 — Jakarta')

@section('content')
<div class="bg-accent text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl md:text-5xl font-bold mb-4 text-primary">{{ $event->name }}</h1>
        <p class="text-xl text-primary font-medium">📍 Blok M Hub Jakarta Selatan | 📅 {{ __('site.hero.expo_date') }}</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <div class="lg:col-span-2">
            <h2 class="text-3xl font-bold mb-6 text-gray-900">About the Expo</h2>
            <div class="prose prose-lg text-gray-700">
                <p>{{ $event->description }}</p>
            </div>

            <h2 class="text-2xl font-bold mt-12 mb-6 text-gray-900">Booth Information</h2>
            <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                <ul class="space-y-4 text-gray-700">
                    <li class="flex items-start">
                        <svg class="h-6 w-6 text-primary mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span><strong>Maxima System:</strong> Premium aluminum frame construction</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="h-6 w-6 text-primary mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span><strong>Fascia Name:</strong> Standard company name on booth</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="h-6 w-6 text-primary mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span><strong>Furniture included:</strong> 1 table, 2 chairs, power outlet, spotlight</span>
                    </li>
                </ul>
            </div>

            <h2 class="text-2xl font-bold mt-12 mb-6 text-gray-900">Floor Plan</h2>
            <div x-data="{ open: false }" class="relative group bg-gray-100 rounded-xl overflow-hidden cursor-pointer" @click="open = true">
                <img src="{{ asset('images/floorplan-fashion-fnb-festival-2027.svg') }}"
                     alt="Fashion & F&B Festival 2027 floor plan"
                     class="w-full h-auto object-contain">

                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition flex items-center justify-center">
                    <p class="text-white font-medium text-lg bg-black/50 px-4 py-2 rounded-full opacity-0 group-hover:opacity-100 transition">
                        🔍 Click to enlarge
                    </p>
                </div>

                <!-- Lightbox -->
                <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-90" @click.self="open = false" x-cloak style="display: none;">
                    <div class="relative max-w-6xl w-full p-4">
                        <button @click.stop="open = false" class="absolute top-4 right-4 text-white hover:text-gray-300 z-10">
                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                        <img src="{{ asset('images/floorplan-fashion-fnb-festival-2027.svg') }}"
                             alt="Fashion & F&B Festival 2027 floor plan"
                             class="max-h-[85vh] w-auto mx-auto rounded shadow-2xl">
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-gray-50 p-8 rounded-2xl border border-gray-200">
                <h3 class="text-2xl font-bold mb-4 text-gray-900">Visit the Expo</h3>
                <p class="text-gray-600 mb-6">Join the Fashion and F&amp;B exhibitions at the Fashion &amp; F&amp;B Festival on March 4, 2027.</p>
                <a href="{{ route('register.expo') }}" class="block w-full text-center bg-primary hover:bg-primary/85 text-white font-bold py-4 px-6 rounded-lg transition text-lg shadow-md">{{ __('site.hero.register_expo') }}</a>
            </div>

            <div class="bg-primary/5 p-8 rounded-2xl border border-primary/20">
                <h3 class="text-2xl font-bold mb-4 text-primary">Book a Booth</h3>
                <p class="text-gray-700 mb-6">Interested in exhibiting? Contact us via WhatsApp to reserve your space.</p>
                <a href="https://wa.me/{{ config('event.booth_whatsapp') }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-6 rounded-lg transition text-lg shadow-md">
                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.89-4.443 9.893-9.892.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.738-.974zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</div>
@endsection